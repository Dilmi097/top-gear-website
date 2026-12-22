<?php
// Work: add jobs with a photo and reel, choose the seven shown on the home page, edit, hide, reorder and delete.
require __DIR__ . '/_app.php';
$me = require_login();
$db = tg_db();

const HOME_MAX = 7;
const FOCUS_OPTIONS = ['50% 20%' => 'Top of the photo', '50% 50%' => 'Middle', '50% 80%' => 'Bottom of the photo'];

$errors = [];
$blank = ['id' => 0, 'kind' => 'car', 'title' => '', 'tab_label' => '', 'description' => '', 'checklist' => '', 'reel_url' => '', 'image_alt' => '', 'focus' => '50% 50%', 'image' => '', 'featured_order' => null];
$form = $blank;

function featured_count(PDO $db): int { return (int) $db->query('SELECT COUNT(*) FROM works WHERE featured_order IS NOT NULL')->fetchColumn(); }

// Renumbers the home page line-up 1, 2, 3 … so there are no gaps.
function compact_featured(PDO $db): void {
    $ids = $db->query('SELECT id FROM works WHERE featured_order IS NOT NULL ORDER BY featured_order, id')->fetchAll(PDO::FETCH_COLUMN);
    $u = $db->prepare('UPDATE works SET featured_order = ? WHERE id = ?');
    foreach ($ids as $n => $id) $u->execute([$n + 1, $id]);
}

