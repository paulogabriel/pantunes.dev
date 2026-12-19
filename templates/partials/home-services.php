<?php
// Home services. Expects $services_lang = 'en' | 'pt'.
$pt = ($services_lang ?? 'en') === 'pt';
$L  = fn(string $en, string $ptxt) => $pt ? $ptxt : $en;

$services = [
  [
    'name'  => $L('Accessibility audit', 'Auditoria de acessibilidade'),
    'desc'  => $L('To learn what is broken and where to start.', 'Para saber o que está quebrado e por onde começar.'),
    'items' => [
      $L('WCAG 2.2 AA, ADA and Section 508', 'WCAG 2.2 AA, ADA e Section 508'),
      $L('Automated and screen reader testing', 'Testes automáticos e com leitor de tela'),
      $L('A fix plan prioritised by impact', 'Plano de correção priorizado pelo impacto'),
    ],
    'cta'   => $L('Request an audit', 'Pedir uma auditoria'),
    'msg'   => $L('I would like an accessibility audit of: ', 'Quero uma auditoria de acessibilidade do site: '),
  ],
  [
    'name'  => $L('Remediation', 'Correção'),
    'desc'  => $L('To solve what the audit or the scanner found.', 'Para resolver o que a auditoria ou o scanner apontou.'),
    'items' => [
      $L('Changes to your site’s code', 'Ajustes no código do seu site'),
      $L('Components, forms, contrast and keyboard', 'Componentes, formulários, contraste e teclado'),
      $L('Manual review of the result', 'Revisão manual do resultado'),
    ],
    'cta'   => $L('Fix my site', 'Corrigir meu site'),
    'msg'   => $L('I need to fix accessibility problems on: ', 'Preciso corrigir problemas de acessibilidade em: '),
  ],
  [
    'name'  => $L('Drupal and WordPress', 'Drupal e WordPress'),
    'desc'  => $L('To build or grow a site with accessibility from the start.', 'Para construir ou evoluir com acessibilidade desde o começo.'),
    'items' => [
      $L('Enterprise projects', 'Projetos enterprise'),
      $L('ACF to Gutenberg blocks migration', 'Migração de ACF para blocos Gutenberg'),
      $L('From scope to delivery', 'Do escopo à entrega'),
    ],
    'cta'   => $L('Discuss a project', 'Falar do projeto'),
    'msg'   => $L('I have a Drupal or WordPress project: ', 'Tenho um projeto em Drupal ou WordPress: '),
  ],
];
?>
<section class="services" id="sec-services" aria-labelledby="services-title">
  <div class="services-inner">
    <h2 class="services-title" id="services-title"><?= $L('How I can help', 'Como posso ajudar') ?></h2>
    <p class="services-sub hg"><?= $L('// Three ways to work with me.', '// Três formas de trabalhar comigo.') ?></p>
    <ul class="services-grid">
      <?php foreach ($services as $i => $s): ?>
      <li class="service-card">
        <span class="service-num mono" aria-hidden="true">0<?= $i + 1 ?></span>
        <h3><?= $s['name'] ?></h3>
        <p class="hg"><?= $s['desc'] ?></p>
        <ul class="hg">
          <?php foreach ($s['items'] as $item): ?><li><?= $item ?></li><?php endforeach; ?>
        </ul>
        <a class="service-link" href="#sec-contact" data-msg="<?= htmlspecialchars($s['msg']) ?>"><?= $s['cta'] ?> <span aria-hidden="true">→</span></a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
