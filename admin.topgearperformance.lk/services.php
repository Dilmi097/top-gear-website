<?php
// Services: add, edit, hide, reorder and delete. Every change shows on the website straight away:
// the Services page, the home page lists and counts, the enquiry form options, the charts and the search data.
require __DIR__ . '/_app.php';
$me = require_login();
$db = tg_db();

$errors = [];
$form = ['id' => 0, 'category' => 'running', 'name' => '', 'description' => ''];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    check_csrf();
    $do = post('do', 20);
    $id = (int) ($_POST['id'] ?? 0);

    if ($do === 'save') {
        $form = ['id' => $id, 'category' => post('category', 20), 'name' => post('name', 120), 'description' => post('description', 1200)];
        if (!isset(TG_CATEGORIES[$form['category']])) $errors[] = 'Choose a category.';
        if (mb_strlen($form['name']) < 2) $errors[] = 'Add a service name.';
        if (mb_strlen($form['description']) < 10) $errors[] = 'Add a description of at least a sentence.';
        if (!$errors) {
            if ($id) {
                $q = $db->prepare('SELECT category FROM services WHERE id = ?');
                $q->execute([$id]);
                if ($q->fetchColumn() !== $form['category']) {
                    // Moved to another category: it goes to the end of that list.
                    $m = $db->prepare('SELECT COALESCE(MAX(sort_order), 0) + 10 FROM services WHERE category = ?');
                    $m->execute([$form['category']]);
                    $db->prepare('UPDATE services SET sort_order = ? WHERE id = ?')->execute([(int) $m->fetchColumn(), $id]);
                }
                $db->prepare('UPDATE services SET category = ?, name = ?, description = ? WHERE id = ?')->execute([$form['category'], $form['name'], $form['description'], $id]);
                flash('Saved "' . $form['name'] . '". The website shows the change now.');
            } else {
                $q = $db->prepare('SELECT COALESCE(MAX(sort_order), 0) + 10 FROM services WHERE category = ?');
                $q->execute([$form['category']]);
                $db->prepare('INSERT INTO services (slug, category, icon, name, description, sort_order) VALUES (?, ?, ?, ?, ?, ?)')
                    ->execute([tg_slug($form['name'], 'services'), $form['category'], TG_NEW_SERVICE_ICON, $form['name'], $form['description'], (int) $q->fetchColumn()]);
                flash('Added "' . $form['name'] . '" to ' . TG_CATEGORIES[$form['category']]['name'] . '. It is live on the website now.');
            }
            go('services.php');
        }
    } elseif ($do === 'toggle' && $id) {
        $db->prepare('UPDATE services SET is_active = 1 - is_active WHERE id = ?')->execute([$id]);
        flash('Updated.');
        go('services.php');
    } elseif ($do === 'delete' && $id) {
        $q = $db->prepare('SELECT name FROM services WHERE id = ?');
        $q->execute([$id]);
        $db->prepare('DELETE FROM services WHERE id = ?')->execute([$id]);
        flash('Deleted "' . ($q->fetchColumn() ?: 'service') . '".');
        go('services.php');
    } elseif (($do === 'up' || $do === 'down') && $id) {
        $q = $db->prepare('SELECT id, category, sort_order FROM services WHERE id = ?');
        $q->execute([$id]);
        $row = $q->fetch();
        if ($row) {
            $all = $db->prepare('SELECT id FROM services WHERE category = ? ORDER BY sort_order, id');
            $all->execute([$row['category']]);
            $ids = array_map('intval', $all->fetchAll(PDO::FETCH_COLUMN));
            $i = array_search((int) $id, $ids, true);
            $j = $do === 'up' ? $i - 1 : $i + 1;
            if ($i !== false && isset($ids[$j])) {
                [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
                $u = $db->prepare('UPDATE services SET sort_order = ? WHERE id = ?');
                foreach ($ids as $n => $sid) $u->execute([($n + 1) * 10, $sid]);
            }
        }
        go('services.php#s' . $id);
    }
}

if (isset($_GET['edit']) && !$errors) {
    $q = $db->prepare('SELECT id, category, name, description FROM services WHERE id = ?');
    $q->execute([(int) $_GET['edit']]);
    if ($row = $q->fetch()) $form = $row;
}

$rows = $db->query('SELECT * FROM services ORDER BY sort_order, id')->fetchAll();
$by = [];
foreach ($rows as $r) $by[$r['category']][] = $r;
$live = count(array_filter($rows, static fn($r) => $r['is_active']));

