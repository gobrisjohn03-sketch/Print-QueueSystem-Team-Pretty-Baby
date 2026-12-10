<?php require 'includes/lib.php'; need();
$past = ($_GET['t'] ?? '') === 'past';
$in = $past ? "('completed','rejected','cancelled')" : "('pending','approved','in_queue','ready')";
$list = rows(q("SELECT o.*, s.name shop FROM orders o JOIN shops s ON s.id=o.shop_id WHERE o.user_id=? AND o.status IN $in ORDER BY o.id DESC", "i", $_SESSION['uid']));
$logt = fn($id, $st) => ($r = row(q("SELECT created_at FROM order_log WHERE order_id=? AND status=? ORDER BY id DESC LIMIT 1", "is", $id, $st))) ? date('g:i A', strtotime($r['created_at'])) : '';
top('My orders', ['head' => 1]); ?>
<div class="tabs"><a href="orders.php" class="<?= $past ? '' : 'on' ?>">Active</a><a href="orders.php?t=past" class="<?= $past ? 'on' : '' ?>">Past</a></div>
<?php foreach ($list as $o):
  $sub = ['pending' => 'Sent ' . date('g:i A', strtotime($o['created_at'])), 'approved' => 'Pay ' . money($o['total']) . ' to join the queue', 'rejected' => "See the shop's reason", 'cancelled' => 'You cancelled this request',
    'in_queue' => $o['shop'] . ' · In the printing queue', 'ready' => $o['shop'] . ' · Ready at ' . $logt($o['id'], 'ready'), 'completed' => $o['shop'] . ' · Picked up'][$o['status']]; ?>
<a class="card ocard" href="order.php?id=<?= $o['id'] ?>"><div><div class="ttl"><?= e($o['queue_number'] ? $o['queue_number'] . ' · ' : '') ?><?= e($o['file_name']) ?></div><div class="muted"><?= e($sub) ?></div></div><?= badge($o['status']) ?><?= ic('chev', 20) ?></a>
<?php endforeach;
if (!$list && !$past) { ?><div class="emptybox"><div class="bigico info"><?= ic('print', 40) ?></div><div class="t">You have no orders yet</div><p class="muted">Send your first file to a partner shop. Your orders will show up here.</p></div>
<div class="actions"><a class="btn p" href="new_request.php">New print request</a></div>
<?php } elseif (!$list) echo "<div class='emptybox'><div class='t'>No past orders yet</div><p class='muted'>Completed, rejected and cancelled orders show up here.</p></div>";
bottom('orders');
