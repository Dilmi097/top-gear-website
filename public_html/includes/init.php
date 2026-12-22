<?php
// Top Gear Performance. Business facts and shared helpers. Change details here.
// Services, jobs and stats come from the database through the admin dashboard (see topgear-private/).
// The shared folder sits next to the web folders; look a few levels up so any hosting layout works.
require (static function (): string {
    for ($dir = __DIR__, $i = 0; $i < 4; $i++, $dir = dirname($dir)) {
        if (is_file($file = dirname($dir) . '/topgear-private/bootstrap.php')) return $file;
    }
    throw new RuntimeException('The topgear-private folder was not found next to the website folders.');
})();

const BIZ = [
    'name' => 'Top Gear Performance',
    'legal' => 'Top Gear Performance Pvt Ltd',
    'tagline' => 'Driven by Passion. Powered by Performance.',
    'url' => 'https://www.topgearperformance.lk/',
    'phoneA' => '071 204 8497', 'telA' => '+94712048497',
    'phoneB' => '070 125 2222', 'telB' => '+94701252222',
    'whatsapp' => '94712048497', // 94701252222 was reported down on 30 Oct 2026. Switch back here when it returns.
    'street' => '93A, Bois Place', 'city' => 'Boralesgamuwa', 'postcode' => '10290', 'country' => 'Sri Lanka',
    'maps' => 'https://www.google.com/maps/search/?api=1&query=93A+Bois+Place%2C+Boralesgamuwa%2C+Sri+Lanka',
    'facebook' => 'https://www.facebook.com/people/Top-Gear-Performance/61574246655115/',
    'instagram' => 'https://www.instagram.com/top.gear_performance',
    'tiktok' => 'https://www.tiktok.com/@top_gear_performance',
    'channel' => 'https://whatsapp.com/channel/0029VbDAEBx5q08ZZwXLmt3l',
    'region' => 'Western Province',
    // Fill these in once the business confirms them; they then appear in the search data automatically.
    'hours' => [],     // e.g. ['Mo-Sa 08:30-17:30']
    'geo' => null,     // e.g. [6.8412, 79.9012], read from the workshop's Google Maps pin
];

const NAV = [['index.php', 'Home'], ['services.php', 'Services'], ['work.php', 'Work'], ['motorsport.php', 'Motorsport'], ['about.php', 'About']];

const FAQ = [
    ['What is Top Gear Performance?', 'Top Gear Performance Pvt Ltd is a European car and high-capacity motorcycle workshop at 93A Bois Place, Boralesgamuwa, Sri Lanka. It offers ECU remapping, diagnostics, servicing, engine rebuilds, hybrid repairs and project builds. Dilshan Hewa Kandambi is the chairman, and the crew supported rider Kasun Lakmal to first place in Group M Sport Touring at the Katukurunda Circuit Meet 2026.'],
    ['Where is Top Gear Performance?', 'At 93A, Bois Place, Boralesgamuwa, Sri Lanka 10290. Look for the long grey sign with the wall of badges.'],
    ['How do I get in touch or book?', 'Call or WhatsApp 071 204 8497, or call 070 125 2222. Facebook and Instagram messages also reach us. Tell us the make, model, year and what you need, and we will find a time.'],
    ['Which vehicles do you work on?', 'We specialise in European cars and high-capacity motorcycles, and the makes on our sign run from BMW and Porsche to KTM and Ducati. We have also had Ford and Cadillac in the bay. If yours is not listed, ask.'],
    ['Do you work on motorcycles?', 'Yes. KTM, Ducati, Kawasaki, Husqvarna, MV Agusta, Honda, Suzuki, Yamaha and Harley-Davidson are all on the sign, and our rider won his class at Katukurunda this season.'],
    ['Can you tune my ECU?', 'ECU remapping and tuning is one of our main services. What is possible depends on the vehicle and its condition, so we assess it first. We will not promise power figures before seeing the car.'],
    ['Do you repair hybrids?', 'Yes, hybrid vehicle repairs are one of our listed services. Send us the model and the symptom so we can confirm the job before you bring it in.'],
    ['What will it cost, and how long?', 'That depends on the vehicle and the work. Send the make, model, year and problem and we will give you an estimate for your job.'],
];

