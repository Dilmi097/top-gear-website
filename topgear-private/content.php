<?php
// Content: the three service categories, the starting content, the database tables, and the readers the website uses.
// If the database cannot be reached, the website falls back to the starting content below, so it never shows a blank page.

const TG_CATEGORIES = [
    'running' => ['name' => 'Keep it running', 'blurb' => "The regular work, done to the maker's specification."],
    'faster' => ['name' => 'Make it faster', 'blurb' => 'Software, hardware and setup, matched to the vehicle and how you use it.'],
    'hard' => ['name' => 'Solve the hard one', 'blurb' => 'The jobs that need a specialist, the right tools or a part from abroad.'],
];

const TG_NEW_SERVICE_ICON = 'settings';

const TG_DEFAULT_CARS = ['BMW', 'Mercedes-Benz', 'Audi', 'Volkswagen', 'Porsche', 'Land Rover', 'Jaguar', 'MINI', 'Lamborghini', 'Ferrari', 'Rolls-Royce', 'Bentley', 'Tesla', 'McLaren', 'Maserati', 'Alfa Romeo', 'Lexus', 'Aston Martin'];
const TG_DEFAULT_BIKES = ['KTM', 'Ducati', 'Kawasaki', 'Husqvarna', 'MV Agusta', 'Honda', 'Suzuki', 'Yamaha', 'Harley-Davidson'];
const TG_DEFAULT_TROPHY = ['value' => 'P1', 'label' => 'first place, Katukurunda 2026'];

// [slug, category, icon, name, description]
const TG_DEFAULT_SERVICES = [
    ['lubricant', 'running', 'oil', 'Lubricant servicing', 'Oil and filter services using the grade the manufacturer specifies. Recent jobs include an Audi A3 on Volkswagen Group LongLife IV FE 0W-20 and a BMW 740Le on Shell Helix Ultra 5W-40 with a genuine MAHLE filter.'],
    ['maintenance', 'running', 'wrench', 'General maintenance and repairs', 'Brakes, suspension, axles, inspections and scheduled maintenance. Worn mounts, boots and hub units get found and replaced before they affect stability.'],
    ['ac', 'running', 'snow', 'A/C repairs', 'If the A/C takes too long to cool or blows warm, we diagnose the cause before replacing anything. A recent Cadillac Escalade needed a full cooling system repair to get its airflow back.'],
    ['electrical', 'running', 'bolt', 'Electrical repairs', 'Warning lights, intermittent faults and wiring problems, traced with diagnostic equipment rather than by swapping parts until the fault goes away.'],
    ['engine', 'running', 'engine', 'Engine rebuilds', 'Strip, inspect and rebuild, whether the engine is simply worn out or is the base of a performance build. This always starts with an assessment.'],
    ['ecu', 'faster', 'gauge', 'ECU remapping and tuning', 'Calibration work for sharper throttle response and a more engaging drive. What can be gained depends on the vehicle and its condition, so we look at the car first and do not promise numbers in advance.'],
    ['performance', 'faster', 'flag', 'Performance tuning and upgrades', 'From a better street setup to project builds and track machines. We build monsters, we tune legends. Bring us the goal and we will talk through what suits the vehicle.'],
    ['coding', 'faster', 'code', 'Programming and coding', 'Control-unit programming, coding and software work. Ask with the make, model and year and we will confirm what is supported on your vehicle.'],
    ['tuning', 'faster', 'settings', 'Tuning', 'Tuning for cars and superbikes, from a sharper road setup to a full performance package. We check the condition of the vehicle first, then match the software, parts and setup to how you drive. Results depend on the vehicle, so we explain what is realistic before any work starts.'],
    ['superbikes', 'faster', 'settings', 'High-end motorbikes', 'Servicing, diagnostics, repairs and setup for high-capacity motorcycles, including KTM, Ducati, Kawasaki, MV Agusta and Harley-Davidson. The same care that goes into our race bike at the circuit goes into your road bike.'],
    ['ecu-repair', 'hard', 'chip', 'ECU and control unit repairs', 'Testing and repair of failed ECUs and other control units. Send us the fault and the unit details and we will tell you if repair is realistic.'],
    ['keys', 'hard', 'key', 'Key programming', 'Replacement and spare keys programmed to the vehicle. Ask with the make, model and year.'],
    ['hybrid', 'hard', 'battery', 'Hybrid vehicle repairs', 'Diagnosis and repair on hybrid vehicles. Tell us the model and the warning or symptom when you get in touch.'],
    ['dpf', 'hard', 'filter', 'DPF and AdBlue solutions', 'Diagnosis and solutions for diesel particulate filter and AdBlue system faults on modern diesels.'],
    ['parts', 'hard', 'box', 'Spare parts and accessories', 'Parts from our workshop, or sourced and imported on request. A recent Range Rover Sport got genuine Brembo ceramic pads.'],
];

