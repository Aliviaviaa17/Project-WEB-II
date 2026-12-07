
<?php
session_start();
require 'config.php';

$pesan = "";
$jenis = "success";

// Proses tambah karyawan
if (isset($_POST['tambah_karyawan'])) {

    $nik = trim($_POST['nik']);
    $nama = trim($_POST['nama']);
    $jabatan = (int)$_POST['jabatan'];
    $tanggal = $_POST['tanggal_masuk'];

    if ($nik == "" || $nama == "" || $jabatan <= 0) {
        $pesan = "Semua data karyawan wajib diisi!";
        $jenis = "danger";
    } else {
        try {
            $cek = $pdo->prepare(
                "SELECT id FROM karyawan WHERE nik = ?"
            );
            $cek->execute([$nik]);

            if ($cek->rowCount() > 0) {
                $pesan = "NIK sudah terdaftar! Gunakan NIK lain.";
                $jenis = "danger";
            } else {
                $stmt = $pdo->prepare(
                    "INSERT INTO karyawan
                    (nik, nama, jabatan_id, tanggal_masuk)
                    VALUES (?, ?, ?, ?)"
                );

                $stmt->execute([
                    $nik, $nama, $jabatan, $tanggal
                ]);

                $pesan = "Data karyawan berhasil ditambahkan!";
            }

        } catch (PDOException $e) {
            $pesan = "Gagal menambahkan data karyawan.";
            $jenis = "danger";
        }
    }
}

// Proses hapus karyawan
if (isset($_GET['hapus'])) {

    $id = (int)$_GET['hapus'];

    try {
        $stmt = $pdo->prepare(
            "DELETE FROM karyawan WHERE id = ?"
        );
        $stmt->execute([$id]);

        $pesan = "Data karyawan berhasil dihapus!";

    } catch (PDOException $e) {
        $pesan = "Karyawan tidak dapat dihapus karena sudah memiliki riwayat penggajian.";
        $jenis = "danger";
    }
}

// Proses penggajian
if (isset($_POST['bayar_gaji'])) {

    $karyawan_id = (int)$_POST['karyawan_id'];
    $periode = $_POST['periode'];
    $potongan = (float)$_POST['potongan'];

    if ($karyawan_id <= 0 || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode) || $potongan < 0) {

        $pesan = "Data penggajian tidak valid!";
        $jenis = "danger";

    } else {

        try {
            $stmt = $pdo->prepare(
                "SELECT karyawan.id, jabatan.gaji_pokok
                 FROM karyawan
                 JOIN jabatan
                 ON karyawan.jabatan_id = jabatan.id
                 WHERE karyawan.id = ?"
            );

            $stmt->execute([$karyawan_id]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$data) {
                $pesan = "Karyawan tidak ditemukan!";
                $jenis = "danger";

            } elseif ($potongan > $data['gaji_pokok']) {
                $pesan = "Potongan tidak boleh melebihi gaji pokok!";
                $jenis = "danger";

            } else {

                $gaji = (float)$data['gaji_pokok'];
                $total = $gaji - $potongan;

                $stmt = $pdo->prepare(
                    "INSERT INTO penggajian
                    (karyawan_id, periode, gaji_pokok,
                     potongan, total_gaji)
                    VALUES (?, ?, ?, ?, ?)"
                );

                $stmt->execute([
                    $karyawan_id,
                    $periode,
                    $gaji,
                    $potongan,
                    $total
                ]);

                $pesan = "Penggajian berhasil disimpan!";
            }

        } catch (PDOException $e) {

            if ($e->getCode() == '23000') {
                $pesan = "PERINGATAN! Karyawan ini sudah menerima gaji pada bulan tersebut.";
            } else {
                $pesan = "Terjadi kesalahan saat menyimpan penggajian.";
            }

            $jenis = "danger";
        }
    }
}

// Mengambil data
$totalKaryawan = $pdo->query(
    "SELECT COUNT(*) FROM karyawan"
)->fetchColumn();

$totalPenggajian = $pdo->query(
    "SELECT COUNT(*) FROM penggajian"
)->fetchColumn();

$totalGaji = $pdo->query(
    "SELECT COALESCE(SUM(total_gaji),0) FROM penggajian"
)->fetchColumn();

