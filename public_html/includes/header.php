<?php
/** @var array $page keys: file, title, desc, preload (optional), schema (optional) */
$canonical = BIZ['url'] . ($page['file'] === 'index.php' ? '' : $page['file']);
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php if ($page['file'] === '404.php'): ?><base href="/">
<meta name="robots" content="noindex">
<?php else: ?><meta name="robots" content="index, follow, max-image-preview:large">
<?php endif; ?>
<title><?= e($page['title']) ?></title>
<meta name="description" content="<?= e($page['desc']) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="geo.region" content="LK-1">
<meta name="geo.placename" content="Boralesgamuwa, Sri Lanka">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= BIZ['name'] ?>">
<meta property="og:locale" content="en_LK">
<meta property="og:title" content="<?= e($page['title']) ?>">
<meta property="og:description" content="<?= e($page['desc']) ?>">
<meta property="og:image" content="<?= BIZ['url'] ?>assets/img/og.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="629">
<meta property="og:image:alt" content="A black performance car on a lift inside the Top Gear Performance workshop">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($page['title']) ?>">
<meta name="twitter:description" content="<?= e($page['desc']) ?>">
<meta name="twitter:image" content="<?= BIZ['url'] ?>assets/img/og.jpg">
<meta name="theme-color" content="#08090b">
<link rel="icon" href="<?= asset('favicon.ico') ?>" sizes="any">
<link rel="icon" href="<?= asset('favicon.png') ?>" type="image/png" sizes="48x48">
<link rel="apple-touch-icon" href="<?= asset('apple-touch-icon.png') ?>">
<link rel="preload" href="assets/fonts/anton.woff2" as="font" type="font/woff2" crossorigin>
<?php if (!empty($page['preload'])): $hero = substr($page['preload'], 0, -5); ?><link rel="preload" as="image" href="<?= asset("$hero-m.webp") ?>" media="(max-width: 767.98px)" fetchpriority="high">
<link rel="preload" as="image" href="<?= asset("$hero.webp") ?>" media="(min-width: 768px)" fetchpriority="high">
<?php endif; ?>
<link rel="stylesheet" href="<?= asset('assets/vendor/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= asset('assets/site.css') ?>">
<script>document.documentElement.classList.add('js')</script>
<?php if ($page['schema'] ?? true): ?><script type="application/ld+json"><?= schema_json($page) ?></script>
<?php endif; ?>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<div class="leds" aria-hidden="true"><?= str_repeat('<i></i>', 24) ?></div>
<header class="bar navbar navbar-expand-md fixed-top" id="bar">
  <div class="container-fluid wrap">
    <a class="navbar-brand p-0 m-0" href="index.php" aria-label="Top Gear Performance home"><img src="<?= asset('assets/img/logo.webp') ?>" width="320" height="112" alt="Top Gear Performance Pvt Ltd"></a>
    <button class="bar__menu" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false">Menu</button>
    <nav class="collapse navbar-collapse justify-content-end" id="nav" aria-label="Main">
      <ul class="navbar-nav align-items-md-center">
        <?php foreach (NAV as [$h, $t]): ?>
        <li class="nav-item"><a class="nav-link<?= $h === $page['file'] ? ' active' : '' ?>" href="<?= $h ?>"<?= $h === $page['file'] ? ' aria-current="page"' : '' ?>><?= $t ?></a></li>
        <?php endforeach; ?>
        <li class="nav-item"><a class="pill pill--outline" href="contact.php"<?= $page['file'] === 'contact.php' ? ' aria-current="page"' : '' ?>>Contact us</a></li>
      </ul>
    </nav>
  </div>
</header>
<main id="main">
