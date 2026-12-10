<?php
// Fill in the details from your host's MySQL page (host is NOT "localhost" on most shared hosts).
$conn = new mysqli("DB_HOST", "DB_USER", "DB_PASSWORD", "DB_NAME");
if ($conn->connect_error) { die("Database connection failed."); }
$conn->set_charset("utf8mb4");
$conn->query("SET time_zone = '+08:00'"); // Philippine time, matches PHP in includes/lib.php
