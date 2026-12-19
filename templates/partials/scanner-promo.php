<?php
// Home section that introduces the accessibility scanner. Expects $scanner_lang = 'en' | 'pt'.
$pt = ($scanner_lang ?? 'en') === 'pt';
$L  = fn(string $en, string $ptxt) => $pt ? $ptxt : $en;
$title = $L('Is your page accessible?', 'Sua página é acessível?');
?>
<section class="scanner-promo" id="sec-scanner" aria-labelledby="scanner-promo-title">
  <div class="scanner-promo-inner">
    <h2 class="scanner-promo-title" id="scanner-promo-title" aria-label="<?= $title ?>"><?= $title ?><span class="cursor" aria-hidden="true">|</span></h2>
    <p class="scanner-promo-sub hg"><?= $L(
      '// Paste an address and find out whether there are accessibility problems to fix.',
      '// Cole um endereço e descubra se há problemas de acessibilidade a serem consertados.'
    ) ?></p>

    <?php // The field has no name on purpose: the address never goes into a query string (main.js hands it over) ?>
    <form class="scanner-promo-form" action="<?= $pt ? '/pt/scanner' : '/scanner' ?>">
      <label class="visually-hidden" for="scanner-promo-url"><?= $L('Page address', 'Endereço da página') ?></label>
      <input type="text" id="scanner-promo-url" inputmode="url" autocomplete="url" autocapitalize="off" spellcheck="false" maxlength="2000" placeholder="<?= $L('yoursite.com/page', 'seusite.com.br/pagina') ?>">
      <button type="submit" class="btn-submit scanner-promo-btn"><?= $L('Scan my page', 'Analisar minha página') ?> <span aria-hidden="true">→</span></button>
    </form>

    <ul class="scanner-promo-list hg">
      <li><?= $L('Free, no sign-up', 'Grátis e sem cadastro') ?></li>
      <li><?= $L('One public page at a time, tested against WCAG criteria', 'Uma página pública por vez, testada contra critérios da WCAG') ?></li>
      <li><?= $L('An automated test finds only some of the problems and does not certify compliance', 'O teste automático acha só parte dos problemas e não certifica conformidade') ?></li>
    </ul>
  </div>
</section>
