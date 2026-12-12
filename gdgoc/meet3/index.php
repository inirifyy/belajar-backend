<?php
header("Content-Type: application/json; charset=utf-8");
echo json_encode(["pesan" => "API belajar-backend aktif", "endpoint" => ["api/halo.php", "api/baca.php", "api/tambah.php", "api/ubah.php?id=", "api/hapus.php?id="]]);