// [slug, kind, icon, tab, title, image, focus, reel, alt, description, checklist]
const TG_DEFAULT_WORKS = [
    ['mustang', 'car', 'gauge', 'Mustang', 'Mustang ECU tune', 'assets/img/reel10.webp', '50% 62%', 'https://www.facebook.com/reel/1778205366655207/', 'Red Ford Mustang with black stripes on the road after its ECU tune', 'After earlier work here, this Ford Mustang came back to the bay for its ECU tune. The finished calibration gave it sharper throttle response and a more engaging drive, with the setup kept properly dialled in.', ''],
    ['x3', 'car', 'wrench', 'BMW X3', 'BMW X3 suspension', 'assets/img/reel08.webp', '50% 45%', 'https://www.facebook.com/reel/1903730683930701/', 'Technician under a black BMW X3 raised on a lift', 'Worn mounts, boots and hub units affect comfort, handling and safety. This X3 had them replaced at the right time.', "Front shock mounts\nShock absorber boot kit and bump stoppers\nRear axle wheel hub unit\nComplete inspection and final check"],
    ['cla', 'car', 'wrench', 'Benz CLA', 'Benz CLA 200 suspension', 'assets/img/reel04.webp', '50% 65%', 'https://www.facebook.com/reel/1595276885690071/', 'Silver Mercedes-Benz CLA 200 on a lift in the workshop', 'Suspension and rear axle repairs on a Mercedes-Benz CLA 200, to bring back the ride comfort and handling the car was built with.', "Front shock mounts\nBoot kit and bump stoppers\nRear axle wheel hub unit\nComplete inspection and final check"],
    ['escalade', 'car', 'snow', 'Escalade', 'Escalade A/C repair', 'assets/img/reel03.webp', '50% 74%', 'https://www.facebook.com/reel/1124827230509109/', 'White Cadillac Escalade in front of the workshop bay', 'A Cadillac Escalade with weak airflow. A precise diagnosis and a full cooling system repair brought back the ice cold climate control you expect from an executive SUV.', ''],
    ['rr', 'car', 'disc', 'Range Rover', 'Range Rover brake pads', 'assets/img/reel02.webp', '50% 72%', 'https://www.facebook.com/reel/1472273468151920/', 'Grey Range Rover Sport parked outside after a brake pad replacement', 'A Range Rover Sport pad replacement with genuine Brembo ceramic pads, chosen for consistent braking, quieter operation and less brake dust. We source or import genuine parts on request.', ''],
    ['740', 'car', 'oil', 'BMW 740Le', 'BMW 740Le oil service', 'assets/img/reel09.webp', '50% 72%', 'https://www.facebook.com/reel/2286316678797329/', 'Black BMW 740Le on the paving in front of the workshop', 'Shell Helix Ultra 5W-40 and a genuine MAHLE filter. Routine work deserves the same care as a tune.', ''],
    ['a3', 'car', 'oil', 'Audi A3', 'Audi A3 oil service', 'assets/img/reel05.webp', '50% 64%', 'https://www.facebook.com/reel/1601545217501055/', 'Dark grey Audi A3 in front of the workshop sign', 'Genuine Volkswagen Group LongLife IV FE 0W-20, quality replacement filters and professional grade Berner products. The correct lubricant protects the engine for the long term.', ''],
];

/* ---------------- tables and starting content ---------------- */

