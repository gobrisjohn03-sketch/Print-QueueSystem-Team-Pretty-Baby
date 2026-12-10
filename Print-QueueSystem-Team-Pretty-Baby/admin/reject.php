<?php require '../includes/lib.php'; $shop = staff_need(); $sid = (int)$shop['id']; $id = (int)($_GET['id'] ?? 0);
$o = staff_order($id, $sid); if (!$o || $o['status'] !== 'pending') go('dashboard.php'); $first = explode(' ', $o['full_name'])[0]; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $r = mb_substr(trim($_POST['reason'] ?? ''), 0, 250);
  if ($r === '') $err = 'Write a reason so the student knows what to fix.';
  else { q("UPDATE orders SET reject_reason=? WHERE id=?", "si", $r, $id); setstatus($id, 'rejected'); flash('Request rejected. ' . $first . ' sees your reason and was not charged.'); go('dashboard.php'); }
}
top('Reject request', ['back' => 'review.php?id=' . $id]); ?>
<p class="muted" style="margin-top:8px">Tell <?= e($first) ?> why this request cannot be printed.</p>
<form method="post"><?= csrf() ?>
<div class="fld"><label class="lbl" for="reason">Reason for rejection</label><textarea id="reason" name="reason" maxlength="250" class="<?= $err ? 'err' : '' ?>"><?= e($_POST['reason'] ?? '') ?></textarea>
<?= $err ? "<div class='errt' role='alert'>" . ic('alert', 18) . e($err) . "</div>" : "<div class='hint'>" . e($first) . " will see this message and can fix the file and resend it.</div>" ?></div>
<div class="sec-t" style="font-size:16px">Quick reasons</div>
<div class="chips"><button type="button" class="chip" data-reason="The PDF is password-protected. Please upload an unlocked copy.">Password-protected</button><button type="button" class="chip" data-reason="The file will not open. Please upload it again as a PDF.">File will not open</button><button type="button" class="chip" data-reason="The shop is closing soon and cannot take this request today.">Shop is closing</button></div>
<div class="actions" style="margin-top:96px"><button class="btn x">Send rejection</button><a class="btn s" href="review.php?id=<?= $id ?>">Cancel</a></div></form>
<?php bottom('dashboard');
