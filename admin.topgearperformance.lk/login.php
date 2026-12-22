<?php
require __DIR__ . '/_app.php';

if (!tg_ready()) go('install.php');
if (admin_user()) go('index.php');

$db = tg_db();
$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    check_csrf();
    $db->exec('DELETE FROM login_attempts WHERE at < (NOW() - INTERVAL 1 DAY)');
    $q = $db->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip_hash = ? AND at > (NOW() - INTERVAL 15 MINUTE)');
    $q->execute([ip_hash()]);
    if ((int) $q->fetchColumn() >= 8) {
        $error = 'Too many attempts. Wait 15 minutes, then try again.';
    } else {
        $q = $db->prepare('SELECT id, username, password_hash FROM admins WHERE username = ?');
        $q->execute([post('username', 60)]);
        $a = $q->fetch();
        if ($a && password_verify((string) ($_POST['password'] ?? ''), $a['password_hash'])) {
            if (password_needs_rehash($a['password_hash'], PASSWORD_DEFAULT)) {
                $db->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([password_hash((string) $_POST['password'], PASSWORD_DEFAULT), $a['id']]);
            }
            $db->prepare('DELETE FROM login_attempts WHERE ip_hash = ?')->execute([ip_hash()]);
            $db->prepare('UPDATE admins SET last_login = NOW() WHERE id = ?')->execute([$a['id']]);
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $a['id'];
            $_SESSION['admin_name'] = $a['username'];
            $_SESSION['seen'] = time();
            go('index.php');
        }
        $db->prepare('INSERT INTO login_attempts (ip_hash) VALUES (?)')->execute([ip_hash()]);
        $error = 'That username and password do not match.';
    }
}

layout_start('Log in', '', true);
?>
<div class="login">
  <img class="login__logo" src="<?= asset_v('assets/logo.webp') ?>" width="200" height="70" alt="Top Gear Performance">
  <h1>Dashboard</h1>
  <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= h($error) ?></div><?php endif; ?>
  <form method="post" class="vstack gap-3">
    <?= csrf_field() ?>
    <div><label class="form-label" for="u">Username</label><input class="form-control" id="u" name="username" required autocomplete="username" autofocus value="<?= h(post('username', 60)) ?>"></div>
    <div><label class="form-label" for="p">Password</label><input class="form-control" id="p" name="password" type="password" required autocomplete="current-password"></div>
    <button class="btn btn-danger w-100" type="submit">Log in</button>
  </form>
</div>
<?php layout_end(true);
