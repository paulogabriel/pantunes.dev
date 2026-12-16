<?php
// Single article page. Expects $article (from content/articles) and $lang ('en' | 'pt').
require_once __DIR__ . '/partials/articles.php';

$pt    = $lang === 'pt';
$L     = fn($en, $ptText) => $pt ? $ptText : $en;
$e     = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES);
$t     = $article[$lang];
$other = $pt ? 'en' : 'pt';
$url   = article_url($article, $lang, true);
$home  = $pt ? '/pt' : '/';
$list  = ARTICLES_BASE[$lang];
?>
<!DOCTYPE html>
<html lang="<?= $pt ? 'pt-BR' : 'en' ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $e($t['title']) ?></title>
<meta name="description" content="<?= $e($t['description']) ?>">
<link rel="canonical" href="<?= $url ?>">
<link rel="alternate" hreflang="en" href="<?= article_url($article, 'en', true) ?>">
<link rel="alternate" hreflang="pt-BR" href="<?= article_url($article, 'pt', true) ?>">
<link rel="alternate" hreflang="x-default" href="<?= article_url($article, 'en', true) ?>">
<meta name="author" content="Paulo Antunes">
<meta property="og:type" content="article">
<meta property="og:site_name" content="Paulo Antunes">
<meta property="og:title" content="<?= $e($t['title']) ?>">
<meta property="og:description" content="<?= $e($t['description']) ?>">
<meta property="og:url" content="<?= $url ?>">
<meta property="og:locale" content="<?= $pt ? 'pt_BR' : 'en_US' ?>">
<meta property="og:image" content="https://pantunes.dev/img/og-image.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="article:published_time" content="<?= $article['published'] ?>">
<meta property="article:modified_time" content="<?= $article['modified'] ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="https://pantunes.dev/img/og-image.png">
<script type="application/ld+json">
<?= json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'BlogPosting',
  '@id' => $url . '#article',
  'headline' => $t['headline'],
  'description' => $t['description'],
  'url' => $url,
  'mainEntityOfPage' => $url,
  'inLanguage' => $pt ? 'pt-BR' : 'en',
  'datePublished' => $article['published'],
  'dateModified' => $article['modified'],
  'image' => 'https://pantunes.dev/img/og-image.png',
  'keywords' => implode(', ', $article['tags']),
  'author' => ['@type' => 'Person', '@id' => 'https://pantunes.dev/#person', 'name' => 'Paulo Antunes', 'url' => 'https://pantunes.dev/'],
  'publisher' => ['@id' => 'https://pantunes.dev/#person'],
  'isPartOf' => ['@type' => 'Blog', 'name' => $L('Articles — Paulo Antunes', 'Artigos — Paulo Antunes'), 'url' => 'https://pantunes.dev' . $list],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
<link rel="preload" href="/fonts/hanken-grotesk/hanken-grotesk-v12-latin-regular.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/space-grotesk/space-grotesk-v22-latin-700.woff2" as="font" type="font/woff2" crossorigin>
<link rel="icon" type="image/x-icon" href="/favicon.ico">
<meta name="theme-color" content="#272822">
<link rel="stylesheet" href="/dist/main.css">
</head>
<body class="ds article-page">

<a href="#article-main" class="skip-link"><?= $L('Skip to content', 'Pular para o conteúdo') ?></a>

<?php require __DIR__ . '/partials/article-header.php'; ?>

<main class="article-wrap" id="article-main">
  <article class="article">
    <header class="article-head">
      <p class="hero-eyebrow mono is-visible"><a href="<?= $list ?>"><?= $L('articles', 'artigos') ?></a> <span aria-hidden="true">/</span> <?= $e(implode(' · ', $article['tags'])) ?></p>
      <h1 class="ds-h1 article-title"><?= $e($t['headline']) ?></h1>
      <p class="article-meta mono">
        <?= $L('By', 'Por') ?> <a href="<?= $home ?>">Paulo Antunes</a>
        <span aria-hidden="true">·</span>
        <time datetime="<?= $article['published'] ?>"><?= article_date($article['published'], $lang) ?></time>
        <span aria-hidden="true">·</span>
        <?= article_minutes($t['body']) ?> <?= $L('min read', 'min de leitura') ?>
      </p>
    </header>

    <div class="article-body hg">
<?= str_replace('<pre>', '<pre tabindex="0">', $t['body']) ?>
    </div>

    <aside class="article-author" aria-label="<?= $e($L('About the author', 'Sobre o autor')) ?>">
      <p class="hg"><?= $L(
        'Paulo Antunes is a senior front-end developer focused on web accessibility, working remotely from Porto Alegre, Brazil.',
        'Paulo Antunes é desenvolvedor front-end sênior com foco em acessibilidade web, trabalhando remoto de Porto Alegre.'
      ) ?> <a href="<?= $home ?>#sec-contact"><?= $L('Get in touch', 'Fale comigo') ?></a>.</p>
    </aside>
  </article>
</main>

<?php require __DIR__ . '/partials/article-footer.php'; ?>

<script src="/dist/js/design-system.js" defer></script>
</body>
</html>