// Takes a job off the home page and returns the position it held, so a new job can take that place.
function free_slot(PDO $db, int $replaceId): ?int {
    $q = $db->prepare('SELECT featured_order FROM works WHERE id = ? AND featured_order IS NOT NULL');
    $q->execute([$replaceId]);
    $slot = $q->fetchColumn();
    if ($slot === false) return null;
    $db->prepare('UPDATE works SET featured_order = NULL WHERE id = ?')->execute([$replaceId]);
    return (int) $slot;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    check_csrf();
    $do = post('do', 20);
    $id = (int) ($_POST['id'] ?? 0);

    if ($do === 'save') {
        $old = null;
        if ($id) { $q = $db->prepare('SELECT * FROM works WHERE id = ?'); $q->execute([$id]); $old = $q->fetch() ?: null; }
        $form = [
            'id' => $id, 'kind' => post('kind', 10) === 'bike' ? 'bike' : 'car', 'title' => post('title', 120),
            'tab_label' => post('tab_label', 40), 'description' => post('description', 2000), 'checklist' => post('checklist', 1500),
            'reel_url' => post('reel_url', 255), 'image_alt' => post('image_alt', 200),
            'focus' => isset(FOCUS_OPTIONS[post('focus', 20)]) ? post('focus', 20) : '50% 50%',
            'image' => $old['image'] ?? '', 'featured_order' => $old['featured_order'] ?? null,
        ];
        $wantHome = !empty($_POST['home']);
        if (mb_strlen($form['title']) < 2) $errors[] = 'Add a name for the job.';
        if (mb_strlen($form['description']) < 10) $errors[] = 'Add a description of at least a sentence.';
        if ($form['reel_url'] !== '' && (!filter_var($form['reel_url'], FILTER_VALIDATE_URL) || !str_starts_with($form['reel_url'], 'https://'))) $errors[] = 'The reel link must be a full https:// link, such as a Facebook, Instagram, TikTok or YouTube address.';
        $hasFile = isset($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        if (!$id && !$hasFile) $errors[] = 'Add a photo of the job.';
        $replaceId = (int) ($_POST['replace_id'] ?? 0);
        $full = $wantHome && $form['featured_order'] === null && featured_count($db) >= HOME_MAX;
        if ($full && !$replaceId) $errors[] = 'The home page already shows ' . HOME_MAX . ' jobs. Turn on "Show on the home page" again and pick the job this one replaces.';

        $newImage = null;
        if (!$errors && $hasFile) {
            try { $newImage = tg_save_image($_FILES['image'], 'uploads/work', 1080, 80); }
            catch (RuntimeException $e) { $errors[] = $e->getMessage(); }
        }

        if (!$errors) {
            $tab = $form['tab_label'] !== '' ? $form['tab_label'] : mb_strimwidth($form['title'], 0, 20, '');
            $slot = $full ? free_slot($db, $replaceId) : null;
            $featured = $wantHome ? ($form['featured_order'] ?? $slot ?? featured_count($db) + 1) : null;
            $image = $newImage ?? $form['image'];
            if ($id) {
                $db->prepare('UPDATE works SET kind = ?, icon = ?, tab_label = ?, title = ?, image = ?, focus = ?, reel_url = ?, image_alt = ?, description = ?, checklist = ?, featured_order = ? WHERE id = ?')
                    ->execute([$form['kind'], $old['icon'] ?? null, $tab, $form['title'], $image, $form['focus'], $form['reel_url'], $form['image_alt'], $form['description'], $form['checklist'], $featured, $id]);
                if ($newImage && $old) tg_delete_upload($old['image']);
                flash('Saved "' . $form['title'] . '". The website shows the change now.');
            } else {
                $sort = (int) $db->query('SELECT COALESCE(MIN(sort_order), 10) - 10 FROM works')->fetchColumn();
                $db->prepare('INSERT INTO works (slug, kind, icon, tab_label, title, image, focus, reel_url, image_alt, description, checklist, featured_order, sort_order) VALUES (?, ?, NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
                    ->execute([tg_slug($form['title'], 'works'), $form['kind'], $tab, $form['title'], $image, $form['focus'], $form['reel_url'], $form['image_alt'], $form['description'], $form['checklist'], $featured, $sort]);
                flash('Added "' . $form['title'] . '" to the Work page' . ($featured ? ' and the home page' : '') . '.');
            }
            compact_featured($db);
            go('work.php');
        }
        if ($newImage) tg_delete_upload($newImage);
    } elseif ($do === 'swap' && $id) {
        $slot = free_slot($db, (int) ($_POST['replace_id'] ?? 0));
        if ($slot === null) {
            flash('Pick the job to take off the home page.', 'error');
        } else {
            $db->prepare('UPDATE works SET featured_order = ?, is_active = 1 WHERE id = ?')->execute([$slot, $id]);
            flash('Swapped. The home page shows the new job in that place now.');
        }
        compact_featured($db);
        go('work.php');
    } elseif ($do === 'home' && $id) {
        $q = $db->prepare('SELECT featured_order FROM works WHERE id = ?'); $q->execute([$id]);
        $cur = $q->fetchColumn();
        if ($cur !== null && $cur !== false) {
            $db->prepare('UPDATE works SET featured_order = NULL WHERE id = ?')->execute([$id]);
            flash('Taken off the home page.');
        } elseif (featured_count($db) >= HOME_MAX) {
            flash('The home page already shows ' . HOME_MAX . ' jobs. Take one off first.', 'error');
        } else {
            $db->prepare('UPDATE works SET featured_order = ?, is_active = 1 WHERE id = ?')->execute([featured_count($db) + 1, $id]);
            flash('Added to the home page.');
        }
        compact_featured($db);
        go('work.php');
    } elseif (($do === 'hup' || $do === 'hdown') && $id) {
        $ids = array_map('intval', $db->query('SELECT id FROM works WHERE featured_order IS NOT NULL ORDER BY featured_order, id')->fetchAll(PDO::FETCH_COLUMN));
        $i = array_search($id, $ids, true); $j = $do === 'hup' ? $i - 1 : $i + 1;
        if ($i !== false && isset($ids[$j])) { [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]]; $u = $db->prepare('UPDATE works SET featured_order = ? WHERE id = ?'); foreach ($ids as $n => $wid) $u->execute([$n + 1, $wid]); }
        go('work.php');
    } elseif (($do === 'up' || $do === 'down') && $id) {
        $ids = array_map('intval', $db->query('SELECT id FROM works ORDER BY sort_order, id DESC')->fetchAll(PDO::FETCH_COLUMN));
        $i = array_search($id, $ids, true); $j = $do === 'up' ? $i - 1 : $i + 1;
        if ($i !== false && isset($ids[$j])) { [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]]; $u = $db->prepare('UPDATE works SET sort_order = ? WHERE id = ?'); foreach ($ids as $n => $wid) $u->execute([($n + 1) * 10, $wid]); }
        go('work.php#w' . $id);
    } elseif ($do === 'toggle' && $id) {
        $db->prepare('UPDATE works SET is_active = 1 - is_active, featured_order = IF(is_active = 0, NULL, featured_order) WHERE id = ?')->execute([$id]);   // MySQL applies the first change before this check, so a hidden job leaves the home page
        compact_featured($db);
        flash('Updated.');
        go('work.php');
    } elseif ($do === 'delete' && $id) {
        $q = $db->prepare('SELECT title, image FROM works WHERE id = ?'); $q->execute([$id]);
        if ($row = $q->fetch()) {
            $db->prepare('DELETE FROM works WHERE id = ?')->execute([$id]);
            tg_delete_upload($row['image']);
            compact_featured($db);
            flash('Deleted "' . $row['title'] . '".');
        }
        go('work.php');
    }
}

