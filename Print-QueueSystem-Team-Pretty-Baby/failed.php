<?php require 'includes/lib.php'; need();
$id = (int)($_GET['id'] ?? 0); if (!order_of($id)) go('orders.php');
top('Payment failed', ['nonav' => 1]); ?>
<div class="emptybox" style="padding-top:150px"><div class="bigico bad"><?= ic('x', 40) ?></div><div class="t">Payment did not go through</div>
<p class="muted">You were not charged. This was a practice payment. Try again or choose another payment method.</p></div>
<div class="actions" style="margin-top:160px"><a class="btn p" href="order.php?id=<?= $id ?>">Try again</a><a class="btn s" href="orders.php">Back to my orders</a></div>
<?php bottom();
