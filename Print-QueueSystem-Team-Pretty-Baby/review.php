<?php require 'includes/lib.php'; need();
$r = $_SESSION['req'] ?? null; $o = $_SESSION['opt'] ?? null; if (!$r || !$o) go('new_request.php');
$shop = shop_row((int)$r['shop_id']); if (!$shop) go('new_request.php'); $err = '';
[$print, $bind, $exp, $total] = price($r['pages'], $o['color'], $o['paper_stock'], $o['binding'], $o['copies'], $o['express'], $shop);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!shop_open($shop)) $err = $shop['name'] . ' is closed right now. Go back and pick an open shop.';
  else {
    q("INSERT INTO orders (user_id,shop_id,file_name,file_path,pages,paper_size,paper_stock,color,binding,copies,express,total,print_amt,bind_amt,exp_amt) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
      "iissi" . "ssss" . "ii" . "dddd", $_SESSION['uid'], $r['shop_id'], $r['file_name'], $r['file_path'], $r['pages'], $o['paper_size'], $o['paper_stock'], $o['color'], $o['binding'], $o['copies'], $o['express'], $total, $print, $bind, $exp);
    global $conn; $id = $conn->insert_id; q("INSERT INTO order_log (order_id,status) VALUES (?, 'pending')", "i", $id);
    unset($_SESSION['req'], $_SESSION['opt']); go("order.php?id=$id");
  }
}
top('Review request', ['back' => 'options.php']); ?>
<div class="card"><div class="r"><b><?= e($r['file_name']) ?></b><a href="options.php" style="min-height:44px;display:inline-flex;align-items:center">Edit</a></div>
<div class="muted"><?= e($shop['name']) ?> · <?= $o['paper_size'] ?> · <?= $o['paper_stock'] ?> · <?= $o['color'] == 'bw' ? 'Black and white' : 'Color' ?> · <?= ucfirst($o['binding']) ?> · <?= $o['copies'] ?> <?= $o['copies'] == 1 ? 'copy' : 'copies' ?></div></div>
<div class="card"><div class="line"><span>Printing, <?= $r['pages'] ?> pages</span><span><?= money($print) ?></span></div>
<?php if ($bind) echo "<div class='line'><span>" . ucfirst($o['binding']) . " binding</span><span>" . money($bind) . "</span></div>";
if ($exp) echo "<div class='line'><span>Express priority</span><span>" . money($exp) . "</span></div>"; ?>
<div class="line total"><span>Estimated total</span><span><?= money($total) ?></span></div></div>
<?= note('info', 'You pay after approval', 'The shop checks your file first. You will get a notification, then you pay and receive a queue number.') ?>
<?php if ($err) echo note('err', 'We could not send your request', $err); ?>
<form method="post" class="actions"><?= csrf() ?><button class="btn p">Send to shop</button><a class="btn s" href="options.php">Edit options</a></form>
<?php bottom();
