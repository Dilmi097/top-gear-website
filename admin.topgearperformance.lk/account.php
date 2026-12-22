<?php
// Account: change the password, and add a login for someone else at the workshop.
require __DIR__ . '/_app.php';
$me = require_login();
$db = tg_db();
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    check_csrf();
    $do = post('do', 20);
    if ($do === 'password') {
        $q = $db->prepare('SELECT password_hash FROM admins WHERE id = ?');
        $q->execute([$me['id']]);
        $new = (string) ($_POST['new'] ?? '');
        if (!password_verify((string) ($_POST['current'] ?? ''), (string) $q->fetchColumn())) $errors[] = 'Your current password is not right.';
        elseif (strlen($new) < 8) $errors[] = 'Use at least 8 characters for the new password.';
        elseif ($new !== (string) ($_POST['new2'] ?? '')) $errors[] = 'The two new passwords do not match.';
        else {
            $db->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $me['id']]);
            session_regenerate_id(true);
            flash('Password changed.');
            go('account.php');
        }
    } elseif ($do === 'add') {
        $user = post('username', 60);
        $pass = (string) ($_POST['password'] ?? '');
        if (!preg_match('/^[A-Za-z0-9._@-]{3,60}$/', $user)) $errors[] = 'Use 3 to 60 letters, numbers, dots, dashes or @ for the username.';
        elseif (strlen($pass) < 8) $errors[] = 'Use at least 8 characters for the password.';
        else {
            try {
                $db->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)')->execute([$user, password_hash($pass, PASSWORD_DEFAULT)]);
                flash('Login added for ' . $user . '.');
                go('account.php');
            } catch (PDOException) {
                $errors[] = 'That username is already taken.';
            }
        }
    } elseif ($do === 'remove') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id === $me['id']) $errors[] = 'You cannot remove your own login while using it.';
        else { $db->prepare('DELETE FROM admins WHERE id = ?')->execute([$id]); flash('Login removed.'); go('account.php'); }
    }
}

$admins = $db->query('SELECT id, username, last_login FROM admins ORDER BY id')->fetchAll();

layout_start('Account', 'account.php');
page_head('Account', 'Signed in as ' . h($me['username']) . '. You are signed out after two hours without activity.');
if ($errors): ?><div class="alert alert-danger" role="alert"><?= implode('<br>', array_map('h', $errors)) ?></div><?php endif; ?>
<div class="row g-4">
  <div class="col-lg-6">
    <section class="panel h-100">
      <h2>Change your password</h2>
      <form method="post" class="vstack gap-3">
        <?= csrf_field() ?><input type="hidden" name="do" value="password">
        <div><label class="form-label" for="cur">Current password</label><input class="form-control" id="cur" name="current" type="password" required autocomplete="current-password"></div>
        <div><label class="form-label" for="n1">New password</label><input class="form-control" id="n1" name="new" type="password" required minlength="8" autocomplete="new-password"></div>
        <div><label class="form-label" for="n2">New password again</label><input class="form-control" id="n2" name="new2" type="password" required minlength="8" autocomplete="new-password"></div>
        <div><button class="btn btn-danger" type="submit">Change password</button></div>
      </form>
    </section>
  </div>
  <div class="col-lg-6">
    <section class="panel h-100">
      <h2>Logins</h2>
      <ul class="rows mb-3">
        <?php foreach ($admins as $a): ?>
        <li class="rowi"><div class="rowi__main"><strong><?= h($a['username']) ?></strong><p class="muted mb-0"><?= $a['last_login'] ? 'Last in ' . h(date('j M Y, g:i a', strtotime($a['last_login']))) : 'Not used yet' ?></p></div>
        <?php if ((int) $a['id'] !== $me['id']): ?><div class="acts"><form method="post" data-confirm="Remove the login for <?= h($a['username']) ?>?"><?= csrf_field() ?><input type="hidden" name="do" value="remove"><input type="hidden" name="id" value="<?= (int) $a['id'] ?>"><button class="ib ib--danger" title="Remove"><?= icon('trash') ?><span class="visually-hidden">Remove</span></button></form></div><?php endif; ?>
        </li>
        <?php endforeach; ?>
      </ul>
      <form method="post" class="row g-2">
        <?= csrf_field() ?><input type="hidden" name="do" value="add">
        <div class="col-sm-5"><label class="form-label" for="nu">New username</label><input class="form-control" id="nu" name="username" required autocomplete="off"></div>
        <div class="col-sm-7"><label class="form-label" for="np">Password</label><input class="form-control" id="np" name="password" type="password" required minlength="8" autocomplete="new-password"></div>
        <div class="col-12"><button class="btn btn-outline-dark" type="submit">Add login</button></div>
      </form>
    </section>
  </div>
</div>
<?php layout_end();
