<?php require 'includes/lib.php'; need();
$u = row(q("SELECT full_name,email FROM users WHERE id=?", "i", $_SESSION['uid']));
top('Account', ['head' => 1]); ?>
<div class="card"><div class="r" style="justify-content:flex-start;gap:14px"><span class="avatar"><?= e(initials($u['full_name'])) ?></span><div><b><?= e($u['full_name']) ?></b><div class="muted">Student · <?= e($u['email']) ?></div></div></div></div>
<?= row_link('bell', 'Notifications', 'info.php?p=notifications') ?><?= row_link('card', 'Payment methods', 'info.php?p=payments') ?><?= row_link('help', 'Help and support', 'info.php?p=help') ?>
<div class="actions" style="margin-top:40px"><?= signout_ui() ?></div>
<?php bottom('account');
