<?php require '../includes/lib.php'; $shop = staff_need(); $sid = (int)$shop['id']; $id = (int)($_GET['id'] ?? 0);
$o = staff_order($id, $sid); if (!$o) go('dashboard.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $o['status'] === 'pending' && ($_POST['a'] ?? '') === 'approve') { setstatus($id, 'approved'); flash('Request approved. ' . explode(' ', $o['full_name'])[0] . ' can now pay.'); go('dashboard.php'); }
if ($o['status'] !== 'pending') go('order.php?id=' . $id);
top('Review request', ['back' => 'dashboard.php']); ?>
<div class="r" style="margin-top:12px"><b style="font-size:19px"><?= e($o['file_name']) ?></b><?= badge('pending') ?></div>
<?= kv([['Student', e($o['full_name'])], ['Pages', (int)$o['pages']], ['Paper', e($o['paper_size'] . ' · ' . $o['paper_stock'])], ['Color', $o['color'] == 'bw' ? 'Black and white' : 'Color'], ['Binding', ucfirst($o['binding'])], ['Copies', (int)$o['copies']], ['Priority', $o['express'] ? 'Express' : 'Regular'], ['Estimated total', money($o['total'])]]) ?>
<div class="actions" style="margin-top:48px"><a class="btn s" href="file.php?id=<?= $id ?>"><?= ic('dl', 20) ?>&nbsp;Download file to check</a>
<form method="post"><?= csrf() ?><input type="hidden" name="a" value="approve"><button class="btn p">Approve request</button></form>
<a class="btn x" href="reject.php?id=<?= $id ?>">Reject request</a></div>
<?php bottom('dashboard');
