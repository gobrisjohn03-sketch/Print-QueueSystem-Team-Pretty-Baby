<?php
date_default_timezone_set('Asia/Manila');
// Students and shop staff use separate sessions, so both portals can be open in the same browser at once.
session_name(strpos($_SERVER['SCRIPT_NAME'] ?? '', '/admin/') !== false ? 'PQSTAFF' : 'PQSTUDENT');
session_set_cookie_params(['path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();
require __DIR__ . '/../conn.php';

// ---------- security: every POST needs the session token (see csrf() in each form) ----------
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && !hash_equals($_SESSION['csrf'] ?? '-', $_POST['csrf'] ?? '')) {
  http_response_code(400); exit('Your session expired. Go back, refresh the page and try again.');
}
function csrf() { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">'; }

// ---------- database helpers ----------
function q($sql, $t = '', ...$p) { global $conn; $s = $conn->prepare($sql); if ($t) $s->bind_param($t, ...$p); $s->execute(); return $s; }
function rows($s) { return $s->get_result()->fetch_all(MYSQLI_ASSOC); }
function row($s) { return $s->get_result()->fetch_assoc(); }
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES); }
function money($n) { return '₱' . number_format((float)$n, 2); }
function go($u) { header("Location: $u"); exit; }
function flash($m = null) { if ($m !== null) { $_SESSION['flash'] = $m; return; } $f = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $f; }
function is_student() { return !empty($_SESSION['uid']) && ($_SESSION['role'] ?? '') === 'student'; }
function need() { if (!is_student()) go('login.php'); }

// ---------- shops, prices, orders ----------
function shops() { return rows(q("SELECT * FROM shops ORDER BY id")); }
function shop_row($id) { return row(q("SELECT * FROM shops WHERE id=?", "i", $id)); }
function shop_open($s) {
  if (empty($s['accepting'])) return false;
  if (!in_array(date('N'), explode(',', $s['open_days']))) return false;
  $n = date('H:i:s'); return $n >= $s['opens_at'] && $n <= $s['closes_at'];
}
function shop_status_line($s) {
  if (shop_open($s)) return 'Open until ' . date('g:i A', strtotime($s['closes_at'])) . ' · ' . shop_queue($s['id']) . ' in queue';
  if (empty($s['accepting'])) return 'Closed for now · Not accepting requests';
  $t = date('g:i A', strtotime($s['opens_at']));
  if (!in_array(date('N'), explode(',', $s['open_days']))) return 'Closed today · Opens ' . $t . ' on open days';
  if (date('H:i:s') > $s['closes_at']) return 'Closed for today (closed at ' . date('g:i A', strtotime($s['closes_at'])) . ') · Opens ' . $t;
  return 'Closed · Opens at ' . $t;
}
function shop_queue($sid) { return row(q("SELECT COUNT(*) c FROM orders WHERE shop_id=? AND status='in_queue'", "i", $sid))['c']; }
// Each shop sets its own rates in Shop settings. Returns [printing, binding, express, total].
function price($pages, $color, $stock, $binding, $copies, $express, $s) {
  $per = ($color === 'color' ? $s['price_color'] : $s['price_bw']) + ($stock === 'Special' ? $s['price_special'] : 0);
  $print = $pages * $per * $copies;
  $bind = ['none' => 0, 'spiral' => $s['price_spiral'], 'hardbound' => $s['price_hard']][$binding] * $copies;
  $exp = $express ? $s['price_express'] : 0;
  return [$print, $bind, $exp, $print + $bind + $exp];
}
function setstatus($id, $st) { q("UPDATE orders SET status=? WHERE id=?", "si", $st, $id); q("INSERT INTO order_log (order_id,status) VALUES (?,?)", "is", $id, $st); }
function order_of($id) { return row(q("SELECT o.*, s.name shop FROM orders o JOIN shops s ON s.id=o.shop_id WHERE o.id=? AND o.user_id=?", "ii", $id, $_SESSION['uid'])); }
function ahead_of($o) { return row(q("SELECT COUNT(*) c FROM orders WHERE shop_id=? AND status='in_queue' AND id<>? AND (express>? OR (express=? AND id<?))", "iiiii", $o['shop_id'], $o['id'], $o['express'], $o['express'], $o['id']))['c']; }
function cash_due($o) { return row(q("SELECT COUNT(*) c FROM payments WHERE order_id=? AND method='cash' AND status='pending'", "i", $o['id']))['c'] > 0; }

