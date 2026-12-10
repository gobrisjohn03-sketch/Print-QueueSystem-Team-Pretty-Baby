<?php require 'includes/lib.php'; need();
if (isset($_GET['from'])) { // Edit and resend a rejected request
  $o = order_of((int)$_GET['from']);
  if ($o && $o['status'] === 'rejected') $_SESSION['req'] = ['file_name' => $o['file_name'], 'file_path' => $o['file_path'], 'pages' => $o['pages'], 'size' => 0, 'shop_id' => $o['shop_id']];
}
$r = $_SESSION['req'] ?? null; if (!$r) go('new_request.php');
$shop = shop_row((int)$r['shop_id']); if (!$shop) go('new_request.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pick = fn($k, $ok, $d) => in_array($_POST[$k] ?? '', $ok) ? $_POST[$k] : $d;
  $_SESSION['opt'] = ['paper_size' => $pick('paper_size', ['A4', 'Short', 'Long'], 'A4'), 'paper_stock' => $pick('paper_stock', ['Bond', 'Special'], 'Bond'),
    'color' => $pick('color', ['bw', 'color'], 'bw'), 'binding' => $pick('binding', ['none', 'spiral', 'hardbound'], 'none'),
    'copies' => max(1, min(50, (int)($_POST['copies'] ?? 1))), 'express' => isset($_POST['express']) ? 1 : 0];
  go('review.php');
}
$o = $_SESSION['opt'] ?? ['paper_size' => 'A4', 'paper_stock' => 'Bond', 'color' => 'bw', 'binding' => 'none', 'copies' => 1, 'express' => 0];
function group($label, $n, $vals, $cur) { echo "<div class='grp'><span class='lbl'>" . e($label) . "</span><div class='opts'>";
  foreach ($vals as $v => $l) echo "<label><input type='radio' name='$n' value='$v' " . ($v == $cur ? 'checked' : '') . "><span>" . e($l) . "</span></label>"; echo "</div></div>"; }
$rates = json_encode(['bw' => (float)$shop['price_bw'], 'color' => (float)$shop['price_color'], 'special' => (float)$shop['price_special'], 'spiral' => (float)$shop['price_spiral'], 'hard' => (float)$shop['price_hard'], 'express' => (float)$shop['price_express']]);
top('Print options', ['back' => 'new_request.php']); ?>
<div class="muted" style="margin-top:8px">Step 2 of 2: choose how to print</div>
<form method="post" id="f" data-pages="<?= $r['pages'] ?>" data-rates='<?= e($rates) ?>'><?= csrf() ?>
<?php group('Paper size', 'paper_size', ['A4' => 'A4', 'Short' => 'Short', 'Long' => 'Long'], $o['paper_size']);
group('Paper stock', 'paper_stock', ['Bond' => 'Bond', 'Special' => 'Special'], $o['paper_stock']);
group('Color', 'color', ['bw' => 'Black and white', 'color' => 'Color'], $o['color']);
group('Binding', 'binding', ['none' => 'None', 'spiral' => 'Spiral', 'hardbound' => 'Hardbound'], $o['binding']); ?>
<div class="card"><div class="r"><b>Copies</b><div class="stepper"><button type="button" data-step="-1" aria-label="Fewer copies">−</button><input type="number" name="copies" min="1" max="50" value="<?= $o['copies'] ?>" aria-label="Copies"><button type="button" class="plus" data-step="1" aria-label="More copies">+</button></div></div></div>
<label class="card"><div class="r"><div><b>Express priority</b><div class="muted">Printed first · +<?= money($shop['price_express']) ?></div></div><span><span class="onoff" id="expl"><?= $o['express'] ? 'On' : 'Off' ?></span><span class="switch"><input type="checkbox" name="express" <?= $o['express'] ? 'checked' : '' ?>><i></i></span></span></div></label>
<div class="line total"><span>Estimated total</span><span id="tot">₱0.00</span></div>
<div class="actions"><button class="btn p">Review request</button></div></form>
<?php bottom();