function tg_install_schema(PDO $db): void {
    $db->exec("CREATE TABLE IF NOT EXISTS services (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        slug VARCHAR(80) NOT NULL UNIQUE,
        category VARCHAR(20) NOT NULL,
        icon VARCHAR(30) NOT NULL DEFAULT 'settings',
        name VARCHAR(120) NOT NULL,
        description TEXT NOT NULL,
        sort_order INT NOT NULL DEFAULT 0,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $db->exec("CREATE TABLE IF NOT EXISTS works (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        slug VARCHAR(80) NOT NULL UNIQUE,
        kind VARCHAR(10) NOT NULL DEFAULT 'car',
        icon VARCHAR(30) NULL,
        tab_label VARCHAR(40) NOT NULL,
        title VARCHAR(120) NOT NULL,
        image VARCHAR(255) NOT NULL,
        focus VARCHAR(20) NULL,
        reel_url VARCHAR(255) NOT NULL DEFAULT '',
        image_alt VARCHAR(200) NOT NULL DEFAULT '',
        description TEXT NOT NULL,
        checklist TEXT NULL,
        featured_order TINYINT UNSIGNED NULL,
        sort_order INT NOT NULL DEFAULT 0,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $db->exec("CREATE TABLE IF NOT EXISTS settings (
        k VARCHAR(60) PRIMARY KEY,
        v TEXT NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $db->exec("CREATE TABLE IF NOT EXISTS enquiries (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        make VARCHAR(60) NOT NULL DEFAULT '',
        model VARCHAR(100) NOT NULL DEFAULT '',
        service VARCHAR(120) NOT NULL DEFAULT '',
        note TEXT NULL,
        name VARCHAR(100) NOT NULL DEFAULT '',
        photo VARCHAR(255) NULL,
        ip_hash CHAR(64) NOT NULL DEFAULT '',
        INDEX (created_at), INDEX (ip_hash)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $db->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(60) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        last_login DATETIME NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $db->exec("CREATE TABLE IF NOT EXISTS login_attempts (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        ip_hash CHAR(64) NOT NULL,
        at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX (ip_hash, at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
}

// Fills empty tables with the content the site launched with. Never overwrites anything.
function tg_seed(PDO $db): void {
    if (!(int) $db->query('SELECT COUNT(*) FROM services')->fetchColumn()) {
        $q = $db->prepare('INSERT INTO services (slug, category, icon, name, description, sort_order) VALUES (?, ?, ?, ?, ?, ?)');
        foreach (TG_DEFAULT_SERVICES as $i => $s) $q->execute([$s[0], $s[1], $s[2], $s[3], $s[4], ($i + 1) * 10]);
    }
    if (!(int) $db->query('SELECT COUNT(*) FROM works')->fetchColumn()) {
        $q = $db->prepare('INSERT INTO works (slug, kind, icon, tab_label, title, image, focus, reel_url, image_alt, description, checklist, featured_order, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        foreach (TG_DEFAULT_WORKS as $i => $w) $q->execute([...$w, $i + 1, ($i + 1) * 10]);
    }
    $q = $db->prepare('INSERT IGNORE INTO settings (k, v) VALUES (?, ?)');
    $q->execute(['car_makes', json_encode(TG_DEFAULT_CARS)]);
    $q->execute(['bike_makes', json_encode(TG_DEFAULT_BIKES)]);
    $q->execute(['trophy_value', TG_DEFAULT_TROPHY['value']]);
    $q->execute(['trophy_label', TG_DEFAULT_TROPHY['label']]);
    $q->execute(['stat_makes', (string) (count(TG_DEFAULT_CARS) + count(TG_DEFAULT_BIKES))]);
    $q->execute(['stat_bikes', (string) count(TG_DEFAULT_BIKES)]);
}

/* ---------------- readers for the website ---------------- */

function tg_setting(string $key, string $default = ''): string {
    static $all = null;
    if ($all === null) {
        $all = [];
        if (tg_ready()) {
            foreach (tg_db()->query('SELECT k, v FROM settings') as $r) $all[$r['k']] = $r['v'];
        }
    }
    return $all[$key] ?? $default;
}

function tg_makes(string $kind): array {
    $fallback = $kind === 'bike' ? TG_DEFAULT_BIKES : TG_DEFAULT_CARS;
    $list = json_decode(tg_setting($kind === 'bike' ? 'bike_makes' : 'car_makes', ''), true);
    return is_array($list) && $list ? array_values(array_filter(array_map('strval', $list), 'strlen')) : $fallback;
}

// The two numbers typed into the Stats page: makes on the wall, and superbike makes among them.
function tg_stat_makes(): int {
    $v = tg_setting('stat_makes', '');
    return $v !== '' ? (int) $v : count(tg_makes('car')) + count(tg_makes('bike'));
}

function tg_stat_bikes(): int {
    $v = tg_setting('stat_bikes', '');
    return min(tg_stat_makes(), $v !== '' ? (int) $v : count(tg_makes('bike')));
}

function tg_trophy(): array {
    return ['value' => tg_setting('trophy_value', TG_DEFAULT_TROPHY['value']), 'label' => tg_setting('trophy_label', TG_DEFAULT_TROPHY['label'])];
}

// Services in the shape the pages use: one entry per category, each with its items.
function tg_service_groups(): array {
    static $groups = null;
    if ($groups !== null) return $groups;
    $rows = [];
    if (tg_ready()) {
        $rows = tg_db()->query('SELECT slug, category, icon, name, description FROM services WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll();
    } else {
        foreach (TG_DEFAULT_SERVICES as $s) $rows[] = ['slug' => $s[0], 'category' => $s[1], 'icon' => $s[2], 'name' => $s[3], 'description' => $s[4]];
    }
    $groups = [];
    foreach (TG_CATEGORIES as $key => $c) $groups[$key] = ['key' => $key, 'group' => $c['name'], 'blurb' => $c['blurb'], 'items' => []];
    foreach ($rows as $r) {
        if (!isset($groups[$r['category']])) continue;
        $groups[$r['category']]['items'][] = ['id' => $r['slug'], 'i' => $r['icon'] ?: TG_NEW_SERVICE_ICON, 'n' => $r['name'], 'long' => $r['description']];
    }
    return $groups = array_values($groups);
}

function tg_service_count(): int {
    return array_sum(array_map(static fn($g) => count($g['items']), tg_service_groups()));
}

function tg_work_row(array $r): array {
    return [
        'id' => $r['slug'], 'kind' => $r['kind'], 'i' => $r['icon'] ?: ($r['kind'] === 'bike' ? 'bike' : 'car'),
        'tab' => $r['tab_label'], 'title' => $r['title'], 'img' => $r['image'], 'focus' => $r['focus'] ?: '50% 55%',
        'reel' => $r['reel_url'], 'alt' => $r['image_alt'] ?: $r['title'], 'text' => $r['description'],
        'list' => array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $r['checklist'])), 'strlen')),
        'featured' => $r['featured_order'] !== null ? (int) $r['featured_order'] : null,
    ];
}

// Every published job, newest first as ordered in the dashboard.
function tg_works(): array {
    static $works = null;
    if ($works !== null) return $works;
    if (tg_ready()) {
        $rows = tg_db()->query('SELECT * FROM works WHERE is_active = 1 ORDER BY sort_order, id DESC')->fetchAll();
    } else {
        $rows = [];
        foreach (TG_DEFAULT_WORKS as $i => $w) {
            $rows[] = array_combine(['slug', 'kind', 'icon', 'tab_label', 'title', 'image', 'focus', 'reel_url', 'image_alt', 'description', 'checklist'], $w) + ['featured_order' => $i + 1];
        }
    }
    return $works = array_map('tg_work_row', $rows);
}

// The jobs picked for the home page (up to seven), in the chosen order. Falls back to the newest seven.
function tg_featured_works(): array {
    $f = array_values(array_filter(tg_works(), static fn($w) => $w['featured'] !== null));
    usort($f, static fn($a, $b) => $a['featured'] <=> $b['featured']);
    return array_slice($f ?: tg_works(), 0, 7);
}

function tg_slug(string $text, string $table, ?int $except = null): string {
    $base = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($text)), '-') ?: 'item';
    $base = substr($base, 0, 60);
    $slug = $base;
    $q = tg_db()->prepare("SELECT COUNT(*) FROM $table WHERE slug = ? AND id <> ?");
    for ($n = 2; ; $n++) {
        $q->execute([$slug, $except ?? 0]);
        if (!(int) $q->fetchColumn()) return $slug;
        $slug = "$base-$n";
    }
}
