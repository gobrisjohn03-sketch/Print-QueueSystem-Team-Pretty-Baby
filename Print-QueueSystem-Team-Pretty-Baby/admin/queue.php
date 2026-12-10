<?php require '../includes/lib.php'; $shop = staff_need(); $sid = (int)$shop['id']; $ready = ($_GET['t'] ?? '') === 'ready';
$q = fn($st) => rows(q("SELECT o.*, u.full_name FROM orders o JOIN users u ON u.id=o.user_id WHERE o.shop_id=? AND o.status=? ORDER BY o.express DESC, o.id", "is", $sid, $st));
$inq = $q('in_queue'); $rdy = $q('ready'); $list = $ready ? $rdy : $inq;
top('Queue', ['head' => 1, 'right' => '<span class="side">' . count($inq) . ' in queue</span>', 'bodyclass' => 'refresh']); ?>
<div class="tabs"><a href="queue.php" class="<?= $ready ? '' : 'on' ?>">In queue (<?= count($inq) ?>)</a><a href="queue.php?t=ready" class="<?= $ready ? 'on' : '' ?>">Ready (<?= count($rdy) ?>)</a></div>
<?php foreach ($list as $o): $cash = cash_due($o); ?>
<a class="card ocard" href="order.php?id=<?= $o['id'] ?>"><div><div class="ttl"><?= e($o['queue_number']) ?><?= $o['express'] ? ' · Express' : '' ?></div><div class="muted"><?= e($o['full_name']) ?> · <?= $cash ? 'Pay at counter ' : 'Paid ' ?><?= money($o['total']) ?></div></div><?= badge($o['status']) ?><?= ic('chev', 20) ?></a>
<?php endforeach; if (!$list) echo "<div class='emptybox'><div class='t'>" . ($ready ? 'Nothing waiting for pickup' : 'The queue is empty') . "</div><p class='muted'>" . ($ready ? 'Orders you mark as ready show up here.' : 'Paid orders show up here in print order.') . "</p></div>"; ?>
<?php bottom('queue');