const ICONS = [
    'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
    'plus' => '<path d="M12 5v14M5 12h14"/>',
    'check' => '<circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
    'oil' => '<path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"/>',
    'wrench' => '<path d="M14.7 6.3a4 4 0 0 0-5.4 5.1L3.5 17.2a2 2 0 0 0 2.8 2.8l5.8-5.8a4 4 0 0 0 5.1-5.4l-2.7 2.7-2.5-.7-.7-2.5z"/>',
    'snow' => '<path d="M12 3v18M4.2 7.5l15.6 9M19.8 7.5l-15.6 9M9.5 4.5 12 7l2.5-2.5M9.5 19.5 12 17l2.5 2.5"/>',
    'bolt' => '<path d="M13 3 5 14h6l-1 7 8-11h-6z"/>',
    'engine' => '<path d="M4 10h3l2-3h6l2 3h3v7h-3l-2 2H9l-2-2H4zM2 11v5M22 11v5M12 3v4M9 3h6"/>',
    'chip' => '<rect x="7" y="7" width="10" height="10" rx="1.5"/><path d="M10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4"/>',
    'gauge' => '<path d="M4 18a9.500 9.500 0 1 1 16 0"/><path d="m12 14 4.500-5"/><circle cx="12" cy="14" r="1.300"/>',
    'code' => '<path d="m8 8-5 4 5 4M16 8l5 4-5 4M14 5l-4 14"/>',
    'key' => '<circle cx="8" cy="15.500" r="4.500"/><path d="m11.200 12.300 8.800-8.800M16 7.500l3 3M13.500 10l2 2"/>',
    'battery' => '<rect x="3" y="8" width="16" height="10" rx="2"/><path d="M22 11.500v3M12 9.800l-3 3.400h4l-3 3.300"/>',
    'filter' => '<path d="M4 5h16l-6 7v6l-4 2v-8z"/>',
    'box' => '<path d="m12 3 8 4.500v9L12 21l-8-4.500v-9zM4 7.500l8 4.500 8-4.500M12 12v9"/>',
    'bike' => '<circle cx="5.500" cy="16" r="3.500"/><circle cx="18.500" cy="16" r="3.500"/><path d="M5.500 16 9 10h5l4.500 6M9 10 8 7.500H6M14 10l2-3.500h3"/>',
    'car' => '<path d="m3 15 2-6a2 2 0 0 1 2-1.500h10a2 2 0 0 1 2 1.500l2 6v4h-3v-2H6v2H3zM3 15h18M7 12h.01M17 12h.01"/>',
    'phone' => '<path d="M5 3h4l2 5-2.500 1.500a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/>',
    'chat' => '<path d="M21 12a9 9 0 0 1-13.500 7.800L3 21l1.200-4.500A9 9 0 1 1 21 12z"/>',
    'pin' => '<path d="M12 21s7-6.200 7-11a7 7 0 0 0-14 0c0 4.800 7 11 7 11z"/><circle cx="12" cy="10" r="2.500"/>',
    'trophy' => '<path d="M8 4h8v6a4 4 0 0 1-8 0zM8 6H4v2a3 3 0 0 0 3 3M16 6h4v2a3 3 0 0 1-3 3M12 14v4M8 20h8"/>',
    'flag' => '<path d="M5 21V4h14l-3 4 3 4H5"/>',
    'shield' => '<path d="m12 3 8 3v6c0 5-3.500 8-8 9-4.500-1-8-4-8-9V6z"/><path d="m8.500 12 2.500 2.500 4.500-5"/>',
    'disc' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/><path d="M12 5.500v.01M18.500 12h.01M12 18.500v.01M5.500 12h.01"/>',
    'tyre' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4.500"/><path d="M12 3v4.500M12 16.500V21M3 12h4.500M16.500 12H21"/>',
    'wiper' => '<path d="M3 18a13 13 0 0 1 18 0M12 19 8 7"/>',
    'search' => '<circle cx="11" cy="11" r="6.500"/><path d="m20 20-4.200-4.200"/>',
    'people' => '<circle cx="9" cy="8" r="3.500"/><path d="M3 20a6 6 0 0 1 12 0M16 5a3.500 3.500 0 0 1 0 6.500M18 14.500a6 6 0 0 1 3 5.500"/>',
    'star' => '<path d="m12 3 2.700 5.800 6.300.8-4.600 4.400 1.200 6.300L12 17.200l-5.600 3.100 1.200-6.300L3 9.600l6.300-.8z"/>',
    'fb' => '<path d="M14 21v-8h3l.5-3.500H14V7.300c0-1 .4-1.800 1.800-1.800h1.800V2.400A20 20 0 0 0 15 2.200c-2.800 0-4.500 1.600-4.500 4.700v2.600H7.500V13h3v8z"/>',
    'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
    'camera' => '<path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/>',
    'ig' => '<rect x="3.500" y="3.500" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17 7h.01"/>',
];

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function ic(string $n): string { return '<svg class="i" viewBox="0 0 24 24" aria-hidden="true">' . (ICONS[$n] ?? ICONS['settings']) . '</svg>'; }

