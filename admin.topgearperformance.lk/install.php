<?php
// One-time setup: creates the tables, adds the website's current content, and creates the first admin login.
// After the first admin exists, this page only says that setup is done.
require __DIR__ . '/_app.php';

$db = tg_db();
$error = '';
$installed = false;
if ($db) {
    try {
        $installed = (int) $db->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0;
    } catch (Throwable) {
        $installed = false;
    }
}

if ($db && !$installed && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    check_csrf();
    $user = post('username', 60);
    $pass = (string) ($_POST['password'] ?? '');
    $pass2 = (string) ($_POST['password2'] ?? '');
    if (!preg_match('/^[A-Za-z0-9._@-]{3,60}$/', $user)) $error = 'Use 3 to 60 letters, numbers, dots, dashes or @ for the username.';
    elseif (strlen($pass) < 8) $error = 'Use at least 8 characters for the password.';
    elseif ($pass !== $pass2) $error = 'The two passwords do not match.';
    else {
        tg_install_schema($db);
        tg_seed($db);
        $db->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)')->execute([$user, password_hash($pass, PASSWORD_DEFAULT)]);
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $db->lastInsertId();
        $_SESSION['admin_name'] = $user;
        $_SESSION['seen'] = time();
        flash('Setup complete. The website now reads its services, work and stats from this dashboard.');
        go('index.php');
    }
}

layout_start('Set up', '', true);
?>
<div class="login">
  <img class="login__logo" src="<?= asset_v('assets/logo.webp') ?>" width="200" height="70" alt="Top Gear Performance">
  <h1>Set up the dashboard</h1>
  <?php if (!$db): ?>
    <div class="alert alert-danger">The database could not be reached. Check the details in <code>topgear-private/config.php</code>, then reload this page.</div>
  <?php elseif ($installed): ?>
    <p>Setup is already done.</p>
    <a class="btn btn-danger w-100" href="login.php">Go to login</a>
  <?php else: ?>
    <p>This creates the database tables, copies in the website's current services, work and stats, and creates your login.</p>
    <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= h($error) ?></div><?php endif; ?>
    <form method="post" class="vstack gap-3">
      <?= csrf_field() ?>
      <div><label class="form-label" for="u">Username</label><input class="form-control" id="u" name="username" required autocomplete="username" value="<?= h(post('username', 60)) ?>"></div>
      <div><label class="form-label" for="p">Password</label><input class="form-control" id="p" name="password" type="password" required minlength="8" autocomplete="new-password"><div class="form-text">At least 8 characters.</div></div>
      <div><label class="form-label" for="p2">Password again</label><input class="form-control" id="p2" name="password2" type="password" required minlength="8" autocomplete="new-password"></div>
      <button class="btn btn-danger w-100" type="submit">Set up</button>
    </form>
  <?php endif; ?>
</div>
<?php layout_end(true);
