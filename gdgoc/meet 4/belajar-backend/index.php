<?php
header("Content-Type: application/json; charset=utf-8");
echo json_encode([
    "nama" => "Belajar Backend API",
    "endpoint" => [
        "halo" => "/api/halo.php",
        "baca" => "/api/baca.php",
        "tambah" => "/api/tambah.php",
        "ubah" => "/api/ubah.php?id=1",
        "hapus" => "/api/hapus.php?id=1"
    ]
]);
