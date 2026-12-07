

<?php
require_once __DIR__ . '/config.php';

// Mengambil bulan dan tahun saat ini
$bulan_ini = (int) date('n');
$tahun_ini = (int) date('Y');

// Menghitung jumlah karyawan
$stmt = $pdo->query("SELECT COUNT(*) FROM karyawan");
$total_karyawan = (int) $stmt->fetchColumn();


// Menghitung jumlah transaksi penggajian bulan ini
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM penggajian
    WHERE bulan = ? AND tahun = ?
");
$stmt->execute([$bulan_ini, $tahun_ini]);
$total_transaksi = (int) $stmt->fetchColumn();

// Menghitung total pengeluaran gaji bulan ini
$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(total_gaji), 0)
    FROM penggajian
    WHERE bulan = ? AND tahun = ?
");
$stmt->execute([$bulan_ini, $tahun_ini]);
$total_pengeluaran = (float) $stmt->fetchColumn();

// Mengambil lima transaksi penggajian terbaru
$stmt = $pdo->query("
    SELECT
        p.*,
        k.nomor_induk,
        k.nama,
        k.jabatan
    FROM penggajian p
    INNER JOIN karyawan k ON p.karyawan_id = k.id
    ORDER BY p.created_at DESC, p.id DESC
    LIMIT 5
");
$transaksi_terbaru = $stmt->fetchAll(PDO::FETCH_ASSOC);

$nama_bulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Aplikasi Penggajian</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #1e293b;
            padding: 25px 15px;
            color: white;
        }

        .sidebar h2 {
            font-size: 21px;
            margin: 0 0 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 8px;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #334155;
        }

        .main {
            margin-left: 240px;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
        }

        .tanggal {
            color: #64748b;
            font-size: 14px;
        }

        .welcome {
            background: #2563eb;
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin: 0 0 10px;
        }

        .welcome p {
            margin: 0;
            line-height: 1.6;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .stat-card h3 {
            color: #64748b;
            font-size: 14px;
            margin: 0 0 12px;
        }

        .stat-card p {
            font-size: 25px;
            font-weight: bold;
            margin: 0;
            color: #1e293b;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .card h3 {
            margin-top: 0;
            margin-bottom: 20px;
        }

        .menu-cepat {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .menu-cepat a {
            display: block;
            padding: 18px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .menu-cepat a:hover {
            background: #eff6ff;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #f1f5f9;
        }

        .kosong {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        @media (max-width: 900px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .menu-cepat {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }

            .stats,
            .menu-cepat {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Penggajian</h2>

    <a href="index.php" class="active">Dashboard</a>
    <a href="karyawan.php">Data Karyawan</a>
    <a href="penggajian.php">Penggajian</a>
    <a href="riwayat.php">Riwayat Gaji</a>
    <a href="laporan.php">Laporan Gaji</a>
</div>

<div class="main">

    <div class="header">
        <h1>Dashboard</h1>

        <div class="tanggal">
            <?= e(date('d-m-Y')); ?>
        </div>
    </div>

    <div class="welcome">
        <h2>Selamat Datang di Aplikasi Penggajian</h2>
        <p>
            Kelola data karyawan, proses penggajian,
            lihat riwayat pembayaran, dan cetak laporan
            gaji dalam satu aplikasi.
        </p>
    </div>

    <div class="stats">

        <div class="stat-card">
            <h3>Total Karyawan</h3>
            <p><?= $total_karyawan; ?> Orang</p>
        </div>

        <div class="stat-card">
            <h3>Transaksi Bulan Ini</h3>
            <p><?= $total_transaksi; ?> Transaksi</p>
        </div>

        <div class="stat-card">
            <h3>Total Gaji Bulan Ini</h3>
            <p><?= rupiah($total_pengeluaran); ?></p>
        </div>

    </div>

    <div class="card">
        <h3>Menu Cepat</h3>

        <div class="menu-cepat">
            <a href="karyawan.php">+ Kelola Data Karyawan</a>
            <a href="penggajian.php">+ Tambah Penggajian</a>
            <a href="riwayat.php">Lihat Riwayat Gaji</a>
            <a href="laporan.php">Lihat Laporan Gaji</a>
        </div>
    </div>

    <div class="card">

        <h3>Transaksi Penggajian Terbaru</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Induk</th>
                        <th>Nama Karyawan</th>
                        <th>Periode</th>
                        <th>Total Gaji</th>
                        <th>Tanggal Bayar</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($transaksi_terbaru) > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($transaksi_terbaru as $row): ?>
                            <tr>
                                <td><?= $no++; ?></td>

                                <td>
                                    <?= e($row['nomor_induk']); ?>
                                </td>

                                <td>
                                    <?= e($row['nama']); ?>
                                </td>

                                <td>
                                    <?= e($nama_bulan[(int) $row['bulan']] ?? '-'); ?>
                                    <?= e($row['tahun']); ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= rupiah($row['total_gaji']); ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= e($row['tanggal_bayar']); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="kosong">
                                Belum ada transaksi penggajian.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>
