<?php
// /blog/list.php — JSON API for blog listing with pagination.
// Query: ?page=1&per=12&recursive=0
// Response: { page, per, total, pages, items:[{name, href, mtime, title}] }
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$root = rtrim($_SERVER['DOCUMENT_ROOT'] ?? __DIR__ . '/..', '/');
$blog = $root . '/blog';

$page = max(1, intval($_GET['page'] ?? 1));
$per  = intval($_GET['per'] ?? 12);
if ($per < 1) $per = 12;
if ($per > 50) $per = 50;
$recursive = intval($_GET['recursive'] ?? 0) === 1;

if (!is_dir($blog)) { echo json_encode(['page'=>1,'per'=>$per,'total'=>0,'pages'=>0,'items'=>[]]); exit; }

$files = [];

if ($recursive) {
  $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($blog, FilesystemIterator::SKIP_DOTS));
  foreach ($it as $f) {
    /** @var SplFileInfo $f */
    if (!$f->isFile()) continue;
    $name = $f->getFilename();
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if (!in_array($ext, ['html','htm','php'], true)) continue;
    if (preg_match('~^index\.(php|html?)$~i', $name)) continue;
    if (strtolower($name) === 'list.php') continue;
    $rel = substr($f->getPathname(), strlen($root));
    $href = str_replace(DIRECTORY_SEPARATOR, '/', $rel);
    $mtime = @filemtime($f->getPathname()) ?: 0;
    // Try to extract title quickly
    $title = '';
    if ($h = @fopen($f->getPathname(), 'r')) {
      $chunk = fread($h, 16384);
      fclose($h);
      if (preg_match('~<title>(.*?)</title>~si', $chunk, $m)) $title = trim(strip_tags($m[1]));
      elseif (preg_match('~<h1[^>]*>(.*?)</h1>~si', $chunk, $m)) $title = trim(strip_tags($m[1]));
    }
    $href = preg_replace('~\.html?$~i', '', $href);
    $files[] = ['name'=>$name,'href'=>$href,'mtime'=>$mtime,'title'=>$title];
  }
} else {
  $dh = opendir($blog);
  if ($dh) {
    while (($name = readdir($dh)) !== false) {
      if ($name === '.' || $name === '..') continue;
      $path = $blog . '/' . $name;
      if (!is_file($path)) continue;
      $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
      if (!in_array($ext, ['html','htm','php'], true)) continue;
      if (preg_match('~^index\.(php|html?)$~i', $name)) continue;
      if (strtolower($name) === 'list.php') continue;
      $href = '/blog/' . preg_replace('~\.html?$~i', '', $name);
      $mtime = @filemtime($path) ?: 0;
      $title = '';
      if ($h = @fopen($path, 'r')) {
        $chunk = fread($h, 16384);
        fclose($h);
        if (preg_match('~<title>(.*?)</title>~si', $chunk, $m)) $title = trim(strip_tags($m[1]));
        elseif (preg_match('~<h1[^>]*>(.*?)</h1>~si', $chunk, $m)) $title = trim(strip_tags($m[1]));
      }
      $files[] = ['name'=>$name,'href'=>$href,'mtime'=>$mtime,'title'=>$title];
    }
    closedir($dh);
  }
}

// Sort newest first
usort($files, function($a,$b){ return $b['mtime'] <=> $a['mtime']; });

$total = count($files);
$pages = $total ? (int)ceil($total / $per) : 0;
if ($page > $pages && $pages > 0) $page = $pages;

$start = ($page - 1) * $per;
$items = array_slice($files, $start, $per);

$fmt = function($t) {
  if (!$t) return null;
  $dt = new DateTime('@'.$t);
  $dt->setTimezone(new DateTimeZone(date_default_timezone_get() ?: 'UTC'));
  return $dt->format('c');
};

foreach ($items as &$it) {
  $it['mtime'] = $fmt($it['mtime']);
}
unset($it);

echo json_encode([
  'page' => $page,
  'per'  => $per,
  'total'=> $total,
  'pages'=> $pages,
  'items'=> $items
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
