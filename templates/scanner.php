<?php
// Accessibility scanner (/scanner, /pt/scanner). Expects $lang ('en' | 'pt').
$pt     = $lang === 'pt';
$L      = fn($en, $ptText) => $pt ? $ptText : $en;
$e      = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES);
$home   = $pt ? '/pt' : '/';
$path   = $pt ? '/pt/scanner' : '/scanner';
$switch = $pt ? '/scanner' : '/pt/scanner';
$artigos = $pt ? '/pt/artigos' : '/articles';
$url    = 'https://pantunes.dev' . $path;
$title  = $L('Free Accessibility Scanner — Paulo Antunes', 'Scanner de Acessibilidade Gratuito — Paulo Antunes');
$desc   = $L(
  'Paste a page address and see which types of accessibility problems it has and how many of each. Free, one page, in about 20 seconds.',
  'Cole o endereço de uma página e veja que tipos de problema de acessibilidade ela tem e quantos de cada. Grátis, uma página, em cerca de 20 segundos.'
);
$strings = $pt ? [
  'scanning'    => 'Analisando a página… pode levar até 30 segundos.',
  'summary'     => '{items} em {types} {found} na página {host}.',
  'items'       => ['{n} item', '{n} itens'],
  'types'       => ['{n} tipo de problema', '{n} tipos de problema'],
  'typesMore'   => ['mais {n} tipo de problema', 'mais {n} tipos de problema'],
  'found'       => ['encontrado', 'encontrados'],
  'more'        => 'e {types} ({items})',
  'noneTitle'   => 'Nenhum problema encontrado pelas verificações automáticas.',
  'noneText'    => 'Isso não significa que a página seja acessível: ferramentas automáticas pegam só parte dos critérios da WCAG. Teste com teclado e leitor de tela ainda faz diferença.',
  'ctaTitle'    => 'Quer corrigir isso?',
  'ctaText'     => 'Esta foi uma triagem automática de uma única página. Para corrigir os problemas, posso fazer uma revisão completa do site e propor um plano de trabalho. Conte o que você precisa e eu respondo por e-mail.',
  'ctaTitleNone' => 'Quer ir além da checagem automática?',
  'ctaTextNone' => 'Navegação por teclado, uso com leitor de tela e textos alternativos que façam sentido só aparecem em teste manual. Se quiser essa revisão, conte sobre o site e eu respondo por e-mail.',
  'errInvalid'  => 'Não consegui usar esse endereço. Confira se é uma página pública, como https://seusite.com.br.',
  'errUnreach'  => 'Não consegui abrir essa página. Ela está no ar e aberta ao público?',
  'errRate'     => 'Muitas análises em pouco tempo. Aguarde alguns minutos e tente de novo.',
  'errFailed'   => 'A análise falhou. Tente de novo em instantes.',
  'errNetwork'  => 'Erro de conexão. Verifique a internet e tente de novo.',
  // Quando analisam o meu próprio site
  'selfTitle'   => 'Esperto, testar o meu próprio site.',
  'selfNone'    => 'Trabalhei duro para deixar ele o mais acessível possível, e as verificações automáticas não acharam nada. Teste com teclado e leitor de tela continua valendo.',
  'selfFound'   => 'Esperto, testar o meu próprio site. Pelo visto alguma coisa escapou: se quiser me avisar, agradeço.',
  'selfCtaTitle' => 'Quer o mesmo cuidado no seu site?',
  'selfCtaText' => 'Conte sobre o seu site e eu respondo por e-mail.',
  'selfMsg'     => 'Gostaria de uma revisão de acessibilidade no meu site: ',
  'errCaptcha'  => 'A verificação de segurança não passou. Recarregue a página e tente de novo.',
  'errBusy'     => 'O scanner está ocupado agora. Tente de novo em um minuto.',
  'errTimeout'  => 'Essa página demorou demais para ser analisada. Tente outra página.',
  'errUrlEmpty' => 'Informe o endereço de uma página.',
  'msg'         => "Rodei o scanner de acessibilidade em {url}: {items} em {types}.\n\nGostaria de uma proposta de revisão e correção.",
  'msgNone'     => "Rodei o scanner em {url} e ele não achou problemas, mas gostaria de uma proposta de revisão manual de acessibilidade.",
  'sending'     => 'Enviando…',
  'sent'        => 'Mensagem enviada! Respondo em breve.',
  'errName'     => 'Informe seu nome (mínimo 2 caracteres).',
  'errEmail'    => 'Informe um e-mail válido.',
  'errMsg'      => 'Mensagem muito curta (mínimo 10 caracteres).',
  'errSend'     => 'Erro ao enviar. Tente novamente.',
] : [
  'scanning'    => 'Scanning the page… this can take up to 30 seconds.',
  'summary'     => '{items} across {types} found on the page {host}.',
  'items'       => ['{n} item', '{n} items'],
  'types'       => ['{n} type of problem', '{n} types of problem'],
  'typesMore'   => ['{n} more type of problem', '{n} more types of problem'],
  'found'       => ['found', 'found'],
  'more'        => 'and {types} ({items})',
  'noneTitle'   => 'No problems found by the automated checks.',
  'noneText'    => 'That does not mean the page is accessible: automated tools catch only part of the WCAG criteria. Testing with a keyboard and a screen reader still matters.',
  'ctaTitle'    => 'Want these fixed?',
  'ctaText'     => 'This was an automated check of a single page. To fix these problems, I can run a full review of the site and propose a plan of work. Tell me what you need and I will reply by email.',
  'ctaTitleNone' => 'Want to go beyond the automated check?',
  'ctaTextNone' => 'Keyboard navigation, screen reader use and alt text that actually makes sense only show up in manual testing. If you would like that review, tell me about the site and I will reply by email.',
  'errInvalid'  => 'I could not use that address. Check it is a public page, like https://yoursite.com.',
  'errUnreach'  => 'I could not open that page. Is it live and open to the public?',
  'errRate'     => 'Too many scans in a short time. Please wait a few minutes and try again.',
  'errFailed'   => 'The scan failed. Please try again in a moment.',
  'errNetwork'  => 'Connection error. Check your internet and try again.',
  // When someone scans my own site
  'selfTitle'   => 'Clever, testing my own site.',
  'selfNone'    => 'I worked hard to make it as accessible as I could, and the automated checks found nothing. Testing with a keyboard and a screen reader still matters.',
  'selfFound'   => 'Clever, testing my own site. Looks like something slipped through: I would be glad to hear about it.',
  'selfCtaTitle' => 'Want the same care for your site?',
  'selfCtaText' => 'Tell me about your site and I will reply by email.',
  'selfMsg'     => 'I would like an accessibility review of my site: ',
  'errCaptcha'  => 'The security check did not pass. Reload the page and try again.',
  'errBusy'     => 'The scanner is busy right now. Please try again in a minute.',
  'errTimeout'  => 'That page took too long to analyze. Try another page.',
  'errUrlEmpty' => 'Enter the address of a page.',
  'msg'         => "I ran the accessibility scanner on {url}: {items} across {types}.\n\nI would like a proposal to review and fix them.",
  'msgNone'     => "I ran the scanner on {url} and it found no problems, but I would like a proposal for a manual accessibility review.",
  'sending'     => 'Sending…',
  'sent'        => 'Message sent! I will reply soon.',
  'errName'     => 'Enter your name (at least 2 characters).',
  'errEmail'    => 'Enter a valid email address.',
  'errMsg'      => 'Message too short (at least 10 characters).',
  'errSend'     => 'Could not send. Please try again.',
];
?>
<!DOCTYPE html>
<html lang="<?= $pt ? 'pt-BR' : 'en' ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $e($title) ?></title>
<meta name="description" content="<?= $e($desc) ?>">
<link rel="canonical" href="<?= $url ?>">
<link rel="alternate" hreflang="en" href="https://pantunes.dev/scanner">
<link rel="alternate" hreflang="pt-BR" href="https://pantunes.dev/pt/scanner">
<link rel="alternate" hreflang="x-default" href="https://pantunes.dev/scanner">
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
  '@type' => 'WebApplication',
  'name' => $L('Accessibility scanner', 'Scanner de acessibilidade'),
  'url' => $url,
  'applicationCategory' => 'DeveloperApplication',
  'operatingSystem' => 'Any',
  'inLanguage' => $pt ? 'pt-BR' : 'en',
  'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
  'author' => ['@id' => 'https://pantunes.dev/#person'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
<link rel="preload" href="/fonts/space-grotesk/space-grotesk-v22-latin-700.woff2" as="font" type="font/woff2" crossorigin>
<link rel="icon" type="image/x-icon" href="/favicon.ico">
<meta name="theme-color" content="#272822">
<link rel="stylesheet" href="/dist/main.css">
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-2EZ35VK2T3"></script>
  <script src="/dist/js/analytics.js"></script>
</head>
<body class="ds article-page scanner-page">

<a href="#scanner-main" class="skip-link"><?= $L('Skip to content', 'Pular para o conteúdo') ?></a>

<header class="ds-header">
  <div class="ds-header-inner">
    <a href="<?= $home ?>" aria-label="<?= $e($L('Paulo Antunes — home', 'Paulo Antunes — início')) ?>">
      <img src="/img/paulo-antunes-white.svg" alt="Paulo Antunes" width="97" height="32">
    </a>
    <nav class="ds-header-links mono" aria-label="<?= $e($L('Scanner', 'Scanner')) ?>">
      <a href="<?= $home ?>">← <?= $L('back to site', 'voltar ao site') ?></a>
      <a href="<?= $artigos ?>"><?= $L('articles', 'artigos') ?></a>
      <a href="<?= $switch ?>" class="site-nav-lang" lang="<?= $pt ? 'en' : 'pt-BR' ?>"
         hreflang="<?= $pt ? 'en' : 'pt-BR' ?>"
         aria-label="<?= $pt ? 'EN, English version' : 'PT, versão em português' ?>"><?= $pt ? 'EN' : 'PT' ?></a>
    </nav>
  </div>
</header>

<main class="article-wrap" id="scanner-main">
  <div class="article-head">
    <p class="hero-eyebrow mono is-visible">// pantunes.dev · scanner</p>
    <h1 class="ds-h1"><?= $L('Accessibility scanner', 'Scanner de acessibilidade') ?><span class="cursor" aria-hidden="true">|</span></h1>
    <p class="ds-lede hg"><?= $L(
      'Paste the address of a page and see which types of accessibility problem it has, and how many of each. It checks one page, against WCAG 2.2, in about 20 seconds.',
      'Cole o endereço de uma página e veja que tipos de problema de acessibilidade ela tem e quantos de cada. Analisa uma página, contra a WCAG 2.2, em cerca de 20 segundos.'
    ) ?></p>
  </div>

  <div class="scan-card">
  <form class="scan-form" id="scan-form" novalidate data-action="/api/scan.php" data-lang="<?= $pt ? 'pt' : 'en' ?>"<?php $tsKey = getenv('TURNSTILE_SITEKEY') ?: ''; if ($tsKey !== '') echo ' data-turnstile="' . htmlspecialchars($tsKey, ENT_QUOTES) . '"'; ?>>
    <div class="form-group">
      <label for="scan-url" class="field-label mono"><?= $L('PAGE ADDRESS', 'ENDEREÇO DA PÁGINA') ?></label>
      <div class="scan-form-row">
        <input type="text" id="scan-url" name="url" inputmode="url" autocomplete="url" autocapitalize="none" spellcheck="false"
               placeholder="<?= $L('https://yoursite.com', 'https://seusite.com.br') ?>" required aria-describedby="scan-note">
        <button type="submit" class="btn-submit scan-submit"><?= $L('Scan page', 'Analisar página') ?></button>
      </div>
    </div>
    <p class="scan-note mono" id="scan-note"><?= $L(
      'Automated scan of one public page. It finds only part of the WCAG problems and does not certify compliance. I do not store the address you scan.',
      'Análise automática de uma página pública. Encontra só parte dos problemas da WCAG e não certifica conformidade. Não guardo o endereço que você analisa.'
    ) ?></p>
    <div class="scan-turnstile" id="scan-turnstile"></div>
  </form>

  <div class="scan-status" id="scan-status" role="status" aria-live="polite"></div>
  <p class="form-error scan-error" id="scan-error" role="alert" hidden></p>
  </div>

  <section class="scan-result" id="scan-result" aria-labelledby="scan-result-title" hidden>
    <h2 class="scan-result-title" id="scan-result-title" tabindex="-1"></h2>
    <p class="scan-none hg" id="scan-none" hidden></p>
    <ul class="scan-list" id="scan-list"></ul>
    <p class="scan-more" id="scan-more" hidden></p>

    <div class="scan-cta">
      <h2 class="scan-cta-title" id="scan-cta-title"></h2>
      <p class="hg" id="scan-cta-text"></p>
      <form class="contact-form" id="scan-contact" novalidate aria-label="<?= $e($L('Contact form', 'Formulário de contato')) ?>" data-action="/api/contato.php">
        <div class="visually-hidden" aria-hidden="true">
          <label for="scan-website">Website</label>
          <input type="text" id="scan-website" name="website" tabindex="-1" autocomplete="off">
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="scan-name" class="field-label mono"><?= $L('NAME', 'NOME') ?> <span class="required-mark" aria-hidden="true">*</span></label>
            <input type="text" id="scan-name" name="name" autocomplete="name" required>
          </div>
          <div class="form-group">
            <label for="scan-email" class="field-label mono"><?= $L('EMAIL', 'E-MAIL') ?> <span class="required-mark" aria-hidden="true">*</span></label>
            <input type="email" id="scan-email" name="email" autocomplete="email" required>
          </div>
        </div>
        <div class="form-group">
          <label for="scan-message" class="field-label mono"><?= $L('MESSAGE', 'MENSAGEM') ?> <span class="required-mark" aria-hidden="true">*</span></label>
          <textarea id="scan-message" name="message" required></textarea>
        </div>
        <p class="form-legend mono"><span class="required-mark">*</span> <?= $L('required', 'obrigatório') ?></p>
        <button type="submit" class="btn-submit"><?= $L('Send message →', 'Enviar mensagem →') ?></button>
      </form>
    </div>
  </section>
</main>

<footer class="site-footer">
  <div class="site-footer-inner">
    <p class="contact-footer mono is-visible">© <?= date('Y') ?> paulo antunes · <?php if ($pt): ?><a href="/pt/artigos">artigos</a> · <a href="/pt/design-system">design system</a> · <a href="/resume" hreflang="en">currículo (em inglês)</a><?php else: ?><a href="/articles">articles</a> · <a href="/design-system">design system</a> · <a href="/resume">resume</a><?php endif; ?></p>
  </div>
</footer>

<script type="application/json" id="scanner-data"><?= json_encode($strings, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script src="/dist/js/scanner.js" defer></script>
</body>
</html>
