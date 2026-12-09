# VyanTravel — Web Pemesanan Paket Wisata

Aplikasi web informasi dan reservasi paket wisata berbasis **PHP Native** dengan arsitektur **MVC (Model-View-Controller)** dan koneksi **PDO**. Proyek ini dikembangkan sebagai tugas UAS Praktikum Pemrograman Web Lanjut (PWL).

## Anggota Pengembang
- Muhammad Sultan Hafidz Herawan (`A12.2024.07163`)
- Dimas Arya Pratama (`A12.2024.07180`)
- Muhammad Rafael Rasya Nasichun (`A12.2024.07153`)
- Muhammad Rafly Setyo Handika (`A12.2024.07183`)

## Fitur Utama
- **Katalog & Pencarian Paket Wisata:** Informasi destinasi, fasilitas, durasi perjalanan, dan harga paket.
- **Sistem Pemesanan (Booking):** Alur order paket wisata oleh pelanggan lengkap dengan konfirmasi jadwal.
- **Integrasi API Eksternal (cURL):**
  - **Aviationstack API** untuk pengecekan jadwal penerbangan ke bandara tujuan.
  - **RapidAPI Booking.com** untuk pencarian dan pemesanan opsi hotel.
- **Manajemen Admin:** Pengelolaan paket wisata (CRUD + upload gambar), validasi status pemesanan, dan dashboard ringkasan.
- **Autentikasi & Role-Based Access Control:** Pemisahan hak akses antara Pelanggan dan Administrator.

## Teknologi
- **Backend:** PHP 8+ Native (Arsitektur MVC, PDO Prepared Statements)
- **Database:** MySQL / MariaDB
- **Frontend:** Bootstrap & Custom CSS (dengan dukungan dark mode dan desain responsif)
- **Integrasi Eksternal:** PHP cURL (REST API)

## Panduan Instalasi Lokal
1. Salin folder proyek ke direktori web server lokal (misalnya `htdocs/vyantravel-tour-booking`).
2. Buat database baru bernama `vyantravel_db` di MySQL/phpMyAdmin, lalu impor file `database/vyantravel_db.sql`.
3. Salin `api_keys/api_keys.example.php` menjadi `api_keys/api_keys.php`, lalu isi API key Anda sendiri (file `api_keys.php` sudah masuk `.gitignore` agar kredensial tidak ikut terunggah ke GitHub):
   ```php
   define('AVIATIONSTACK_API_KEY', 'YOUR_AVIATIONSTACK_API_KEY');
   define('RAPIDAPI_BOOKING_KEY', 'YOUR_RAPIDAPI_BOOKING_KEY');
   ```
4. Buka browser dan akses aplikasi melalui:
   ```text
   http://localhost/VyanTravel-tour-booking/public/
   ```
