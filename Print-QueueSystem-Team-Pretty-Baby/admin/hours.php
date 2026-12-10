<?php require '../includes/lib.php'; $shop = staff_need(); $sid = (int)$shop['id']; $err = ''; $f = flash();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $op = $_POST['opens'] ?? ''; $cl = $_POST['closes'] ?? ''; $days = array_values(array_intersect(['1', '2', '3', '4', '5', '6', '7'], $_POST['days'] ?? []));
  if (!preg_match('/^\d\d:\d\d$/', $op) || !preg_match('/^\d\d:\d\d$/', $cl) || $op >= $cl) $err = 'Closing time must be later than opening time.';
  elseif (!$days) $err = 'Pick at least one open day.';
  else { q("UPDATE shops SET opens_at=?, closes_at=?, open_days=?, accepting=? WHERE id=?", "sssii", $op . ':00', $cl . ':00', implode(',', $days), isset($_POST['accepting']) ? 1 : 0, $sid); flash('Shop hours saved.'); go('hours.php'); }
  $shop = array_merge($shop, ['opens_at' => $op, 'closes_at' => $cl, 'open_days' => implode(',', $days), 'accepting' => isset($_POST['accepting']) ? 1 : 0]);
}
$od = explode(',', $shop['open_days']);
top('Shop hours', ['back' => 'account.php']); ?>
<?php if ($f) echo "<div class='flash' role='status'>" . e($f) . "</div>"; if ($err) echo note('err', 'Hours not saved', $err); ?>
<form method="post"><?= csrf() ?>
<label class="card"><div class="r"><div><b>Accepting requests</b><div class="muted">Turn off to stop new requests right now.</div></div><span class="switch"><input type="checkbox" name="accepting" <?= $shop['accepting'] ? 'checked' : '' ?>><i></i></span></div></label>
<div class="fld"><label class="lbl" for="opens">Opens</label><input type="time" id="opens" name="opens" value="<?= e(substr($shop['opens_at'], 0, 5)) ?>" required></div>
<div class="fld"><label class="lbl" for="closes">Closes</label><input type="time" id="closes" name="closes" value="<?= e(substr($shop['closes_at'], 0, 5)) ?>" required></div>
<div class="fld"><span class="lbl">Open days</span><div class="days"><?php foreach (['1' => 'Mon', '2' => 'Tue', '3' => 'Wed', '4' => 'Thu', '5' => 'Fri', '6' => 'Sat', '7' => 'Sun'] as $k => $l) echo "<label><input type='checkbox' name='days[]' value='$k' " . (in_array((string)$k, $od) ? 'checked' : '') . "><span class='daypick'>$l</span></label>"; ?></div></div>
<div class="actions"><button class="btn p">Save hours</button></div></form>
<?php bottom('account');
