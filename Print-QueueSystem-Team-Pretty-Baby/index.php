<?php require 'includes/lib.php'; if (is_student()) go('home.php');
top('Welcome', ['bodyclass' => 'welcome']); ?>
<div class="brandrow" style="margin-top:36px"><?= brandbar() ?><span>Print Queue</span></div>
<h1>Print now. Pick up when it is ready.</h1>
<p class="muted">Send files to partner print shops near SorSU Bulan, pay online, and skip the line.</p>
<div class="feat"><span class="fi"><?= ic('upload') ?></span><div><b>Upload your file</b><span class="muted">Choose a PDF or DOCX and your print options.</span></div></div>
<div class="feat"><span class="fi"><?= ic('card') ?></span><div><b>Pay after approval</b><span class="muted">The shop checks your file first. Then you pay online or at the counter.</span></div></div>
<div class="feat"><span class="fi"><?= ic('clock') ?></span><div><b>Track and pick up</b><span class="muted">Follow your queue number until your prints are ready.</span></div></div>
<div class="actions" style="margin-top:40px"><a class="btn p" href="login.php">Sign in</a><a class="btn s" href="register.php">Create account</a></div>
<a class="linkc" href="admin/login.php">Shop staff? Sign in here</a>
<?= schoolnote() ?>
<?php bottom();