function wa(string $msg = 'Hello Top Gear Performance.'): string { return 'https://wa.me/' . BIZ['whatsapp'] . '?text=' . rawurlencode($msg); }

function reel_url(string $id): string { return "https://www.facebook.com/reel/$id/"; }

// Where the subject sits in each photo, so a cropped frame keeps the car, bike or face in view.
const FOCUS = [
    'reel01' => '50% 65%', 'reel02' => '50% 72%', 'reel03' => '50% 74%', 'reel04' => '50% 65%', 'reel05' => '50% 64%',
    'reel08' => '50% 45%', 'reel09' => '50% 72%', 'reel10' => '50% 62%', 'card-bikes' => '50% 8%',
    // About us photos
    'about-oil' => '35% 32%', 'about-repairs' => '62% 50%', 'about-engine' => '68% 42%', 'about-sign' => '50% 50%',
    // Race team group photo: the crew sit along the bottom, so anchor low
    'race-team' => '50% 70%',
    // Opening day gallery
    'open-showcase' => '50% 55%', 'open-crew' => '50% 32%', 'open-chairman' => '45% 38%',
    'open-ceremony' => '55% 42%', 'open-guests' => '50% 32%', 'open-blessing' => '50% 42%',
    // Riders
    'rider-kasun' => '50% 30%', 'kasun-paddock' => '50% 22%', 'kasun-podium' => '50% 26%', 'kasun-corner' => '45% 42%',
    'rider-imesh' => '45% 34%', 'imesh-burnout' => '52% 38%', 'imesh-corner' => '50% 62%', 'imesh-trophies' => '50% 34%',
];

// Adds the file's change time, so browsers can cache for a year and still pick up a replaced file at once.
function asset(string $path): string {
    $file = dirname(__DIR__) . '/' . $path;
    return is_file($file) ? $path . '?v=' . filemtime($file) : $path;
}

// src, srcset and sizes for a photo. Smaller copies are named <photo>-480.webp and so on.
function src_attrs(string $name, ?string $sizes = null): string {
    $main = "assets/img/$name.webp";
    $set = [];
    foreach ([400, 480, 640, 800] as $w) {
        if (is_file(dirname(__DIR__) . "/assets/img/$name-$w.webp")) $set[] = asset("assets/img/$name-$w.webp") . " {$w}w";
    }
    $out = 'src="' . asset($main) . '"';
    if ($set) {
        $info = getimagesize(dirname(__DIR__) . '/' . $main);
        $set[] = asset($main) . ' ' . $info[0] . 'w';
        $sizes ??= str_starts_with($name, 'card-') ? '(min-width: 992px) 25vw, (min-width: 576px) 50vw, 100vw' : '(min-width: 992px) 50vw, 100vw';
        $out .= ' srcset="' . implode(', ', $set) . '" sizes="' . $sizes . '"';
    }
    return $out;
}

// A job photo from the dashboard or the starting set, kept in frame with its focus point.
function work_img(array $j, string $sizes = '(min-width: 1200px) 25vw, (min-width: 768px) 50vw, 85vw'): string {
    $path = $j['img'];
    $attrs = 'src="' . e(asset($path)) . '"';
    if (preg_match('#^assets/img/([a-z0-9-]+)\.webp$#', $path, $m)) $attrs = src_attrs($m[1], $sizes);
    return '<img ' . $attrs . ' width="540" height="850" alt="' . e($j['alt']) . '" style="--focus:' . e($j['focus']) . '" loading="lazy" decoding="async">';
}

