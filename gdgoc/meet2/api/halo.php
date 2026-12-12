<?php
header("Content-Type: application/json; charset=utf-8");

$data = [
  "pesan" => "Halo dari API!",
  "versi" => 1,
  "nama"  => "Rifyah al-azizah"
];

echo json_encode($data);
