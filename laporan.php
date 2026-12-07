<?php
require_once __DIR__ . '/config.php';

// Ambil filter bulan dan tahun
$bulan = isset($_GET['bulan']) ? (int)$_GET['bulan'] : 0;
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : (int) date('Y');

// Validasi filter
if ($bulan < 0 || $bulan > 12) {$bulan = 0;
}

if ($tahun < 2000 || $tahun > 2100) {$tahun = (int) date('Y');
}

// Susun query laporan
$sql = "SELECT
            p.id,
            p.bulan,
            p.tahun,
            p.gaji_pokok,
            p.tunjangan,
            p.potongan,
            p.total_gaji,
            p.tanggal_bayar,
            k.nomor_induk,
            k.nama,
            k.jabatan
        FROM penggajian p
        INNER JOIN karyawan k ON p.karyawan_id = k.id
        WHERE p.tahun = ?";

$params = [$tahun];

if ($bulan > 0) {$sql .= " AND p.bulan = ?";
    $params[] =$bulan;
}

$sql .= " ORDER BY p.bulan ASC, k.nama ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$laporan =$stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung total laporan
$total_gaji = 0;
$total_transaksi = count($laporan);

foreach ($laporan as$data) {
    $total_gaji +=$data['total_gaji'];
}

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
    <title>Laporan Gaji - Aplikasi Penggajian</title>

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
            width: 230px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #1e293b;
            padding: 25px 15px;
            color: white;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #334155;
        }

        .main {
            margin-left: 230px;
            padding: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        h1 {
            margin-top: 0;
        }

        .filter {
            display: flex;
            align-items: end;
            gap: 15px;
            flex-wrap: wrap;
        }

        .filter div {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        select, input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button, .btn-reset {
            padding: 11px 17px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-filter {
            background: #2563eb;
            color: white;
        }

        .btn-cetak {
            background: #16a34a;
            color: white;
            margin-bottom: 15px;
        }

        .btn-reset {
            background: #64748b;
            color: white;
        }

        .btn-slip {
            display: inline-block;
            padding: 5px 10px;
            background: #16a34a;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .ringkasan {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .ringkasan .item {
            flex: 1;
            min-width: 200px;
            background: #eff6ff;
            padding: 20px;
            border-radius: 8px;
        }

        .item h3 {
            margin: 0 0 10px;
            color: #475569;
            font-size: 15px;
        }

        .item p {
            margin: 0;
            font-size: 23px;
            font-weight: bold;
            color: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 960px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f1f5f9;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .judul-cetak {
            display: none;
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
        }

        @media print {
            body {
                background: white;
            }

            .sidebar,
            .filter-card,
            .btn-cetak,
            .kolom-slip {
                display: none !important;
            }

            .main {
                margin: 0;
                padding: 0;
            }

            .card {
                box-shadow: none;
                padding: 10px;
            }

            .judul-cetak {
                display: block;
                text-align: center;
                margin-bottom: 20px;
            }

            table {
                min-width: 0;
            }

            th, td {
                font-size: 10px;
                padding: 7px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Penggajian</h2>
    <a href="index.php">Dashboard</a>
    <a href="karyawan.php">Data Karyawan</a>
    <a href="penggajian.php">Penggajian</a>
    <a href="riwayat.php">Riwayat Gaji</a>
    <a href="laporan.php" class="active">Laporan Gaji</a>
</div>

<div class="main">

    <h1>Laporan Gaji Karyawan</h1>

    <div class="card filter-card">
        <h3>Filter Laporan</h3>

        <form method="GET" action="laporan.php" class="filter">

            <div>
                <label>Bulan</label>
                <select name="bulan">
                    <option value="0">Semua Bulan</option>

                    <?php foreach ($nama_bulan as $nomor =>$nama): ?>
                        <option value="<?= $nomor; ?>"
                            <?= $bulan ===$nomor ? 'selected' : ''; ?>>
                            <?= e($nama); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>Tahun</label>
                <input type="number" name="tahun"
                       value="<?= e($tahun); ?>"
                       min="2000" max="2100">
            </div>

            <button type="submit" class="btn-filter">
                Tampilkan
            </button>

            <a href="laporan.php" class="btn-reset">
                Reset
            </a>

        </form>
    </div>

    <div class="card">
        <div class="ringkasan">
            <div class="item">
                <h3>Jumlah Transaksi</h3>
                <p><?= $total_transaksi; ?></p>
            </div>

            <div class="item">
                <h3>Total Pengeluaran Gaji</h3>
                <p><?= rupiah($total_gaji); ?></p>
            </div>
        </div>
    </div>

    <div class="card">

        <div class="judul-cetak">
            <h2>LAPORAN PENGGAJIAN KARYAWAN</h2>
            <p>
                Periode:
                <?= $bulan > 0 ? e($nama_bulan[$bulan]) : 'Semua Bulan'; ?>
                <?= e($tahun); ?>
            </p>
        </div>

        <button class="btn-cetak" onclick="window.print()">
            Cetak Laporan
        </button>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Induk</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>Periode</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Potongan</th>
                        <th>Total Gaji</th>
                        <th>Tanggal Bayar</th>
                        <th class="kolom-slip">Slip</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($total_transaksi > 0): ?>
                        <?php $no = 1; ?>

                        <?php foreach ($laporan as$row): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= e($row['nomor_induk']); ?></td>
                                <td><?= e($row['nama']); ?></td>
                                <td><?= e($row['jabatan']); ?></td>
                                <td>
                                    <?= e($nama_bulan[(int)$row['bulan']] ?? '-'); ?>
                                    <?= e($row['tahun']); ?>
                                </td>
                                <td><?= rupiah($row['gaji_pokok']); ?></td>
                                <td><?= rupiah($row['tunjangan']); ?></td>
                                <td><?= rupiah($row['potongan']); ?></td>
                                <td><strong><?= rupiah($row['total_gaji']); ?></strong></td>
                                <td><?= e($row['tanggal_bayar']); ?></td>
                                <td class="kolom-slip">
                                    <a href="slip_gaji.php?id=<?= (int) $row['id']; ?>" class="btn-slip">
                                        Slip Gaji
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="11" style="text-align:center;">
                                Belum ada data penggajian pada periode ini.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

                <?php if ($total_transaksi > 0): ?>
                    <tfoot>
                        <tr>
                            <th colspan="8" style="text-align:right;">
                                Total Seluruh Gaji
                            </th>
                            <th colspan="3"><?= rupiah($total_gaji); ?></th>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>

    </div>

</div>

</body>
</html>