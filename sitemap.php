<?php
// Dynamic sitemap for transmission-mos.ru
// Place this file as /sitemap.php. The provided .htaccess maps /sitemap.xml -> /sitemap.php
// Scans root *.html and /blog (recursively) for *.html/*.php and emits valid XML.

header('Content-Type: application/xml; charset=UTF-8');

$base = 'https://transmission-mos.ru';
$root = rtrim($_SERVER['DOCUMENT_ROOT'] ?? __DIR__, '/');
$now  = time();

function toUrl($base, $rel) {
    $rel = '/' . ltrim(str_replace(DIRECTORY_SEPARATOR, '/', $rel), '/');
    $rel = preg_replace('~/(index)\.html$~i', '/', $rel);
    $rel = preg_replace('~\.html$~i', '', $rel);
    if ($rel === '/blog') {
        $rel = '/blog';
    }
    return rtrim($base, '/') . $rel;
}

function lastMod($path, $fallback) {
    $t = @filemtime($path);
    if (!$t) $t = $fallback;
    return date('c', $t);
}

$urls = [];

// 1) Homepage
$homeFile = $root . '/index.html';
$urls[] = [
    'loc' => toUrl($base, '/'),
    'lastmod' => lastMod($homeFile, $now),
    'changefreq' => 'daily',
    'priority' => '1.0'
];

$galleryFile = $root . '/gallery.php';
$urls[] = [
    'loc' => toUrl($base, '/gallery'),
    'lastmod' => lastMod($galleryFile, $now),
    'changefreq' => 'weekly',
    'priority' => '0.7'
];

// 2) Root-level *.html (except index/404)
foreach (glob($root . '/*.html') as $f) {
    $name = basename($f);
    if (in_array($name, ['index.html','404.html'], true)) continue;
    $urls[] = [
        'loc' => toUrl($base, $name),
        'lastmod' => lastMod($f, $now),
        'changefreq' => 'monthly',
        'priority' => '0.6'
    ];
}

// 3) /blog recursive: *.html and *.php
$blogDir = $root . '/blog';
if (is_dir($blogDir)) {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($blogDir, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        /** @var SplFileInfo $f */
        if (!$f->isFile()) continue;
        if (strtolower($f->getFilename()) === 'list.php') continue;
        $ext = strtolower(pathinfo($f->getFilename(), PATHINFO_EXTENSION));
        if (!in_array($ext, ['html','php'], true)) continue;
        $rel = substr($f->getPathname(), strlen($root)); // relative from docroot
        $urls[] = [
            'loc' => toUrl($base, $rel),
            'lastmod' => lastMod($f->getPathname(), $now),
            'changefreq' => 'weekly',
            'priority' => '0.7'
        ];
    }
}

// 4) Optional: add other known static sections
$staticDirs = ['/services','/prices','/contacts'];
foreach ($staticDirs as $dir) {
    $p = $root . $dir;
    if (!is_dir($p)) continue;
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($p, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        if (!$f->isFile()) continue;
        $ext = strtolower(pathinfo($f->getFilename(), PATHINFO_EXTENSION));
        if (!in_array($ext, ['html','php'], true)) continue;
        $rel = substr($f->getPathname(), strlen($root));
        $urls[] = [
            'loc' => toUrl($base, $rel),
            'lastmod' => lastMod($f->getPathname(), $now),
            'changefreq' => 'monthly',
            'priority' => '0.6'
        ];
    }
}

// Deduplicate by loc and cap to 50k URLs per sitemap
$seen = [];
$uniq = [];
foreach ($urls as $u) {
    $loc = $u['loc'];
    if (isset($seen[$loc])) continue;
    $seen[$loc] = true;
    $uniq[] = $u;
    if (count($uniq) >= 50000) break;
}

// Sort by lastmod desc
usort($uniq, function($a, $b) { return strcmp($b['lastmod'], $a['lastmod']); });

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<urlset xmlns=\"https://www.sitemaps.org/schemas/sitemap/0.9\">\n";

foreach ($uniq as $u) { ?>
  <url>
    <loc><?= htmlspecialchars($u['loc'], ENT_QUOTES | ENT_XML1) ?></loc>
    <lastmod><?= $u['lastmod'] ?></lastmod>
    <changefreq><?= $u['changefreq'] ?></changefreq>
    <priority><?= $u['priority'] ?></priority>
  </url>
<?php }

echo "</urlset>";