if (isset($_GET['edit']) && !$errors) {
    $q = $db->prepare('SELECT * FROM works WHERE id = ?');
    $q->execute([(int) $_GET['edit']]);
    if ($row = $q->fetch()) $form = $row + $blank;
}
if (isset($_GET['new'])) $form = $blank;

$rows = $db->query('SELECT * FROM works ORDER BY sort_order, id DESC')->fetchAll();
$home = array_values(array_filter($rows, static fn($r) => $r['featured_order'] !== null));
usort($home, static fn($a, $b) => $a['featured_order'] <=> $b['featured_order']);
$editing = (int) $form['id'] > 0;
$showForm = $editing || isset($_GET['new']) || $errors;

layout_start('Work', 'work.php');
page_head('Work', count($rows) . ' jobs. New jobs appear first on the Work page. Pick up to ' . HOME_MAX . ' for the "Fresh from the bay" section on the home page.', $showForm ? '' : '<a class="btn btn-danger" href="work.php?new=1#form">' . icon('plus') . 'Add a job</a>');

if ($showForm): ?>
<section class="panel" id="form">
  <h2><?= $editing ? 'Edit job' : 'Add a job' ?></h2>
  <?php if ($errors): ?><div class="alert alert-danger" role="alert"><?= implode('<br>', array_map('h', $errors)) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="row g-3">
    <?= csrf_field() ?><input type="hidden" name="do" value="save"><input type="hidden" name="id" value="<?= (int) $form['id'] ?>">
    <div class="col-12">
      <span class="form-label d-block">Car or motorbike</span>
      <div class="seg seg--2">
        <input class="btn-check" type="radio" name="kind" id="k-car" value="car"<?= $form['kind'] !== 'bike' ? ' checked' : '' ?>><label class="btn" for="k-car">Car</label>
        <input class="btn-check" type="radio" name="kind" id="k-bike" value="bike"<?= $form['kind'] === 'bike' ? ' checked' : '' ?>><label class="btn" for="k-bike">Motorbike</label>
      </div>
    </div>
    <div class="col-md-8"><label class="form-label" for="t">Job name</label><input class="form-control" id="t" name="title" maxlength="120" required value="<?= h($form['title']) ?>" placeholder="e.g. Ducati Panigale service"></div>
    <div class="col-md-4"><label class="form-label" for="tab">Short name <span class="muted">optional</span></label><input class="form-control" id="tab" name="tab_label" maxlength="40" value="<?= h($form['tab_label']) ?>" placeholder="e.g. Panigale"><div class="form-text">Used on the home page buttons.</div></div>
    <div class="col-md-6">
      <label class="form-label" for="img">Photo<?= $editing ? ' <span class="muted">leave empty to keep the current one</span>' : '' ?></label>
      <input class="form-control" id="img" name="image" type="file" accept="image/jpeg,image/png,image/webp"<?= $editing ? '' : ' required' ?> data-preview="#prev">
      <div class="form-text">JPG, PNG or WebP, up to 12 MB. A tall phone photo works best.</div>
    </div>
    <div class="col-md-3"><label class="form-label" for="focus">Keep in frame</label><select class="form-select" id="focus" name="focus"><?php foreach (FOCUS_OPTIONS as $v => $l): ?><option value="<?= $v ?>"<?= ($form['focus'] ?: '50% 50%') === $v ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></div>
    <div class="col-md-3"><div class="thumb"><img id="prev" src="<?= $form['image'] ? h(site_url($form['image'])) : '' ?>" alt=""<?= $form['image'] ? '' : ' hidden' ?>></div></div>
    <div class="col-12"><label class="form-label" for="d">Description</label><textarea class="form-control" id="d" name="description" rows="4" maxlength="2000" required placeholder="What came in, what was done and the result."><?= h($form['description']) ?></textarea></div>
    <div class="col-md-6"><label class="form-label" for="cl">What was done <span class="muted">optional, one item per line</span></label><textarea class="form-control" id="cl" name="checklist" rows="4" maxlength="1500" placeholder="Front shock mounts&#10;Complete inspection and final check"><?= h($form['checklist']) ?></textarea></div>
    <div class="col-md-6 vstack gap-3">
      <div><label class="form-label" for="r">Project reel link <span class="muted">optional</span></label><input class="form-control" id="r" name="reel_url" type="url" maxlength="255" value="<?= h($form['reel_url']) ?>" placeholder="https://www.facebook.com/reel/…"></div>
      <div><label class="form-label" for="alt">Photo description <span class="muted">optional</span></label><input class="form-control" id="alt" name="image_alt" maxlength="200" value="<?= h($form['image_alt']) ?>" placeholder="e.g. Red Ducati on a paddock stand in the workshop"><div class="form-text">Read out to blind visitors and used by Google.</div></div>
    </div>
    <div class="col-12">
      <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="home" name="home" value="1"<?= $form['featured_order'] !== null ? ' checked' : '' ?><?= $form['featured_order'] === null && count($home) >= HOME_MAX ? ' data-full="1"' : '' ?>><label class="form-check-label" for="home">Show on the home page (<?= count($home) ?> of <?= HOME_MAX ?> used)</label></div>
      <input type="hidden" name="replace_id" id="replace_id" value="">
      <p class="replace-note" id="replace-note" hidden></p>
    </div>
    <div class="col-12 d-flex gap-2"><button class="btn btn-danger" type="submit"><?= $editing ? 'Save changes' : 'Add job' ?></button><a class="btn btn-outline-secondary" href="work.php">Cancel</a></div>
  </form>
