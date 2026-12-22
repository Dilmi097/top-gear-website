<?php
require __DIR__ . '/includes/init.php';
$page = [
    'file' => 'contact.php',
    'title' => 'Contact Top Gear Performance | Boralesgamuwa, Sri Lanka',
    'crumb' => 'Contact',
    'desc' => 'Call or WhatsApp Top Gear Performance on 071 204 8497, or visit the workshop at 93A Bois Place, Boralesgamuwa, Sri Lanka 10290.',
    'preload' => 'assets/img/banner-contact.webp',
];
require __DIR__ . '/includes/header.php';

banner([
    'slot' => 'contact', 'alt' => 'Front of a black performance car in a dark workshop', 'word' => 'Contact',
    'h1' => 'Talk to <em>the workshop</em>',
    'sub' => 'Call or WhatsApp 071 204 8497, or visit us at 93A, Bois Place, Boralesgamuwa.',
    'actions' => pill('tel:' . BIZ['telA'], 'Call now', '', 'phone'),
]);
?>

<section class="section wrap" aria-labelledby="ct-h" data-gear>
  <div class="row g-4 g-xl-5 align-items-start">
    <div class="col-lg-6">
      <h2 id="ct-h" class="mb-4" data-reveal>Every way <span class="red">to reach us</span></h2>
      <div class="facts" data-reveal>
        <div><?= ic('phone') ?><span><span class="facts__k">Call</span><span class="facts__v"><a href="tel:<?= BIZ['telA'] ?>"><?= BIZ['phoneA'] ?></a> or <a href="tel:<?= BIZ['telB'] ?>"><?= BIZ['phoneB'] ?></a></span></span></div>
        <div><?= ic('chat') ?><span><span class="facts__k">WhatsApp</span><span class="facts__v"><a href="<?= e(wa()) ?>"><?= BIZ['phoneA'] ?></a></span></span></div>
        <div><?= ic('pin') ?><span><span class="facts__k">Visit</span><span class="facts__v"><?= BIZ['street'] ?>, <?= BIZ['city'] ?> <?= BIZ['postcode'] ?>, <?= BIZ['country'] ?></span></span></div>
        <div><?= ic('fb') ?><span><span class="facts__k">Message</span><span class="facts__v"><a href="<?= e(BIZ['facebook']) ?>">Facebook</a> or <a href="<?= e(BIZ['instagram']) ?>">Instagram</a></span></span></div>
      </div>
      <p class="lede" data-reveal>Call ahead so we can plan your visit. For a quick answer, send the make, model, year and what you need.</p>
      <div class="mt-4" data-reveal><?= pill(BIZ['maps'], 'Get directions', 'pill--ink', 'pin') ?></div>
    </div>
    <div class="col-lg-6">
      <form action="whatsapp.php" method="post" enctype="multipart/form-data" target="_blank" data-jobcard aria-labelledby="card-h"><?php console_fields(true); ?></form>
    </div>
  </div>
</section>

<section class="section section--tight wrap" aria-labelledby="find-h" data-gear>
  <div class="head head--sm"><div><h2 id="find-h" data-reveal>Look for the <span class="red">long grey sign</span></h2></div></div>
  <div class="row g-3 mb-3">
    <?php foreach ([['reel05', 'Audi A3 in front of the workshop sign'], ['reel09', 'BMW in front of the workshop and its badges'], ['reel04', 'Inside the workshop bay with a car on the lift']] as [$im, $a]): ?>
    <div class="col-md-4"><figure class="pic pic--find" data-reveal><?= img($im, $a, 540, 850) ?></figure></div>
    <?php endforeach; ?>
  </div>
  <iframe class="map" title="Map showing 93A Bois Place, Boralesgamuwa" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=93A+Bois+Place,+Boralesgamuwa,+Sri+Lanka&output=embed"></iframe>
</section>

<?php faq_block('faq'); call_section(); require __DIR__ . '/includes/footer.php';