layout_start('Services', 'services.php');
page_head('Services', $live . ' live on the website. New services get the settings icon, and appear on the Services page, the home page lists, the enquiry form and the charts as soon as you save.');
?>
<div class="row g-4">
  <div class="col-xl-5 order-xl-2">
    <section class="panel sticky-xl" id="form">
      <h2><?= $form['id'] ? 'Edit service' : 'Add a service' ?></h2>
      <?php if ($errors): ?><div class="alert alert-danger" role="alert"><?= implode('<br>', array_map('h', $errors)) ?></div><?php endif; ?>
      <form method="post" class="vstack gap-3">
        <?= csrf_field() ?><input type="hidden" name="do" value="save"><input type="hidden" name="id" value="<?= (int) $form['id'] ?>">
        <fieldset>
          <legend class="form-label">Category</legend>
          <div class="seg">
            <?php foreach (TG_CATEGORIES as $key => $c): ?>
            <input class="btn-check" type="radio" name="category" id="c-<?= $key ?>" value="<?= $key ?>"<?= $form['category'] === $key ? ' checked' : '' ?>>
            <label class="btn" for="c-<?= $key ?>"><?= h($c['name']) ?></label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <div><label class="form-label" for="name">Service name</label><input class="form-control" id="name" name="name" maxlength="120" required value="<?= h($form['name']) ?>" placeholder="e.g. Wheel alignment"></div>
        <div><label class="form-label" for="desc">Description</label><textarea class="form-control" id="desc" name="description" rows="5" maxlength="1200" required placeholder="What the service is, and how a customer should start."><?= h($form['description']) ?></textarea><div class="form-text">Shown on the Services page. Two or three plain sentences work best.</div></div>
        <div class="d-flex gap-2">
          <button class="btn btn-danger flex-grow-1" type="submit"><?= $form['id'] ? 'Save changes' : 'Add service' ?></button>
          <?php if ($form['id']): ?><a class="btn btn-outline-secondary" href="services.php">Cancel</a><?php endif; ?>
        </div>
      </form>
    </section>
  </div>
  <div class="col-xl-7 order-xl-1">
    <?php foreach (TG_CATEGORIES as $key => $c): $list = $by[$key] ?? []; ?>
    <section class="panel">
      <h2><?= h($c['name']) ?> <span class="count"><?= count(array_filter($list, static fn($r) => $r['is_active'])) ?> live</span></h2>
      <?php if (!$list): ?><p class="muted">No services in this category yet.</p><?php endif; ?>
      <ul class="rows">
        <?php foreach ($list as $n => $r): ?>
        <li class="rowi<?= $r['is_active'] ? '' : ' is-off' ?>" id="s<?= (int) $r['id'] ?>">
          <div class="rowi__main">
            <strong><?= h($r['name']) ?></strong><?= $r['is_active'] ? '' : ' <span class="badge text-bg-secondary">Hidden</span>' ?>
            <p><?= h(mb_strimwidth($r['description'], 0, 140, '…')) ?></p>
          </div>
          <div class="acts">
            <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="ib" name="do" value="up" title="Move up" <?= $n === 0 ? 'disabled' : '' ?>><?= icon('up') ?><span class="visually-hidden">Move up</span></button><button class="ib" name="do" value="down" title="Move down" <?= $n === count($list) - 1 ? 'disabled' : '' ?>><?= icon('down') ?><span class="visually-hidden">Move down</span></button><button class="ib" name="do" value="toggle" title="<?= $r['is_active'] ? 'Hide from website' : 'Show on website' ?>"><?= icon($r['is_active'] ? 'eye' : 'eyeoff') ?><span class="visually-hidden"><?= $r['is_active'] ? 'Hide' : 'Show' ?></span></button></form>
            <a class="ib" href="services.php?edit=<?= (int) $r['id'] ?>#form" title="Edit"><?= icon('edit') ?><span class="visually-hidden">Edit <?= h($r['name']) ?></span></a>
            <form method="post" data-confirm="Delete &quot;<?= h($r['name']) ?>&quot;? This cannot be undone. Use the eye button instead to hide it."><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="ib ib--danger" name="do" value="delete" title="Delete"><?= icon('trash') ?><span class="visually-hidden">Delete <?= h($r['name']) ?></span></button></form>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>
    </section>
    <?php endforeach; ?>
  </div>
</div>
<?php layout_end();
