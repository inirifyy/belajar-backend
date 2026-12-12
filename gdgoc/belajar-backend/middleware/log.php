<?php
function middlewareLog() {
    $baris = date("d-m-Y H:i") . " - " . $_SERVER["REQUEST_METHOD"] 
        . " - " . $_SERVER["REQUEST_URI"] 
        . " - " . $_SERVER["REMOTE_ADDR"] 
        . "\n";


    file_put_contents(__DIR__ . "../log.txt", $baris, FILE_APPEND);
}