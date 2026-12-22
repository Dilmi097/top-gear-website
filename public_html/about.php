<?php
require __DIR__ . '/includes/init.php';
$page = [
    'file' => 'about.php',
    'title' => 'About Top Gear Performance | Boralesgamuwa, Sri Lanka',
    'crumb' => 'About',
    'desc' => 'Top Gear Performance is a specialist European, luxury and high-performance car and motorcycle workshop at 93A Bois Place, Boralesgamuwa. Meet the team and the chairman behind the sign.',
    'preload' => 'assets/img/banner-about.webp',
];
require __DIR__ . '/includes/header.php';

banner([
    'slot' => 'about', 'alt' => 'A black performance sedan on a lift with a technician checking a tablet', 'word' => 'About us',
    'h1' => 'Care for the machine, <em>respect for the driver</em>',
    'sub' => 'Top Gear Performance Pvt Ltd is a European car and motorcycle specialist at 93A Bois Place, Boralesgamuwa.',
]);
?>

<section class="section wrap" aria-labelledby="ab-h" data-gear>
  <div class="row g-4 g-xl-5 align-items-center">
    <div class="col-lg-5">
      <h2 id="ab-h" data-reveal>Driven by passion, <span class="red">powered by performance</span></h2>
      <p class="lede" data-reveal>Top Gear Performance is a specialist automotive workshop in Boralesgamuwa, dedicated to the servicing, maintenance, diagnostics and performance enhancement of European, luxury and high-performance vehicles.</p>
      <p class="lede" data-reveal>Built around a passion for engineering and a commitment to technical excellence, we bring together specialist knowledge, experienced technicians and advanced diagnostic equipment. Every vehicle has its own engineering requirements, so we focus on accurate diagnostics, the right components and the appropriate technical approach for every job.</p>
    </div>
    <div class="col-lg-7"><figure class="pic pic--free" data-reveal><?= img('about-diagnostics', 'A Top Gear Performance technician running a diagnostic tablet from the cabin of a luxury car', 1280, 853, false, '(min-width: 992px) 58vw, 100vw') ?></figure></div>
  </div>
</section>

<section class="section section--tight wrap" aria-labelledby="ex-h" data-gear>
  <div class="row g-4 g-xl-5 align-items-center">
    <div class="col-lg-6 order-lg-2"><figure class="pic pic--free" data-reveal><?= img('about-sign', 'The Top Gear Performance Pvt Ltd signboard listing its services, with a BMW i8 parked in front', 1600, 1067) ?></figure></div>
    <div class="col-lg-6 order-lg-1">
      <h2 id="ex-h" data-reveal>What we <span class="red">handle</span></h2>
      <p class="lede" data-reveal>From routine maintenance and complex mechanical repairs to advanced ECU programming, coding and performance tuning, our team approaches every vehicle with careful attention to detail, including specialist solutions for hybrid vehicles, electrical systems and control units.</p>
      <ul class="expertise" data-reveal>
        <?php foreach (['Lubricant servicing', 'General maintenance & repairs', 'Engine rebuilds', 'A/C repairs', 'Performance car tuning & upgrades', 'Spare parts & accessories', 'Programming & coding', 'ECU remapping & tuning', 'Electrical repairs', 'ECU & control unit repairs', 'Key programming', 'Hybrid vehicle repairs', 'DPF & AdBlue solutions'] as $svc): ?>
        <li><?= ic('check') ?><?= $svc ?></li>
        <?php endforeach; ?>
      </ul>
      <div class="mt-4" data-reveal><?= linkto('services.php', 'See all services') ?></div>
    </div>
  </div>
</section>

<section class="section section--tight wrap" aria-labelledby="ws-h" data-gear>
  <div class="head head--sm"><div><h2 id="ws-h" data-reveal>Inside the <span class="red">workshop</span></h2></div></div>
  <div class="gallery gallery--trio">
    <figure data-reveal<?= focus_style('about-oil') ?>><?= img('about-oil', 'A technician pouring fresh oil through a funnel into a Mercedes engine bay', 1040, 1560) ?></figure>
    <figure data-reveal<?= focus_style('about-repairs') ?>><?= img('about-repairs', 'A technician using an impact wrench on the underside of a car on the lift', 1040, 1560) ?></figure>
    <figure data-reveal<?= focus_style('about-engine') ?>><?= img('about-engine', 'A technician working under the bonnet of a black BMW 7 Series on the lift', 1280, 853) ?></figure>
  </div>
</section>

