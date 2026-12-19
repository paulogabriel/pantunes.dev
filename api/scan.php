<?php
// Local-dev twin of api/scan.js (php -S). Production uses the Vercel Function.
// Env: HIRAKU_SCAN_URL, HIRAKU_SCAN_KEY
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit(json_encode(['ok' => false, 'error' => 'method'])); }

$in   = json_decode((string) file_get_contents('php://input'), true) ?: [];
$url  = trim((string) ($in['url'] ?? ''));
$lang = ($in['lang'] ?? '') === 'en' ? 'en' : 'pt';
if ($url === '' || strlen($url) > 2048) { http_response_code(422); exit(json_encode(['ok' => false, 'error' => 'invalid_url'])); }

$base = getenv('HIRAKU_SCAN_URL'); $key = getenv('HIRAKU_SCAN_KEY');
if (!$base || !$key) { http_response_code(503); exit(json_encode(['ok' => false, 'error' => 'unavailable'])); }

$ch = curl_init(rtrim($base, '/') . '/scan');
curl_setopt_array($ch, [
    CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 55,
    CURLOPT_HTTPHEADER => ['content-type: application/json', 'x-hiraku-key: ' . $key],
    CURLOPT_POSTFIELDS => json_encode(['url' => $url, 'lang' => $lang]),
]);
$data = json_decode((string) curl_exec($ch), true);
if (empty($data['ok'])) {
    $code = ($data['error'] ?? '') === 'invalid_url' ? 'invalid_url' : (($data['error'] ?? '') === 'unreachable' ? 'unreachable' : 'failed');
    http_response_code($code === 'invalid_url' ? 422 : 502);
    exit(json_encode(['ok' => false, 'error' => $code]));
}
$shown = array_map(fn($s) => ['title' => mb_substr((string) ($s['title'] ?? ''), 0, 120), 'count' => max(0, (int) ($s['count'] ?? 0))], array_slice($data['shown'] ?? [], 0, 15));
exit(json_encode(['ok' => true, 'totalIssues' => (int) $data['totalIssues'], 'totalTypes' => (int) $data['totalTypes'], 'shown' => $shown, 'hiddenTypes' => (int) $data['hiddenTypes'], 'hiddenCount' => (int) $data['hiddenCount']]));
