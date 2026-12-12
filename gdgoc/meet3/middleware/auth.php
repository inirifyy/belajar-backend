<?php
function middlewareAuth() {
    $daftar = [
        "Bearer secret" => "admin",
        "Bearer token123" => "user"
    ];
    $header = getallheaders();
    $kirim = $header["Authorization"] ?? "";

    if (!isset($daftar[$kirim])) {
        http_response_code(401);
        echo json_encode(["pesan" => "Token tidak valid"]);
        exit();
    }
    return $daftar[$kirim];//kirim role
}
