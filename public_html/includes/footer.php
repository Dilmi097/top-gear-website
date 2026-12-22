</main>
<footer class="foot">
  <div class="wrap">
  <div class="row g-4">
    <div class="col-6 col-lg-3"><strong>Workshop</strong><address class="mb-0"><ul><li><?= BIZ['street'] ?></li><li><?= BIZ['city'] ?> <?= BIZ['postcode'] ?></li><li><?= BIZ['country'] ?></li><li><a href="<?= e(BIZ['maps']) ?>"><?= ic('pin') ?>Get directions</a></li></ul></address></div>
    <div class="col-6 col-lg-3"><strong>Pages</strong><ul><?php foreach ([...NAV, ['contact.php', 'Contact']] as [$h, $t]): ?><li><a href="<?= $h ?>"><?= $t ?></a></li><?php endforeach; ?></ul></div>
    <div class="col-6 col-lg-3"><strong>Follow</strong><ul><li><a href="<?= e(BIZ['facebook']) ?>"><?= ic('fb') ?>Facebook</a></li><li><a href="<?= e(BIZ['instagram']) ?>"><?= ic('ig') ?>Instagram</a></li><li><a href="<?= e(BIZ['tiktok']) ?>"><?= ic('flag') ?>TikTok</a></li><li><a href="<?= e(BIZ['channel']) ?>"><?= ic('chat') ?>WhatsApp Channel offers</a></li></ul></div>
    <div class="col-6 col-lg-3"><strong>Talk to us</strong><ul><li><a href="tel:<?= BIZ['telA'] ?>"><?= ic('phone') ?><?= BIZ['phoneA'] ?></a></li><li><a href="tel:<?= BIZ['telB'] ?>"><?= ic('phone') ?><?= BIZ['phoneB'] ?></a></li><li><a href="<?= e(wa()) ?>"><?= ic('chat') ?>WhatsApp <?= BIZ['phoneA'] ?></a></li></ul></div>
  </div>
  <div class="foot__word" aria-hidden="true" data-fit>Top Gear</div>
  <div class="foot__legal"><span>Copyright &copy; 2027 <?= BIZ['legal'] ?>, All Rights Reserved.</span><span>Designed &amp; Developed by <a class="foot__credit" href="https://tdkstudios.com/" target="_blank" rel="noopener">TDK Studios</a>.</span></div>
  </div>
</footer>
<button class="hud" type="button" aria-label="Shift up to the next section">
  <svg class="hud__dial" viewBox="0 0 60 60" aria-hidden="true">
    <circle cx="30" cy="30" r="25" fill="none" stroke="#ffffff26" stroke-width="5" pathLength="100" stroke-dasharray="69.5 100" transform="rotate(145 30 30)"/>
    <circle cx="30" cy="30" r="25" fill="none" stroke="#e3121c" stroke-width="5" pathLength="100" stroke-dasharray="15 100" transform="rotate(280 30 30)"/>
    <g class="hud__needle"><path d="M30 30V9" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/></g>
    <circle cx="30" cy="30" r="3.5" fill="#fff"/>
  </svg>
  <span class="hud__gear">1</span>
</button>
<a class="hud__call" href="tel:<?= BIZ['telA'] ?>"><?= ic('phone') ?>Call</a>
<script src="<?= asset('assets/vendor/bootstrap.bundle.min.js') ?>" defer></script>
<script src="<?= asset('assets/site.js') ?>" defer></script>
</body>
</html>
