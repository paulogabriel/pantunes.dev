<?php
// Generates static HTML into /public for Vercel deployment

$root   = dirname(__DIR__);
$outDir = $root . '/public';

// ── Helpers ──────────────────────────────────────────────────────────────────

function render(string $template, array $vars = []): string {
    extract($vars);
    ob_start();
    require $template;
    return ob_get_clean();
}

function mkdir_p(string $dir): void {
    if (!is_dir($dir)) mkdir($dir, 0755, true);
}

function copy_dir(string $src, string $dst): void {
    if (!is_dir($src)) return;
    mkdir_p($dst);
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($it as $item) {
        $target = $dst . '/' . $it->getSubPathname();
        $item->isDir() ? mkdir_p($target) : copy($item->getPathname(), $target);
    }
}

// ── Generate HTML ─────────────────────────────────────────────────────────────

mkdir_p($outDir);
mkdir_p($outDir . '/pt');

file_put_contents($outDir . '/index.html', render($root . '/templates/landing-en.php'));
echo "✓ public/index.html\n";

file_put_contents($outDir . '/pt/index.html', render($root . '/templates/landing-pt.php'));
echo "✓ public/pt/index.html\n";

foreach (['en' => '/design-system', 'pt' => '/pt/design-system'] as $lang => $dir) {
    mkdir_p($outDir . $dir);
    file_put_contents($outDir . $dir . '/index.html', render($root . '/templates/design-system.php', ['ds_lang' => $lang]));
    echo "✓ public$dir/index.html\n";
}

foreach (['en' => '/scanner', 'pt' => '/pt/scanner'] as $lang => $dir) {
    mkdir_p($outDir . $dir);
    file_put_contents($outDir . $dir . '/index.html', render($root . '/templates/scanner.php', ['lang' => $lang]));
    echo "✓ public$dir/index.html\n";
}

mkdir_p($outDir . '/resume');
file_put_contents($outDir . '/resume/index.html', render($root . '/templates/resume.php'));
echo "✓ public/resume/index.html\n";

// Articles: list page and one page per article, per language
require_once $root . '/templates/partials/articles.php';
$sitemapArticles = '';
foreach (ARTICLES_BASE as $lang => $base) {
    mkdir_p($outDir . $base);
    file_put_contents($outDir . $base . '/index.html', render($root . '/templates/articles.php', ['lang' => $lang]));
    echo "✓ public$base/index.html\n";
    foreach (articles_all() as $article) {
        $dir = $outDir . article_url($article, $lang);
        mkdir_p($dir);
        file_put_contents($dir . '/index.html', render($root . '/templates/article.php', ['article' => $article, 'lang' => $lang]));
        echo '✓ public' . article_url($article, $lang) . "/index.html\n";
    }
}
$alt = fn($en, $pt) => "    <xhtml:link rel=\"alternate\" hreflang=\"en\" href=\"$en\"/>\n"
                    . "    <xhtml:link rel=\"alternate\" hreflang=\"pt-BR\" href=\"$pt\"/>\n"
                    . "    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"$en\"/>\n";
$pairs = [['https://pantunes.dev/articles', 'https://pantunes.dev/pt/artigos', max(array_column(articles_all(), 'modified') ?: [''])]];
foreach (articles_all() as $a) $pairs[] = [article_url($a, 'en', true), article_url($a, 'pt', true), $a['modified']];
foreach ($pairs as [$en, $pt, $mod]) {
    foreach ([$en, $pt] as $loc) {
        $sitemapArticles .= "  <url>\n    <loc>$loc</loc>\n    <lastmod>$mod</lastmod>\n" . $alt($en, $pt) . "  </url>\n";
    }
}

file_put_contents($outDir . '/404.html', render($root . '/templates/404.php'));
echo "✓ public/404.html\n";

// ── Copy static assets ────────────────────────────────────────────────────────

$assets = ['dist', 'img', 'fonts', 'favicons'];
foreach ($assets as $dir) {
    copy_dir("$root/$dir", "$outDir/$dir");
    echo "✓ public/$dir/\n";
}

// Sitemap: stamp <lastmod> with the date of the last commit (build date as fallback)
$lastmod = trim((string) @shell_exec('git -C ' . escapeshellarg($root) . ' log -1 --format=%cs 2>/dev/null'));
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $lastmod)) $lastmod = date('Y-m-d');
$sitemap = preg_replace('#<lastmod>[^<]*</lastmod>#', "<lastmod>$lastmod</lastmod>", file_get_contents("$root/sitemap.xml"));
file_put_contents($outDir . '/sitemap.xml', str_replace('</urlset>', $sitemapArticles . '</urlset>', $sitemap));
echo "✓ public/sitemap.xml (lastmod $lastmod)\n";

$files = ['favicon.ico', 'site.webmanifest', 'robots.txt', 'llms.txt', 'resume.json', 'resume.pdf', 'AGENTS.md'];
foreach ($files as $file) {
    if (file_exists("$root/$file")) {
        copy("$root/$file", "$outDir/$file");
        echo "✓ public/$file\n";
    }
}

echo "\nBuild complete → public/\n";
