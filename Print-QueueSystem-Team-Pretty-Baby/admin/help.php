<?php require '../includes/lib.php'; $shop = staff_need(); top('Help and support', ['back' => 'account.php']); ?>
<p class="muted" style="margin-top:8px">How to run your queue.</p>
<div class="card"><?php foreach (['1. Open a request on the Dashboard and download the file to check it.', '2. Approve it, or reject it with a reason the student can fix.', '3. After the student pays, the order appears in Queue in print order. Express orders come first.', '4. Mark the order ready, then confirm pickup by checking the queue number.', '5. For Cash orders, collect the money when you hand over the prints.'] as $i) echo "<div class='line'><span>" . e($i) . "</span></div>"; ?></div>
<?php bottom('account');