</section>
<?php endif; ?>

<section class="panel">
  <h2>Home page line-up <span class="count"><?= count($home) ?> of <?= HOME_MAX ?></span></h2>
  <p class="muted">These jobs appear, in this order, in "Fresh from the bay" on the home page. <?= $home ? '' : 'None picked, so the newest ' . HOME_MAX . ' jobs show.' ?></p>
  <ol class="lineup">
    <?php foreach ($home as $n => $r): ?>
    <li>
      <img src="<?= h(site_url($r['image'])) ?>" alt="" width="48" height="64" data-focus="<?= h($r['focus'] ?: '50% 50%') ?>">
      <span><strong><?= h($r['tab_label']) ?></strong><small><?= h($r['title']) ?></small></span>
      <form method="post" class="acts"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="ib" name="do" value="hup" title="Move left" <?= $n === 0 ? 'disabled' : '' ?>><?= icon('up') ?><span class="visually-hidden">Earlier</span></button><button class="ib" name="do" value="hdown" title="Move right" <?= $n === count($home) - 1 ? 'disabled' : '' ?>><?= icon('down') ?><span class="visually-hidden">Later</span></button><button class="ib" name="do" value="home" title="Take off the home page"><?= icon('star') ?><span class="visually-hidden">Take off the home page</span></button></form>
    </li>
    <?php endforeach; ?>
  </ol>
</section>

