<?php require 'includes/lib.php'; need();
$id = (int)($_GET['id'] ?? 0); $o = order_of($id); if (!$o) go('orders.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel' && $o['status'] === 'pending') { setstatus($id, 'cancelled'); go('orders.php?t=past'); }
$view = $_GET['view'] ?? ''; $st = $o['status']; $cash = cash_due($o); $shop = $o['shop'];
$times = []; foreach (rows(q("SELECT status, created_at FROM order_log WHERE order_id=? ORDER BY id", "i", $id)) as $l) $times[$l['status']] ??= date('g:i A', strtotime($l['created_at']));
$t = fn($k) => $times[$k] ?? '';
function filecard($o, $st, $sub = '') { return "<div class='card ocard'><div><div class='ttl'>" . e($o['file_name']) . "</div>" . ($sub ? "<div class='muted'>" . e($sub) . "</div>" : '') . "</div>" . badge($st, $st == 'ready' ? 'Ready' : null) . "</div>"; }
function ticket($o, $cash) {
  $a = ahead_of($o); $title = $cash ? 'Order confirmed' : 'Payment confirmed';
  echo "<div class='center' style='padding-top:16px'><div class='bigico ok'>" . ic('check', 40) . "</div><div class='t'>$title</div><p class='muted' style='margin-top:6px'>Show this number at " . e($o['shop']) . ".</p></div>
  <div class='ticket'><div>Your queue number</div><div class='n'>" . e($o['queue_number']) . "</div>
  <div class='tr first'><span>Ahead of you</span><b>$a " . ($a == 1 ? 'order' : 'orders') . "</b></div>
  <div class='tr'><span>Priority</span><b class='" . ($o['express'] ? 'hot' : '') . "'>" . ($o['express'] ? 'Express' : 'Regular') . "</b></div>
  <div class='tr'><span>" . ($cash ? 'To pay at the counter' : 'Paid') . "</span><b>" . money($o['total']) . "</b></div></div>
  <p class='muted center' style='margin-top:12px'>" . ($cash ? 'Pay in cash at the counter when you pick up. ' : '') . "We will notify you when your prints are ready.</p>";
}

