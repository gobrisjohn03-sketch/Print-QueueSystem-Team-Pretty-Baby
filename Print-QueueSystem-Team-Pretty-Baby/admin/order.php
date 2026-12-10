<?php require '../includes/lib.php'; $shop = staff_need(); $sid = (int)$shop['id']; $id = (int)($_GET['id'] ?? 0);
$o = staff_order($id, $sid); if (!$o) go('queue.php');
if ($o['status'] === 'pending') go('review.php?id=' . $id);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['a'] ?? '') === 'ready' && $o['status'] === 'in_queue') { setstatus($id, 'ready'); flash('Order ' . $o['queue_number'] . ' is ready. The student can see it now.'); go('queue.php?t=ready'); }
$cash = cash_due($o); $pw = paid_with($o); $f = flash();
top('Order ' . ($o['queue_number'] ?: '#' . $id), ['back' => $o['status'] == 'ready' ? 'queue.php?t=ready' : 'queue.php']); ?>
<?php if ($f) echo "<div class='flash' role='status'>" . e($f) . "</div>"; ?>
<div class="r" style="margin-top:12px"><b style="font-size:19px"><?= e($o['file_name']) ?></b><?= badge($o['status']) ?></div>
<?= kv([['Student', e($o['full_name'])], ['Pages', (int)$o['pages']], ['Paper', e($o['paper_size'] . ' · ' . $o['paper_stock'])], ['Print', e(($o['color'] == 'bw' ? 'Black and white' : 'Color') . ' · ' . ucfirst($o['binding']) . ' · ' . $o['copies'] . ($o['copies'] == 1 ? ' copy' : ' copies'))], ['Priority', $o['express'] ? 'Express' : 'Regular'], ['Payment', e($pw ?: '—')], [$cash ? 'Total to collect' : 'Total paid', money($o['total'])]]) ?>
<?php if ($cash) echo note('info', 'Collect cash at pickup', 'This student chose Cash. Take ' . money($o['total']) . ' when you hand over the prints.'); ?>
<div class="actions" style="margin-top:48px"><a class="btn s" href="file.php?id=<?= $id ?>"><?= ic('dl', 20) ?>&nbsp;Download file</a>
<?php if ($o['status'] === 'in_queue'): ?><form method="post"><?= csrf() ?><input type="hidden" name="a" value="ready"><button class="btn p">Mark as ready for pickup</button></form>
<?php elseif ($o['status'] === 'ready'): ?><a class="btn p" href="pickup.php?id=<?= $id ?>">Confirm pickup</a><?php endif; ?></div>
<?php bottom('queue');
