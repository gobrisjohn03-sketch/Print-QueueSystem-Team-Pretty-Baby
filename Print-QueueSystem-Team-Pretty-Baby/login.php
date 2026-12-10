<?php require 'includes/lib.php';
if (is_student()) go('home.php');
$err = ''; $pwerr = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $u = row(q("SELECT * FROM users WHERE email=? AND role='student'", "s", $email));
  if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
    session_regenerate_id(true); $_SESSION['uid'] = $u['id']; $_SESSION['name'] = $u['full_name']; $_SESSION['role'] = 'student'; go('home.php');
  }
  $err = 'The email or password does not match our records.';
  if ($u) $pwerr = 'Password is incorrect. Check your spelling and try again, or tap Forgot password to reset it.';
}
top('Sign in', ['back' => 'index.php']); ?>
<?php if ($err) echo note('err', 'We could not sign you in', $err); ?>
<div class="page-title" style="margin-top:16px"><?= $err ? '' : 'Welcome back' ?></div>
<?php if (!$err) echo '<p class="muted">Sign in with your SorSU student email.</p>'; ?>
<form method="post" novalidate><?= csrf() ?>
  <?= field('Student email', 'email', 'email', $email, false, 'autocomplete="username" required') ?>
  <?= field('Password', 'password', 'password', '', (bool)$pwerr, 'autocomplete="current-password" required', $pwerr ? '' : 'Use the password you created at sign up.') ?>
  <?php if ($pwerr) echo "<div class='errt' role='alert'>" . ic('alert', 18) . e($pwerr) . "</div>"; ?>
  <a class="linkc" style="justify-content:flex-start" href="forgot.php">Forgot password?</a>
  <button class="btn p" style="margin-top:24px">Sign in</button>
</form>
<a class="linkc" href="register.php">New here? Create an account</a>
<?= schoolnote() ?>
<?php bottom();
