# UTS Pemrograman Web 2

## Nama dan NIM
Lailatul Sofia (60324027)

## Deskripsi
Aplikasi CRUD kategori buku menggunakan PHP dan MySQL.

## Cara Instalasi dan Menjalankan Aplikasi

1. Clone / download repository ini
2. Pindahkan folder project ke dalam:
   - XAMPP: htdocs/
   - Laragon: www/

3. Jalankan Apache dan MySQL dari XAMPP / Laragon

4. Import database:
   - Buka phpMyAdmin (http://localhost/phpmyadmin)
   - Buat database dengan nama: contoh:uts_perpustakaan_60324027
   - Klik tab Import
   - Upload file .sql yang ada di repository

5. Konfigurasi database (jika perlu):
   - Buka file: config/database.php
   - Lalu sesuaikan username dan password jika berbeda

6. Jalankan aplikasi di browser:
   http://localhost/contoh:uts_perpustakaan_60324027/

## Struktur Folder
uts_perpustakaan_60324027/
│
├── config/
│   └── database.php
│
├── database_backup.sql
│
├── index.php
├── create.php
├── edit.php
├── delete.php
│
└── README.md

## Link Repository
https://github.com/LailatulSofia/uts-pemrograman-web-2-60324027