<?php
function middlewareAuth() {
  $token  = "hansoloos";
  $header = getallheaders();
  $kirim  = $header["Authorization"] ?? "";
 
  if ($kirim !== "Bearer " . $token) {
    http_response_code(401);
    echo json_encode(["pesan" => "Token tidak valid"]);
    exit();
  }
}