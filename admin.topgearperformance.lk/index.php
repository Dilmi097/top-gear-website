<?php
// Dashboard home: what is live, the latest enquiries, and quick links.
require __DIR__ . '/_app.php';
$me = require_login();
$db = tg_db();

$services = (int) $db->query('SELECT COUNT(*) FROM services WHERE is_active = 1')->fetchColumn();
$works = (int) $db->query('SELECT COUNT(*) FROM works WHERE is_active = 1')->fetchColumn();
$home = (int) $db->query('SELECT COUNT(*) FROM works WHERE featured_order IS NOT NULL')->fetchColumn();
$week = (int) $db->query('SELECT COUNT(*) FROM enquiries WHERE created_at > (NOW() - INTERVAL 7 DAY)')->fetchColumn();
$latest = $db->query('SELECT * FROM enquiries ORDER BY id DESC LIMIT 5')->fetchAll();

layout_start('Dashboard', 'index.php');
page_head('Hello, ' . $me['username'], 'Everything you change here shows on the website as soon as you save.');
?>
<div class="statgrid">
  <a class="stat stat--link" href="services.php"><b><?= $services ?></b><span>services live</span></a>
  <a class="stat stat--link" href="work.php"><b><?= $works ?></b><span>jobs on the Work page</span></a>
  <a class="stat stat--link" href="work.php"><b><?= $home ?>/7</b><span>jobs on the home page</span></a>
  <a class="stat stat--link" href="enquiries.php"><b><?= $week ?></b><span>enquiries this week</span></a>
</div>
<div class="row g-4">
  <div class="col-lg-5">
    <section class="panel h-100">
      <h2>Quick add</h2>
      <div class="vstack gap-2">
        <a class="btn btn-danger btn-lg text-start" href="services.php#form"><?= icon('plus') ?>Add a service</a>
        <a class="btn btn-dark btn-lg text-start" href="work.php?new=1#form"><?= icon('plus') ?>Add a job</a>
        <a class="btn btn-outline-dark btn-lg text-start" href="stats.php"><?= icon('chart') ?>Edit stats</a>
      </div>
    </section>
  </div>
  <div class="col-lg-7">
    <section class="panel h-100">
      <h2>Latest enquiries <a class="count" href="enquiries.php">See all</a></h2>
      <?php if (!$latest): ?><p class="muted mb-0">No enquiries yet. They appear here when someone sends the website form.</p><?php endif; ?>
      <ul class="rows">
        <?php foreach ($latest as $r): ?>
        <li class="rowi"><div class="rowi__main"><strong><?= h($r['name'] ?: 'No name given') ?></strong> <span class="muted"><?= h(date('j M, g:i a', strtotime($r['created_at']))) ?></span><p class="mb-0"><?= h(trim($r['make'] . ' ' . $r['model']) ?: 'Vehicle not given') ?><?= $r['service'] ? ' · ' . h($r['service']) : '' ?><?= $r['photo'] ? ' · photo' : '' ?></p></div></li>
        <?php endforeach; ?>
      </ul>
    </section>
  </div>
</div>
<?php layout_end();