function focus_style(string $name): string { return isset(FOCUS[$name]) ? ' style="--focus:' . FOCUS[$name] . '"' : ''; }

function img(string $name, string $alt, int $w, int $h, bool $eager = false, ?string $sizes = null): string {
    return '<img ' . src_attrs($name, $sizes) . ' width="' . $w . '" height="' . $h . '" alt="' . e($alt) . '"' . focus_style($name) . ($eager ? '' : ' loading="lazy"') . ' decoding="async">';
}

function pill(string $href, string $text, string $cls = '', string $icon = 'arrow'): string {
    return '<a class="pill ' . $cls . '" href="' . e($href) . '"><span class="pill__disc">' . ic($icon) . '</span>' . $text . '</a>';
}

function linkto(string $href, string $text): string { return '<a class="link" href="' . e($href) . '">' . $text . ' ' . ic('arrow') . '</a>'; }

// Banner images are placeholders until the photoshoot. To swap one, replace assets/img/banner-<slot>.webp. See PHOTOSHOOT.md.
function banner(array $b): void {
    $slot = $b['slot']; ?>
<div class="top" data-gear>
  <section class="banner<?= $slot === 'home' ? '' : ' banner--page' ?>">
    <picture><source media="(max-width: 767.98px)" srcset="<?= asset("assets/img/banner-$slot-m.webp") ?>" width="600" height="900"><img class="banner__img" src="<?= asset("assets/img/banner-$slot.webp") ?>" width="1600" height="800" alt="<?= e($b['alt']) ?>" fetchpriority="high"></picture>
    <div class="banner__body wrap">
      <div class="row g-4 align-items-start">
        <div class="col-lg-9">
          <h1><?= $b['h1'] ?></h1>
          <p class="banner__sub"><?= $b['sub'] ?></p>
          <?php if (!empty($b['actions'])): ?><div class="d-flex flex-wrap gap-2"><?= $b['actions'] ?></div><?php endif; ?>
        </div>
        <?php if (!empty($b['float'])): ?><div class="col-lg-4 d-none d-lg-flex justify-content-end"><?= $b['float'] ?></div><?php endif; ?>
      </div>
    </div>
    <div class="word" aria-hidden="true" data-fit><span class="word__in"><?= e($b['word']) ?></span></div>
  </section>
  <?= $b['under'] ?? '' ?>
</div>
<?php }

function make_chips(array $makes, string $kind): string {
    $o = '<div class="chips">';
    foreach ($makes as $m) {
        $id = 'mk-' . $kind . '-' . trim(strtolower(preg_replace('/[^a-z0-9]+/i', '-', $m)), '-');
        $o .= '<input class="btn-check" type="radio" name="make" id="' . $id . '" value="' . e($m) . '" data-kind="' . $kind . '" autocomplete="off"><label class="chip" for="' . $id . '">' . e($m) . '</label>';
    }
    return $o . '</div>';
}

