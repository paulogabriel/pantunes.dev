<?php
// Article registry: loads content/articles/*.php and builds URLs for both languages.

if (!function_exists('articles_all')) {

define('ARTICLES_BASE', ['en' => '/articles', 'pt' => '/pt/artigos']);

// All articles, newest first
function articles_all(): array {
  static $all = null;
  if ($all !== null) return $all;
  $all = [];
  foreach (glob(__DIR__ . '/../../content/articles/*.php') as $file) {
    $a = require $file;
    $all[$a['id']] = $a;
  }
  uasort($all, fn($a, $b) => strcmp($b['published'], $a['published']) ?: strcmp($a['id'], $b['id']));
  return $all;
}

function article_url(array $a, string $lang, bool $absolute = false): string {
  return ($absolute ? 'https://pantunes.dev' : '') . ARTICLES_BASE[$lang] . '/' . $a[$lang]['slug'];
}

// Finds an article by its slug in the given language
function article_by_slug(string $slug, string $lang): ?array {
  foreach (articles_all() as $a) if (($a[$lang]['slug'] ?? null) === $slug) return $a;
  return null;
}

function article_minutes(string $html): int {
  return max(1, (int) round(str_word_count(strip_tags($html)) / 220));
}

function article_date(string $date, string $lang): string {
  $ts = strtotime($date);
  if ($lang === 'en') return date('F j, Y', $ts);
  $m = ['janeiro','fevereiro','março','abril','maio','junho','julho','agosto','setembro','outubro','novembro','dezembro'];
  return date('j', $ts) . ' de ' . $m[(int) date('n', $ts) - 1] . ' de ' . date('Y', $ts);
}

}
