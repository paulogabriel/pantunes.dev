<?php
// Article list (/articles, /pt/artigos). Expects $lang ('en' | 'pt').
require_once __DIR__ . '/partials/articles.php';

$pt     = $lang === 'pt';
$L      = fn($en, $ptText) => $pt ? $ptText : $en;
$e      = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES);
$home   = $pt ? '/pt' : '/';
$list   = ARTICLES_BASE[$lang];
$switch = ARTICLES_BASE[$pt ? 'en' : 'pt'];
$url    = 'https://pantunes.dev' . $list;
$title  = $L('Articles on Front-End and Accessibility — Paulo Antunes', 'Artigos sobre Front-End e Acessibilidade — Paulo Antunes');
$desc   = $L(
  'Notes from real projects on web accessibility, design systems and front-end work, by Paulo Antunes.',
  'Anotações de projetos reais sobre acessibilidade web, design systems e front-end, por Paulo Antunes.'
);
$items  = array_filter(articles_all(), fn($a) => isset($a[$lang]));
?>
<!DOCTYPE html>
<html lang="<?= $pt ? 'pt-BR' : 'en' ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $e($title) ?></title>
<meta name="description" content="<?= $e($desc) ?>">
<link rel="canonical" href="<?= $url ?>">
<link rel="alternate" hreflang="en" href="https://pantunes.dev/articles">
<link rel="alternate" hreflang="pt-BR" href="https://pantunes.dev/pt/artigos">
<link rel="alternate" hreflang="x-default" href="https://pantunes.dev/articles">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Paulo Antunes">
<meta property="og:title" content="<?= $e($title) ?>">
<meta property="og:description" content="<?= $e($desc) ?>">
<meta property="og:url" content="<?= $url ?>">
<meta property="og:image" content="https://pantunes.dev/img/og-image.png">
<meta name="twitter:card" content="summary_large_image">
<script type="application/ld+json">
<?= json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'Blog',
  '@id' => $url . '#blog',
  'name' => $L('Articles — Paulo Antunes', 'Artigos — Paulo Antunes'),
  'url' => $url,
  'inLanguage' => $pt ? 'pt-BR' : 'en',
  'author' => ['@id' => 'https://pantunes.dev/#person'],
  'blogPost' => array_values(array_map(fn($a) => [
    '@type' => 'BlogPosting',
    'headline' => $a[$lang]['headline'],
    'url' => article_url($a, $lang, true),
    'datePublished' => $a['published'],
  ], $items)),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
<link rel="preload" href="/fonts/space-grotesk/space-grotesk-v22-latin-700.woff2" as="font" type="font/woff2" crossorigin>
<link rel="icon" type="image/x-icon" href="/favicon.ico">
<meta name="theme-color" content="#272822">
<link rel="stylesheet" href="/dist/main.css">
</head>
<body class="ds article-page">

<a href="#article-main" class="skip-link"><?= $L('Skip to content', 'Pular para o conteúdo') ?></a>

<?php require __DIR__ . '/partials/article-header.php'; ?>

<main class="article-wrap" id="article-main">
  <div class="article-head">
    <p class="hero-eyebrow mono is-visible">// pantunes.dev · <?= $L('articles', 'artigos') ?></p>
    <h1 class="ds-h1"><?= $L('Articles', 'Artigos') ?><span class="cursor" aria-hidden="true">|</span></h1>
    <p class="ds-lede hg"><?= $L(
      'Notes from real projects: accessibility, design systems and the front-end work in between. Each one comes with the code and the numbers.',
      'Anotações de projetos reais: acessibilidade, design systems e o trabalho de front-end no meio disso. Cada uma vem com o código e os números.'
    ) ?></p>
  </div>

  <ol class="article-list">
    <?php foreach ($items as $a): $t = $a[$lang]; ?>
    <li class="article-item">
      <h2 class="article-item-title"><a href="<?= article_url($a, $lang) ?>"><?= $e($t['headline']) ?></a></h2>
      <p class="article-item-desc hg"><?= $e($t['description']) ?></p>
      <p class="article-meta mono">
        <time datetime="<?= $a['published'] ?>"><?= article_date($a['published'], $lang) ?></time>
        <span aria-hidden="true">·</span>
        <?= article_minutes($t['body']) ?> <?= $L('min read', 'min de leitura') ?>
      </p>
    </li>
    <?php endforeach; ?>
  </ol>
</main>

<?php require __DIR__ . '/partials/article-footer.php'; ?>

<script src="/dist/js/design-system.js" defer></script>
</body>
</html>
