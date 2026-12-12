<?php
require "../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "PUT") {
  http_response_code(405);
  echo json_encode(["pesan" => "Metode tidak diizinkan"]);
  exit;
}

$id = $_GET["id"] ?? null;
$in = json_decode(file_get_contents("php://input"), true);

if (!$id || !isset($in["nama"], $in["jurusan"], $in["angkatan"])) {
  http_response_code(400);
  echo json_encode(["pesan" => "id atau data belum lengkap"]);
  exit;
}

// cek dulu datanya ada atau tidak
$cek = $pdo->prepare("SELECT id FROM mahasiswa WHERE id = ?");
$cek->execute([$id]);
if (!$cek->fetch()) {
  http_response_code(404);
  echo json_encode(["pesan" => "Data tidak ditemukan"]);
  exit;
}

$sql = "UPDATE mahasiswa
        SET nama = ?, jurusan = ?, angkatan = ?
        WHERE id = ?";
$pdo->prepare($sql)->execute(
  [$in["nama"], $in["jurusan"], $in["angkatan"], $id]
);

http_response_code(200);
echo json_encode(["pesan" => "Data berhasil diubah"]);