if ($st === 'completed' && $view !== 'track') { $paid = paid_with($o) ?: 'Cash'; top('Order completed', ['back' => 'orders.php']); ?>
<div class="center" style="padding-top:12px"><div class="bigico ok"><?= ic('check', 40) ?></div><div class="t">Order completed</div>
<p class="muted" style="margin-top:6px">Picked up at <?= e($t('completed')) ?>. Thank you for using Print Queue.</p></div>
<?= kv([['Order', e($o['queue_number'])], ['Shop', e($shop)], ['File', e($o['file_name'])], ['Paid with', e(preg_replace('/ \(.*/', '', $paid))], ['Total paid', money($o['total'])]]) ?>
<div class="actions"><a class="btn p" href="orders.php">Back to my orders</a><a class="btn s" href="new_request.php">New print request</a></div>

<?php } elseif (in_array($st, ['in_queue', 'ready']) && $view === 'ticket') { top('Payment confirmed'); ticket($o, $cash); ?>
<div class="actions"><a class="btn p" href="order.php?id=<?= $id ?>&view=track">Track my order</a><a class="btn s" href="home.php">Back to home</a></div>

<?php } elseif (in_array($st, ['in_queue', 'ready', 'completed'])) {
  $ahead = $st == 'in_queue' ? ahead_of($o) : 0;
  $rows = [['done', 'Request sent', $t('pending')], ['done', 'Approved', $t('approved')], ['done', $cash ? 'Queue number issued' : 'Paid, queue number issued', $t('in_queue')]];
  if ($st == 'in_queue') { $rows[] = ['now', 'Printing', $ahead . ($ahead == 1 ? ' order' : ' orders') . ' ahead of you']; $rows[] = ['next', 'Pick up at the counter', '']; }
  elseif ($st == 'ready') { $rows[] = ['done', 'Printing completed', $t('ready')]; $rows[] = ['now', 'Pick up at the counter', 'Show ' . $o['queue_number'] . ' to the staff']; }
  else { $rows[] = ['done', 'Printing completed', $t('ready')]; $rows[] = ['done', 'Picked up', $t('completed')]; }
  top('Order ' . $o['queue_number'], ['back' => 'orders.php']);
  if ($st == 'ready') echo note('ok', 'Your order ' . $o['queue_number'] . ' is ready', 'Show your queue number at the ' . $shop . ' counter.' . ($cash ? ' Bring ' . money($o['total']) . ' in cash.' : ''));
  elseif ($st == 'in_queue') echo note('info', 'About ' . (($ahead + 1) * 5) . ' minutes left', $ahead . ($ahead == 1 ? ' order is' : ' orders are') . ' ahead of you at ' . $shop . '.'); ?>
<div class="r" style="margin-top:12px"><span class="muted"><?= e($o['file_name']) ?></span><?= badge($st, $st == 'ready' ? 'Ready' : null) ?></div>
<div class="card"><?= timeline($rows) ?></div>
<div class="actions"><?php if ($st != 'completed') echo "<a class='btn s' href='order.php?id=$id&view=ticket'>Show queue ticket</a>"; else echo "<a class='btn p' href='orders.php'>Back to my orders</a>"; ?></div>

<?php } elseif ($st === 'pending') { top('Request sent', ['head' => 1]); ?>
<div class="center" style="padding-top:12px"><div class="bigico ok"><?= ic('check', 40) ?></div><div class="t">Request sent</div>
<p class="muted" style="margin-top:6px"><?= e($shop) ?> will check your file. We will notify you when it is approved.</p></div>
<?= filecard($o, $st, $shop . ' · ' . money($o['total'])) ?>
<div class="card"><?= timeline([['done', 'Request sent', $t('pending')], ['now', 'Shop is reviewing', 'Usually a few minutes'], ['next', 'Pay and get a queue number', ''], ['next', 'Printing', ''], ['next', 'Pick up', '']]) ?></div>
<div class="actions"><button class="btn s" data-open="cm">Cancel request</button><a class="btn p" href="home.php">Back to home</a></div>
<dialog id="cm"><div class="t">Cancel this request?</div><p class="muted" style="margin-top:8px">The shop will be told. You have not paid anything.</p>
<form method="post"><?= csrf() ?><input type="hidden" name="action" value="cancel"><button class="btn x" style="margin-top:16px">Yes, cancel request</button></form><button class="btn s" data-close>Keep request</button></dialog>

<?php } elseif ($st === 'rejected') { top('Request rejected', ['back' => 'orders.php']); ?>
<?= note('err', $shop . ' rejected your request', 'Your file was not printed. You were not charged.') ?>
<div class="card" style="margin-top:12px"><b>Reason from the shop</b><div style="margin-top:4px"><?= e($o['reject_reason'] ?: 'No reason given.') ?></div></div>
<?= filecard($o, $st, 'Sent ' . $t('pending')) ?>
<div class="actions"><a class="btn p" href="options.php?from=<?= $id ?>">Edit and resend</a><a class="btn s" href="home.php">Back to home</a></div>

<?php } elseif ($st === 'approved') { top('Pay for order', ['back' => 'orders.php']); ?>
<?= note('ok', 'Request approved', $shop . ' approved ' . $o['file_name'] . '. Pay now to join the queue.') ?>
<div class="card" style="margin-top:12px">
<?php if ($o['print_amt'] > 0) { echo "<div class='line'><span>Printing, " . (int)$o['pages'] . " pages</span><span>" . money($o['print_amt']) . "</span></div>"; if ($o['bind_amt'] > 0) echo "<div class='line'><span>" . ucfirst($o['binding']) . " binding</span><span>" . money($o['bind_amt']) . "</span></div>"; if ($o['exp_amt'] > 0) echo "<div class='line'><span>Express priority</span><span>" . money($o['exp_amt']) . "</span></div>"; } ?>
<div class="line total"><span>Total to pay</span><span><?= money($o['total']) ?></span></div></div>
<form method="post" action="pay.php?id=<?= $id ?>" id="payform"><?= csrf() ?><div class="sec-t" style="margin-top:20px">Pay with</div>
<?php foreach (['online' => ['Online payment (demo)', 'Practice payment, no real money moves'], 'cash' => ['Cash', 'Pay over the counter when you pick up']] as $k => [$l, $sub])
  echo "<label class='card pick'><div class='r'><div><b>$l</b><div class='muted'>$sub</div></div><input type='radio' name='method' value='$k' " . ($k == 'online' ? 'checked' : '') . "><span class='radio'></span></div></label>"; ?>
<div class="actions"><button class="btn p" id="paybtn" data-amount="<?= money($o['total']) ?>">Pay <?= money($o['total']) ?></button></div></form>

<?php } else { top('Order cancelled', ['back' => 'orders.php']); ?><div class="emptybox"><div class="bigico info"><?= ic('info', 40) ?></div><div class="t">Order cancelled</div><p class="muted">You cancelled this request. Nothing was charged.</p></div>
<div class="actions"><a class="btn p" href="orders.php">Back to my orders</a></div><?php }
bottom();
