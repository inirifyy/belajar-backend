<?php
function middlewareOtorisasi($role, $boleh) {
  if (!in_array($role, $boleh)) {
    http_response_code(403);
    echo json_encode(["pesan" => "Akses ditolak"]);
    exit();
  }
}
