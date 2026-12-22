<?php
// Copy this file to config.php in the same folder, then fill in the values below.
// The website and the admin dashboard both read it. Keep this folder outside public_html.
return [
    // From cPanel > MySQL Databases: the database, its user and that user's password.
    'db_host' => 'localhost',
    'db_name' => 'CPANELUSER_topgear',
    'db_user' => 'CPANELUSER_topgear',
    'db_pass' => 'PASTE-THE-DATABASE-PASSWORD-HERE',

    // The two web addresses.
    'site_url' => 'https://www.topgearperformance.lk/',
    'admin_url' => 'https://admin.topgearperformance.lk/',

    // The full path of the website folder on the server (cPanel shows it in File Manager), for saving photos.
    'site_root' => '/home/CPANELUSER/public_html',

    'timezone' => 'Asia/Colombo',
    'debug' => false,
];
