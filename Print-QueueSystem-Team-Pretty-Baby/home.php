<?php require 'includes/lib.php'; need(); $uid = (int)$_SESSION['uid'];
$act = row(q("SELECT o.*, s.name shop FROM orders o JOIN shops s ON s.id=o.shop_id WHERE o.user_id=? AND o.status IN ('pending','approved','in_queue','ready')
  ORDER BY CASE o.status WHEN 'ready' THEN 1 WHEN 'in_queue' THEN 2 WHEN 'approved' THEN 3 ELSE 4 END, o.id DESC LIMIT 1", "i", $uid));
$st = row(q("SELECT COALESCE(SUM(status IN ('pending','approved','in_queue','ready')),0) active, COALESCE(SUM(status='ready'),0) ready, COALESCE(SUM(status='completed'),0) done FROM orders WHERE user_id=?", "i", $uid));
$shops = shops(); $h = (int)date('G'); $hi = $h < 12 ? 'Good morning' : ($h < 18 ? 'Good afternoon' : 'Good evening'); $first = explode(' ', trim($_SESSION['name']))[0];
top('Home'); ?>
<div class="muted" style="margin-top:12px">Sorsogon State University, Bulan Campus</div>
<h1 class="page-title" style="margin-top:2px"><?= $hi ?>, <?= e($first) ?></h1>
<div class="tiles">
<a class="tile hi" href="orders.php"><div class="n"><?= (int)$st['active'] ?></div>Active orders</a>
<a class="tile" href="orders.php"><div class="n"><?= (int)$st['ready'] ?></div>Ready for pickup</a>
<a class="tile" href="orders.php?t=past"><div class="n"><?= (int)$st['done'] ?></div>Completed</a></div>
<?php if ($act): $sub = ['pending' => 'Waiting for the shop to review', 'approved' => 'Pay ' . money($act['total']) . ' to join the queue'][$act['status']] ?? $act['shop']; ?>
<div class="sec-t">Active order</div>
<a class="card ocard" href="order.php?id=<?= $act['id'] ?>"><div><div class="ttl"><?= e($act['queue_number'] ? $act['queue_number'] . ' · ' : '') ?><?= e($act['file_name']) ?></div><div class="muted"><?= e($sub) ?></div></div><?= badge($act['status']) ?><?= ic('chev', 20) ?></a>
<?php endif; ?>
<div class="sec-t">Partner shops</div>
<?php foreach ($shops as $s): $open = shop_open($s); ?>
<div class="card ocard <?= $open ? '' : 'off' ?>"><div><div class="ttl"><?= e($s['name']) ?></div><div class="<?= $open ? 'muted' : '' ?>"><?= e(shop_status_line($s)) ?></div></div>
<span class="badge <?= $open ? 'b-ready' : 'b-cancelled' ?>"><i></i><?= $open ? 'Open' : 'Closed' ?></span></div>
<?php endforeach; ?>
<div class="actions"><a class="btn p" href="new_request.php">+&nbsp;New print request</a></div>
<?php bottom('home');
