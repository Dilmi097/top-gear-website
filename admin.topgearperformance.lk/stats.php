<?php
// Stats: the four cards on the home page. Type the numbers, save, and the website shows them.
require __DIR__ . '/_app.php';
$me = require_login();
$db = tg_db();
$errors = [];

$lines = static fn(string $s): array => array_values(array_unique(array_filter(array_map(static fn($l) => mb_substr(trim($l), 0, 40), preg_split('/\R/', $s)), 'strlen')));

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    check_csrf();
    $q = $db->prepare('REPLACE INTO settings (k, v) VALUES (?, ?)');
    if (post('do', 10) === 'makes') {
        $cars = $lines(post('cars', 3000));
        $bikes = $lines(post('bikes', 3000));
        if (!$cars || !$bikes) $errors[] = 'List at least one car make and one motorcycle make.';
        else {
            $q->execute(['car_makes', json_encode($cars, JSON_UNESCAPED_UNICODE)]);
            $q->execute(['bike_makes', json_encode($bikes, JSON_UNESCAPED_UNICODE)]);
            flash('Make buttons saved.');
            go('stats.php');
        }
    } else {
        $makes = post('stat_makes', 4);
        $bikes = post('stat_bikes', 4);
        $tv = post('trophy_value', 12);
        $tl = post('trophy_label', 80);
        if (!ctype_digit($makes) || !ctype_digit($bikes)) $errors[] = 'The two make numbers must be whole numbers.';
        elseif ((int) $bikes > (int) $makes) $errors[] = 'Superbike makes cannot be more than all makes on the wall.';
        if ($tv === '' || $tl === '') $errors[] = 'Fill in both parts of the trophy card.';
        if (!$errors) {
            $q->execute(['stat_makes', (string) (int) $makes]);
            $q->execute(['stat_bikes', (string) (int) $bikes]);
            $q->execute(['trophy_value', $tv]);
            $q->execute(['trophy_label', $tl]);
            flash('Saved. The home page shows the new numbers now.');
            go('stats.php');
        }
    }
}

$trophy = tg_trophy();
$val = static fn(string $k, string $d) => h($_SERVER['REQUEST_METHOD'] === 'POST' && post('do', 10) !== 'makes' ? post($k, 80) : $d);

layout_start('Stats', 'stats.php');
page_head('Stats', 'The four cards near the top of the home page. Click a number or a line of text, change it, then save.');
if ($errors): ?><div class="alert alert-danger" role="alert"><?= implode('<br>', array_map('h', $errors)) ?></div><?php endif; ?>
<form method="post">
  <?= csrf_field() ?><input type="hidden" name="do" value="stats">
  <div class="editcards">
    <div class="ecard">
      <span class="ecard__tag">Card 1</span>
      <label class="visually-hidden" for="sm">Makes on our wall</label>
      <input class="ecard__num" id="sm" name="stat_makes" inputmode="numeric" pattern="[0-9]*" maxlength="4" required value="<?= $val('stat_makes', (string) tg_stat_makes()) ?>">
      <span class="ecard__fixed">makes on our wall</span>
    </div>
    <div class="ecard ecard--auto">
      <span class="ecard__tag">Card 2 · counts itself</span>
      <span class="ecard__num"><?= tg_service_count() ?></span>
      <span class="ecard__fixed">services under one roof</span>
      <a class="ecard__hint" href="services.php">Changes when you add or hide a service</a>
    </div>
    <div class="ecard">
      <span class="ecard__tag">Card 3</span>
      <label class="visually-hidden" for="tv">Trophy card number</label>
      <input class="ecard__num" id="tv" name="trophy_value" maxlength="12" required value="<?= $val('trophy_value', $trophy['value']) ?>">
      <label class="visually-hidden" for="tl">Trophy card text</label>
      <input class="ecard__text" id="tl" name="trophy_label" maxlength="80" required value="<?= $val('trophy_label', $trophy['label']) ?>">
    </div>
    <div class="ecard">
      <span class="ecard__tag">Card 4</span>
      <label class="visually-hidden" for="sb">Superbike makes on the sign</label>
      <input class="ecard__num" id="sb" name="stat_bikes" inputmode="numeric" pattern="[0-9]*" maxlength="4" required value="<?= $val('stat_bikes', (string) tg_stat_bikes()) ?>">
      <span class="ecard__fixed">superbike makes on the sign</span>
    </div>
  </div>
  <div class="d-flex flex-wrap align-items-center gap-3 mt-3">
    <button class="btn btn-danger btn-lg" type="submit">Save stats</button>
    <span class="muted">The badge chart on the home page follows cards 1 and 4.</span>
  </div>
</form>

<details class="panel mt-4">
  <summary><h2 class="d-inline">Make buttons <span class="count">optional</span></h2></summary>
  <p class="muted mt-2">The make names visitors tap in "Find your badge" and pick in the enquiry form. One per line.</p>
  <form method="post" class="row g-3">
    <?= csrf_field() ?><input type="hidden" name="do" value="makes">
    <div class="col-md-6"><label class="form-label" for="cars">Car makes</label><textarea class="form-control" id="cars" name="cars" rows="10"><?= h(implode("\n", tg_makes('car'))) ?></textarea></div>
    <div class="col-md-6"><label class="form-label" for="bikes">Motorcycle makes</label><textarea class="form-control" id="bikes" name="bikes" rows="10"><?= h(implode("\n", tg_makes('bike'))) ?></textarea></div>
    <div class="col-12"><button class="btn btn-outline-dark" type="submit">Save make buttons</button></div>
  </form>
</details>
<?php layout_end();
