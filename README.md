🛒 Aplikasi Kasir Minimarket (PHP Native & MySQLi)

Aplikasi web sederhana untuk mengelola inventaris barang dan mencatat transaksi penjualan kasir secara real-time. Dibangun menggunakan PHP Native dengan ekstensi MySQLi (Prepared Statements & Database Transactions) untuk menjaga keakuratan stok barang.

✨ Fitur Utama

Daftar Inventaris Barang (index.php)

Menampilkan seluruh daftar barang yang tersedia di minimarket (Kode Barang, Nama Barang, Harga dalam format Rupiah, dan Jumlah Stok) yang diurutkan dari data terbaru.

Tambah Data Barang (tambah_barang.php)

Formulir untuk menambahkan barang baru ke dalam database dengan validasi input (kode barang unik, harga minimal Rp 1, dan stok tidak boleh negatif).

Transaksi Kasir & Pemotongan Stok Otomatis (transaksi.php)

Pemilihan barang yang stoknya masih tersedia (stok > 0).

Validasi ketersediaan stok dan kecukupan uang pembayaran pembeli.

Menggunakan MySQL Transaction (mysqli_begin_transaction & FOR UPDATE) untuk menjamin penyimpanan data ke tabel penjualan, detail_penjualan, dan pengurangan stok pada tabel barang berjalan secara atomik (aman dari race condition).

Menampilkan struk ringkasan transaksi beserta perhitungan uang kembalian.

🛠️ Teknologi yang Digunakan

Backend: PHP 7.4 / 8.x (MySQLi Extension)

Database: MySQL / MariaDB

Frontend: HTML5 & CSS3 (Internal Styling)

Web Server: Apache (XAMPP / Laragon / WAMP)

📂 Struktur File

kasir-minimarket/
├── koneksi.php        # Konfigurasi koneksi ke database db_minimarket
├── index.php          # Halaman utama (Dashboard daftar barang & navigasi)
├── tambah_barang.php  # Halaman form untuk menambah barang baru
├── transaksi.php      # Halaman proses transaksi penjualan & cetak ringkasan
└── README.md          # Dokumentasi proyek


🗄️ Struktur Database

Buatlah database bernama db_minimarket dan jalankan kueri SQL berikut melalui phpMyAdmin atau terminal MySQL:

CREATE DATABASE IF NOT EXISTS db_minimarket;
USE db_minimarket;

-- Tabel Barang
CREATE TABLE barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) NOT NULL UNIQUE,
    nama_barang VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0
);

-- Tabel Penjualan
CREATE TABLE penjualan (
    id_penjualan INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    total INT NOT NULL,
    bayar INT NOT NULL,
    kembalian INT NOT NULL
);

-- Tabel Detail Penjualan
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


🚀 Cara Instalasi & Menjalankan Proyek

Pindahkan Folder Proyek
Letakkan seluruh file (koneksi.php, index.php, tambah_barang.php, transaksi.php) ke dalam folder root web server Anda (misalnya C:/xampp/htdocs/kasir-minimarket/).

Aktifkan Web Server & Database
Jalankan modul Apache dan MySQL melalui XAMPP/Laragon Control Panel.

Import Struktur Database

Buka browser dan akses http://localhost/phpmyadmin.

Buat database baru bernama db_minimarket.

Jalankan skrip SQL di atas pada tab SQL.

Sesuaikan Koneksi (koneksi.php)
Pastikan kredensial koneksi sesuai dengan konfigurasi lokal Anda:

$koneksi = mysqli_connect("localhost", "root", "", "db_minimarket");


Jalankan Aplikasi
Buka browser dan akses alamat:

http://localhost/kasir-minimarket/