function console_fields(bool $with_select): void { ?>
  <div class="console" data-reveal>
    <div class="console__top">
      <svg class="tach" viewBox="0 0 120 120" aria-hidden="true">
        <circle cx="60" cy="60" r="51" fill="none" stroke="#ffffff1f" stroke-width="9" pathLength="100" stroke-dasharray="69.5 100" transform="rotate(145 60 60)"/>
        <circle cx="60" cy="60" r="51" fill="none" stroke="#e3121c" stroke-width="9" pathLength="100" stroke-dasharray="14 100" transform="rotate(280 60 60)"/>
        <?php for ($n = 0; $n <= 4; $n++): $a = deg2rad(-125 + $n * 62.5 - 90); ?>
        <text x="<?= round(60 + 36 * cos($a), 1) ?>" y="<?= round(64 + 36 * sin($a), 1) ?>" text-anchor="middle" fill="#a7aab1" font-size="12" font-family="Barlow Condensed" font-weight="600"><?= $n ?></text>
        <?php endfor; ?>
        <g class="tach__needle" style="transform:rotate(-125deg)"><path d="M60 62V16" stroke="#fff" stroke-width="3" stroke-linecap="round"/></g>
        <circle cx="60" cy="60" r="6" fill="#fff"/>
        <text x="60" y="97" text-anchor="middle" fill="#fff" font-size="20" font-style="italic" font-family="Anton" data-rev>0</text>
      </svg>
      <div>
        <h3 id="card-h">Rev console</h3>
        <p data-status aria-live="polite">Pick your make to start the engine.</p>
      </div>
    </div>
    <?php if ($with_select): ?>
    <div class="mt-3"><label class="form-label" for="f-make">Make</label><select class="form-select" name="make" id="f-make"><option value="">Choose your make</option><optgroup label="Cars"><?php foreach (tg_makes('car') as $c) echo '<option>' . e($c) . '</option>'; ?></optgroup><optgroup label="Motorcycles"><?php foreach (tg_makes('bike') as $c) echo '<option>' . e($c) . '</option>'; ?></optgroup><option value="Another make">Another make</option></select></div>
    <?php else: ?>
    <div class="mt-3"><span class="form-label d-block">Make</span><output class="console__make">Tap your make</output></div>
    <?php endif; ?>
    <div class="mt-3"><label class="form-label" for="f-model">Model and year</label><input class="form-control" id="f-model" name="model" maxlength="80" autocomplete="off" placeholder="e.g. X3, 2018"></div>
    <div class="mt-3"><label class="form-label" for="f-service">What do you need?</label><select class="form-select" id="f-service" name="service"><option value="">Choose a service</option><?php foreach (tg_service_groups() as $g) { echo '<optgroup label="' . e($g['group']) . '">'; foreach ($g['items'] as $s) echo '<option>' . e($s['n']) . '</option>'; echo '</optgroup>'; } ?><option>Full inspection</option><option>Not sure, I need a diagnosis</option></select></div>
    <div class="mt-3"><label class="form-label" for="f-note">Anything we should know?</label><textarea class="form-control" id="f-note" name="note" rows="2" maxlength="500" placeholder="Warning lights, noises, your goal for the car"></textarea></div>
    <div class="mt-3">
      <label class="form-label" for="f-photo">Add a photo <span class="console__opt">optional</span></label>
      <label class="console__file" for="f-photo"><?= ic('camera') ?><span data-file-name>Warning light, damage or the part in question</span></label>
      <input class="console__input" type="file" id="f-photo" name="photo" accept="image/jpeg,image/png,image/webp">
    </div>
    <div class="mt-3"><label class="form-label" for="f-name">Your name</label><input class="form-control" id="f-name" name="name" maxlength="80" autocomplete="name"></div>
    <button class="pill pill--red w-100 justify-content-center mt-4" type="submit"><span class="pill__disc"><?= ic('chat') ?></span>Send on WhatsApp</button>
    <p class="console__alt">Opens WhatsApp with your message written. A photo is added as a link. Nothing is sent until you press send there. Prefer to talk? <a href="tel:<?= BIZ['telA'] ?>"><?= BIZ['phoneA'] ?></a></p>
  </div>
<?php }

function donut_makes(): string {
    $all = max(1, tg_stat_makes()); $bikes = tg_stat_bikes(); $cars = $all - $bikes;
    $a = round($cars / $all * 100, 2); $b = round(100 - $a, 2);
    return <<<HTML
<article class="chart h-100" data-reveal>
  <h3>The wall of badges</h3>
  <div class="donut">
    <svg viewBox="0 0 100 100" role="img" aria-label="{$all} makes on the sign: {$cars} car makes and {$bikes} motorcycle makes">
      <circle cx="50" cy="50" r="42" stroke="#eceef1"/>
      <circle class="arc" cx="50" cy="50" r="42" stroke="#0b0c0f" pathLength="100" stroke-dasharray="{$a} 100" stroke-dashoffset="0"/>
      <circle class="arc" cx="50" cy="50" r="42" stroke="#e3121c" pathLength="100" stroke-dasharray="{$b} 100" stroke-dashoffset="-{$a}"/>
    </svg>
    <div class="donut__c"><b data-count="{$all}">{$all}</b><span>makes</span></div>
  </div>
  <div class="legend"><span style="--c:#0b0c0f"><i></i>{$cars} car makes</span><span style="--c:#e3121c"><i></i>{$bikes} motorcycle makes</span></div>
</article>
HTML;
}

