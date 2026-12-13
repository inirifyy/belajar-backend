<?php
require "../koneksi.php";
if ($_SERVER["REQUEST_METHOD"] !== "PUT") {
  http_response_code(405);
  exit;
}
$id = $_GET["id"];
$in = json_decode(file_get_contents("php://input"), true);
$nama = $in["nama"];
$jurusan = $in["jurusan"];
$angkatan = $in["angkatan"];
$sql = "UPDATE mahasiswa
        SET nama = '$nama', jurusan = '$jurusan',
        angkatan = $angkatan
        WHERE id = $id";
$conn->query($sql);
http_response_code(200);
echo json_encode(["pesan" => "Data berhasil diubah"]);
$conn->close();
