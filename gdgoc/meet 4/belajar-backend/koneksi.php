<?php
require_once __DIR__ . "/helper/respon.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

set_exception_handler(function ($e) {
    
});

$conn = new mysqli("localhost", "root", "", "kampus");
$conn->set_charset("utf8mb4");