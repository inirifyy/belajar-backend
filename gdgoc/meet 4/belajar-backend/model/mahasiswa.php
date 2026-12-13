<?php
function findMahasiswa($conn, $id) {
  $sql  = "SELECT * FROM mahasiswa WHERE id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $id);   // i = angka
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function addMahasiswa($conn, $nama, $jurusan, $angkatan) {
    
        . "VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $nama, $jurusan, $angkatan);
    $stmt->execute();
    return $conn->insert_id;
}