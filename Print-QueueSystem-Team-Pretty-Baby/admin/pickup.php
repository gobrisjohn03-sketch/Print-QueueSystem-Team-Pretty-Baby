<?php require '../includes/lib.php'; $shop = staff_need(); $sid = (int)$shop['id']; $id = (int)($_GET['id'] ?? 0);
$o = staff_order($id, $sid); if (!$o || $o['status'] !== 'ready') go('queue.php?t=ready'); $err = '';
$norm = fn($s) => preg_replace('/[^A-Z0-9]/', '', strtoupper($s));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $typed = $norm($_POST['qn'] ?? '');
  if ($typed === '') $err = 'Type the queue number the student shows you.';
  elseif ($typed !== $norm($o['queue_number']) && $typed !== $norm(str_replace('-0', '-', $o['queue_number'])) && ltrim($typed, 'A0') !== ltrim($norm($o['queue_number']), 'A0')) $err = 'That number does not match this order. Check the student\'s screen and try again.';
  else { q("UPDATE payments SET status='paid', created_at=NOW() WHERE order_id=? AND method='cash' AND status='pending'", "i", $id); setstatus($id, 'completed'); flash('Order ' . $o['queue_number'] . ' picked up.'); go('queue.php?t=ready'); }
}
$cash = cash_due($o);
top('Confirm pickup', ['back' => 'order.php?id=' . $id]); ?>
<p class="muted" style="margin-top:8px">Ask the student to show their queue number, then check it below.</p>
<form method="post"><?= csrf() ?>
<?= field('Queue number', 'qn', 'text', $_POST['qn'] ?? '', (bool)$err, 'autocomplete="off" autocapitalize="characters" placeholder="A-014" required', $err ? '' : "Must match the number on the student's screen.") ?>
<?php if ($err) echo "<div class='errt' role='alert'>" . ic('alert', 18) . e($err) . "</div>"; ?>
<a class="card ocard" href="order.php?id=<?= $id ?>"><div><div class="ttl"><?= e($o['queue_number']) ?> · <?= e($o['file_name']) ?></div><div class="muted"><?= e($o['full_name']) ?> · <?= $cash ? 'Collect ' : 'Paid ' ?><?= money($o['total']) ?></div></div><?= badge('ready') ?><?= ic('chev', 20) ?></a>
<?= note('info', 'Check before you hand over', 'Make sure the name and number match the order.' . ($cash ? ' Collect ' . money($o['total']) . ' in cash.' : '')) ?>
<div class="actions" style="margin-top:48px"><button class="btn p">Confirm pickup</button><a class="btn s" href="order.php?id=<?= $id ?>">Cancel</a></div></form>
<?php bottom('queue');
