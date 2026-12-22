<?php
require __DIR__ . '/includes/init.php';
$page = [
    'file' => 'index.php',
    'title' => 'Top Gear Performance | Car & Superbike Specialists, Sri Lanka',
    'faq' => true,
    'desc' => 'ECU tuning, diagnostics, servicing, engine rebuilds and motorcycle repair at 93A Bois Place, Boralesgamuwa, Sri Lanka. Call or WhatsApp 071 204 8497.',
    'preload' => 'assets/img/banner-home.webp',
];
require __DIR__ . '/includes/header.php';

$jobs = tg_featured_works();
$trophy = tg_trophy();
$makesN = tg_stat_makes(); $bikeN = tg_stat_bikes();
$tv = preg_match('/^([^0-9]*)(\d+)$/', $trophy['value'], $tm) ? e($tm[1]) . '<span data-count="' . $tm[2] . '">' . $tm[2] . '</span>' : e($trophy['value']);
$cards = [
    ['services.php#electrical', 'card-diagnostics', 'Gloved hands holding a diagnostic tablet connected to an engine bay', 'search', 'Diagnostics', 'Finds the real fault', 'Warning lights, wiring and intermittent problems, traced properly.'],
    ['services.php#ecu', 'card-tuning', 'Black sports coupe on a rolling road with a technician at a laptop', 'gauge', 'Tuning', 'Power that moves you', 'ECU remapping and upgrades, matched to the vehicle.'],
    ['services.php#lubricant', 'card-servicing', 'Gloved hand pouring golden engine oil into a clean engine', 'oil', 'Servicing', 'Done to the spec', 'The correct oil, the right filter and a final check.'],
    ['motorsport.php', 'card-bikes', 'Technician adjusting the chain of a red and black superbike on a paddock stand', 'bike', 'Superbikes', 'Bikes, tuned to win', 'High-capacity motorcycle care, from the road to the circuit.'],
];

banner([
    'slot' => 'home',
    'alt' => 'A black performance sedan on a lift in a dark workshop with red lighting',
    'word' => 'Top Gear',
    'h1' => 'From street <em>to strip,</em> we tune legends',
    'sub' => 'European car and superbike specialists in Boralesgamuwa, Sri Lanka. ECU tuning, pro diagnostics, servicing and project builds.',
    'actions' => pill('#wall', 'Find your badge'),
    'under' => '<div class="under wrap"><span class="under__name">Performance Pvt Ltd</span><span class="under__tag">' . BIZ['tagline'] . '</span></div>',
]);
?>