function donut_services(): string {
    $groups = tg_service_groups(); $total = max(1, tg_service_count());
    $colors = ['#c9ccd1', '#e3121c', '#ffffff'];
    $arcs = ''; $legend = ''; $label = []; $at = 0;
    foreach ($groups as $i => $g) {
        $n = count($g['items']); $len = round($n / $total * 100, 2); $c = $colors[$i % 3];
        if ($n) $arcs .= '<circle class="arc" cx="50" cy="50" r="42" stroke="' . $c . '" pathLength="100" stroke-dasharray="' . $len . ' 100" stroke-dashoffset="-' . $at . '"/>';
        $legend .= '<span style="--c:' . $c . '"><i></i>' . $n . ' ' . e(strtolower($g['group'])) . '</span>';
        $label[] = $n . ' to ' . strtolower($g['group']);
        $at = round($at + $len, 2);
    }
    $count = tg_service_count(); $aria = e("$count services: " . implode(', ', $label));
    return <<<HTML
<article class="chart chart--dark h-100" data-reveal>
  <h3>By what you are after</h3>
  <div class="donut">
    <svg viewBox="0 0 100 100" role="img" aria-label="{$aria}">
      <circle cx="50" cy="50" r="42" stroke="#ffffff14"/>
      {$arcs}
    </svg>
    <div class="donut__c"><b data-count="{$count}">{$count}</b><span>services</span></div>
  </div>
  <div class="legend">{$legend}</div>
</article>
HTML;
}

function curve_chart(): string {
    return <<<HTML
<article class="chart chart--dark h-100" data-reveal>
  <h3>What a tune is after</h3>
  <svg class="curve" viewBox="0 0 320 170" role="img" aria-label="Illustrative curve: a tune aims for a stronger, smoother delivery across the rev range">
    <path d="M0 165h320M0 110h320M0 55h320" stroke="#ffffff14"/>
    <path class="fill" d="M8 150C70 118 110 62 170 44 225 28 270 36 312 58V165H8Z" fill="#e3121c" opacity=".14"/>
    <path class="c" d="M8 152C70 130 120 92 175 76 225 62 270 68 312 88" stroke="#a7aab1" stroke-width="2.5" pathLength="1" stroke-dasharray="1" stroke-dashoffset="0"/>
    <path class="c" d="M8 150C70 118 110 62 170 44 225 28 270 36 312 58" stroke="#e3121c" stroke-width="3.5" pathLength="1" stroke-dasharray="1" stroke-dashoffset="0"/>
  </svg>
  <div class="legend"><span style="--c:#a7aab1"><i></i>Before</span><span style="--c:#e3121c"><i></i>After</span></div>
  <p class="dim">An illustration of the shape, not a measured result. Your car's gain depends on the car, so we assess it first.</p>
</article>
HTML;
}

// Draws a gear as an SVG path, centred on 0,0, with a tooth pointing along angle 0.
function gear_path(int $teeth, float $module, float $bore): string {
    $pitch = $module * $teeth / 2;
    $tip = $pitch + $module * 0.9;
    $root = $pitch - $module * 1.1;
    $step = 2 * M_PI / $teeth;
    $d = '';
    for ($k = 0; $k < $teeth; $k++) {
        $a = $k * $step;
        foreach ([[-0.34, $root], [-0.15, $tip], [0.15, $tip], [0.34, $root]] as $j => [$f, $r]) {
            $x = round($r * cos($a + $f * $step), 2);
            $y = round($r * sin($a + $f * $step), 2);
            $d .= ($k === 0 && $j === 0 ? 'M' : 'L') . "$x $y";
        }
    }
    $d .= "Z M$bore 0 A$bore $bore 0 1 0 -$bore 0 A$bore $bore 0 1 0 $bore 0Z";
    return $d;
}

