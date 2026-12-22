<?php
require __DIR__ . '/includes/init.php';
$page = [
    'file' => 'motorsport.php',
    'title' => 'Top Gear Performance Race Team | Katukurunda Motorsport',
    'crumb' => 'Motorsport',
    'desc' => 'Performance beyond the workshop. The Top Gear Performance race team at Katukurunda, with first and podium finishes for riders Kasun Lakmal and K. L. Imesh Pathum Awanka on the KTM Super Duke.',
    'preload' => 'assets/img/banner-motorsport.webp',
];
require __DIR__ . '/includes/header.php';

banner([
    'slot' => 'motorsport', 'alt' => 'Technician inspecting a motorcycle front brake in a red and black workshop', 'word' => 'Race team',
    'h1' => 'Performance beyond <em>the workshop</em>',
    'sub' => 'Our passion for performance does not stop at the bay door. The Top Gear Performance race team carries the same engineering and preparation onto the circuit at Katukurunda.',
    'actions' => pill(reel_url('2983595318641077'), 'Relive the victory'),
]);
?>

<section class="section wrap" aria-labelledby="ms-h" data-gear>
  <div class="row g-4 g-xl-5">
    <div class="col-lg-6"><figure class="pic--fill" data-reveal<?= focus_style('race-team') ?>><?= img('race-team', 'The Top Gear Performance race team and crew lined up with the race machines at Katukurunda', 1040, 1300) ?></figure></div>
    <div class="col-lg-6 d-flex flex-column justify-content-center">
      <h2 id="ms-h" data-reveal>From the bay to the <span class="red">grid</span></h2>
      <p class="lede" data-reveal>Our involvement in motorsport reflects our commitment to automotive engineering, technical preparation and the pursuit of performance. Through our racing team we bring workshop expertise into a competitive environment, where preparation, reliability, teamwork and technical knowledge are everything.</p>
      <p class="lede" data-reveal>From preparing race machines and supporting riders to providing technical assistance throughout race events, our specialist team plays an important role behind every outing. It is a programme led by the vision and support of our chairman, Dilshan Hewa Kandambi, as Top Gear Performance continues to grow its presence in Sri Lankan motorsport.</p>
    </div>
  </div>
</section>

<section class="section wrap race-sec dark" aria-labelledby="ms-ach" data-gear>
  <div class="head"><div><h2 id="ms-ach" data-reveal>Racing <span class="red">achievements</span></h2><p class="lede dim" data-reveal>Two riders, one team, on the KTM Super Duke at Katukurunda.</p></div></div>

  <article class="rider" data-reveal>
    <div class="row g-4 g-xl-5 align-items-center rider__top">
      <div class="col-lg-4"><figure class="rider__pic"<?= focus_style('rider-kasun') ?>><?= img('rider-kasun', 'Kasun Lakmal kissing the Katukurunda winner trophy on the number 87 KTM', 1040, 1300) ?></figure></div>
      <div class="col-lg-8">
        <h3 class="rider__name">Kasun Lakmal</h3>
        <p class="rider__intro" data-reveal>One of Top Gear Performance's front-runners on the number 87 KTM Super Duke, carrying workshop-grade preparation straight onto the Sports Touring grid at Katukurunda.</p>
        <div class="rider__stats" data-reveal>
          <?php foreach ([['trophy', 'Result', '1st place — Group M, Sports Touring 1400cc'], ['flag', 'Event', 'Katukurunda Circuit Meet 2026'], ['bike', 'Machine', 'KTM Super Duke 1290, number 87']] as [$i, $k, $v]): ?>
          <div class="rstat"><?= ic($i) ?><div><span class="rstat__k"><?= $k ?></span><span class="rstat__v"><?= $v ?></span></div></div>
          <?php endforeach; ?>
        </div>
        <p class="rider__note" data-reveal>The win followed an early-morning mechanical challenge, overcome through the team's technical work and preparation before the lights went out.</p>
      </div>
    </div>
    <div class="rider__grid">
      <figure<?= focus_style('kasun-paddock') ?>><?= img('kasun-paddock', 'Kasun Lakmal in red race leathers on the number 87 KTM in the paddock', 1040, 1300) ?></figure>
      <figure<?= focus_style('kasun-podium') ?>><?= img('kasun-podium', 'Kasun Lakmal on the top step of the Katukurunda podium with his trophy and certificate', 1040, 1300) ?></figure>
      <figure<?= focus_style('kasun-corner') ?>><?= img('kasun-corner', 'Kasun Lakmal cranked over through a corner, leading another rider on track', 1040, 1300) ?></figure>
    </div>
  </article>

  <article class="rider" data-reveal>
    <div class="row g-4 g-xl-5 align-items-center rider__top">
      <div class="col-lg-4"><figure class="rider__pic"<?= focus_style('rider-imesh') ?>><?= img('rider-imesh', 'K. L. Imesh Pathum Awanka with his trophies beside the number 85 KTM Super Duke', 1040, 1300) ?></figure></div>
      <div class="col-lg-8">
        <h3 class="rider__name">K. L. Imesh Pathum Awanka</h3>
        <p class="rider__intro" data-reveal>A consistent podium finisher for Top Gear Performance on the number 85 KTM Super Duke, racing at the sharp end of the Group M classes at Katukurunda.</p>
        <div class="rider__stats" data-reveal>
          <?php foreach ([['trophy', 'Result', '2nd place — Group M, Sports Touring / Open 4T, Berner Lanka Challenge Trophy'], ['star', 'Result', '3rd place — Event 27, Group M, Standard Modified Over 250cc Open'], ['bike', 'Machine', 'KTM Super Duke, number 85']] as [$i, $k, $v]): ?>
          <div class="rstat"><?= ic($i) ?><div><span class="rstat__k"><?= $k ?></span><span class="rstat__v"><?= $v ?></span></div></div>
          <?php endforeach; ?>
        </div>
        <p class="rider__note" data-reveal>A strong weekend at the Rotherham Katukurunda Circuit Meet, with two class podiums on the Super Duke.</p>
      </div>
    </div>
    <div class="rider__grid">
      <figure<?= focus_style('imesh-burnout') ?>><?= img('imesh-burnout', 'K. L. Imesh Pathum Awanka lighting up the rear tyre in a burnout on the KTM Super Duke', 1040, 1300) ?></figure>
      <figure<?= focus_style('imesh-corner') ?>><?= img('imesh-corner', 'K. L. Imesh Pathum Awanka cornering the number 85 KTM in front of the crowd', 1040, 1300) ?></figure>
      <figure<?= focus_style('imesh-trophies') ?>><?= img('imesh-trophies', 'K. L. Imesh Pathum Awanka with a team member and his trophies beside the KTM', 1040, 1300) ?></figure>
    </div>
  </article>
