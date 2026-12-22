<?php
// Enquiries sent through the website form, newest first, with any photo the customer added.
require __DIR__ . '/_app.php';
$me = require_login();
$db = tg_db();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    check_csrf();
    $do = post('do', 20);
    if ($do === 'delete') {
        $q = $db->prepare('SELECT photo FROM enquiries WHERE id = ?');
        $q->execute([(int) ($_POST['id'] ?? 0)]);
        tg_delete_upload($q->fetchColumn() ?: null);
        $db->prepare('DELETE FROM enquiries WHERE id = ?')->execute([(int) ($_POST['id'] ?? 0)]);
        flash('Enquiry deleted.');
    } elseif ($do === 'old') {
        $old = $db->query('SELECT id, photo FROM enquiries WHERE created_at < (NOW() - INTERVAL 90 DAY)')->fetchAll();
        foreach ($old as $r) tg_delete_upload($r['photo']);
        $db->exec('DELETE FROM enquiries WHERE created_at < (NOW() - INTERVAL 90 DAY)');
        flash(count($old) . ' enquiries older than 90 days deleted.');
    }
    go('enquiries.php');
}

$page = max(1, (int) ($_GET['p'] ?? 1));
$per = 30;
$total = (int) $db->query('SELECT COUNT(*) FROM enquiries')->fetchColumn();
$q = $db->prepare('SELECT * FROM enquiries ORDER BY id DESC LIMIT ? OFFSET ?');
$q->bindValue(1, $per, PDO::PARAM_INT);
$q->bindValue(2, ($page - 1) * $per, PDO::PARAM_INT);
$q->execute();
$rows = $q->fetchAll();

layout_start('Enquiries', 'enquiries.php');
page_head('Enquiries', $total . ' sent through the website form. The customer\'s WhatsApp message reaches the workshop phone. This list is a record, with any photo they added.',
    $total ? '<form method="post" data-confirm="Delete every enquiry older than 90 days, with its photo?">' . csrf_field() . '<button class="btn btn-outline-secondary" name="do" value="old">Delete older than 90 days</button></form>' : '');
?>
<section class="panel">
  <?php if (!$rows): ?><p class="muted mb-0">No enquiries yet.</p><?php endif; ?>
  <ul class="rows">
    <?php foreach ($rows as $r): ?>
    <li class="rowi<?= $r['photo'] ? ' rowi--img' : '' ?>">
      <?php if ($r['photo']): ?><a href="<?= h(site_url($r['photo'])) ?>" target="_blank" rel="noopener" title="Open the photo"><img src="<?= h(site_url($r['photo'])) ?>" alt="Photo from <?= h($r['name'] ?: 'the customer') ?>" width="64" height="86" loading="lazy"></a><?php endif; ?>
      <div class="rowi__main">
        <strong><?= h($r['name'] ?: 'No name given') ?></strong> <span class="muted"><?= h(date('j M Y, g:i a', strtotime($r['created_at']))) ?></span>
        <p class="mb-1"><?= h(trim($r['make'] . ' ' . $r['model']) ?: 'Vehicle not given') ?><?= $r['service'] ? ' · ' . h($r['service']) : '' ?></p>
        <?php if ($r['note']): ?><p class="note"><?= nl2br(h($r['note'])) ?></p><?php endif; ?>
      </div>
      <div class="acts">
        <form method="post" data-confirm="Delete this enquiry<?= $r['photo'] ? ' and its photo' : '' ?>?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="ib ib--danger" name="do" value="delete" title="Delete"><?= icon('trash') ?><span class="visually-hidden">Delete</span></button></form>
      </div>
    </li>
    <?php endforeach; ?>
  </ul>
  <?php if ($total > $per): ?>
  <nav class="d-flex gap-2 mt-3" aria-label="Pages">
    <?php if ($page > 1): ?><a class="btn btn-outline-secondary" href="?p=<?= $page - 1 ?>">Newer</a><?php endif; ?>
    <?php if ($page * $per < $total): ?><a class="btn btn-outline-secondary" href="?p=<?= $page + 1 ?>">Older</a><?php endif; ?>
  </nav>
  <?php endif; ?>
</section>
<?php layout_end();
