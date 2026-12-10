<?php require 'includes/lib.php'; need(); $p = $_GET['p'] ?? 'help';
$pages = [
 'notifications' => ['Notifications', 'Your order status shows on Home and My orders. Open the app to see when a shop approves, rejects or finishes your prints.', ['Approved: pay to join the queue.', 'Ready: bring your queue number to the counter.', 'Rejected: read the shop\'s reason, fix the file and resend.']],
 'payments' => ['Payment methods', 'You choose how to pay after the shop approves your request.', ['Online payment: a practice payment for this school project. No real money moves.', 'Cash: pay over the counter when you pick up.']],
 'help' => ['Help and support', 'How Print Queue works.', ['1. Choose a PDF or DOCX and a shop that is open.', '2. Pick your print options and send the request.', '3. Wait for the shop to approve it, then pay.', '4. Show your queue number at the counter when it is ready.']]];
[$title, $intro, $list] = $pages[$p] ?? $pages['help'];
top($title, ['back' => 'account.php']); ?>
<p class="muted" style="margin-top:8px"><?= e($intro) ?></p>
<div class="card"><?php foreach ($list as $i) echo "<div class='line'><span>" . e($i) . "</span></div>"; ?></div>
<?php bottom('account');
