<?php
require_once "../middleware/auth.php";
middlewareAuth();

header("Content-Type: application/json; charset=utf-8");
echo json_encode(["pesan" => "Anda telah terautentikasi!", "versi" => 1]);
