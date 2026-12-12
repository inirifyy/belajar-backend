<?php
require "../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  http_response_code(405);
  echo json_encode(["pesan" => "Metode tidak diizinkan"]);
  exit;
}

$in = json_decode(file_get_contents("php://input"), true);

if (!isset($in["nama"], $in["jurusan"], $in["angkatan"])) {
  http_response_code(400);
  echo json_encode(["pesan" => "Data belum lengkap"]);
  exit;
}

$sql = "INSERT INTO mahasiswa (nama, jurusan, angkatan)
        VALUES (?, ?, ?)";
$pdo->prepare($sql)->execute(
  [$in["nama"], $in["jurusan"], $in["angkatan"]]
);

http_response_code(201);
echo json_encode(["pesan" => "Data berhasil ditambah"]);
