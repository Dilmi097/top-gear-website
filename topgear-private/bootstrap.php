<?php
// Shared by the website and the admin dashboard: settings, database, content and image handling.
// This folder sits outside both web folders, so nobody can open these files in a browser.

declare(strict_types=1);

const TG_PRIVATE = __DIR__;

function tg_config(string $key, mixed $default = null): mixed {
    static $c = null;
    if ($c === null) {
        $file = TG_PRIVATE . '/config.php';
        $c = is_file($file) ? (require $file) : [];
    }
    return $c[$key] ?? $default;
}

date_default_timezone_set((string) tg_config('timezone', 'Asia/Colombo'));

// The database connection, or null when it cannot be reached. The website then shows its built-in content.
function tg_db(): ?PDO {
    static $pdo = false;
    if ($pdo !== false) return $pdo;
    try {
        $pdo = new PDO(
            'mysql:host=' . tg_config('db_host', '127.0.0.1') . ';dbname=' . tg_config('db_name', '') . ';charset=utf8mb4',
            (string) tg_config('db_user', ''),
            (string) tg_config('db_pass', ''),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false, PDO::ATTR_TIMEOUT => 3]
        );
    } catch (Throwable $e) {
        error_log('Top Gear: database unavailable: ' . $e->getMessage());
        $pdo = null;
    }
    return $pdo;
}

function tg_ready(): bool {
    $db = tg_db();
    if (!$db) return false;
    try {
        $db->query('SELECT 1 FROM services LIMIT 1');
        return true;
    } catch (Throwable) {
        return false;
    }
}

require TG_PRIVATE . '/content.php';
require TG_PRIVATE . '/images.php';
