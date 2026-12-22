<?php
require __DIR__ . '/includes/init.php';
http_response_code(404);
$page = ['file' => '404.php', 'title' => 'Page not found | Top Gear Performance', 'desc' => 'This page has moved or does not exist.', 'schema' => false];
require __DIR__ . '/includes/header.php';
banner([
    'slot' => 'contact', 'alt' => 'Front of a black performance car in a dark workshop', 'word' => 'Stalled',
    'h1' => 'Wrong <em>turn</em>', 'sub' => 'This page has moved or does not exist.',
    'actions' => pill('index.php', 'Back to the workshop'),
]);
require __DIR__ . '/includes/footer.php';
