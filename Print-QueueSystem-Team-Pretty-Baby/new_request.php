<?php require 'includes/lib.php'; need();
$shops = shops(); $err = '';
$sel = (int)($_GET['shop'] ?? ($_SESSION['req']['shop_id'] ?? 0));
if (!$sel) foreach ($shops as $s0) if (shop_open($s0)) { $sel = (int)$s0['id']; break; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $sid = (int)($_POST['shop_id'] ?? 0); $f = $_FILES['doc'] ?? null; $req = $_SESSION['req'] ?? [];
  $ok = array_filter($shops, fn($s) => $s['id'] == $sid && shop_open($s)); $sel = $sid;
  if (!$ok) $err = 'Pick a shop that is open. Closed shops cannot take requests.';
  elseif ($f && $f['error'] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['pdf', 'docx'])) $err = 'Choose a PDF or DOCX file to continue.';
    elseif ($f['size'] > 20 * 1024 * 1024) $err = 'Files can be up to 20 MB. Compress the PDF or split it into parts, then choose it again.';
    else {
      $name = bin2hex(random_bytes(10)) . '.' . $ext; move_uploaded_file($f['tmp_name'], __DIR__ . "/uploads/docs/$name");
      $pages = 1; if ($ext === 'pdf') { preg_match_all("/\/Type\s*\/Page[^s]/", file_get_contents(__DIR__ . "/uploads/docs/$name"), $m); $pages = max(1, count($m[0])); }
      $req = ['file_name' => basename($f['name']), 'file_path' => $name, 'pages' => $pages, 'size' => $f['size']];
    }
  } elseif ($f && in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE])) $err = 'Files can be up to 20 MB. Compress the PDF or split it into parts, then choose it again.';
  elseif (empty($req['file_path'])) $err = 'Choose a PDF or DOCX under 20 MB to continue.';
  if (!$err) { $req['shop_id'] = $sid; $_SESSION['req'] = $req; go('options.php'); }
}
$req = $_SESSION['req'] ?? null;
top('New request', ['back' => 'home.php']); ?>
<div class="muted" style="margin-top:8px">Step 1 of 2: file and shop</div>
<form method="post" enctype="multipart/form-data"><?= csrf() ?>
<div class="drop <?= $err ? 'bad' : '' ?>">
  <div class="file" id="fcard" <?= $req ? '' : 'hidden' ?>><span class="ext" id="ext"><?= ic('file', 22) ?></span>
    <div><b id="fname"><?= e($req['file_name'] ?? '') ?></b><div class="muted" id="fmeta"><?= $req ? $req['pages'] . ' pages' . ($req['size'] ? ' · ' . round($req['size'] / 1048576, 1) . ' MB' : '') : '' ?></div></div></div>
  <label class="pickbtn" id="pickbtn" for="doc"><?= $req ? 'Change file' : 'Choose file' ?></label>
  <input type="file" id="doc" name="doc" accept=".pdf,.docx" data-has="<?= $req ? 1 : 0 ?>">
  <div class="muted">PDF or DOCX, up to 20 MB</div>
  <div id="filehelp" class="<?= $err ? 'errt' : 'muted' ?>" role="alert"><?= $err ? e($err) : '' ?></div>
</div>
<div class="sec-t">Print at</div>
<?php foreach ($shops as $s): $open = shop_open($s); ?>
<label class="card pick <?= $open ? '' : 'off' ?>"><div class="r"><div><b><?= e($s['name']) ?></b><div class="muted"><?= e(shop_status_line($s)) ?></div></div>
<input type="radio" name="shop_id" value="<?= $s['id'] ?>" <?= $open ? '' : 'disabled' ?> <?= $s['id'] == $sel && $open ? 'checked' : '' ?>><span class="radio" style="<?= $open ? '' : 'opacity:.5' ?>"></span></div></label>
<?php endforeach; ?>
<div class="actions"><button class="btn p" id="nextbtn">Next</button></div></form>
<?php bottom();
