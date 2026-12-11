<?php
// Database configuration for therulss.com
$host = "localhost";
$user = "pydawgos_rulssthe";
$pass = "Admin@database2.0";
$db   = "pydawgos_therulss.com";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi database gagal.");
}

$conn->set_charset("utf8mb4");
?>