$karyawan = $pdo->query(
    "SELECT karyawan.*, jabatan.nama_jabatan,
    jabatan.gaji_pokok
    FROM karyawan
    JOIN jabatan ON karyawan.jabatan_id = jabatan.id
    ORDER BY karyawan.id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

$jabatan = $pdo->query(
    "SELECT * FROM jabatan ORDER BY id"
)->fetchAll(PDO::FETCH_ASSOC);

$riwayat = $pdo->query(
    "SELECT penggajian.*,
    karyawan.nik,
    karyawan.nama,
    jabatan.nama_jabatan
    FROM penggajian
    JOIN karyawan ON penggajian.karyawan_id = karyawan.id
    JOIN jabatan ON karyawan.jabatan_id = jabatan.id
    ORDER BY penggajian.id DESC"
)->fetchAll(PDO::FETCH_ASSOC);

$halaman = $_GET['page'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Informasi Penggajian</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="sidebar">
    <h2>PAYROLL</h2>
    <p class="sub">Sistem Penggajian</p>

    <a href="index.php?page=dashboard">Dashboard</a>
    <a href="index.php?page=karyawan">Data Karyawan</a>
    <a href="index.php?page=tambah">Tambah Karyawan</a>
    <a href="index.php?page=penggajian">Penggajian</a>
    <a href="index.php?page=riwayat">Riwayat Gaji</a>
</div>

<div class="main">

    <div class="topbar">
        <div>
            <h2>Sistem Informasi Penggajian</h2>
            <p>Pengelolaan data dan gaji karyawan</p>
        </div>
        <div class="admin">Administrator</div>
    </div>

    <?php if ($pesan != ""): ?>
        <div class="alert <?= aman($jenis) ?>">
            <?= aman($pesan) ?>
        </div>
    <?php endif; ?>

    <?php if ($halaman == 'dashboard'): ?>

        <h2>Dashboard</h2>
        <p>Selamat datang di sistem informasi penggajian.</p>

        <div class="cards">

            <div class="card blue">
                <p>Total Karyawan</p>
                <h1><?= $totalKaryawan ?></h1>
            </div>

            <div class="card green">
                <p>Transaksi Penggajian</p>
                <h1><?= $totalPenggajian ?></h1>
            </div>

            <div class="card orange">
                <p>Total Gaji Dibayarkan</p>
                <h2><?= rupiah($totalGaji) ?></h2>
            </div>

        </div>

        <h3>Penggajian Terbaru</h3>

        <div class="table-box">
        <table>
            <tr>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Periode</th>
                <th>Total Gaji</th>
            </tr>

            <?php foreach (array_slice($riwayat, 0, 5) as $r): ?>
            <tr>
                <td><?= aman($r['nik']) ?></td>
                <td><?= aman($r['nama']) ?></td>
                <td><?= aman($r['nama_jabatan']) ?></td>
                <td><?= aman($r['periode']) ?></td>
                <td><?= rupiah($r['total_gaji']) ?></td>
            </tr>
            <?php endforeach; ?>

        </table>
        </div>

    <?php elseif ($halaman == 'tambah'): ?>

        <h2>Tambah Data Karyawan</h2>

        <div class="form-box">
            <form method="POST">

                <label>Nomor Induk Karyawan (NIK)</label>
                <input type="text" name="nik"
                       placeholder="Masukkan NIK" required>

                <label>Nama Karyawan</label>
                <input type="text" name="nama"
                       placeholder="Masukkan nama karyawan" required>

                <label>Jabatan</label>
                <select name="jabatan" id="jabatan"
                        onchange="ubahGaji()" required>

                    <option value="">-- Pilih Jabatan --</option>

                    <?php foreach ($jabatan as $j): ?>
                        <option value="<?= $j['id'] ?>"
                            data-gaji="<?= $j['gaji_pokok'] ?>">
                            <?= aman($j['nama_jabatan']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <label>Gaji Pokok Otomatis</label>
                <input type="text" id="gaji_tampil"
                       placeholder="Pilih jabatan terlebih dahulu"
                       readonly>

                <label>Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" required>

                <button type="submit" name="tambah_karyawan">
                    Simpan Karyawan
                </button>

            </form>
        </div>

    <?php elseif ($halaman == 'karyawan'): ?>

        <h2>Data Karyawan</h2>

        <a class="btn" href="index.php?page=tambah">
            + Tambah Karyawan
        </a>

        <div class="table-box">
        <table>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Gaji Pokok</th>
                <th>Tanggal Masuk</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1; foreach ($karyawan as $k): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= aman($k['nik']) ?></td>
                <td><?= aman($k['nama']) ?></td>
                <td><?= aman($k['nama_jabatan']) ?></td>
                <td><?= rupiah($k['gaji_pokok']) ?></td>
                <td><?= aman($k['tanggal_masuk']) ?></td>
                <td>
                    <a class="delete"
                       href="index.php?page=karyawan&hapus=<?= $k['id'] ?>"
                       onclick="return confirm('Yakin ingin menghapus karyawan ini?')">
                       Hapus
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>

        </table>
        </div>

    <?php elseif ($halaman == 'penggajian'): ?>

        <h2>Proses Penggajian</h2>

        <div class="form-box">
            <form method="POST">

                <label>Pilih Karyawan</label>

                <select name="karyawan_id"
                        id="karyawan" required
                        onchange="lihatGaji()">

                    <option value="">-- Pilih Karyawan --</option>

                    <?php foreach ($karyawan as $k): ?>
                        <option
                            value="<?= $k['id'] ?>"
                            data-gaji="<?= $k['gaji_pokok'] ?>">

                            <?= aman($k['nik']) ?> -
                            <?= aman($k['nama']) ?> -
                            <?= aman($k['nama_jabatan']) ?>

                        </option>
                    <?php endforeach; ?>

                </select>

                <label>Gaji Pokok</label>
                <input type="text" id="gaji"
                       readonly placeholder="Otomatis">

                <label>Periode Penggajian</label>
                <input type="month" name="periode" required
                       value="<?= date('Y-m') ?>">

                <label>Potongan Gaji</label>
                <input type="number" name="potongan"
                       id="potongan" value="0" min="0"
                       oninput="hitungTotal()" required>

                <label>Total Gaji Diterima</label>
                <input type="text" id="total"
                       readonly placeholder="Otomatis">

                <button type="submit" name="bayar_gaji">
                    Simpan Penggajian
                </button>

            </form>
        </div>

    <?php elseif ($halaman == 'riwayat'): ?>

        <h2>Riwayat Penggajian</h2>

        <div class="table-box">
        <table>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Periode</th>
                <th>Gaji Pokok</th>
                <th>Potongan</th>
                <th>Total Gaji</th>
                <th>Tanggal Bayar</th>
            </tr>

            <?php $no = 1; foreach ($riwayat as $r): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= aman($r['nik']) ?></td>
                <td><?= aman($r['nama']) ?></td>
                <td><?= aman($r['nama_jabatan']) ?></td>
                <td><?= aman($r['periode']) ?></td>
                <td><?= rupiah($r['gaji_pokok']) ?></td>
                <td><?= rupiah($r['potongan']) ?></td>
                <td><?= rupiah($r['total_gaji']) ?></td>
                <td><?= aman($r['tanggal_bayar']) ?></td>
            </tr>
            <?php endforeach; ?>

        </table>
        </div>

    <?php else: ?>

        <h2>Halaman tidak ditemukan</h2>

    <?php endif; ?>

</div>

<script>
function formatRupiah(angka) {
    return 'Rp ' + Number(angka).toLocaleString('id-ID');
}

function ubahGaji() {
    let pilihan = document.getElementById('jabatan');
    let option = pilihan.options[pilihan.selectedIndex];

    let gaji = option.dataset.gaji || 0;

    document.getElementById('gaji_tampil').value =
        gaji > 0 ? formatRupiah(gaji) : '';
}

function lihatGaji() {
    let pilihan = document.getElementById('karyawan');
    let option = pilihan.options[pilihan.selectedIndex];

    let gaji = Number(option.dataset.gaji || 0);

    document.getElementById('gaji').value =
        gaji > 0 ? formatRupiah(gaji) : '';

    hitungTotal();
}

function hitungTotal() {
    let pilihan = document.getElementById('karyawan');

    if (!pilihan) return;

    let option = pilihan.options[pilihan.selectedIndex];

    let gaji = Number(option.dataset.gaji || 0);
    let potongan = Number(
        document.getElementById('potongan').value || 0
    );

    let total = Math.max(0, gaji - potongan);

    document.getElementById('total').value =
        formatRupiah(total);
}
</script>

</body>
</html>
