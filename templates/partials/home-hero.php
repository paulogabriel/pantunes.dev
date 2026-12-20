<?php
// Home hero. Expects $hero_lang = 'en' | 'pt' and $label_anos.
$pt = ($hero_lang ?? 'en') === 'pt';
$L  = fn(string $en, string $ptxt) => $pt ? $ptxt : $en;
?>
<section class="hero" id="sec-hero" aria-labelledby="hero-headline">
  <div class="hero-grid">
    <div class="hero-copy">
      <p class="hero-eyebrow mono"><span aria-hidden="true">// </span>Paulo Antunes · <?= $L('senior front-end developer', 'desenvolvedor front-end sênior') ?></p>
      <h1 class="hero-headline" id="hero-headline"
          aria-label="<?= $L('Your website, working for everyone.', 'Seu site funcionando para todo mundo.') ?>">
        <?= $L('Your website, working for', 'Seu site funcionando para') ?>
        <span class="accent"><?= $L('everyone', 'todo mundo') ?></span>.<span class="cursor" aria-hidden="true">|</span>
      </h1>
      <p class="hero-sub hg"><?= $L('I find and fix accessibility problems, and I build with Drupal and WordPress.', 'Encontro e corrijo problemas de acessibilidade, e desenvolvo em Drupal e WordPress.') ?></p>
      <div class="hero-actions">
        <a class="hero-btn hero-btn--primary" href="#sec-scanner"><?= $L('Scan my page', 'Analisar minha página') ?> <span aria-hidden="true">→</span></a>
        <a class="hero-btn" href="#sec-contact"><?= $L('Talk to me', 'Falar comigo') ?></a>
      </div>
      <ul class="hero-proof mono">
        <li><strong><?= $label_anos ?> <?= $L('years', 'anos') ?></strong><?= $L('in the field', 'de mercado') ?></li>
        <li><strong>WCAG 2.2 AA</strong><?= $L('as the reference', 'como referência') ?></li>
        <li><strong>UTC−3</strong><?= $L('remote, US hours', 'remoto, horário dos EUA') ?></li>
      </ul>
    </div>
    <?php // No autoplay attribute: main.js starts it, so it stays still with reduced motion or after a pause ?>
    <div class="hero-media">
      <video class="hero-video" loop muted playsinline preload="auto" aria-hidden="true">
        <source src="/img/video.mp4#t=0.001" type="video/mp4">
      </video>
      <button class="motion-toggle mono" type="button" hidden
        data-pause="<?= $L('pause animation', 'pausar animação') ?>"
        data-play="<?= $L('play animation', 'tocar animação') ?>"></button>
    </div>
  </div>
</section>
