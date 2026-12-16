<?php
// Header for article pages. Expects $pt, $L, $e, $home, $list and $switch (URL of the other language).
$switch = $switch ?? (isset($article) ? article_url($article, $pt ? 'en' : 'pt') : ARTICLES_BASE[$pt ? 'en' : 'pt']);
?>
<header class="ds-header">
  <div class="ds-header-inner">
    <a href="<?= $home ?>" aria-label="<?= $e($L('Paulo Antunes — home', 'Paulo Antunes — início')) ?>">
      <img src="/img/paulo-antunes-white.svg" alt="Paulo Antunes" width="97" height="32">
    </a>
    <nav class="ds-header-links mono" aria-label="<?= $e($L('Articles', 'Artigos')) ?>">
      <a href="<?= $home ?>">← <?= $L('back to site', 'voltar ao site') ?></a>
      <a href="<?= $list ?>"><?= $L('all articles', 'todos os artigos') ?></a>
      <a href="<?= $switch ?>" class="site-nav-lang" lang="<?= $pt ? 'en' : 'pt-BR' ?>"
         hreflang="<?= $pt ? 'en' : 'pt-BR' ?>"
         aria-label="<?= $pt ? 'EN, English version' : 'PT, versão em português' ?>"><?= $pt ? 'EN' : 'PT' ?></a>
    </nav>
  </div>
</header>