<section class="section wrap" aria-labelledby="st" data-gear>
  <div class="state text-center">
    <img class="state__logo" <?= src_attrs('logo-1200', '360px') ?> width="1200" height="420" alt="Top Gear Performance Pvt Ltd. Driven by Passion, Powered by Performance" loading="lazy" data-reveal>
    <h2 id="st" class="state__txt" data-reveal>We build monsters and <span class="red">tune legends.</span> <span class="state__soft">We also change your oil properly and tell you plainly what your car needs.</span></h2>
    <p class="lede dim mx-auto" data-reveal>Everything happens under one long grey sign at 93A Bois Place: the daily drivers, the European specialist work, and the bike that won at Katukurunda this season.</p>
  </div>

  <div class="row g-3 stats">
    <?php foreach ([['car', '<b data-count="' . $makesN . '">' . $makesN . '</b>', 'makes on our wall'], ['wrench', '<b data-count="' . tg_service_count() . '">' . tg_service_count() . '</b>', 'services under one roof'], ['trophy', '<b>' . $tv . '</b>', e($trophy['label'])], ['bike', '<b data-count="' . $bikeN . '">' . $bikeN . '</b>', 'superbike makes on the sign']] as [$i, $n, $l]): ?>
    <div class="col-6 col-lg-3"><div class="stat h-100" data-reveal><?= ic($i) ?><?= $n ?><span class="dim"><?= $l ?></span></div></div>
    <?php endforeach; ?>
  </div>

  <div class="row g-3 mt-0">
    <?php foreach ($cards as [$href, $im, $alt, $i, $tag, $title, $text]): ?>
    <div class="col-sm-6 col-lg-3">
      <a class="icard" href="<?= $href ?>" data-reveal><?= img($im, $alt, 900, 1200) ?><span class="tag"><?= ic($i) ?><?= $tag ?></span><span class="icard__txt"><span class="icard__dot"></span><h3><?= $title ?></h3><span class="icard__p"><?= $text ?></span></span></a>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section wrap dark" id="wall" aria-labelledby="wall-h" data-gear>
  <div class="head">
    <div>
      <h2 id="wall-h" data-reveal>Find your badge, <span class="red">rev the console</span></h2>
      <p class="lede dim" data-reveal>Our sign carries <?= $makesN ?> badges. Tap yours and fill in the console. Every answer revs the needle, and at the redline your WhatsApp message is ready.</p>
    </div>
  </div>
  <form class="row g-4 g-xl-5" action="whatsapp.php" method="post" enctype="multipart/form-data" target="_blank" data-jobcard aria-labelledby="card-h">
    <div class="col-lg-7" data-reveal>
      <h3 class="wall__h"><?= ic('car') ?>Cars</h3>
      <?= make_chips(tg_makes('car'), 'car') ?>
      <h3 class="wall__h"><?= ic('bike') ?>Motorcycles</h3>
      <?= make_chips(tg_makes('bike'), 'bike') ?>
      <h3 class="wall__h"><?= ic('plus') ?>Something else</h3>
      <?= make_chips(['Another make'], 'car') ?>
    </div>
    <div class="col-lg-5"><?php console_fields(false); ?></div>
  </form>
</section>

<section class="section section--tight wrap dark" aria-labelledby="svc-h">
  <div class="head">
    <div><h2 id="svc-h" data-reveal>All services, <span class="red">one roof</span></h2></div>
    <?= pill('services.php', 'All services explained') ?>
  </div>
  <div class="row g-3">
    <?php foreach (tg_service_groups() as $g): ?>
    <div class="col-lg-4">
      <article class="gcard h-100" data-reveal>
        <h3><?= e($g['group']) ?><small><?= count($g['items']) ?> <?= count($g['items']) === 1 ? 'service' : 'services' ?></small></h3>
        <ul class="slist"><?php foreach ($g['items'] as $s): ?><li><a href="services.php#<?= e($s['id']) ?>"><?= ic($s['i']) ?><?= e($s['n']) ?></a></li><?php endforeach; ?></ul>
      </article>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section wrap" aria-labelledby="ch-h" data-gear>
  <div class="head"><div><h2 id="ch-h" data-reveal>The workshop <span class="red">in numbers</span></h2><p class="lede dim" data-reveal>Counted from our own sign. No made-up power figures.</p></div></div>
  <div class="row g-3">
    <div class="col-md-6 col-lg-4"><?= donut_makes() ?></div>
    <div class="col-md-6 col-lg-4"><?= donut_services() ?></div>
    <div class="col-lg-4"><?= curve_chart() ?></div>
  </div>
</section>

