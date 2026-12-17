<?php
// Article: enforcing color tokens and WCAG contrast in the build. EN + PT.
return [
  'id'        => 'color-tokens-contrast-check',
  'published' => '2026-12-16',
  'modified'  => '2026-12-16',
  'tags'      => ['Design systems', 'Accessibility', 'CSS'],

  'en' => [
    'slug'        => 'color-tokens-contrast-check',
    'title'       => 'Enforcing Color Tokens and WCAG Contrast in the Build',
    'headline'    => 'Enforcing color tokens and WCAG contrast in the build',
    'description' => 'How a Stylelint rule and a DESIGN.md file turned 50 hard-coded colors into tokens on a small site, and how the same tokens feed a WCAG contrast matrix at build time.',
    'body'        => <<<'HTML'
<p class="article-lede">A few weeks ago Vitaly Friedman shared a guide by Hardik Pandya on making a design system ready for AI tools. The examples come from Atlassian, so the scale is dozens of spec files. I wanted to know what the same idea looks like on a site as small as my portfolio.</p>

<h2>What the guide suggests</h2>
<p>Write your design decisions in files the AI can read. Keep a closed list of tokens, so it picks values instead of inventing plausible ones. And run a check that catches what it still gets wrong.</p>
<p>You'd want the same from any new person on a project. AI just makes the cost of skipping it show up faster, because it will happily write <code>#333</code> where your system says <code>var(--ink-2)</code>.</p>

<h2>One file instead of dozens</h2>
<p>I wrote a single <a href="https://github.com/paulogabriel/pantunes.dev/blob/main/DESIGN.md">DESIGN.md</a> at the root of the repo with the rules I normally keep in my head: which color token goes where, how each component handles keyboard and screen reader users, and what to check before shipping.</p>
<p>The color section is a table. Each token gets one line saying what it's for, and some get a line saying what it's never for:</p>
<pre><code>| --pink | Error text, text selection. Lightened from Monokai to pass AA |
| --red  | Error rings and borders only. Never text                     |</code></pre>
<p>The original Monokai pink (<code>#f92672</code>) fails 4.5:1 as text on the dark background, so I keep it for borders and use a lighter pink (<code>#ff6b9d</code>) for anything people need to read. Without the rule written down, someone (or something) eventually uses the wrong one for an error message.</p>

<h2>A lint rule that fails the build</h2>
<p>Rules in a Markdown file are a suggestion. To make the token list closed, I added three Stylelint rules: no hex colors, no named colors, and no color functions like <code>rgb()</code> or <code>hsl()</code>. The tokens file is the only exception.</p>
<pre><code>{
  "customSyntax": "postcss-scss",
  "rules": {
    "color-no-hex": true,
    "color-named": "never",
    "function-disallowed-list": [["rgb", "rgba", "hsl", "hsla", "oklch"]]
  },
  "overrides": [{
    "files": ["sass/_0.tokens.scss"],
    "rules": { "color-no-hex": null, "color-named": null, "function-disallowed-list": null }
  }]
}</code></pre>
<p>For transparency I use <code>color-mix()</code> with a token, which the rules allow:</p>
<pre><code>background: color-mix(in srgb, var(--green) 12%, transparent);</code></pre>
<p>The lint runs first in <code>npm run build</code>, so a stray value stops the deploy on Vercel. It doesn't matter whether I typed it or an AI suggested it.</p>

<h2>What the first run found</h2>
<p>The first run was humbling. It found 50 hard-coded colors across the SCSS. Looking closer, they were only 15 distinct values, and 4 of them already had a token that I just hadn't used. The other 11 were real decisions nobody had named: the terminal window bar, the three window dots, the dark behind the hero video while it loads. They became tokens with a comment saying where each one is used.</p>
<p>Today the file has 32 color tokens. The <a href="/design-system">design system page</a> reads their comments from the SCSS and prints them next to each swatch.</p>

<h2>Contrast, computed from the same tokens</h2>
<p>Once every color lives in one file, checking contrast gets easy. At build time, a small PHP script reads <code>_0.tokens.scss</code>, computes the WCAG relative luminance of each color and the ratio between pairs:</p>
<pre><code>function ds_lum(string $hex): float {
  $c = array_map(function ($v) {
    $v = hexdec($v) / 255;
    return $v &lt;= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
  }, str_split(ltrim($hex, '#'), 2));
  return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
}

function ds_ratio(string $a, string $b): float {
  [$l1, $l2] = [ds_lum($a), ds_lum($b)];
  return (max($l1, $l2) + 0.05) / (min($l1, $l2) + 0.05);
}</code></pre>
<p>It checks 10 text tokens against 4 backgrounds, plus 5 component pairs like the button text on the button color. That's 45 pairs, and all 45 pass AA (4.5:1). The result is the <a href="/design-system#ds-contrast">contrast matrix</a> on the design system page, so it can't drift from the real CSS.</p>
<p>When I first published this, the matrix had two limits. It only reported, without blocking the build. And it only knows flat colors: text over the hero video or a gradient still needs a manual check, which DESIGN.md says explicitly.</p>
<p><strong>Update, December 16, 2026:</strong> the first limit is gone. A small script, <a href="https://github.com/paulogabriel/pantunes.dev/blob/main/scripts/check-contrast.php">check-contrast.php</a>, checks the same 45 pairs and fails <code>npm run build</code> if any drops below 4.5:1 or points to a token that no longer exists. It runs right after Stylelint.</p>

<h2>A bug I found by writing the rules down</h2>
<p>While writing the accessibility rules, I copied a line from my own design system page: required fields are explained in text. Then I went to check the contact form. They weren't. There was just an asterisk.</p>
<p>An asterisk alone relies on a convention that not everyone knows, and screen readers often skip it or read "star". The fix was small: the asterisk is now <code>aria-hidden</code>, the inputs use the <code>required</code> attribute, and a "* required" legend sits below the last field. But I only found it because I had to put the rule into words.</p>

<h2>What I'd keep if you try this</h2>
<ul>
  <li>Start with one file. A short DESIGN.md that's true beats a folder of specs nobody updates.</li>
  <li>Write the "never" rules, not just the "use this" ones. They prevent the mistakes that look plausible.</li>
  <li>Make at least one rule fail the build. Everything else is advice.</li>
  <li>Generate the documentation from the source. A design system page that reads the tokens file can't fall behind it.</li>
</ul>
<p>None of this was a big project, and most of the work was naming things. The mistakes I would have blamed on AI came from decisions I had never written down.</p>
<p class="article-credit">Thanks to Hardik Pandya for the guide and to Vitaly Friedman for sharing it. The code is in the <a href="https://github.com/paulogabriel/pantunes.dev">site's repository</a>.</p>
HTML,
  ],

  'pt' => [
    'slug'        => 'tokens-de-cor-e-contraste',
    'title'       => 'Tokens de Cor e Contraste WCAG Verificados no Build',
    'headline'    => 'Tokens de cor e contraste WCAG verificados no build',
    'description' => 'Como uma regra do Stylelint e um arquivo DESIGN.md transformaram 50 cores escritas no código em tokens, e como os mesmos tokens alimentam uma matriz de contraste WCAG no build.',
    'body'        => <<<'HTML'
<p class="article-lede">Há algumas semanas o Vitaly Friedman compartilhou um guia do Hardik Pandya sobre como preparar um design system para ferramentas de IA. Os exemplos vêm da Atlassian, então a escala é de dezenas de arquivos de especificação. Eu quis ver como a mesma ideia funciona num site pequeno como o meu portfólio.</p>

<h2>O que o guia sugere</h2>
<p>Escreva as decisões de design em arquivos que a IA consiga ler. Mantenha uma lista fechada de tokens, para ela escolher valores em vez de inventar valores que parecem certos. E rode uma verificação que pegue o que ela errar mesmo assim.</p>
<p>Você esperaria o mesmo de qualquer pessoa nova no projeto. A IA só faz o custo de pular essa etapa aparecer mais rápido, porque ela escreve <code>#333</code> sem pensar duas vezes onde o seu sistema diz <code>var(--ink-2)</code>.</p>

<h2>Um arquivo em vez de dezenas</h2>
<p>Escrevi um único <a href="https://github.com/paulogabriel/pantunes.dev/blob/main/DESIGN.md">DESIGN.md</a> na raiz do repositório, com as regras que normalmente ficam na minha cabeça: qual token de cor vai em cada lugar, como cada componente atende quem usa teclado e leitor de tela, e o que conferir antes de publicar.</p>
<p>A parte de cores é uma tabela. Cada token tem uma linha dizendo para que serve, e alguns têm uma linha dizendo para que nunca serve:</p>
<pre><code>| --pink | Texto de erro, seleção de texto. Clareado do Monokai para passar no AA |
| --red  | Só anéis e bordas de erro. Nunca texto                                  |</code></pre>
<p>O rosa original do Monokai (<code>#f92672</code>) não chega a 4,5:1 como texto no fundo escuro, então ele fica só nas bordas, e um rosa mais claro (<code>#ff6b9d</code>) vai em tudo que precisa ser lido. Sem a regra escrita, alguém (ou alguma coisa) acaba usando o errado numa mensagem de erro.</p>

<h2>Uma regra de lint que trava o build</h2>
<p>Regra em arquivo Markdown é sugestão. Para fechar a lista de tokens de verdade, adicionei três regras no Stylelint: nada de cor em hexadecimal, nada de cor por nome e nada de funções como <code>rgb()</code> ou <code>hsl()</code>. O arquivo de tokens é a única exceção.</p>
<pre><code>{
  "customSyntax": "postcss-scss",
  "rules": {
    "color-no-hex": true,
    "color-named": "never",
    "function-disallowed-list": [["rgb", "rgba", "hsl", "hsla", "oklch"]]
  },
  "overrides": [{
    "files": ["sass/_0.tokens.scss"],
    "rules": { "color-no-hex": null, "color-named": null, "function-disallowed-list": null }
  }]
}</code></pre>
<p>Para transparência uso <code>color-mix()</code> com um token, que as regras permitem:</p>
<pre><code>background: color-mix(in srgb, var(--green) 12%, transparent);</code></pre>
<p>O lint roda primeiro no <code>npm run build</code>, então qualquer cor solta trava o deploy na Vercel. Não importa se fui eu que digitei ou se foi sugestão de uma IA.</p>

<h2>O que a primeira execução encontrou</h2>
<p>A primeira execução foi uma lição de humildade. Ela encontrou 50 cores escritas direto no SCSS. Olhando melhor, eram só 15 valores diferentes, e 4 deles já tinham token, eu só não tinha usado. Os outros 11 eram decisões reais que ninguém tinha nomeado: a barra da janela do terminal, as três bolinhas da janela, o fundo escuro atrás do vídeo do topo enquanto ele carrega. Viraram tokens, cada um com um comentário dizendo onde é usado.</p>
<p>Hoje o arquivo tem 32 tokens de cor. A <a href="/pt/design-system">página do design system</a> lê os comentários do SCSS e mostra cada um ao lado da cor.</p>

<h2>Contraste calculado a partir dos mesmos tokens</h2>
<p>Com todas as cores num arquivo só, conferir contraste fica fácil. No build, um script PHP pequeno lê o <code>_0.tokens.scss</code>, calcula a luminância relativa de cada cor segundo a WCAG e a razão entre os pares:</p>
<pre><code>function ds_lum(string $hex): float {
  $c = array_map(function ($v) {
    $v = hexdec($v) / 255;
    return $v &lt;= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
  }, str_split(ltrim($hex, '#'), 2));
  return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
}

function ds_ratio(string $a, string $b): float {
  [$l1, $l2] = [ds_lum($a), ds_lum($b)];
  return (max($l1, $l2) + 0.05) / (min($l1, $l2) + 0.05);
}</code></pre>
<p>Ele compara 10 tokens de texto com 4 fundos, mais 5 pares de componentes, como o texto do botão sobre a cor do botão. São 45 pares, e os 45 passam no AA (4,5:1). O resultado é a <a href="/pt/design-system#ds-contrast">matriz de contraste</a> da página do design system, que por isso não fica desatualizada em relação ao CSS.</p>
<p>Quando publiquei, a matriz tinha dois limites. Ela só informava, sem travar o build. E ela só conhece cores chapadas: texto sobre o vídeo do topo ou sobre um degradê ainda precisa de conferência manual, e o DESIGN.md diz isso com todas as letras.</p>
<p><strong>Atualização, 16 de dezembro de 2026:</strong> o primeiro limite foi resolvido. Um script pequeno, o <a href="https://github.com/paulogabriel/pantunes.dev/blob/main/scripts/check-contrast.php">check-contrast.php</a>, confere os mesmos 45 pares e trava o <code>npm run build</code> se algum ficar abaixo de 4,5:1 ou apontar para um token que não existe mais. Ele roda logo depois do Stylelint.</p>

<h2>Um bug que achei escrevendo as regras</h2>
<p>Escrevendo as regras de acessibilidade, copiei uma frase da página do meu próprio design system: campos obrigatórios são explicados em texto. Aí fui conferir o formulário de contato. Não eram. Tinha só um asterisco.</p>
<p>Um asterisco sozinho depende de uma convenção que nem todo mundo conhece, e leitores de tela muitas vezes pulam ou leem "asterisco" sem contexto. A correção foi pequena: o asterisco agora é <code>aria-hidden</code>, os campos usam o atributo <code>required</code> e uma legenda "* obrigatório" fica abaixo do último campo. Mas só achei porque precisei colocar a regra em palavras.</p>

<h2>O que eu manteria se você for tentar</h2>
<ul>
  <li>Comece com um arquivo só. Um DESIGN.md curto e verdadeiro vale mais que uma pasta de especificações que ninguém atualiza.</li>
  <li>Escreva as regras de "nunca", não só as de "use isto". São elas que evitam os erros que parecem plausíveis.</li>
  <li>Faça pelo menos uma regra travar o build. O resto é conselho.</li>
  <li>Gere a documentação a partir do código. Uma página de design system que lê o arquivo de tokens não fica para trás.</li>
</ul>
<p>Não foi um projeto grande, e a maior parte do trabalho foi dar nome às coisas. Os erros que eu teria colocado na conta da IA vinham de decisões que eu nunca tinha escrito.</p>
<p class="article-credit">Obrigado ao Hardik Pandya pelo guia e ao Vitaly Friedman por compartilhar. O código está no <a href="https://github.com/paulogabriel/pantunes.dev">repositório do site</a>.</p>
HTML,
  ],
];
