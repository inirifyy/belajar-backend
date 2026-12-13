//simpan di folder Helper/respon.php

<?php
function sendResponse($kode, $pesan, $data = null) {
    http_response_code($kode);
    header("Content-Type: application/json");
    echo json_encode([
    "sukses" => $kode < 400,
    "pesan"  => $pesan,
    "data"   => $data
    ]);
    exit;
}