// Three meshing gears. Teeth 24:12:16 with speeds 1:2:1.5, so they stay meshed as they turn.
// The number in the big gear shows which question is open.
function faq_gearbox(string $id): string {
    $total = count(FAQ);
    $m = 6;
    $ax = 130; $ay = 170;
    $place = static function (int $teeth, float $deg) use ($m, $ax, $ay): array {
        $dist = $m * (24 + $teeth) / 2;
        return [$ax + $dist * cos(deg2rad($deg)), $ay + $dist * sin(deg2rad($deg)), $deg + 180 + 180 / $teeth];
    };
    [$bx, $by, $bo] = $place(12, -35);
    [$cx, $cy, $co] = $place(16, 55);
    $a = gear_path(24, $m, 46);
    $b = gear_path(12, $m, 14);
    $c = gear_path(16, $m, 20);
    $off = 100 - 100 / $total;
    return <<<HTML
<div class="gearbox" data-gearbox="$id" aria-hidden="true">
  <svg viewBox="35 75 235 265">
    <g transform="translate($ax $ay) rotate(-35)"><g class="spin"><path d="$a" fill="#0b0c0f" fill-rule="evenodd"/></g></g>
    <g transform="translate($bx $by) rotate($bo)"><g class="spin spin--b"><path d="$b" fill="#e3121c" fill-rule="evenodd"/></g></g>
    <g transform="translate($cx $cy) rotate($co)"><g class="spin spin--c"><path d="$c" fill="#a7aab1" fill-rule="evenodd"/></g></g>
    <circle cx="$ax" cy="$ay" r="46" fill="#fff"/>
    <circle cx="$ax" cy="$ay" r="41" fill="none" stroke="#e4e5e8" stroke-width="5"/>
    <circle class="gearbox__rev" cx="$ax" cy="$ay" r="41" fill="none" stroke="#e3121c" stroke-width="5" stroke-linecap="round" pathLength="100" stroke-dasharray="100" stroke-dashoffset="$off" transform="rotate(-90 $ax $ay)"/>
    <text class="gearbox__num" x="$ax" y="183" text-anchor="middle">1</text>
    <text class="gearbox__lab" x="$ax" y="198" text-anchor="middle">of $total</text>
  </svg>
</div>
HTML;
}

// A field of small gears behind the chairman, filling the whole box. Neighbours turn opposite ways.
// With 16 teeth, a tooth points along each axis, so a 180/16 degree offset on every other gear meshes all four neighbours.
function chair_gears(): string {
    $teeth = 16;
    $step = 130;   // gear centres sit one pitch diameter apart
    $out = '';
    for ($row = 0; $row <= 7; $row++) {
        for ($col = 0; $col <= 11; $col++) {
            $odd = ($row + $col) % 2 === 1;
            $turn = $odd ? 180 / $teeth : 0;
            $out .= '<g transform="translate(' . ($col * $step) . ' ' . ($row * $step) . ') rotate(' . $turn . ')"><g class="spin' . ($odd ? ' spin--r' : '') . '"><use href="#chair-gear"/></g></g>';
        }
    }
    return '<svg class="chair__gears" viewBox="0 0 1400 800" preserveAspectRatio="xMaxYMid slice" aria-hidden="true" data-spin-rest>'
        . '<defs><path id="chair-gear" d="' . gear_path($teeth, $step / $teeth, 16) . '"/></defs>' . $out . '</svg>';
}

