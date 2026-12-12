<?php
require "../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {
  http_response_code(405);
  echo json_encode(["pesan" => "Metode tidak diizinkan"]);
  exit;
}

$id = $_GET["id"] ?? null;

if (!$id) {
  http_response_code(400);
  echo json_encode(["pesan" => "id belum diisi"]);
  exit;
}

$cek = $pdo->prepare("SELECT id FROM mahasiswa WHERE id = ?");
$cek->execute([$id]);
if (!$cek->fetch()) {
  http_response_code(404);
  echo json_encode(["pesan" => "Data tidak ditemukan"]);
  exit;
}

$sql = "DELETE FROM mahasiswa WHERE id = ?";
$pdo->prepare($sql)->execute([$id]);

http_response_code(200);
echo json_encode(["pesan" => "Data berhasil dihapus"]);
