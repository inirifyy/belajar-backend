<?php
require "../koneksi.php";
if (isset($_GET["id"])) {
  $id = $_GET["id"];
  $sql = "SELECT * FROM mahasiswa WHERE id = $id";
  $data = $conn->query($sql)->fetch_assoc();
  if (!$data) {
    http_response_code(404);
    echo json_encode(["pesan" => "Data tidak ditemukan"]);
    exit;
  }
} else {
  $sql = "SELECT * FROM mahasiswa";
  $data = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}

http_response_code(200);
echo json_encode($data);
$conn->close();
