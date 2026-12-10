<?php require 'includes/lib.php';
if (is_student()) go('home.php');
$v = ['name' => '', 'email' => '']; $er = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $v['name'] = trim($_POST['name'] ?? ''); $v['email'] = strtolower(trim($_POST['email'] ?? '')); $pw = $_POST['password'] ?? '';
  if ($v['name'] === '') $er['name'] = 'Enter your full name.';
  if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $er['email'] = 'Enter a valid email, like name@sorsu.edu.ph.';
  elseif (row(q("SELECT id FROM users WHERE email=?", "s", $v['email']))) $er['email'] = 'This email already has an account. Sign in instead, or use a different email.';
  if (strlen($pw) < 8) $er['password'] = 'Use at least 8 characters.';
  if (!$er) {
    q("INSERT INTO users (full_name,email,password_hash,role) VALUES (?,?,?,'student')", "sss", $v['name'], $v['email'], password_hash($pw, PASSWORD_DEFAULT));
    $u = row(q("SELECT id FROM users WHERE email=?", "s", $v['email']));
    session_regenerate_id(true); $_SESSION['uid'] = $u['id']; $_SESSION['name'] = $v['name']; $_SESSION['role'] = 'student'; go('home.php');
  }
}
$msg = fn($k) => isset($er[$k]) ? "<div class='errt' role='alert'>" . ic('alert', 18) . e($er[$k]) . "</div>" : '';
top('Create account', ['back' => 'index.php']); ?>
<p class="muted" style="margin-top:8px">Use your SorSU student email so shops know who is printing.</p>
<form method="post" novalidate><?= csrf() ?>
  <?= field('Full name', 'name', 'text', $v['name'], isset($er['name']), 'autocomplete="name" required') ?><?= $msg('name') ?>
  <?= field('Student email', 'email', 'email', $v['email'], isset($er['email']), 'autocomplete="username" required') ?><?= $msg('email') ?>
  <?= field('Password', 'password', 'password', '', isset($er['password']), 'autocomplete="new-password" required', isset($er['password']) ? '' : 'At least 8 characters.') ?><?= $msg('password') ?>
  <button class="btn p" style="margin-top:32px">Create account</button>
</form>
<a class="linkc" href="login.php">Already have an account? Sign in</a>
<?= schoolnote() ?>
<?php bottom();
