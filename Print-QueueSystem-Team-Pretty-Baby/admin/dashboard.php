<?php require '../includes/lib.php'; $shop = staff_need(); $sid = (int)$shop['id'];
$c = row(q("SELECT COALESCE(SUM(status='pending'),0) rev, COALESCE(SUM(status='in_queue'),0) inq, COALESCE(SUM(status='ready'),0) rdy FROM orders WHERE shop_id=?", "i", $sid));
$sales = row(q("SELECT COALESCE(SUM(p.amount),0) s FROM payments p JOIN orders o ON o.id=p.order_id WHERE o.shop_id=? AND p.status='paid' AND DATE(p.created_at)=CURDATE()", "i", $sid))['s'];
$pend = rows(q("SELECT o.*, u.full_name FROM orders o JOIN users u ON u.id=o.user_id WHERE o.shop_id=? AND o.status='pending' ORDER BY o.express DESC, o.id", "i", $sid));
$f = flash();
top($shop['name'], ['head' => 1, 'right' => '<span class="side">' . date('D, M j') . '</span>', 'bodyclass' => 'refresh']); ?>
<h1 class="page-title">Today at the shop</h1>
<?php if ($f) echo "<div class='flash' role='status' style='margin-top:12px'>" . e($f) . "</div>"; ?>
<div class="tiles two">
<a class="tile hi" href="#review"><div class="n"><?= (int)$c['rev'] ?></div>Needs review</a>
<a class="tile" href="queue.php"><div class="n"><?= (int)$c['inq'] ?></div>In queue</a>
<a class="tile" href="queue.php?t=ready"><div class="n"><?= (int)$c['rdy'] ?></div>Ready for pickup</a>
<div class="tile"><div class="n"><?= money($sales) ?></div>Sales today</div></div>
<div class="sec-t" id="review">Needs your review</div>
<?php foreach ($pend as $o): ?>
<a class="card ocard" href="review.php?id=<?= $o['id'] ?>"><div><div class="ttl"><?= e($o['file_name']) ?></div><div class="muted"><?= e($o['full_name']) ?> · <?= (int)$o['pages'] ?> pages · <?= date('g:i A', strtotime($o['created_at'])) ?><?= $o['express'] ? ' · Express' : '' ?></div></div><?= badge('pending') ?><?= ic('chev', 20) ?></a>
<?php endforeach; if (!$pend) echo "<div class='card muted'>No requests to review right now. New requests show up here.</div>"; ?>
<?php bottom('dashboard');
