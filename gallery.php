<?php
declare(strict_types=1);

$dir = __DIR__ . '/photo';
$webDir = '/photo/';
$allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
$images = [];

if (is_dir($dir)) {
    foreach (scandir($dir) ?: [] as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }
        $path = $dir . '/' . $file;
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if (is_file($path) && in_array($ext, $allowed, true)) {
            $images[] = [
                'src' => $webDir . rawurlencode($file),
                'name' => pathinfo($file, PATHINFO_FILENAME),
                'mtime' => filemtime($path) ?: 0,
            ];
        }
    }
}

usort($images, static fn($a, $b) => $b['mtime'] <=> $a['mtime']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Галерея работ | Ремонт коробок передач в Москве</title>
  <meta name="description" content="Фото сервиса и рабочих процессов по ремонту АКПП, DSG, CVT и роботизированных коробок передач в Москве.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="top-contact-bar">
      <div class="container d-flex flex-wrap justify-content-between gap-2 py-2">
        <span><i class="bi bi-geo-alt"></i> Москва, посёлок завода Мосрентген, Институтский проезд, 6</span>
        <a href="tel:+74951285055"><i class="bi bi-telephone"></i> +7 (495) 128-50-55</a>
      </div>
    </div>
    <nav class="navbar navbar-expand-lg navbar-dark container py-3">
      <a class="navbar-brand" href="/">
        <img src="/logo-placeholder.png" alt="АКПП Центр">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a href="/" class="nav-link">Главная</a></li>
          <li class="nav-item"><a href="/blog" class="nav-link">Блог</a></li>
          <li class="nav-item"><a href="/gallery" class="nav-link active">Галерея</a></li>
          <li class="nav-item"><a href="/#contacts" class="nav-link">Контакты</a></li>
        </ul>
      </div>
    </nav>
  </header>

  <main class="gallery-page">
    <section class="container py-5">
      <div class="section-kicker">Живой сервис</div>
      <h1 class="display-5 fw-bold mb-3">Галерея работ</h1>
      <p class="lead text-secondary mb-5">Загружай фотографии в папку <code>/photo</code>, и они автоматически появятся на этой странице.</p>

      <?php if (!$images): ?>
        <div class="empty-gallery">
          <i class="bi bi-images"></i>
          <p>Пока в папке <code>/photo</code> нет изображений.</p>
        </div>
      <?php else: ?>
        <div class="gallery-grid">
          <?php foreach ($images as $image): ?>
            <a class="gallery-card" href="<?= htmlspecialchars($image['src'], ENT_QUOTES) ?>" target="_blank">
              <img src="<?= htmlspecialchars($image['src'], ENT_QUOTES) ?>" alt="<?= htmlspecialchars($image['name'], ENT_QUOTES) ?>" loading="lazy">
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <footer>
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-title">АКПП Центр</div>
          <p class="mb-0">© 2026 АКПП Центр. Галерея работ сервиса.</p>
        </div>
        <div>
          <div class="footer-title">Адрес</div>
          <p class="mb-0">Москва, посёлок завода Мосрентген, Институтский проезд, 6</p>
        </div>
        <div>
          <div class="footer-title">Телефон</div>
          <p class="mb-0"><a href="tel:+74951285055">+7 (495) 128-50-55</a></p>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