function badge($st, $label = null) {
  $m = ['pending' => 'Pending', 'approved' => 'Approved', 'in_queue' => 'In queue', 'ready' => 'Ready', 'completed' => 'Completed', 'rejected' => 'Rejected', 'cancelled' => 'Cancelled'][$st];
  return "<span class='badge b-$st'><i></i>" . e($label ?: $m) . "</span>";
}

// ---------- icons (small inline SVG, stroke follows text colour) ----------
function ic($n, $s = 24) {
  $d = ['home' => '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/>', 'list' => '<path d="M9 6h12M9 12h12M9 18h12"/><path d="M4 6h.01M4 12h.01M4 18h.01"/>',
    'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>', 'grid' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
    'upload' => '<path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 20h16"/>', 'card' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/>', 'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'bell' => '<path d="M6 16V11a6 6 0 1112 0v5l2 2H4z"/><path d="M10 21h4"/>', 'help' => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 114 2c-1 .7-1.5 1.2-1.5 2.5M12 17h.01"/>',
    'print' => '<path d="M7 9V3h10v6"/><rect x="3" y="9" width="18" height="8" rx="2"/><path d="M7 14h10v7H7z"/>', 'chev' => '<path d="M9 6l6 6-6 6"/>', 'out' => '<path d="M10 4H5v16h5"/><path d="M14 8l4 4-4 4M18 12H9"/>',
    'check' => '<circle cx="12" cy="12" r="10"/><path d="M7.5 12.5l3 3 6-7"/>', 'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5h.01"/>', 'alert' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 16.5h.01"/>',
    'x' => '<path d="M6 6l12 12M18 6L6 18"/>', 'dl' => '<path d="M12 4v12M7 11l5 5 5-5"/><path d="M4 20h16"/>', 'file' => '<path d="M6 3h8l5 5v13H6z"/><path d="M14 3v5h5"/>', 'back' => '<path d="M15 5l-7 7 7 7"/>'][$n];
  return "<svg class='ic' width='$s' height='$s' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' aria-hidden='true'>$d</svg>";
}
// Message box: type info | ok | err
function note($type, $title, $text = '') {
  $i = ['info' => 'info', 'ok' => 'check', 'err' => 'alert'][$type];
  return "<div class='note $type' role='" . ($type == 'err' ? 'alert' : 'status') . "'>" . ic($i, 22) . "<div><b>" . e($title) . "</b>" . ($text ? "<div>" . e($text) . "</div>" : '') . "</div></div>";
}

// ---------- page layout ----------
// options: back=>url (shows the back arrow + title header), head=>true (title only), tab=>home|orders|account, nonav=>true
function top($title, $o = []) {
  $base = $GLOBALS['base'] ?? ''; ?><!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><title><?= e($title) ?> - Print Queue</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="<?= $base ?>assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../assets/css/style.css') ?>" rel="stylesheet"></head><body class="<?= e($o['bodyclass'] ?? '') ?>"><main class="shell">
<?php if (!empty($o['back'])) echo "<div class='hdr'><a class='bk' href='" . e($o['back']) . "' aria-label='Back'>" . ic('back') . "</a><h1>" . e($title) . "</h1></div>";
  elseif (!empty($o['head'])) echo "<div class='hdr'><h1>" . e($title) . "</h1>" . ($o['right'] ?? '') . "</div>"; }
