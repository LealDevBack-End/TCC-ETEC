<?php
$host = getenv("DB_HOST") ?: "192.169.36.96";
$user = getenv("DB_USER") ?: "root";
$pass = getenv("DB_PASS") ?: "root";
$db   = getenv("DB_NAME") ?: "passe_virtual";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die("Erro na conexão: " . $conn->connect_error); }
$conn->set_charset("utf8mb4");
?>
