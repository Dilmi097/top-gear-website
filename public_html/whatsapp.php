<?php
// Turns the Rev console form into a WhatsApp message on the server, so it works without any script.
// An attached photo is saved to uploads/enquiries and added to the message as a link.
// Every enquiry is also listed in the admin dashboard.
require __DIR__ . '/includes/init.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: contact.php', true, 303);
    exit;
}

$field = static function (string $key, int $max): string {
    $v = is_string($_POST[$key] ?? null) ? trim($_POST[$key]) : '';
    $v = preg_replace('/\s+/u', ' ', $v) ?? '';
    return mb_substr($v, 0, $max);
};

$make = $field('make', 40);
$model = $field('model', 80);
$service = $field('service', 120);
$note = $field('note', 500);
$name = $field('name', 80);
$ipHash = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . tg_config('db_name', ''));

// A simple limit, so nobody can fill the server with photos.
$db = tg_ready() ? tg_db() : null;
$recent = 0;
if ($db) {
    $q = $db->prepare('SELECT COUNT(*) FROM enquiries WHERE ip_hash = ? AND created_at > (NOW() - INTERVAL 1 HOUR)');
    $q->execute([$ipHash]);
    $recent = (int) $q->fetchColumn();
}

$photo = null;
$hasFile = isset($_FILES['photo']) && ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
if ($hasFile && $recent < 12) {
    try {
        $photo = tg_save_image($_FILES['photo'], 'uploads/enquiries', 1600, 80);
    } catch (RuntimeException $e) {
        http_response_code(422);
        $page = ['file' => '404.php', 'title' => 'Photo not added | Top Gear Performance', 'desc' => $e->getMessage(), 'schema' => false];
        require __DIR__ . '/includes/header.php';
        banner([
            'slot' => 'contact', 'alt' => 'Front of a black performance car in a dark workshop', 'word' => 'Photo',
            'h1' => 'Photo not <em>added</em>', 'sub' => e($e->getMessage()) . ' You can also send the form without a photo and attach it in WhatsApp.',
            'actions' => pill('contact.php', 'Back to the form'),
        ]);
        require __DIR__ . '/includes/footer.php';
        exit;
    }
}

if ($db && $recent < 30) {
    $db->prepare('INSERT INTO enquiries (make, model, service, note, name, photo, ip_hash) VALUES (?, ?, ?, ?, ?, ?, ?)')
        ->execute([$make, $model, $service, $note, $name, $photo, $ipHash]);
}

$vehicle = trim("$make $model");
$lines = ['Hello Top Gear Performance.'];
if ($vehicle !== '') $lines[] = "Vehicle: $vehicle";
if ($service !== '') $lines[] = "Looking for: $service";
if ($note !== '') $lines[] = "Details: $note";
if ($name !== '') $lines[] = "Name: $name";
if ($photo) $lines[] = 'Photo: ' . rtrim((string) tg_config('site_url', BIZ['url']), '/') . '/' . $photo;

header('Location: ' . wa(implode("\n", $lines)), true, 303);
exit;
