<?php require 'includes/lib.php'; need();
// DEMO ONLY: 'online' uses the practice payment page below. It never asks for a mobile number, PIN or card. Cash skips it and is paid at the counter.
$id = (int)($_GET['id'] ?? 0); $o = order_of($id); if (!$o || $o['status'] !== 'approved') go('orders.php');
$m = $_POST['method'] ?? 'online'; if (!in_array($m, ['online', 'cash'])) $m = 'online';
function join_queue($o, $method, $pstatus) {
  q("INSERT INTO payments (order_id,method,amount,status) VALUES (?,?,?,?)", "isds", $o['id'], $method, $o['total'], $pstatus);
  $n = row(q("SELECT COUNT(*) c FROM orders WHERE shop_id=? AND queue_date=CURDATE()", "i", $o['shop_id']))['c'] + 1;
  q("UPDATE orders SET queue_number=?, queue_date=CURDATE() WHERE id=?", "si", sprintf('A-%03d', $n), $o['id']);
  setstatus($o['id'], 'in_queue');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $do = $_POST['do'] ?? '';
  if ($m === 'cash' && $do === '') { join_queue($o, 'cash', 'pending'); go("order.php?id=$id&view=ticket"); }
  if ($do === 'confirm') { join_queue($o, $m, 'paid'); go("order.php?id=$id&view=ticket"); }
  if ($do === 'fail') {
    q("INSERT INTO payments (order_id,method,amount,status) VALUES (?,?,?,'failed')", "isd", $id, $m, $o['total']); go("failed.php?id=$id");
  }
  if ($do === 'cancel') go("order.php?id=$id");
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go("order.php?id=$id");
top('Demo payment', ['head' => 1, 'right' => '<span class="side">Demo</span>']); ?>
<?= note('info', 'Demo only', 'This is a practice payment for a school project. No real money moves, and we never ask for your mobile number, PIN, card or any wallet details.') ?>
<div class="muted center" style="margin-top:24px">Print Queue (SorSU Bulan school project)</div><div class="bigamt"><?= money($o['total']) ?></div>
<form method="post"><?= csrf() ?><input type="hidden" name="method" value="<?= e($m) ?>">
<div class="actions" style="margin-top:120px"><button class="btn p" name="do" value="confirm">Simulate successful payment</button><button class="btn s" name="do" value="fail">Simulate failed payment</button><button class="btn s" name="do" value="cancel" formnovalidate>Cancel</button></div></form>
<?php bottom();