<section class="section section--tight wrap" aria-labelledby="val-h">
  <div class="head head--sm"><div><h2 id="val-h" data-reveal>How we <span class="red">work</span></h2></div></div>
  <div class="row g-3">
    <?php foreach ([['shield', 'Precision', 'The right oil, the right part, the right calibration, and a final check before the keys go back.'], ['chat', 'Clear talk', 'You hear what we found before the work goes ahead. We do not promise power figures in advance.'], ['flag', 'Enthusiasm', 'We go racing, we follow the scene, and we are as happy talking about your project as working on it.'], ['people', 'Passing it on', 'Students from Don Bosco Technical College have toured our workshop for hands-on diagnostics insight.']] as [$i, $t, $d]): ?>
    <div class="col-sm-6 col-lg-3"><article class="scard h-100" data-reveal><span class="scard__i"><?= ic($i) ?></span><h3><?= $t ?></h3><p><?= $d ?></p></article></div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section section--tight wrap" aria-labelledby="ch-h" data-gear>
  <div class="chair"><?= chair_gears() ?>
    <div class="row g-4 align-items-end">
      <div class="col-lg-7 align-self-center chair__t">
        <h2 id="ch-h" data-reveal>Dilshan Hewa <span class="red-d">Kandambi</span></h2>
        <p class="chair__role" data-reveal>Chairman, Top Gear Performance</p>
        <blockquote data-reveal>"Your vision, leadership, and constant encouragement inspire us to push boundaries, aim higher, and strive for greatness every day."</blockquote>
        <p class="chair__cite" data-reveal>Team Top Gear, to their chairman, October 2026.</p>
      </div>
      <div class="col-lg-5"><figure data-reveal><?= img('chairman', 'Dilshan Hewa Kandambi, Chairman of Top Gear Performance', 800, 873) ?></figure></div>
    </div>
  </div>
</section>

<section class="section section--tight wrap" aria-labelledby="st-h" data-gear>
  <div class="row g-4 g-xl-5 align-items-center">
    <div class="col-lg-6"><figure class="pic" data-reveal><?= img('reel01', 'A Top Gear Performance specialist explaining a job to visitors in the workshop', 540, 850) ?></figure></div>
    <div class="col-lg-6">
      <h2 id="st-h" data-reveal>Students <span class="red">in the bay</span></h2>
      <p class="lede" data-reveal>We were honoured to host Don Bosco Technical College students for an immersive tour. Our technicians shared hands-on insights into diagnostics, workshop processes and machinery.</p>
      <div class="mt-4" data-reveal><?= linkto(reel_url('2073779973141265'), 'Watch the visit') ?></div>
    </div>
  </div>
</section>

<section class="section section--tight wrap" aria-labelledby="gal-h" data-gear>
  <div class="head head--sm"><div><h2 id="gal-h" data-reveal>Opening <span class="red">day</span></h2><p class="lede" data-reveal>The machines, the team and the moment we opened the doors in Boralesgamuwa.</p></div></div>
  <figure class="gallery__feature" data-reveal><?= img('open-ribbon', 'The chief guest cutting the ribbon at the Top Gear Performance opening', 1600, 900) ?></figure>
  <div class="gallery gallery--open">
    <div class="gallery__row">
      <figure data-reveal style="--ar:calc(1280/853)"><?= img('open-crew', 'The founders of Top Gear Performance seated with guests at the opening', 1280, 853) ?></figure>
      <figure data-reveal style="--ar:calc(1040/1699)"><?= img('open-chairman', 'Chairman Dilshan Hewa Kandambi talking with guests at the opening', 1040, 1699) ?></figure>
      <figure data-reveal style="--ar:calc(1280/878)"><?= img('open-guests', 'The Top Gear Performance team in navy polo shirts beside the race KTM', 1280, 878) ?></figure>
    </div>
    <div class="gallery__row">
      <figure data-reveal style="--ar:calc(1040/1405)"><?= img('open-showcase', 'An Aston Martin and a Lamborghini parked inside the Top Gear Performance showroom', 1040, 1405) ?></figure>
      <figure data-reveal style="--ar:calc(1280/853)"><?= img('open-ceremony', 'Guests at the Top Gear Performance opening ceremony with the traditional oil lamp', 1280, 853) ?></figure>
      <figure data-reveal style="--ar:calc(1040/1560)"><?= img('open-blessing', 'A blessing ceremony at the Top Gear Performance opening in the workshop', 1040, 1560) ?></figure>
    </div>
  </div>
</section>

<?php call_section(); require __DIR__ . '/includes/footer.php';
