<?php require 'includes/lib.php'; // Practice reset: there is no email server on XAMPP, so the name on the account is used as the check.
$msg = ''; $err = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = strtolower(trim($_POST['email'] ?? '')); $name = trim($_POST['name'] ?? ''); $pw = $_POST['password'] ?? '';
  $u = row(q("SELECT id,full_name FROM users WHERE email=? AND role='student'", "s", $email));
  if (strlen($pw) < 8) $err = 'Use at least 8 characters for the new password.';
  elseif (!$u || strcasecmp($u['full_name'], $name) !== 0) $err = 'The email and full name do not match an account. Check both and try again.';
  else { q("UPDATE users SET password_hash=? WHERE id=?", "si", password_hash($pw, PASSWORD_DEFAULT), $u['id']); $msg = 'Password changed. You can sign in now.'; }
}
top('Reset password', ['back' => 'login.php']); ?>
<?php if ($msg) { echo note('ok', $msg); echo '<div class="actions"><a class="btn p" href="login.php">Sign in</a></div>'; } else { ?>
<p class="muted" style="margin-top:8px">Enter your email and the full name on your account, then choose a new password.</p>
<?php if ($err) echo note('err', 'We could not reset your password', $err); ?>
<form method="post" novalidate><?= csrf() ?>
  <?= field('Student email', 'email', 'email', $email, false, 'required') ?><?= field('Full name', 'name', 'text', $_POST['name'] ?? '', false, 'required') ?>
  <?= field('New password', 'password', 'password', '', false, 'autocomplete="new-password" required', 'At least 8 characters.') ?>
  <button class="btn p" style="margin-top:32px">Change password</button></form><?php } ?>
<?php bottom();