function bottom($tab = '') { $base = $GLOBALS['base'] ?? ''; $staff = !empty($GLOBALS['staff']); ?></main>
<?php if ($tab) { $items = $staff ? ['dashboard' => ['dashboard.php', 'Dashboard', 'grid'], 'queue' => ['queue.php', 'Queue', 'list'], 'account' => ['account.php', 'Account', 'user']]
  : ['home' => ['home.php', 'Home', 'home'], 'orders' => ['orders.php', 'My orders', 'list'], 'account' => ['account.php', 'Account', 'user']]; ?>
<nav class="bnav" aria-label="Main"><?php foreach ($items as $k => [$u, $l, $i]) echo "<a href='$u' class='" . ($tab == $k ? 'on' : '') . "'" . ($tab == $k ? " aria-current='page'" : '') . ">" . ic($i, 22) . "<span>$l</span></a>"; ?></nav><?php } ?>
<script src="<?= $base ?>assets/js/app.js"></script></body></html><?php }
// Small identity line shown on sign-in pages so the site is clearly a school project
function schoolnote() { return '<p class="muted center" style="margin-top:24px;font-size:13px">Print Queue is a student project of Sorsogon State University, Bulan Campus. It never asks for card, e-wallet or PIN details.</p>'; }
function brandbar() { return '<span class="brandbar"><i style="background:#0a9bdb"></i><i style="background:#e0307a"></i><i style="background:#f2b01e"></i><i style="background:#12203d"></i></span>'; }
// Form field with label, optional hint and error state
function field($label, $name, $type = 'text', $val = '', $err = false, $extra = '', $hint = '') {
  return "<div class='fld'><label class='lbl' for='$name'>" . e($label) . "</label><input id='$name' name='$name' type='$type' value='" . e($val) . "' class='" . ($err ? 'err' : '') . "' $extra>" . ($hint ? "<div class='hint'>" . e($hint) . "</div>" : '') . "</div>";
}
// Timeline rows: [state(done|now|next), title, sub]
function timeline($rows) {
  $o = '<ul class="tl">'; $sym = ['done' => '✓', 'now' => '', 'next' => ''];
  foreach ($rows as [$st, $t, $sub]) $o .= "<li class='$st'><span class='dot'>{$sym[$st]}</span><span class='tx'><b>" . e($t) . "</b>" . ($sub ? "<span class='muted'>" . e($sub) . "</span>" : '') . "</span><span class='sr'>" . ['done' => 'Done', 'now' => 'Now', 'next' => 'Next'][$st] . "</span></li>";
  return $o . '</ul>';
}
function initials($n) { $p = preg_split('/\s+/', trim($n)); return strtoupper(mb_substr($p[0], 0, 1) . (count($p) > 1 ? mb_substr(end($p), 0, 1) : mb_substr($p[0], 1, 1))); }
function row_link($icon, $label, $href) { return "<a class='card lrow' href='" . e($href) . "'>" . ic($icon, 22) . "<b>" . e($label) . "</b>" . ic('chev', 20) . "</a>"; }
// "Sign out" button and its confirmation dialog (works for students and shop staff)
function signout_ui() { $base = $GLOBALS['base'] ?? ''; return "<button class='btn s' data-open='so'>" . ic('out', 20) . "&nbsp;Sign out</button>
<dialog id='so'><div class='t'>Sign out of Print Queue?</div><p class='muted' style='margin-top:8px'>Your orders stay saved. Sign in again any time to see them.</p>
<form method='post' action='logout.php'>" . csrf() . "<button class='btn p' style='margin-top:16px'>Sign out</button></form><button class='btn s' data-close>Stay signed in</button></dialog>"; }

// ---------- staff ----------
function staff_need() {
  $GLOBALS['base'] = '../'; $GLOBALS['staff'] = true;
  if (($_SESSION['role'] ?? '') !== 'staff') go('login.php');
  $s = shop_row((int)$_SESSION['shop_id']); if (!$s) { session_destroy(); go('login.php'); } return $s;
}
function staff_order($id, $sid) { return row(q("SELECT o.*, u.full_name FROM orders o JOIN users u ON u.id=o.user_id WHERE o.id=? AND o.shop_id=?", "ii", $id, $sid)); }
function paid_with($o) { $p = row(q("SELECT method,status FROM payments WHERE order_id=? AND status<>'failed' ORDER BY id DESC LIMIT 1", "i", $o['id'])); return $p ? ['online' => 'Online (demo)', 'gcash' => 'GCash', 'maya' => 'Maya', 'cash' => 'Cash'][$p['method']] . ($p['method'] == 'cash' && $p['status'] == 'pending' ? ' (pay at counter)' : '') : ''; }
function opts_line($o) { return $o['paper_size'] . ' · ' . $o['paper_stock'] . ' · ' . ($o['color'] == 'bw' ? 'Black and white' : 'Color') . ' · ' . ucfirst($o['binding']) . ' · ' . $o['copies'] . ($o['copies'] == 1 ? ' copy' : ' copies'); }
function kv($rows) { $o = "<div class='card kv'>"; foreach ($rows as $i => [$k, $v]) $o .= ($k == 'Total' || str_starts_with($k, 'Total') ? "<div class='line total'>" : "<div class='line'>") . "<span>" . e($k) . "</span><span>" . $v . "</span></div>"; return $o . "</div>"; }
