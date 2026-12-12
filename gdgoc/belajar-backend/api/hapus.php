<?php
require "../koneksi.php";
if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {
  http_response_code(405);
  exit;
}
$id = $_GET["id"];
$sql = "DELETE FROM mahasiswa WHERE id = $id";
$conn->query($sql);
http_response_code(200);
echo json_encode(["pesan" => "Data berhasil dihapus"]);
$conn->close();
