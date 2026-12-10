<?php require '../includes/lib.php'; $GLOBALS['base'] = '../';
if (($_SESSION['role'] ?? '') === 'staff') go('dashboard.php');
$err = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $u = row(q("SELECT * FROM users WHERE email=? AND role='staff'", "s", $email));
  if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
    session_regenerate_id(true); $_SESSION['uid'] = $u['id']; $_SESSION['name'] = $u['full_name']; $_SESSION['role'] = 'staff'; $_SESSION['shop_id'] = $u['shop_id']; go('dashboard.php');
  }
  $err = 'The email or password does not match our records.';
}
top('Shop staff sign in', ['back' => '../index.php']);
echo $err ? note('err', 'We could not sign you in', $err) : note('info', 'For shop staff only', 'Students sign in from the main page.'); ?>
<form method="post" novalidate><?= csrf() ?>
  <?= field('Staff email', 'email', 'email', $email, false, 'autocomplete="username" required') ?>
  <?= field('Password', 'password', 'password', '', (bool)$err, 'autocomplete="current-password" required', 'Use the password given by your shop owner.') ?>
  <button class="btn p" style="margin-top:32px">Sign in to staff portal</button>
</form>
<a class="linkc" href="../login.php">Student? Sign in here</a>
<?= schoolnote() ?>
<?php bottom();