<section class="panel">
  <h2>All jobs <span class="count"><?= count(array_filter($rows, static fn($r) => $r['is_active'])) ?> live</span></h2>
  <ul class="rows">
    <?php foreach ($rows as $n => $r): $on = $r['featured_order'] !== null; ?>
    <li class="rowi rowi--img<?= $r['is_active'] ? '' : ' is-off' ?>" id="w<?= (int) $r['id'] ?>">
      <img src="<?= h(site_url($r['image'])) ?>" alt="" width="64" height="86" loading="lazy" data-focus="<?= h($r['focus'] ?: '50% 50%') ?>">
      <div class="rowi__main">
        <strong><?= h($r['title']) ?></strong>
        <span class="badge <?= $r['kind'] === 'bike' ? 'text-bg-dark' : 'text-bg-light' ?>"><?= $r['kind'] === 'bike' ? 'Motorbike' : 'Car' ?></span>
        <?= $on ? '<span class="badge text-bg-danger">Home #' . (int) $r['featured_order'] . '</span>' : '' ?>
        <?= $r['is_active'] ? '' : '<span class="badge text-bg-secondary">Hidden</span>' ?>
        <?= $r['reel_url'] ? '<span class="badge text-bg-light">Reel</span>' : '' ?>
        <p><?= h(mb_strimwidth($r['description'], 0, 130, '…')) ?></p>
      </div>
      <div class="acts">
        <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="ib<?= $on ? ' ib--on' : '' ?>" name="do" value="home"<?= !$on && count($home) >= HOME_MAX ? ' type="button" data-swap="' . (int) $r['id'] . '" data-swap-name="' . h($r['title']) . '"' : '' ?> title="<?= $on ? 'Take off the home page' : 'Show on the home page' ?>"><?= icon('star') ?><span class="visually-hidden"><?= $on ? 'Take off the home page' : 'Show on the home page' ?></span></button><button class="ib" name="do" value="up" title="Move up" <?= $n === 0 ? 'disabled' : '' ?>><?= icon('up') ?><span class="visually-hidden">Move up</span></button><button class="ib" name="do" value="down" title="Move down" <?= $n === count($rows) - 1 ? 'disabled' : '' ?>><?= icon('down') ?><span class="visually-hidden">Move down</span></button><button class="ib" name="do" value="toggle" title="<?= $r['is_active'] ? 'Hide from website' : 'Show on website' ?>"><?= icon($r['is_active'] ? 'eye' : 'eyeoff') ?><span class="visually-hidden"><?= $r['is_active'] ? 'Hide' : 'Show' ?></span></button></form>
        <a class="ib" href="work.php?edit=<?= (int) $r['id'] ?>#form" title="Edit"><?= icon('edit') ?><span class="visually-hidden">Edit <?= h($r['title']) ?></span></a>
        <form method="post" data-confirm="Delete &quot;<?= h($r['title']) ?>&quot; and its photo? This cannot be undone. Use the eye button instead to hide it."><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="ib ib--danger" name="do" value="delete" title="Delete"><?= icon('trash') ?><span class="visually-hidden">Delete <?= h($r['title']) ?></span></button></form>
      </div>
    </li>
    <?php endforeach; ?>
  </ul>
</section>
<div class="modal fade" id="swap" tabindex="-1" aria-labelledby="swap-h" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <form class="modal-content" method="post" id="swap-form">
      <?= csrf_field() ?><input type="hidden" name="do" value="swap"><input type="hidden" name="id" id="swap-id" value="">
      <div class="modal-header"><h2 class="modal-title" id="swap-h">The home page is full</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cancel"></button></div>
      <div class="modal-body">
        <p>It shows <?= HOME_MAX ?> jobs. Pick the one <strong id="swap-new">this job</strong> replaces. It takes that job's place, and the job you pick stays on the Work page.</p>
        <div class="pick">
          <?php foreach ($home as $n => $r): ?>
          <input class="btn-check" type="radio" name="replace_id" id="rp-<?= (int) $r['id'] ?>" value="<?= (int) $r['id'] ?>" data-name="<?= h($r['title']) ?>" required>
          <label for="rp-<?= (int) $r['id'] ?>"><b><?= $n + 1 ?></b><img src="<?= h(site_url($r['image'])) ?>" alt="" width="44" height="58" data-focus="<?= h($r['focus'] ?: '50% 50%') ?>"><span><strong><?= h($r['tab_label']) ?></strong><small><?= h($r['title']) ?></small></span></label>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-danger">Replace</button></div>
    </form>
  </div>
</div>
<?php layout_end();
