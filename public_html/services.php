<?php
require __DIR__ . '/includes/init.php';
$page = [
    'file' => 'services.php',
    'title' => 'ECU Tuning, Diagnostics & Car Repairs | Top Gear Performance',
    'crumb' => 'Services',
    'desc' => 'ECU remapping, coding, hybrid repairs, DPF and AdBlue, A/C, engine rebuilds and maintenance, each explained. Top Gear Performance, Boralesgamuwa.',
    'preload' => 'assets/img/banner-services.webp',
];
require __DIR__ . '/includes/header.php';

banner([
    'slot' => 'services', 'alt' => 'Technician reading ECU data on a laptop beside a performance car', 'word' => 'Services',
    'h1' => 'Repairs, tuning <em>and diagnostics</em>',
    'sub' => 'Every service on our wall in Boralesgamuwa, with what each one means and how to start.',
    'actions' => pill(wa('Hello Top Gear Performance. I would like to ask about my vehicle.'), 'Ask about your vehicle'),
]);
?>

<section class="section wrap" aria-labelledby="gx-h" data-gear>
  <div class="gx">
    <div class="gx__intro">
      <h2 id="gx-h" class="gx__title">Our <span class="red">services</span></h2>
      <p class="gx__lead">Every service on our wall in Boralesgamuwa, in three groups.</p>
    </div>
    <?php foreach (tg_service_groups() as $i => $g): if (!$g['items']) continue; $w = explode(' ', $g['group']); $last = array_pop($w); $n = count($g['items']); ?>
    <div class="gx__panel" id="cat-<?= e($g['key']) ?>">
      <div class="gx__head">
        <span class="gx__big" aria-hidden="true"><?= $i + 1 ?></span>
        <div><h3 class="gx__cat"><?= e(implode(' ', $w)) ?> <span class="red"><?= e($last) ?></span></h3><p><?= e($g['blurb']) ?> <span class="gx__count"><?= $n ?> <?= $n === 1 ? 'service' : 'services' ?></span></p></div>
      </div>
      <div class="gx__grid">
        <?php foreach ($g['items'] as $k => $s): ?>
        <article class="gx__card" id="<?= e($s['id']) ?>" data-reveal>
          <span class="gx__no" aria-hidden="true"><?= str_pad((string) ($k + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <span class="gx__i"><?= ic($s['i']) ?></span>
          <h4><?= e($s['n']) ?></h4>
          <p><?= nl2br(e($s['long'])) ?></p>
          <a class="gx__ask" href="<?= e(wa('Hello Top Gear Performance. I would like to ask about ' . strtolower($s['n']) . ' for my vehicle.')) ?>">Ask about this <?= ic('arrow') ?></a>
        </article>
        <?php endforeach; ?>
        <a class="gx__card gx__card--cta" href="<?= e(wa('Hello Top Gear Performance. I am not sure which service my vehicle needs.')) ?>" data-reveal>
          <span class="gx__i"><?= ic('chat') ?></span>
          <h4>Not sure which one?</h4>
          <p>Tell us the make, model and what it is doing. We will point you to the right job.</p>
          <span class="gx__ask">Ask the workshop <?= ic('arrow') ?></span>
        </a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section wrap dark" aria-labelledby="ch2" data-gear>
  <div class="head"><div><h2 id="ch2" data-reveal>How our services <span class="red">split up</span></h2></div></div>
  <div class="row g-3">
    <div class="col-md-6 col-lg-4"><?= donut_services() ?></div>
    <div class="col-md-6 col-lg-4"><?= curve_chart() ?></div>
    <div class="col-lg-4">
      <article class="chart chart--dark h-100" data-reveal>
        <h3>Before the next downpour</h3>
        <p class="dim">Worn tyres or fading brakes can turn a routine drive into a hazard in seconds. Check three things:</p>
        <ul class="slist">
          <li><div><?= ic('disc') ?>Brakes: can you stop when you need to?</div></li>
          <li><div><?= ic('tyre') ?>Tyres: tread depth and condition</div></li>
          <li><div><?= ic('wiper') ?>Wipers and lights: see and be seen</div></li>
        </ul>
        <div class="mt-auto"><?= pill(wa('Hello Top Gear Performance. I would like to book a rainy season inspection.'), 'Book an inspection', 'pill--red') ?></div>
      </article>
    </div>
  </div>
</section>

<section class="section wrap" aria-labelledby="bikes-h" data-gear>
  <div class="row g-4 g-xl-5 align-items-center">
    <div class="col-lg-6"><figure class="pic" data-reveal><?= img('card-bikes', 'Technician adjusting the chain of a red and black superbike', 900, 1200, false, '(min-width: 992px) 50vw, 100vw') ?></figure></div>
    <div class="col-lg-6">
      <h2 id="bikes-h" data-reveal>Motorcycles <span class="red">too</span></h2>
      <p class="lede" data-reveal>High-capacity bikes get the same diagnostics, servicing and tuning as the cars. KTM, Ducati, Kawasaki, Husqvarna, MV Agusta, Honda, Suzuki, Yamaha and Harley-Davidson are all on the sign. Tell us your model and we will confirm the job.</p>
      <div class="mt-4" data-reveal><?= pill(wa('Hello Top Gear Performance. I would like to ask about my motorcycle.'), 'Ask about your bike', 'pill--ink') ?></div>
    </div>
  </div>
</section>

<?php call_section(); require __DIR__ . '/includes/footer.php';
