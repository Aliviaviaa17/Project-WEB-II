💼 Sistem Informasi Penggajian (PHP PDO & MySQL)

Aplikasi web modern untuk mengelola data karyawan, jabatan, dan proses penggajian bulanan secara terstruktur. Dibangun menggunakan PHP Native dengan koneksi PDO (Prepared Statements), antarmuka responsif bergaya dashboard modern, serta validasi ketat untuk mencegah kesalahan pembayaran gaji.

✨ Fitur Utama

Dashboard Ringkasan (?page=dashboard)

Menampilkan statistik utama secara real-time: Total Karyawan, Total Transaksi Penggajian, dan Total Gaji yang Telah Dibayarkan.

Tabel ringkasan 5 transaksi penggajian terbaru.

Manajemen Data Karyawan (?page=karyawan & ?page=tambah)

Tambah Karyawan: Input NIK (dengan validasi anti-duplikasi), Nama, Jabatan, dan Tanggal Masuk. Gaji pokok tampil otomatis secara dinamis saat jabatan dipilih.

Daftar & Hapus Karyawan: Menampilkan seluruh karyawan beserta detail jabatan dan gaji pokok, dilengkapi proteksi foreign key agar karyawan yang sudah memiliki riwayat gaji tidak terhapus secara tidak sengaja.

Proses Penggajian Cerdas (?page=penggajian)

Perhitungan otomatis Gaji Pokok dan Total Gaji Diterima (Gaji Pokok - Potongan) secara real-time menggunakan JavaScript.

Validasi Periode & Tanggal: Mencegah penginputan gaji untuk tanggal atau bulan di masa depan.

Anti-Gaji Ganda: Memastikan setiap karyawan hanya dapat menerima pembayaran gaji satu kali dalam satu periode bulan (YYYY-MM).

Validasi Potongan: Memastikan nominal potongan tidak melebihi gaji pokok karyawan.

Riwayat Penggajian (?page=riwayat)

Pencatatan lengkap seluruh transaksi gaji meliputi NIK, Nama, Jabatan, Periode, Gaji Pokok, Potongan, Total Diterima, dan Tanggal Bayar.

🛠️ Teknologi yang Digunakan

Backend: PHP 7.4 / 8.x (PDO Extension)

Database: MySQL / MariaDB (utf8mb4)

Frontend: HTML5, CSS3 (Custom Modern UI & Google Fonts Inter), Vanilla JavaScript

Web Server: Apache (XAMPP / Laragon / WAMP)

📂 Struktur File

sistem-penggajian/
├── config.php      # Konfigurasi koneksi database PDO & fungsi helper (rupiah, aman)
├── index.php       # Logika backend (CRUD) dan tampilan antarmuka utama (SPA-like routing)
├── style.css       # Styling antarmuka modern (Sidebar, Cards, Table, Responsive)
└── README.md       # Dokumentasi proyek


🗄️ Struktur Database

Buatlah database bernama db_penggajian dan jalankan kueri SQL berikut untuk membuat struktur tabel beserta contoh data jabatan awal:

CREATE DATABASE IF NOT EXISTS db_penggajian CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_penggajian;

-- Tabel Jabatan
CREATE TABLE jabatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_jabatan VARCHAR(100) NOT NULL,
    gaji_pokok DECIMAL(15,2) NOT NULL
);

-- Tabel Karyawan
CREATE TABLE karyawan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jabatan_id INT NOT NULL,
    tanggal_masuk DATE NOT NULL,
    FOREIGN KEY (jabatan_id) REFERENCES jabatan(id) ON DELETE RESTRICT
);

-- Tabel Penggajian
CREATE TABLE penggajian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT NOT NULL,
    periode VARCHAR(7) NOT NULL, -- Format: YYYY-MM
    gaji_pokok DECIMAL(15,2) NOT NULL,
    potongan DECIMAL(15,2) NOT NULL DEFAULT 0,
    total_gaji DECIMAL(15,2) NOT NULL,
    tanggal_bayar DATE NOT NULL,
    UNIQUE KEY unik_gaji_bulanan (karyawan_id, periode),
    FOREIGN KEY (karyawan_id) REFERENCES karyawan(id) ON DELETE RESTRICT
);

-- Data Awal Jabatan (Opsional)
INSERT INTO jabatan (nama_jabatan, gaji_pokok) VALUES
('Manager', 8500000),
('Supervisor', 6000000),
('Staff Administrasi', 4500000),
('Staff Operasional', 4000000);


🚀 Cara Instalasi & Menjalankan Proyek

Simpan File Proyek
Letakkan file config.php, index.php (atau sesuaikan nama file jika menggunakan index_2.php), dan style.css ke dalam folder direktori web server Anda (misalnya C:/xampp/htdocs/sistem-penggajian/).

Jalankan Server Lokal
Buka XAMPP atau Laragon, lalu aktifkan layanan Apache dan MySQL.

Setup Database

Buka http://localhost/phpmyadmin.

Buat database baru bernama db_penggajian.

Jalankan skrip SQL pada bagian Struktur Database di atas melalui tab SQL.

Konfigurasi Koneksi (config.php)
Pastikan pengaturan kredensial database di config.php sudah sesuai dengan lingkungan lokal Anda:

$host = "localhost";
$db   = "db_penggajian";
$user = "root";
$pass = "";


Buka Aplikasi
Akses melalui browser di alamat:

http://localhost/sistem-penggajian/


🔒 Fitur Keamanan & Validasi

PDO Prepared Statements: Melindungi seluruh interaksi database dari serangan SQL Injection.

XSS Protection: Menggunakan fungsi helper aman() berbasis htmlspecialchars(..., ENT_QUOTES, 'UTF-8') pada setiap output data ke HTML.

Database Constraint (UNIQUE & RESTRICT): Mencegah duplikasi pembayaran gaji pada periode yang sama di level database serta menjaga integritas data riwayat karyawan.