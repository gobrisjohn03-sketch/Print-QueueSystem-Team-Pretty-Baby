<?php require 'includes/lib.php'; $staff = isset($_GET['staff']);
top('Signed out', ['nonav' => 1]); ?>
<div class="emptybox" style="padding-top:140px"><div class="bigico info"><?= ic('info', 40) ?></div><div class="t">You are signed out</div>
<p class="muted">Your session has ended. Sign in again to see your orders.</p></div>
<div class="actions" style="margin-top:160px"><a class="btn p" href="<?= $staff ? 'admin/login.php' : 'login.php' ?>">Sign in</a><a class="btn s" href="index.php">Back to start</a></div>
<?php bottom();
