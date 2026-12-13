CREATE DATABASE IF NOT EXISTS kampus;
USE kampus;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    angkatan INT NOT NULL
);

INSERT INTO mahasiswa (nama, jurusan, angkatan) VALUES
('Han', 'Informatika', 2025),
('Sari', 'Kedokteran', 2024),
('Budi', 'Hukum', 2025);
