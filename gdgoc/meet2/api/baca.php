<?php
require "../koneksi.php";

if (isset($_GET["id"])) {
  $sql = "SELECT * FROM mahasiswa WHERE id = ?";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$_GET["id"]]);
  $data = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$data) {
    http_response_code(404);
    echo json_encode(["pesan" => "Data tidak ditemukan"]);
    exit;
  }
} else {
  $sql = "SELECT * FROM mahasiswa";
  $data = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

http_response_code(200);
echo json_encode($data);