// The structured data search engines and AI assistants read. Only confirmed facts go in here.
function schema_json(array $page): string {
    $id = BIZ['url'] . '#business';
    $offers = [];
    foreach (tg_service_groups() as $g) {
        foreach ($g['items'] as $s) {
            $offers[] = ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $s['n'], 'description' => strip_tags($s['long']), 'url' => BIZ['url'] . 'services.php#' . $s['id']]];
        }
    }
    $business = [
        '@type' => 'AutoRepair', '@id' => $id,
        'name' => BIZ['name'], 'legalName' => BIZ['legal'], 'slogan' => BIZ['tagline'],
        'description' => 'European car and high-capacity motorcycle workshop in Boralesgamuwa, Sri Lanka, offering ECU remapping, diagnostics, servicing, engine rebuilds, hybrid repairs and project builds.',
        'url' => BIZ['url'], 'logo' => BIZ['url'] . 'assets/img/logo-1200.webp', 'image' => BIZ['url'] . 'assets/img/og.jpg',
        'telephone' => BIZ['telA'],
        'contactPoint' => [
            ['@type' => 'ContactPoint', 'telephone' => BIZ['telA'], 'contactType' => 'customer service', 'areaServed' => 'LK', 'availableLanguage' => ['English', 'Sinhala']],
            ['@type' => 'ContactPoint', 'telephone' => BIZ['telB'], 'contactType' => 'customer service', 'areaServed' => 'LK'],
        ],
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => BIZ['street'], 'addressLocality' => BIZ['city'], 'addressRegion' => BIZ['region'], 'postalCode' => BIZ['postcode'], 'addressCountry' => 'LK'],
        'hasMap' => BIZ['maps'],
        'areaServed' => [['@type' => 'City', 'name' => BIZ['city']], ['@type' => 'Country', 'name' => BIZ['country']]],
        'knowsAbout' => ['ECU remapping', 'Vehicle diagnostics', 'European cars', 'High-capacity motorcycles', 'Hybrid vehicle repair', 'Engine rebuilds', 'Motorsport'],
        'employee' => ['@type' => 'Person', 'name' => 'Dilshan Hewa Kandambi', 'jobTitle' => 'Chairman'],
        'hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => 'Workshop services', 'itemListElement' => $offers],
        'sameAs' => [BIZ['facebook'], BIZ['instagram'], BIZ['tiktok']],
    ];
    if (BIZ['hours']) $business['openingHours'] = BIZ['hours'];
    if (BIZ['geo']) $business['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => BIZ['geo'][0], 'longitude' => BIZ['geo'][1]];
    $url = BIZ['url'] . ($page['file'] === 'index.php' ? '' : $page['file']);
    $graph = [
        $business,
        ['@type' => 'WebSite', '@id' => BIZ['url'] . '#website', 'url' => BIZ['url'], 'name' => BIZ['name'], 'publisher' => ['@id' => $id], 'inLanguage' => 'en'],
        ['@type' => 'WebPage', '@id' => $url . '#page', 'url' => $url, 'name' => $page['title'], 'description' => $page['desc'], 'isPartOf' => ['@id' => BIZ['url'] . '#website'], 'about' => ['@id' => $id], 'inLanguage' => 'en', 'primaryImageOfPage' => BIZ['url'] . 'assets/img/og.jpg'],
    ];
    if ($page['file'] !== 'index.php') {
        $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => BIZ['url']],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $page['crumb'] ?? $page['title'], 'item' => $url],
        ]];
    }
    if (!empty($page['faq'])) {
        $graph[] = ['@type' => 'FAQPage', 'mainEntity' => array_map(static fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], FAQ)];
    }
    return json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
}

function faq_block(string $id): void { ?>
<section class="section wrap" aria-labelledby="<?= $id ?>-h">
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="faq-side">
        <h2 id="<?= $id ?>-h" data-reveal>Good <span class="red">questions</span></h2>
        <div class="d-none d-lg-flex flex-column flex-grow-1" data-reveal>
          <?= faq_gearbox($id) ?>
          <p class="gearbox__ask">Not here? <?= linkto(wa('Hello Top Gear Performance. I have a question.'), 'Ask the workshop') ?></p>
        </div>
      </div>
    </div>
    <div class="col-lg-8" data-reveal>
      <div class="accordion" id="<?= $id ?>">
        <?php foreach (FAQ as $i => [$q, $a]): $open = $i === 0; ?>
        <div class="accordion-item">
          <h3 class="accordion-header"><button class="accordion-button<?= $open ? '' : ' collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $id . $i ?>" aria-expanded="<?= $open ? 'true' : 'false' ?>" aria-controls="<?= $id . $i ?>"><?= e($q) ?></button></h3>
          <div id="<?= $id . $i ?>" class="accordion-collapse collapse<?= $open ? ' show' : '' ?>" data-bs-parent="#<?= $id ?>"><div class="accordion-body"><?= e($a) ?></div></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php }

function call_section(): void { ?>
<section class="call" aria-labelledby="call-h" data-gear>
  <h2 id="call-h" data-reveal>Tell us what you drive</h2>
  <a class="call__num" href="tel:<?= BIZ['telA'] ?>" data-fit aria-label="Call <?= BIZ['phoneA'] ?>"><?= BIZ['phoneA'] ?></a>
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <p class="mb-0"><?= BIZ['street'] ?>, <?= BIZ['city'] ?>, <?= BIZ['country'] ?> <?= BIZ['postcode'] ?><br>Also on <a href="tel:<?= BIZ['telB'] ?>"><?= BIZ['phoneB'] ?></a></p>
    <div class="d-flex flex-wrap gap-2">
      <a class="pill pill--ghost" href="<?= e(wa()) ?>"><?= ic('chat') ?>WhatsApp</a>
      <a class="pill pill--ghost" href="<?= e(BIZ['maps']) ?>"><?= ic('pin') ?>Directions</a>
    </div>
  </div>
</section>
<?php }
