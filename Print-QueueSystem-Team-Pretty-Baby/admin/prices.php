<?php require '../includes/lib.php'; $shop = staff_need(); $sid = (int)$shop['id']; $err = ''; $f = flash();
$fields = ['price_bw' => 'Black and white, per page', 'price_color' => 'Color, per page', 'price_special' => 'Special paper, extra per page', 'price_spiral' => 'Spiral binding', 'price_hard' => 'Hardbound binding', 'price_express' => 'Express priority'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $v = []; foreach ($fields as $k => $l) { $x = $_POST[$k] ?? ''; if (!is_numeric($x) || $x < 0 || $x > 9999) $err = 'Enter a price of 0 or more for every item.'; $v[$k] = (float)$x; }
  if (!$err) { q("UPDATE shops SET price_bw=?, price_color=?, price_special=?, price_spiral=?, price_hard=?, price_express=? WHERE id=?", "ddddddi", $v['price_bw'], $v['price_color'], $v['price_special'], $v['price_spiral'], $v['price_hard'], $v['price_express'], $sid); flash('Price list saved. New requests use these prices.'); go('prices.php'); }
  $shop = array_merge($shop, $v);
}
top('Price list', ['back' => 'account.php']); ?>
<?php if ($f) echo "<div class='flash' role='status'>" . e($f) . "</div>"; if ($err) echo note('err', 'Prices not saved', $err); ?>
<p class="muted" style="margin-top:8px">Prices in pesos. Students see the total before they send a request.</p>
<form method="post"><?= csrf() ?><div class="card"><div class="pricegrid">
<?php foreach ($fields as $k => $l) echo "<label for='$k'>" . e($l) . "</label><input type='number' step='0.01' min='0' id='$k' name='$k' value='" . e(number_format((float)$shop[$k], 2, '.', '')) . "'>"; ?></div></div>
<div class="actions"><button class="btn p">Save prices</button></div></form>
<?php bottom('account');
