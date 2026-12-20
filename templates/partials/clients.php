<?php
// "Selected work" grid. Expects $clients_lang = 'pt' | 'en'.
$pt = ($clients_lang ?? 'en') === 'pt';
$L  = fn(string $en, string $ptxt) => $pt ? $ptxt : $en;

// Sixth value (optional): a status tag shown on the card
$clients = [
  ['SBAR', 'sbar.com.br', 'sbar', 'WordPress',
    $L('Architecture studio in Porto Alegre: residential, commercial and interior projects.', 'Escritório de arquitetura em Porto Alegre: projetos residenciais, comerciais e de interiores.')],
  ['Electric Service', 'electricservice.com.br', 'electric-service', 'WordPress',
    $L('Energy management and services for the power sector.', 'Gestão de energia e serviços para o setor elétrico.'),
    $L('New version in the works', 'Ganhando uma nova versão')],
  ['Cia Vital', 'ciavital.com.br', 'cia-vital', 'WordPress',
    $L('Fitness studio with functional training, pilates and physiotherapy.', 'Academia com treino funcional, pilates e fisioterapia.')],
  ['Fudgetry', 'fudgetry.com', 'fudgetry', null,
    $L('Fudge and dessert shop on the UAE University campus.', 'Doceria de fudge e sobremesas no campus da UAE University.')],
];
?>
<section class="work" id="sec-clients" aria-labelledby="clients-title">
  <div class="work-inner">
    <h2 class="work-title" id="clients-title"><?= $L('Selected work', 'Trabalhos selecionados') ?></h2>
    <p class="work-sub hg"><?= $L('// Sites for my own clients, from concept to deploy.', '// Sites de clientes próprios, do conceito ao deploy.') ?></p>
    <ul class="work-grid">
      <?php foreach ($clients as $client):
        [$name, $domain, $img, $platform, $desc] = $client;
        $tag = $client[5] ?? null; ?>
      <li class="work-card">
        <img src="/img/work/<?= $img ?>.webp" alt="" width="800" height="500" loading="lazy" decoding="async">
        <div class="work-body">
          <span class="work-domain mono"><?= $domain ?><?= $platform ? ' · ' . $platform : '' ?></span>
          <h3><?= $name ?></h3>
          <?php if ($tag): ?><span class="work-tag mono"><?= $tag ?></span><?php endif; ?>
          <p class="hg"><?= $desc ?></p>
          <a class="service-link" href="https://<?= $domain ?>/" target="_blank" rel="noopener"
             aria-label="<?= $L("Visit the site: $name (opens in new tab)", "Ver o site $name (abre em nova aba)") ?>"><?= $L('Visit the site', 'Ver o site') ?> <span aria-hidden="true">→</span></a>
        </div>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
