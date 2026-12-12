<?php
require "../koneksi.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  http_response_code(405);
  exit;
}
$in = json_decode(file_get_contents("php://input"), true);
$nama = $in["nama"];
$jurusan = $in["jurusan"];
$angkatan = $in["angkatan"];
$sql = "INSERT INTO mahasiswa (nama, jurusan, angkatan)
        VALUES ('$nama', '$jurusan', $angkatan)";
$conn->query($sql);
http_response_code(201);
echo json_encode(["pesan" => "Data berhasil ditambah"]);
$conn->close();
