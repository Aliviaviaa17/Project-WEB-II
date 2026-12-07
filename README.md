📚 Kumpulan Tugas Pemrograman Web (PHP & MySQL)

Repositori ini berisi dua aplikasi berbasis web yang dibangun menggunakan PHP Native dan MySQL untuk memenuhi tugas praktikum pemrograman web, yaitu Aplikasi Kasir Minimarket dan Sistem Informasi Penggajian.

📑 Daftar Proyek

Tugas 1: Aplikasi Kasir Minimarket (kasir-minimarket/)

Tugas 2: Sistem Informasi Penggajian (sistem-penggajian/)

🛒 Tugas 1: Aplikasi Kasir Minimarket

Aplikasi web sederhana untuk mengelola inventaris barang dan mencatat transaksi penjualan kasir secara real-time menggunakan ekstensi MySQLi (Prepared Statements & Database Transactions).

✨ Fitur Utama

Daftar Inventaris Barang (index.php): Menampilkan seluruh daftar barang (Kode Barang, Nama Barang, Harga, dan Jumlah Stok) yang diurutkan dari data terbaru.

Tambah Data Barang (tambah_barang.php): Formulir penambahan barang baru dengan validasi input (kode barang unik, harga minimal Rp 1, dan stok minimal 0).

Transaksi Kasir & Pemotongan Stok Otomatis (transaksi.php):

Validasi ketersediaan stok dan kecukupan pembayaran.

Menggunakan MySQL Transaction (mysqli_begin_transaction & FOR UPDATE) untuk menjamin penyimpanan data penjualan dan pengurangan stok berjalan secara atomik.

Menampilkan ringkasan transaksi beserta perhitungan uang kembalian.

📂 Struktur File (Tugas 1)

kasir-minimarket/
├── koneksi.php        # Konfigurasi koneksi ke database db_minimarket
├── index.php          # Halaman utama (Daftar barang & navigasi)
├── tambah_barang.php  # Halaman form tambah barang baru
└── transaksi.php      # Halaman proses transaksi penjualan


🗄️ Skema Database (db_minimarket)

CREATE DATABASE IF NOT EXISTS db_minimarket;
USE db_minimarket;

CREATE TABLE barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) NOT NULL UNIQUE,
    nama_barang VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0
);

CREATE TABLE penjualan (
    id_penjualan INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    total INT NOT NULL,
    bayar INT NOT NULL,
    kembalian INT NOT NULL
);

CREATE TABLE detail_penjualan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_penjualan INT NOT NULL,
    id_barang INT NOT NULL,
    jumlah INT NOT NULL,
    harga INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (id_penjualan) REFERENCES penjualan(id_penjualan) ON DELETE CASCADE,
    FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE RESTRICT
);


💼 Tugas 2: Sistem Informasi Penggajian

Aplikasi web modern dengan tampilan dashboard responsif untuk mengelola data karyawan, jabatan, dan proses penggajian bulanan menggunakan koneksi PDO (Prepared Statements).

✨ Fitur Utama

Dashboard Ringkasan (?page=dashboard): Menampilkan statistik real-time (Total Karyawan, Total Transaksi Penggajian, Total Gaji Dibayarkan) serta 5 riwayat penggajian terbaru.

Manajemen Data Karyawan (?page=karyawan & ?page=tambah):

Input NIK (dengan validasi anti-duplikasi), Nama, Jabatan (gaji pokok tampil otomatis via JavaScript), dan Tanggal Masuk.

Proteksi penghapusan karyawan yang sudah memiliki riwayat transaksi gaji.

Proses Penggajian Cerdas (?page=penggajian):

Perhitungan otomatis Gaji Pokok dan Total Gaji Diterima (Gaji Pokok - Potongan) secara real-time.

Validasi Periode & Tanggal: Mencegah penginputan gaji untuk tanggal atau bulan di masa depan.

Anti-Gaji Ganda: Memastikan karyawan hanya dapat menerima gaji satu kali dalam satu periode bulan (YYYY-MM).

Validasi Potongan: Memastikan nominal potongan tidak melebihi gaji pokok.

Riwayat Penggajian (?page=riwayat): Pencatatan lengkap seluruh transaksi pembayaran gaji karyawan.

📂 Struktur File (Tugas 2)

sistem-penggajian/
├── config.php         # Konfigurasi koneksi PDO & fungsi helper (rupiah, aman)
├── index.php          # Logika backend (CRUD) & tampilan utama (routing berbasis parameter ?page)
└── style.css          # Styling antarmuka modern & responsif


🗄️ Skema Database (db_penggajian)

CREATE DATABASE IF NOT EXISTS db_penggajian CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_penggajian;

CREATE TABLE jabatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_jabatan VARCHAR(100) NOT NULL,
    gaji_pokok DECIMAL(15,2) NOT NULL
);

CREATE TABLE karyawan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jabatan_id INT NOT NULL,
    tanggal_masuk DATE NOT NULL,
    FOREIGN KEY (jabatan_id) REFERENCES jabatan(id) ON DELETE RESTRICT
);

CREATE TABLE penggajian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT NOT NULL,
    periode VARCHAR(7) NOT NULL,
    gaji_pokok DECIMAL(15,2) NOT NULL,
    potongan DECIMAL(15,2) NOT NULL DEFAULT 0,
    total_gaji DECIMAL(15,2) NOT NULL,
    tanggal_bayar DATE NOT NULL,
    UNIQUE KEY unik_gaji_bulanan (karyawan_id, periode),
    FOREIGN KEY (karyawan_id) REFERENCES karyawan(id) ON DELETE RESTRICT
);

-- Data Awal Jabatan
INSERT INTO jabatan (nama_jabatan, gaji_pokok) VALUES
('Manager', 8500000),
('Supervisor', 6000000),
('Staff Administrasi', 4500000),
('Staff Operasional', 4000000);


🛠️ Teknologi yang Digunakan

Backend: PHP 7.4 / 8.x (MySQLi & PDO)

Database: MySQL / MariaDB

Frontend: HTML5, CSS3, Vanilla JavaScript

Web Server: Apache (XAMPP / Laragon / WAMP)

🚀 Cara Menjalankan Proyek

Simpan Folder Proyek: Pindahkan masing-masing folder proyek ke dalam direktori root web server (misalnya C:/xampp/htdocs/).

Aktifkan Server: Jalankan layanan Apache dan MySQL melalui XAMPP atau Laragon.

Import Database: Buka http://localhost/phpmyadmin, buat database db_minimarket dan db_penggajian, lalu jalankan skrip SQL masing-masing pada tab SQL.

Akses Aplikasi:

Kasir Minimarket: http://localhost/kasir-minimarket/

Sistem Penggajian: http://localhost/sistem-penggajian/