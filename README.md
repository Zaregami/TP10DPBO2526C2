# TP10 DPBO - Perpustakaan (MVVM PHP Native)

web app sederhana buat ngelola data perpustakaan pake arsitektur MVVM.

## tabel
- **penulis** (id, nama, negara)
- **kategori** (id, nama, deskripsi)
- **buku** (id, judul, tahun, penulis_id -> penulis, kategori_id -> kategori)
- **ulasan** (id, buku_id -> buku, pengulas, rating, komentar)

relasi (pk-fk): buku -> penulis, buku -> kategori, ulasan -> buku. semua tabel ada CRUD.

## struktur
- `config/` koneksi database (pdo)
- `database/` file sql
- `Models/` query ke db
- `ViewModels/` ambil data dari model, sanitasi (htmlspecialchars), bind ke template
- `Views/` html murni, pake placeholder `{{...}}` tanpa php
- `index.php` entry point + router

## cara jalanin
1. taruh folder `project` di `htdocs` xampp (atau `php -S localhost:8000` di dalam folder project)
2. import `database/perpustakaan.sql` lewat phpmyadmin
3. buka `http://localhost/project/`

## dokumentasi
screenrecord ada di folder `dokumentasi/`
atau https://drive.google.com/file/d/1Xav21aXT35okmk6UOTtpZBYd1t3B_ePt/view?usp=sharing
