<?php require '../includes/lib.php'; if (($_SESSION['role'] ?? '') !== 'staff') { http_response_code(403); exit('Denied'); }
$o = row(q("SELECT file_path,file_name FROM orders WHERE id=? AND shop_id=?", "ii", (int)($_GET['id'] ?? 0), (int)$_SESSION['shop_id'])); if (!$o) { http_response_code(404); exit('Not found'); }
$p = __DIR__ . '/../uploads/docs/' . basename($o['file_path']); if (!is_file($p)) { http_response_code(404); exit('The file is no longer on the server.'); }
$ext = strtolower(pathinfo($p, PATHINFO_EXTENSION));
header('Content-Type: ' . ($ext === 'pdf' ? 'application/pdf' : 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'));
header('X-Content-Type-Options: nosniff'); header('Content-Length: ' . filesize($p));
header('Content-Disposition: attachment; filename="' . str_replace(['"', "\r", "\n"], '', basename($o['file_name'])) . '"'); readfile($p);
