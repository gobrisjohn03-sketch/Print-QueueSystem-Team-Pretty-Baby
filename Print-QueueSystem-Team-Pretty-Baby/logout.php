<?php require 'includes/lib.php'; // POST only (from the Sign out dialog on Account)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('account.php');
$staff = ($_SESSION['role'] ?? '') === 'staff'; $_SESSION = [];
if (ini_get('session.use_cookies')) { $p = session_get_cookie_params(); setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']); }
session_destroy(); go('signed_out.php' . ($staff ? '?staff=1' : ''));