<?php if ($jobs): $j0 = $jobs[0]; ?>
<section class="section section--tight wrap" aria-labelledby="log-h" data-log>
  <div class="row g-4 align-items-stretch">
    <div class="col-lg-5"><figure class="log__pic h-100" data-reveal><img data-log-img src="<?= e(asset($j0['img'])) ?>" width="540" height="850" alt="<?= e($j0['alt']) ?>" style="--focus:<?= e($j0['focus']) ?>" loading="lazy"></figure></div>
    <div class="col-lg-7 d-flex flex-column gap-4">
      <div>
        <h2 id="log-h" class="mb-4" data-reveal>Fresh from <span class="red">the bay</span></h2>
        <div class="nav nav-pills tabs" role="tablist" aria-label="Recent jobs" data-reveal>
          <?php foreach ($jobs as $i => $j): ?>
          <button class="nav-link<?= $i === 0 ? ' active' : '' ?>" type="button" role="tab" id="tab-<?= e($j['id']) ?>" data-bs-toggle="pill" data-bs-target="#p-<?= e($j['id']) ?>" aria-controls="p-<?= e($j['id']) ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" data-img="<?= e(asset($j['img'])) ?>" data-focus="<?= e($j['focus']) ?>" data-alt="<?= e($j['alt']) ?>" data-reel="<?= e($j['reel'] ?: 'work.php#' . $j['id']) ?>" data-reel-label="<?= $j['reel'] ? 'Watch the reel' : 'Read the job' ?>"><?= e($j['tab']) ?></button>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="tab-content flex-grow-1" data-reveal>
        <?php foreach ($jobs as $i => $j): ?>
        <div class="tab-pane fade<?= $i === 0 ? ' show active' : '' ?> log__panel" role="tabpanel" id="p-<?= e($j['id']) ?>" aria-labelledby="tab-<?= e($j['id']) ?>" tabindex="0">
          <h3><?= e($j['title']) ?></h3>
          <p><?= nl2br(e($j['text'])) ?></p>
          <?php if ($j['list']): ?><ul class="checks"><?php foreach ($j['list'] as $l): ?><li><?= ic('check') ?><?= e($l) ?></li><?php endforeach; ?></ul><?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="d-flex flex-wrap gap-2" data-reveal>
        <?= pill('work.php', 'See the work log', 'pill--ink') ?>
        <a class="pill pill--ghost" data-log-reel href="<?= e($j0['reel'] ?: 'work.php#' . $j0['id']) ?>"><?= $j0['reel'] ? 'Watch the reel' : 'Read the job' ?></a>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section wrap race-sec dark" aria-labelledby="race-h" data-gear>
  <div class="head">
    <div>
      <h2 id="race-h" data-reveal>First place <span class="red">at Katukurunda</span></h2>
      <p class="lede" data-reveal>Kasun Lakmal won Group M Sport Touring at the Katukurunda Circuit Meet 2026, with the Top Gear Performance crew in his corner. The same people look after your car on Monday.</p>
    </div>
    <?= pill('motorsport.php', 'The race day') ?>
  </div>
  <div class="row g-3 race-grid">
    <div class="col-lg-4"><figure data-reveal><?= img('race-corner', 'Kasun Lakmal leaning the KTM through a corner past the tyre wall at Katukurunda', 1080, 1125) ?></figure></div>
    <div class="col-sm-6 col-lg-4"><figure data-reveal><?= img('race-podium', 'Kasun Lakmal on the top step of the Katukurunda podium holding up his trophy', 1000, 1065) ?></figure></div>
    <div class="col-sm-6 col-lg-4"><figure data-reveal><?= img('race-winners', 'Kasun Lakmal in race leathers on the orange and white KTM, with a crew member holding the winner trophy', 1080, 1125) ?></figure></div>
  </div>
</section>

<section class="section wrap" aria-labelledby="st-h">
  <div class="head head--center"><div><h2 id="st-h" data-reveal>How a job <span class="red">runs</span></h2></div></div>
  <ol class="row g-4 steps" data-reveal>
    <?php foreach ([['chat', 'Tell us', 'Make, model, year and what you need, by call or WhatsApp.'], ['search', 'We diagnose', 'We look at the vehicle first, because every car is different.'], ['people', 'You decide', 'We tell you plainly what we found and what we would do.'], ['shield', 'Final check', 'The work, then a complete inspection before the keys go back.']] as [$i, $t, $d]): ?>
    <li class="col-sm-6 col-lg-3"><span class="steps__i"><?= ic($i) ?></span><h3><?= $t ?></h3><p><?= $d ?></p></li>
    <?php endforeach; ?>
  </ol>
</section>

<?php faq_block('faq'); call_section(); require __DIR__ . '/includes/footer.php';