</section>

<section class="section wrap" aria-labelledby="ms-day" data-gear>
  <div class="head"><div><h2 id="ms-day" data-reveal>Race <span class="red">day</span></h2></div></div>
  <div class="row g-3 race-grid">
    <div class="col-lg-5"><figure data-reveal><?= img('race-corner', 'Kasun Lakmal cornering the team KTM past the tyre wall', 1080, 1125) ?></figure></div>
    <div class="col-sm-6 col-lg-3"><figure data-reveal><?= img('reel07', 'The crew around the race bike in the paddock at Katukurunda', 540, 850) ?></figure></div>
    <div class="col-sm-6 col-lg-4"><figure data-reveal><?= img('race-podium', 'Kasun Lakmal on the top step of the podium holding up his trophy', 1000, 1065) ?></figure></div>
    <div class="col-lg-7"><figure class="fig--crew" data-reveal><?= img('race-crew', 'The whole crew lined up behind the winning KTM', 1080, 690) ?></figure></div>
    <div class="col-lg-5"><figure class="fig--duo" data-reveal><?= img('race-duo', 'Kasun Lakmal on the KTM with a crew member holding the trophy', 1000, 907) ?></figure></div>
  </div>
</section>

<section class="section section--tight wrap" aria-labelledby="ms-why" data-gear>
  <div class="row g-4 g-xl-5 align-items-center">
    <div class="col-lg-6"><figure class="pic pic--free" data-reveal><?= img('race-winners', 'Kasun Lakmal in race leathers on the orange and white KTM, with a crew member holding the winner trophy', 1080, 1125) ?></figure></div>
    <div class="col-lg-6">
      <h2 id="ms-why" data-reveal>Our approach to <span class="red">racing</span></h2>
      <p class="lede" data-reveal>Every race is an opportunity to learn, improve and push our technical capabilities further. The experience gained on the circuit strengthens the knowledge and practical expertise we bring back to the workshop.</p>
      <p class="lede" data-reveal>For us, motorsport is more than competition. It is a reflection of the dedication, teamwork and passion that drive Top Gear Performance, whether that is a superbike on a Sunday or your daily driver on a Monday.</p>
      <div class="mt-4" data-reveal><?= pill(wa('Hello Top Gear Performance. I would like to talk about performance work on my vehicle.'), 'Talk about your build', 'pill--ink') ?></div>
    </div>
  </div>
</section>

<?php call_section(); require __DIR__ . '/includes/footer.php';
