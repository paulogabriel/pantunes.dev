<?php
// Sticky home navigation. Expects $nav_lang = 'en' | 'pt'.
$pt = ($nav_lang ?? 'en') === 'pt';
$L  = fn(string $en, string $ptxt) => $pt ? $ptxt : $en;
?>
<header class="site-nav">
  <div class="site-nav-inner">
    <a href="<?= $pt ? '/pt' : '/' ?>" aria-label="Paulo Antunes — <?= $L('home', 'início') ?>">
      <img src="/img/paulo-antunes-white.svg" alt="Paulo Antunes" width="97" height="32">
    </a>
    <div class="site-nav-right">
      <button class="nav-menu-btn mono" type="button" aria-expanded="false" aria-controls="site-nav-links">menu</button>
      <nav class="site-nav-links mono" id="site-nav-links" aria-label="<?= $L('Main navigation', 'Navegação principal') ?>">
        <a href="#sec-scanner">scanner</a>
        <a href="#sec-services"><?= $L('services', 'serviços') ?></a>
        <a href="#sec-clients"><?= $L('work', 'trabalhos') ?></a>
        <a href="#sec-about"><?= $L('about', 'sobre') ?></a>
        <a href="#sec-faq">faq</a>
        <a href="<?= $pt ? '/pt/artigos' : '/articles' ?>"><?= $L('articles', 'artigos') ?></a>
        <a href="#sec-contact"><?= $L('contact', 'contato') ?></a>
        <?php if ($pt): ?>
        <button class="nav-terminal-btn mono" id="open-terminal" aria-label="help: abrir terminal interativo">&gt;help<span class="nav-caret" aria-hidden="true">|</span></button>
        <?php else: ?>
        <button class="nav-terminal-btn mono" id="open-terminal" aria-label="help: open interactive terminal">&gt;help<span class="nav-caret" aria-hidden="true">|</span></button>
        <?php endif; ?>
      </nav>
      <?php if ($pt): ?>
      <a href="/" class="site-nav-lang mono" lang="en" aria-label="EN, English version">EN</a>
      <?php else: ?>
      <a href="/pt" class="site-nav-lang mono" lang="pt-BR" aria-label="PT, versão em português">PT</a>
      <?php endif; ?>
    </div>
  </div>
</header>
