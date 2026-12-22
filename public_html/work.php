<?php
require __DIR__ . '/includes/init.php';
$page = [
    'file' => 'work.php',
    'title' => 'Work Log: Car & Bike Repairs | Top Gear Performance',
    'crumb' => 'Work log',
    'desc' => 'Real jobs from our Boralesgamuwa workshop: a Mustang ECU tune, BMW and Mercedes-Benz suspension repairs, Range Rover brakes and more.',
    'preload' => 'assets/img/banner-work.webp',
];
require __DIR__ . '/includes/header.php';

banner([
    'slot' => 'work', 'alt' => 'Tool wall and workbench in a dark workshop with red lighting', 'word' => 'Work log',
    'h1' => 'Fresh from <em>the bay</em>',
    'sub' => 'A selection of jobs from our workshop in Boralesgamuwa, with exactly what was done on each one. Tap through to watch the reels.',
]);
?>

<?php $works = tg_works(); $kinds = array_count_values(array_column($works, 'kind')); ?>
<section class="section wrap" aria-label="Selected jobs" data-gear>
  <?php if (count($kinds) > 1): ?>
  <input class="btn-check" type="radio" name="wf" id="wf-all" checked><input class="btn-check" type="radio" name="wf" id="wf-car"><input class="btn-check" type="radio" name="wf" id="wf-bike">
  <div class="wfilter" role="group" aria-label="Show jobs for"><label for="wf-all">All <b><?= count($works) ?></b></label><label for="wf-car"><?= ic('car') ?>Cars <b><?= $kinds['car'] ?? 0 ?></b></label><label for="wf-bike"><?= ic('bike') ?>Motorbikes <b><?= $kinds['bike'] ?? 0 ?></b></label></div>
  <?php endif; ?>
  <div class="row g-3 jobs">
  <?php foreach ($works as $j): ?>
    <div class="col-md-6 col-xl-3" data-kind="<?= e($j['kind']) ?>">
      <article class="job h-100" id="<?= e($j['id']) ?>" data-reveal>
        <figure><?= work_img($j) ?><span class="scard__i"><?= ic($j['i']) ?></span><span class="job__kind"><?= $j['kind'] === 'bike' ? 'Motorbike' : 'Car' ?></span></figure>
        <div class="job__body">
          <h2><?= e($j['title']) ?></h2>
          <p><?= nl2br(e($j['text'])) ?></p>
          <?php if ($j['list']): ?><ul class="checks"><?php foreach ($j['list'] as $l): ?><li><?= ic('check') ?><?= e($l) ?></li><?php endforeach; ?></ul><?php endif; ?>
          <div class="job__links">
            <?php if ($j['reel']): ?><?= linkto($j['reel'], 'Watch the reel') ?><?php endif; ?>
            <?= linkto(wa('Hello Top Gear Performance. I saw your ' . $j['title'] . ' job and would like to ask about something similar.'), 'Ask about a similar job') ?>
          </div>
        </div>
      </article>
    </div>
  <?php endforeach; ?>
    <div class="col-md-6 col-xl-3">
      <?php $msgCar = 'Hello Top Gear Performance. I would like to ask about my car.'; $msgBike = 'Hello Top Gear Performance. I would like to ask about my superbike.'; ?>
      <article class="job job--next h-100" data-reveal data-next>
        <input class="btn-check" type="radio" name="next" id="next-car" checked data-wa="<?= e(wa($msgCar)) ?>">
        <input class="btn-check" type="radio" name="next" id="next-bike" data-wa="<?= e(wa($msgBike)) ?>">
        <div class="bay" aria-hidden="true">
          <span class="bay__tag"><i></i>Next in the bay</span>
          <span class="bay__c bay__c--tr"></span><span class="bay__c bay__c--bl"></span><span class="bay__c bay__c--br"></span>
          <span class="bay__floor"></span>
          <div class="bay__stage bay__stage--car"><img src="<?= asset('assets/img/bay-car.webp') ?>" width="1000" height="300" alt="" loading="lazy" decoding="async"><img class="bay__refl" src="<?= asset('assets/img/bay-car.webp') ?>" width="1000" height="300" alt="" loading="lazy" decoding="async"></div>
          <div class="bay__stage bay__stage--bike"><img src="<?= asset('assets/img/bay-bike.webp') ?>" width="900" height="517" alt="" loading="lazy" decoding="async"><img class="bay__refl" src="<?= asset('assets/img/bay-bike.webp') ?>" width="900" height="517" alt="" loading="lazy" decoding="async"></div>
          <span class="bay__scan"></span>
        </div>
        <div class="job__body">
          <h2><span>Your <span class="red-d"><span class="if-car">car</span><span class="if-bike">bike</span></span> next</span></h2>
          <p>Tell us what you need. Pick yours and your WhatsApp message is ready to send.</p>
          <div class="job__links next__foot">
            <div class="next__pick">
              <label for="next-car"><?= ic('car') ?>Car</label>
              <label for="next-bike"><?= ic('bike') ?>Superbike</label>
            </div>
            <?= pill(wa($msgCar), 'WhatsApp us', 'pill--red') ?>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<?php call_section(); require __DIR__ . '/includes/footer.php';
