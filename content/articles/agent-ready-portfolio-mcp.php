<?php
// Article: making the portfolio readable by AI agents, with a small MCP server. EN + PT.
return [
  'id'        => 'agent-ready-portfolio-mcp',
  'published' => '2026-12-16',
  'modified'  => '2026-12-16',
  'tags'      => ['MCP', 'AI agents', 'Accessibility'],

  'en' => [
    'slug'        => 'agent-ready-portfolio-mcp',
    'title'       => 'Making My Portfolio Agent-Ready with a Small MCP Server',
    'headline'    => 'Making my portfolio agent-ready with a small MCP server',
    'description' => 'How I made pantunes.dev readable by AI assistants: llms.txt, a JSON resume, AGENTS.md and a 190-line MCP server on Vercel that can send me an intro email, with rate limits.',
    'body'        => <<<'HTML'
<p class="article-lede">A few weeks ago I saw a post by <a href="https://rubenmarcus.dev">Ruben Marcus</a> showing how he made his portfolio agent-first: readable by AI agents as well as people. I was rebuilding my site at the time, so I made my own version. I wanted to understand how it works, and to see what it looks like when accessibility comes first.</p>

<h2>What agent-ready means here</h2>
<p>Someone asks an assistant like Claude to find a front-end developer who knows accessibility. The assistant can scrape my home page and guess, or it can read files and call tools made for it. I built the second path in two layers: plain files any agent can fetch, and an MCP server for clients that speak the protocol.</p>

<h2>Plain files first</h2>
<p>An agent that doesn't speak MCP can still fetch a URL, so the files do most of the work:</p>
<ul>
  <li><a href="/llms.txt">llms.txt</a> is a Markdown summary: who I am, what I do, where I'm based, how to reach me.</li>
  <li><a href="/resume.json">resume.json</a> follows the JSON Resume format. The <a href="/resume">resume page</a> and the PDF are generated from the same file, so there's one source to update.</li>
  <li><a href="/AGENTS.md">AGENTS.md</a> tells an agent how to connect to the MCP server and when it may contact me.</li>
</ul>
<p>None of these needed new tooling. They're static files copied into the build.</p>

<h2>The MCP server</h2>
<p>The <a href="https://modelcontextprotocol.io">Model Context Protocol</a> lets an assistant discover tools on a server and call them. Mine is a single Vercel function, about 190 lines, with no SDK. It speaks JSON-RPC 2.0 over Streamable HTTP and answers three methods: <code>initialize</code>, <code>tools/list</code> and <code>tools/call</code>.</p>
<p>It has five tools. Four only read:</p>
<ul>
  <li><code>get_resume</code> returns the JSON resume.</li>
  <li><code>get_skills</code> returns skills with proficiency levels.</li>
  <li><code>get_availability</code> says whether I'm taking work, in which formats, my time zone and how it overlaps with US hours.</li>
  <li><code>get_contact</code> returns email, LinkedIn, GitHub and the site.</li>
</ul>
<p>The fifth, <code>request_intro</code>, sends me an email on someone's behalf. That's the one that needed care.</p>
<p>You can list the tools yourself:</p>
<pre><code>curl -s https://pantunes.dev/api/mcp \
  -H 'Content-Type: application/json' \
  -d '{"jsonrpc":"2.0","id":1,"method":"tools/list"}'</code></pre>
<p>And in Claude Desktop, Cursor or any client that only supports stdio, <code>mcp-remote</code> bridges to it:</p>
<pre><code>{
  "mcpServers": {
    "pantunes-dev": {
      "command": "npx",
      "args": ["-y", "mcp-remote", "https://pantunes.dev/api/mcp"]
    }
  }
}</code></pre>

<h2>Letting an agent send email, carefully</h2>
<p>An endpoint that sends email is an invitation to spam, so <code>request_intro</code> has a few guards:</p>
<ul>
  <li>The tool description tells the assistant to call it only when the person asked to reach out, and only with details they gave.</li>
  <li>Name, email and a brief of at least 20 characters are required. Company, budget and timeline are optional.</li>
  <li>A browser page on another site can't call it. Agents call from servers, without an <code>Origin</code> header, so a request with a foreign origin gets refused.</li>
  <li>It accepts 3 intros per IP and 20 in total per hour.</li>
  <li>The email's reply-to is the person, not the agent, so I answer them directly.</li>
</ul>
<p>The mail credentials live in environment variables on Vercel. The same helper sends the messages from the site's contact form.</p>

<h2>Counting without tracking people</h2>
<p>I wanted to know whether anyone uses it. Each call sends one event to Google Analytics through the Measurement Protocol: <code>mcp_initialize</code> with the client name when the client gives one, <code>mcp_tools_list</code>, and <code>mcp_tool</code> with the tool name and whether it worked. No IP, name or email goes out. Locally and on preview deploys, where the API secret isn't set, nothing is sent.</p>

<h2>Where accessibility and agents meet</h2>
<p>This overlapped with accessibility more than I expected. A screen reader and an agent both depend on structure: real headings, text instead of text inside images, links that say where they go. The resume page is semantic HTML, and the PDF is generated from it with tags, so a screen reader user and a parser get the same content in the same order. The <a href="/articles/color-tokens-contrast-check">design system work</a> started from the same idea, writing rules down where people and tools can both read them.</p>

<h2>What I got out of it</h2>
<p>I honestly don't know yet whether recruiters will use it. Mostly it was a way to learn MCP by building something real and small. The plain files were the cheap part and probably help the most. The server was the fun part, and the email tool taught me the most, because it needed the origin check and rate limits that the four read-only tools never did.</p>
<p class="article-credit">Thanks to Ruben Marcus for the idea. The server code is in the <a href="https://github.com/paulogabriel/pantunes.dev/blob/main/api/mcp.js">site's repository</a>, and <a href="/AGENTS.md">AGENTS.md</a> has the connection details.</p>
HTML,
  ],

  'pt' => [
    'slug'        => 'portfolio-pronto-para-agentes',
    'title'       => 'Um Portfólio Pronto para Agentes de IA com um Servidor MCP',
    'headline'    => 'Um portfólio pronto para agentes de IA com um servidor MCP',
    'description' => 'Como deixei o pantunes.dev legível para assistentes de IA: llms.txt, currículo em JSON, AGENTS.md e um servidor MCP de 190 linhas na Vercel que me manda e-mails de apresentação, com limites.',
    'body'        => <<<'HTML'
<p class="article-lede">Há algumas semanas vi um post do <a href="https://rubenmarcus.dev">Ruben Marcus</a> mostrando como ele deixou o portfólio dele agent-first: legível por agentes de IA além de pessoas. Eu estava reconstruindo o meu site, então fiz a minha versão. Queria entender como funciona e ver como fica quando a acessibilidade vem primeiro.</p>

<h2>O que "pronto para agentes" quer dizer aqui</h2>
<p>Alguém pede para um assistente como o Claude encontrar um dev front-end que entenda de acessibilidade. O assistente pode raspar a minha home e adivinhar, ou pode ler arquivos e chamar ferramentas feitas para ele. Eu construí o segundo caminho em duas camadas: arquivos simples que qualquer agente consegue buscar, e um servidor MCP para os clientes que falam o protocolo.</p>

<h2>Primeiro, arquivos simples</h2>
<p>Um agente que não fala MCP ainda consegue buscar uma URL, então os arquivos fazem a maior parte do trabalho:</p>
<ul>
  <li>O <a href="/llms.txt">llms.txt</a> é um resumo em Markdown: quem eu sou, o que faço, onde moro e como me encontrar.</li>
  <li>O <a href="/resume.json">resume.json</a> segue o formato JSON Resume. A <a href="/resume">página do currículo</a> e o PDF são gerados a partir do mesmo arquivo, então só existe uma fonte para atualizar.</li>
  <li>O <a href="/AGENTS.md">AGENTS.md</a> explica para um agente como se conectar ao servidor MCP e quando ele pode entrar em contato comigo.</li>
</ul>
<p>Nada disso precisou de ferramenta nova. São arquivos estáticos copiados no build.</p>

<h2>O servidor MCP</h2>
<p>O <a href="https://modelcontextprotocol.io">Model Context Protocol</a> permite que um assistente descubra as ferramentas de um servidor e as chame. O meu é uma única função na Vercel, com umas 190 linhas e sem SDK. Ele fala JSON-RPC 2.0 sobre Streamable HTTP e responde a três métodos: <code>initialize</code>, <code>tools/list</code> e <code>tools/call</code>.</p>
<p>São cinco ferramentas. Quatro só leem:</p>
<ul>
  <li><code>get_resume</code> devolve o currículo em JSON.</li>
  <li><code>get_skills</code> devolve as habilidades com nível de domínio.</li>
  <li><code>get_availability</code> diz se estou pegando trabalho, em quais formatos, o meu fuso horário e quanto ele coincide com o horário dos EUA.</li>
  <li><code>get_contact</code> devolve e-mail, LinkedIn, GitHub e o site.</li>
</ul>
<p>A quinta, <code>request_intro</code>, me manda um e-mail em nome de alguém. Foi essa que pediu cuidado.</p>
<p>Dá para listar as ferramentas você mesmo:</p>
<pre><code>curl -s https://pantunes.dev/api/mcp \
  -H 'Content-Type: application/json' \
  -d '{"jsonrpc":"2.0","id":1,"method":"tools/list"}'</code></pre>
<p>E no Claude Desktop, no Cursor ou em qualquer cliente que só aceite stdio, o <code>mcp-remote</code> faz a ponte:</p>
<pre><code>{
  "mcpServers": {
    "pantunes-dev": {
      "command": "npx",
      "args": ["-y", "mcp-remote", "https://pantunes.dev/api/mcp"]
    }
  }
}</code></pre>

<h2>Deixar um agente mandar e-mail, com cuidado</h2>
<p>Um endpoint que manda e-mail é um convite para spam, então o <code>request_intro</code> tem algumas proteções:</p>
<ul>
  <li>A descrição da ferramenta diz para o assistente só chamar quando a pessoa pediu para entrar em contato, e só com dados que ela passou.</li>
  <li>Nome, e-mail e uma descrição de pelo menos 20 caracteres são obrigatórios. Empresa, orçamento e prazo são opcionais.</li>
  <li>Uma página de outro site não consegue chamar a ferramenta pelo navegador. Agentes chamam de servidores, sem o cabeçalho <code>Origin</code>, então um pedido com origem de fora é recusado.</li>
  <li>Ela aceita 3 apresentações por IP e 20 no total por hora.</li>
  <li>O responder-para do e-mail é a pessoa, não o agente, então eu respondo direto para ela.</li>
</ul>
<p>As credenciais do e-mail ficam em variáveis de ambiente na Vercel. A mesma função envia as mensagens do formulário de contato do site.</p>

<h2>Contar sem rastrear pessoas</h2>
<p>Eu queria saber se alguém usa. Cada chamada manda um evento para o Google Analytics pelo Measurement Protocol: <code>mcp_initialize</code> com o nome do cliente quando ele se identifica, <code>mcp_tools_list</code>, e <code>mcp_tool</code> com o nome da ferramenta e se deu certo. Nenhum IP, nome ou e-mail é enviado. Na minha máquina e nos deploys de preview, onde a chave da API não está configurada, nada é enviado.</p>

<h2>Onde acessibilidade e agentes se encontram</h2>
<p>Isso se cruzou com acessibilidade mais do que eu esperava. Um leitor de tela e um agente dependem de estrutura: títulos de verdade, texto em vez de texto dentro de imagem, links que dizem para onde levam. A página do currículo é HTML semântico, e o PDF é gerado a partir dela com marcação, então quem usa leitor de tela e um parser recebem o mesmo conteúdo na mesma ordem. O <a href="/pt/artigos/tokens-de-cor-e-contraste">trabalho no design system</a> partiu da mesma ideia, de escrever as regras onde pessoas e ferramentas conseguem ler.</p>

<h2>O que eu tirei disso</h2>
<p>Sinceramente, ainda não sei se recrutadores vão usar. Foi principalmente um jeito de aprender MCP construindo algo real e pequeno. Os arquivos simples foram a parte barata e provavelmente são os que mais ajudam. O servidor foi a parte divertida, e a ferramenta de e-mail foi a que mais me ensinou, porque precisou da checagem de origem e dos limites por hora que as quatro ferramentas de leitura nunca precisaram.</p>
<p class="article-credit">Obrigado ao Ruben Marcus pela ideia. O código do servidor está no <a href="https://github.com/paulogabriel/pantunes.dev/blob/main/api/mcp.js">repositório do site</a>, e o <a href="/AGENTS.md">AGENTS.md</a> (em inglês) tem os detalhes de conexão.</p>
HTML,
  ],
];
