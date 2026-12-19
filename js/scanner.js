import { inject } from '@vercel/analytics';

inject();

(function () {
  const form = document.getElementById('scan-form');
  if (!form) return;

  const S = JSON.parse(document.getElementById('scanner-data').textContent);
  const lang = form.dataset.lang;
  const $ = id => document.getElementById(id);
  const input = $('scan-url');
  const btn = form.querySelector('.scan-submit');
  const statusEl = $('scan-status');
  const errorEl = $('scan-error');
  const result = $('scan-result');
  const fill = (tpl, vars) => tpl.replace(/\{(\w+)\}/g, (_, k) => vars[k]);
  const fmt = n => n.toLocaleString(lang === 'pt' ? 'pt-BR' : 'en-US');
  // Singular quando n === 1: "1 item", "2 itens"
  const plural = (forms, n) => fill(forms[n === 1 ? 0 : 1], { n: fmt(n) });

  function showError(msg) {
    errorEl.textContent = msg;
    errorEl.hidden = false;
    input.setAttribute('aria-invalid', 'true');
  }
  function clearError() {
    errorEl.hidden = true;
    errorEl.textContent = '';
    input.removeAttribute('aria-invalid');
  }

  const normalize = raw => (/^https?:\/\//i.test(raw) ? raw : 'https://' + raw);

  form.addEventListener('submit', async e => {
    e.preventDefault();
    if (btn.disabled) return;
    clearError();
    result.hidden = true;

    const raw = input.value.trim();
    if (!raw) { showError(S.errUrlEmpty); input.focus(); return; }
    let target;
    try { target = new URL(normalize(raw)); } catch { showError(S.errInvalid); input.focus(); return; }

    btn.disabled = true;
    btn.setAttribute('aria-busy', 'true');
    statusEl.textContent = S.scanning;

    try {
      const ctrl = new AbortController();
      const timer = setTimeout(() => ctrl.abort(), 65000);
      const res = await fetch(form.dataset.action, {
        method: 'POST',
        headers: { 'content-type': 'application/json' },
        body: JSON.stringify({ url: target.href, lang }),
        signal: ctrl.signal,
      });
      clearTimeout(timer);
      const data = await res.json().catch(() => ({}));
      statusEl.textContent = '';

      if (!data.ok) {
        const map = { invalid_url: S.errInvalid, unreachable: S.errUnreach, rate_limited: S.errRate };
        showError(map[data.error] || S.errFailed);
        return;
      }
      render(data, target);
    } catch {
      statusEl.textContent = '';
      showError(S.errNetwork);
    } finally {
      btn.disabled = false;
      btn.removeAttribute('aria-busy');
    }
  });

  function render(data, target) {
    // Host + caminho da página analisada (sem www, query e barra final): deixa claro que é uma página, não o site todo
    const host = target.hostname.replace(/^www\./, '') + target.pathname.replace(/\/+$/, '');
    const title = $('scan-result-title');
    const none = $('scan-none');
    const list = $('scan-list');
    const more = $('scan-more');
    list.textContent = '';

    const empty = data.totalIssues === 0;
    none.hidden = !empty;
    more.hidden = true;

    if (empty) {
      title.textContent = S.noneTitle;
      none.textContent = S.noneText;
    } else {
      title.textContent = fill(S.summary, {
        items: plural(S.items, data.totalIssues),
        types: plural(S.types, data.totalTypes),
        found: S.found[data.totalIssues === 1 ? 0 : 1],
        host,
      });
      data.shown.forEach(s => {
        const li = document.createElement('li');
        li.className = 'scan-item';
        const name = document.createElement('span');
        name.className = 'scan-item-title';
        name.textContent = s.title;
        const count = document.createElement('span');
        count.className = 'scan-item-count mono';
        count.textContent = plural(S.items, s.count);
        li.append(name, count);
        list.append(li);
      });
      if (data.hiddenTypes > 0) {
        more.textContent = fill(S.more, {
          types: plural(S.typesMore, data.hiddenTypes),
          items: plural(S.items, data.hiddenCount),
        });
        more.hidden = false;
      }
    }

    const msg = $('scan-message');
    if (!msg.dataset.touched) {
      msg.value = empty
        ? fill(S.msgNone, { url: target.href })
        : fill(S.msg, { url: target.href, items: plural(S.items, data.totalIssues), types: plural(S.types, data.totalTypes) });
    }
    result.hidden = false;
    title.focus();
  }

  // ── Contact form under the result ──
  const contact = $('scan-contact');
  $('scan-message').addEventListener('input', e => { e.target.dataset.touched = '1'; });

  const rules = {
    name:    v => (v.length < 2 ? S.errName : null),
    email:   v => (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? null : S.errEmail),
    message: v => (v.length < 10 ? S.errMsg : null),
  };
  function setFieldError(field, msg) {
    const group = field.closest('.form-group');
    let hint = group.querySelector('.field-hint');
    if (msg) {
      field.setAttribute('aria-invalid', 'true');
      field.setAttribute('aria-describedby', field.id + '-hint');
      if (!hint) {
        hint = document.createElement('span');
        hint.className = 'field-hint';
        hint.id = field.id + '-hint';
        hint.setAttribute('role', 'alert');
        group.appendChild(hint);
      }
      hint.textContent = msg;
    } else {
      field.removeAttribute('aria-invalid');
      field.removeAttribute('aria-describedby');
      hint?.remove();
    }
  }

  contact.addEventListener('submit', async e => {
    e.preventDefault();
    const submit = contact.querySelector('.btn-submit');
    if (submit.disabled) return;

    let first = null;
    for (const [name, rule] of Object.entries(rules)) {
      const field = contact.elements[name];
      const msg = rule(field.value.trim());
      setFieldError(field, msg);
      if (msg && !first) first = field;
    }
    if (first) { first.focus(); return; }

    const orig = submit.textContent;
    submit.disabled = true;
    submit.setAttribute('aria-busy', 'true');
    submit.textContent = S.sending;
    contact.querySelector('.form-error')?.remove();

    const fail = msg => {
      const p = document.createElement('p');
      p.className = 'form-error';
      p.setAttribute('role', 'alert');
      p.textContent = msg;
      submit.insertAdjacentElement('beforebegin', p);
      submit.textContent = orig;
      submit.disabled = false;
      submit.removeAttribute('aria-busy');
    };

    try {
      const res = await fetch(contact.dataset.action, { method: 'POST', body: new URLSearchParams(new FormData(contact)) });
      const data = await res.json();
      if (data.ok) {
        const ok = document.createElement('div');
        ok.className = 'form-success';
        ok.setAttribute('role', 'status');
        ok.textContent = S.sent;
        contact.replaceWith(ok);
      } else {
        fail(data.error || S.errSend);
      }
    } catch {
      fail(S.errNetwork);
    }
  });
}());
