<?php require '../includes/lib.php'; $shop = staff_need(); $u = row(q("SELECT email FROM users WHERE id=?", "i", $_SESSION['uid']));
top('Account', ['head' => 1]); ?>
<div class="card"><div class="r" style="justify-content:flex-start;gap:14px"><span class="avatar"><?= e(initials($shop['name'])) ?></span><div><b><?= e($shop['name']) ?></b><div class="muted">Shop staff · <?= e($u['email']) ?></div></div></div></div>
<?= row_link('clock', 'Shop hours', 'hours.php') ?><?= row_link('print', 'Price list', 'prices.php') ?><?= row_link('help', 'Help and support', 'help.php') ?>
<div class="actions" style="margin-top:40px"><?= signout_ui() ?></div>
<?php bottom('account');
