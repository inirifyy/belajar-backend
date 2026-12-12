# Belajar Backend API (PHP Native + MySQLi)

## Persiapan
1. Jalankan Apache dan MySQL di XAMPP/Laragon.
2. Salin folder `belajar-backend` ke `htdocs`.
3. Import `kampus.sql` melalui phpMyAdmin.
4. Buka `http://localhost/belajar-backend/`.

## Endpoint
- `GET /api/halo.php` - endpoint sederhana
- `GET /api/baca.php` - membaca semua mahasiswa
- `GET /api/baca.php?id=1` - membaca satu data
- `POST /api/tambah.php` - menambah data
- `PUT /api/ubah.php?id=1` - mengubah data
- `DELETE /api/hapus.php?id=1` - menghapus data

## Contoh body JSON (POST/PUT)
```json
{
  "nama": "Dina",
  "jurusan": "Farmasi",
  "angkatan": 2025
}
```

## Pengujian
Untuk POST dan PUT: gunakan Body -> raw -> JSON di Postman/Thunder Client.
Untuk DELETE: pilih metode DELETE dan sertakan `?id=...`.

Kode menggunakan prepared statements untuk query yang menerima input agar lebih aman
daripada menyisipkan nilai langsung ke SQL.
