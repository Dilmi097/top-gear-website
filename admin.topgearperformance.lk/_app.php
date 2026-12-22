<?php
// Admin dashboard: shared start-up for every page. Login, security checks and the page layout.
declare(strict_types=1);

// The shared folder sits next to the web folders; look a few levels up so any hosting layout works.
require (static function (): string {
    for ($dir = __DIR__, $i = 0; $i < 4; $i++, $dir = dirname($dir)) {
        if (is_file($file = dirname($dir) . '/topgear-private/bootstrap.php')) return $file;
    }
    throw new RuntimeException('The topgear-private folder was not found next to the website folders.');
})();

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Robots-Tag: noindex, nofollow');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: " . rtrim((string) tg_config('site_url', ''), '/') . "; style-src 'self'; script-src 'self'; frame-ancestors 'none'; form-action 'self'; base-uri 'self'");

$https = (($_SERVER['HTTPS'] ?? '') !== '' && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
session_name('tgadmin');
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Strict']);
session_start();

const ADMIN_IDLE = 7200; // signed out after two hours without activity

function h(?string $s): string { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }

function site_url(string $path = ''): string { return rtrim((string) tg_config('site_url', ''), '/') . '/' . ltrim($path, '/'); }

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }

function check_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('This form expired. Go back, reload the page and try again.');
    }
}

function flash(string $msg, string $type = 'success'): void { $_SESSION['flash'][] = [$type, $msg]; }

function go(string $to): never { header('Location: ' . $to, true, 303); exit; }

function ip_hash(): string { return hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|admin|' . tg_config('db_name', '')); }

function admin_user(): ?array {
    if (empty($_SESSION['admin_id'])) return null;
    if (time() - ($_SESSION['seen'] ?? 0) > ADMIN_IDLE) { $_SESSION = []; session_destroy(); return null; }
    $_SESSION['seen'] = time();
    return ['id' => (int) $_SESSION['admin_id'], 'username' => (string) $_SESSION['admin_name']];
}

// Every page except login and install calls this first.
function require_login(): array {
    if (!tg_ready()) go('install.php');
    $u = admin_user();
    if (!$u) go('login.php');
    return $u;
}

function post(string $key, int $max = 2000): string {
    $v = $_POST[$key] ?? '';
    return is_string($v) ? mb_substr(trim(str_replace("\r\n", "\n", $v)), 0, $max) : '';
}

const ADMIN_ICONS = [
    'home' => '<path d="M3 11 12 4l9 7M5 10v10h14V10"/>',
    'wrench' => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.1L3.5 17.2a2 2 0 0 0 2.8 2.8l5.8-5.8a4 4 0 0 0 5.1-5.4l-2.7 2.7-2.5-.7-.7-2.5z"/>',
    'car' => '<path d="m3 15 2-6a2 2 0 0 1 2-1.5h10a2 2 0 0 1 2 1.5l2 6v4h-3v-2H6v2H3zM3 15h18"/>',
    'chart' => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
    'inbox' => '<path d="M3 13h5l2 3h4l2-3h5M5 5h14l2 8v6H3v-6z"/>',
    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
    'out' => '<path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h11"/>',
    'eye' => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
    'eyeoff' => '<path d="M3 3l18 18M10.6 6.1A10 10 0 0 1 12 6c6 0 10 6 10 6a17 17 0 0 1-3.2 3.8M6.6 6.6A17 17 0 0 0 2 12s4 7 10 7a10 10 0 0 0 4.4-1"/>',
    'up' => '<path d="m6 15 6-6 6 6"/>',
    'down' => '<path d="m6 9 6 6 6-6"/>',
    'edit' => '<path d="M4 20h4L19 9l-4-4L4 16zM14 6l4 4"/>',
    'trash' => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/>',
    'star' => '<path d="m12 3 2.7 5.8 6.3.8-4.6 4.4 1.2 6.3L12 17.2l-5.6 3.1 1.2-6.3L3 9.6l6.3-.8z"/>',
    'plus' => '<path d="M12 5v14M5 12h14"/>',
    'ext' => '<path d="M14 4h6v6M20 4l-9 9M18 14v6H4V6h6"/>',
    'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
];

function icon(string $n): string { return '<svg class="ai" viewBox="0 0 24 24" aria-hidden="true">' . (ADMIN_ICONS[$n] ?? '') . '</svg>'; }

function asset_v(string $p): string { $f = __DIR__ . '/' . $p; return $p . (is_file($f) ? '?v=' . filemtime($f) : ''); }

function layout_start(string $title, string $active = '', bool $bare = false): void {
    $nav = [['index.php', 'Dashboard', 'home'], ['services.php', 'Services', 'wrench'], ['work.php', 'Work', 'car'], ['stats.php', 'Stats', 'chart'], ['enquiries.php', 'Enquiries', 'inbox'], ['account.php', 'Account', 'user']];
    ?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= h($title) ?> | Top Gear admin</title>
<link rel="icon" href="<?= asset_v('assets/favicon.png') ?>" type="image/png">
<link rel="stylesheet" href="<?= asset_v('assets/bootstrap.min.css') ?>">
<link rel="stylesheet" href="<?= asset_v('assets/admin.css') ?>">
</head>
<body class="<?= $bare ? 'bare' : '' ?>">
<?php if (!$bare): $u = admin_user(); ?>
<header class="topbar">
  <a class="brand" href="index.php"><img src="<?= asset_v('assets/logo.webp') ?>" width="140" height="49" alt="Top Gear Performance"><span>Admin</span></a>
  <button class="menu-btn" type="button" data-bs-toggle="collapse" data-bs-target="#side" aria-controls="side" aria-expanded="false"><?= icon('menu') ?><span class="visually-hidden">Menu</span></button>
</header>
<div class="shell">
  <nav class="side collapse" id="side" aria-label="Admin">
    <ul>
      <?php foreach ($nav as [$href, $label, $ic]): ?>
      <li><a href="<?= $href ?>"<?= $active === $href ? ' class="active" aria-current="page"' : '' ?>><?= icon($ic) ?><?= $label ?></a></li>
      <?php endforeach; ?>
    </ul>
    <ul class="side__end">
      <li><a href="<?= h(site_url()) ?>" target="_blank" rel="noopener"><?= icon('ext') ?>View website</a></li>
      <li><form method="post" action="logout.php"><?= csrf_field() ?><button type="submit"><?= icon('out') ?>Log out<?= $u ? ' <small>' . h($u['username']) . '</small>' : '' ?></button></form></li>
    </ul>
  </nav>
  <main class="main">
<?php else: ?>
<main class="main main--bare">
<?php endif; ?>
<?php foreach ($_SESSION['flash'] ?? [] as [$type, $msg]): ?>
    <div class="alert alert-<?= $type === 'error' ? 'danger' : 'success' ?>" role="<?= $type === 'error' ? 'alert' : 'status' ?>"><?= h($msg) ?></div>
<?php endforeach; unset($_SESSION['flash']); ?>
<?php
}

function layout_end(bool $bare = false): void {
    if (!$bare) echo "  </main>\n</div>\n"; else echo "</main>\n";
    echo '<script src="' . asset_v('assets/bootstrap.bundle.min.js') . '" defer></script>' . "\n";
    echo '<script src="' . asset_v('assets/admin.js') . '" defer></script>' . "\n</body>\n</html>\n";
}

function page_head(string $title, string $intro = '', string $actions = ''): void {
    echo '<div class="page-head"><div><h1>' . h($title) . '</h1>' . ($intro ? '<p>' . $intro . '</p>' : '') . '</div>' . $actions . '</div>';
}
