<?php
header("Content-Type: application/json; charset=utf-8");

$host = "localhost";
$db   = "kampus";
$user = "root";
$pass = "";

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
  $pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  ]);
} catch (PDOException $e) {
  http_response_code(500);
  echo json_encode(["pesan" => "Gagal konek"]);
  exit;
}
