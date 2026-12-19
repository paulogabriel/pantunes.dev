// Accessibility scanner proxy — Vercel Function.
// The scanning engine lives in a private Cloudflare Worker (hiraku-scanner); this file only
// guards the door: same-site origin, rate limit, input checks, and a whitelist on the way back.
// Env vars required: HIRAKU_SCAN_URL (Worker base URL), HIRAKU_SCAN_KEY (shared secret)
// Optional: TURNSTILE_SECRET (when set, every scan needs a valid Cloudflare Turnstile token)

import { rateLimit, clientIp, originOf, isAllowedOrigin } from './_lib/mail.js';

const RATE_MAP = new Map();
const MAX_SHOWN = 15;

// Cloudflare Turnstile: enforced only when TURNSTILE_SECRET is set, so the page keeps working until it is configured
async function turnstileOk(token, ip) {
  const secret = process.env.TURNSTILE_SECRET;
  if (!secret) return 'skip';
  if (typeof token !== 'string' || !token || token.length > 2048) return false;
  try {
    const r = await fetch('https://challenges.cloudflare.com/turnstile/v0/siteverify', {
      method: 'POST',
      body: new URLSearchParams({ secret, response: token, ...(ip && ip !== 'unknown' ? { remoteip: ip } : {}) }),
      signal: AbortSignal.timeout(8_000),
    });
    const out = await r.json();
    return out?.success === true;
  } catch {
    return null; // verification service unreachable: fail closed, but say "unavailable", not "bot"
  }
}

const int = n => (Number.isFinite(n) && n >= 0 ? Math.min(Math.trunc(n), 1_000_000) : 0);

export default async function handler(req, res) {
  if (req.method !== 'POST') {
    return res.status(405).json({ ok: false, error: 'method' });
  }
  if (!isAllowedOrigin(originOf(req))) {
    return res.status(403).json({ ok: false, error: 'forbidden' });
  }

  // 4 scans per IP per 10 min: each one costs browser time
  const limit = rateLimit(RATE_MAP, clientIp(req), 4, 10 * 60 * 1000);
  if (!limit.allowed) {
    return res.status(429).json({ ok: false, error: 'rate_limited' });
  }

  const url  = String(req.body?.url ?? '').trim();
  const lang = req.body?.lang === 'en' ? 'en' : 'pt';
  if (!url || url.length > 2048) {
    return res.status(422).json({ ok: false, error: 'invalid_url' });
  }

  const base = process.env.HIRAKU_SCAN_URL;
  const key  = process.env.HIRAKU_SCAN_KEY;
  if (!base || !key) {
    console.error('Scanner env vars are missing');
    return res.status(503).json({ ok: false, error: 'unavailable' });
  }

  const captcha = await turnstileOk(req.body?.turnstile, clientIp(req));
  if (captcha === null) return res.status(503).json({ ok: false, error: 'unavailable' });
  if (captcha === false) return res.status(403).json({ ok: false, error: 'captcha' });

  limit.record();

  try {
    const upstream = await fetch(new URL('/scan', base), {
      method: 'POST',
      headers: { 'content-type': 'application/json', 'x-hiraku-key': key },
      body: JSON.stringify({ url, lang }),
      signal: AbortSignal.timeout(55_000),
    });
    const data = await upstream.json().catch(() => null);

    if (!data?.ok) {
      const known = { invalid_url: 422, unreachable: 502, busy: 429, timeout: 504 };
      const code = Object.hasOwn(known, data?.error) ? data.error : 'failed';
      return res.status(known[code] ?? 502).json({ ok: false, error: code });
    }

    // Whitelist: only title and count ever leave this function
    const shown = (Array.isArray(data.shown) ? data.shown : []).slice(0, MAX_SHOWN).map(s => ({
      title: String(s?.title ?? '').slice(0, 120),
      count: int(s?.count),
    }));
    return res.status(200).json({
      ok: true,
      totalIssues: int(data.totalIssues),
      totalTypes: int(data.totalTypes),
      shown,
      hiddenTypes: int(data.hiddenTypes),
      hiddenCount: int(data.hiddenCount),
    });
  } catch (err) {
    console.error('Scan error:', err?.name);
    return res.status(502).json({ ok: false, error: 'failed' });
  }
}
