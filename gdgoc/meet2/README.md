# belajar-backend (Pertemuan 2)

API CRUD PHP Native + MySQL (PDO) untuk tabel `mahasiswa`.

## Cara pakai
1. Nyalakan Apache + MySQL di XAMPP.
2. Import `database/kampus.sql` lewat phpMyAdmin.
3. Taruh folder ini di `htdocs/belajar-backend`.
4. Tes di Postman / Thunder Client (base URL: `http://localhost/belajar-backend/api/`).

## Skenario tes
| Metode | Alamat | Body | Status |
|---|---|---|---|
| GET | baca.php | - | 200 |
| GET | baca.php?id=1 | - | 200 |
| GET | baca.php?id=999 | - | 404 |
| POST | tambah.php | {"nama":"Dina","jurusan":"Farmasi","angkatan":2025} | 201 |
| POST | tambah.php | kosong | 400 |
| GET | tambah.php | - | 405 |
| PUT | ubah.php?id=1 | {"nama":"Han","jurusan":"Informatika","angkatan":2025} | 200 |
| DELETE | hapus.php?id=1 | - | 200 |
