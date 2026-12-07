<?php
require_once __DIR__ . '/config.php';

$namaBulan = [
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

// Mengambil filter bulan dan tahun
$bulan = (int) ($_GET['bulan'] ?? 0);
$tahun = (int) ($_GET['tahun'] ?? 0);

// Query riwayat penggajian
$sql = "SELECT
            p.*,
            k.nomor_induk,
            k.nama,
            k.jabatan
        FROM penggajian p
        INNER JOIN karyawan k
            ON p.karyawan_id = k.id";

$params = [];
$conditions = [];

if ($bulan >= 1 && $bulan <= 12) {
    $conditions[] = "p.bulan = ?";
    $params[] = $bulan;
}

if ($tahun >= 2000 && $tahun <= 2100) {
    $conditions[] = "p.tahun = ?";
    $params[] = $tahun;
}

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY p.tahun DESC, p.bulan DESC, p.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$riwayat = $stmt->fetchAll();

// Menghitung total gaji
$totalGaji = 0;

foreach ($riwayat as $data) {
    $totalGaji += (float) $data['total_gaji'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Penggajian</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #243047;
        }

        .sidebar {
            position: fixed;
            width: 245px;
            height: 100vh;
            background: #172554;
            padding: 28px 18px;
            color: white;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            padding: 14px;
            margin-bottom: 9px;
            color: #dbeafe;
            text-decoration: none;
            border-radius: 9px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: #2563eb;
            color: white;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 14px;
            margin-bottom: 22px;
            box-shadow: 0 4px 18px rgba(0,0,0,.04);
        }

        .filter {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: end;
        }

        .filter label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 14px;
        }

        select,
        input {
            padding: 11px;
            border: 1px solid #dbe2ea;
            border-radius: 8px;
            min-width: 150px;
        }

        button {
            padding: 12px 18px;
            border: 0;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .reset {
            color: #2563eb;
            text-decoration: none;
            padding: 12px;
        }

        .btn-slip {
            display: inline-block;
            padding: 7px 12px;
            background: #16a34a;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-slip:hover {
            background: #15803d;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 920px;
        }

        th,
        td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e5eaf1;
        }

        th {
            background: #f8fafc;
        }

        .total {
            font-size: 21px;
            font-weight: bold;
            color: #166534;
        }

        @media (max-width: 700px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">PAYROLL APP</div>

    <a href="index.php">Dashboard</a>
    <a href="karyawan.php">Data Karyawan</a>
    <a href="penggajian.php">Penggajian</a>
    <a href="riwayat.php" class="active">Riwayat Gaji</a>
</aside>

<main class="main">

    <h1>Riwayat Penggajian</h1>
    <p>Daftar transaksi pembayaran gaji karyawan.</p>

    <?php tampilkan_flash(); ?>

    <section class="panel">
        <h3>Filter Riwayat</h3>

        <form method="GET" class="filter">

            <div>
                <label>Bulan</label>

                <select name="bulan">
                    <option value="">Semua Bulan</option>

                    <?php foreach ($namaBulan as $nomor => $nama): ?>
                        <option value="<?= $nomor ?>"
                            <?= $bulan === $nomor ? 'selected' : '' ?>>
                            <?= e($nama) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div>
                <label>Tahun</label>

                <input
                    type="number"
                    name="tahun"
                    min="2000"
                    max="2100"
                    value="<?= $tahun > 0 ? e($tahun) : '' ?>"
                    placeholder="Contoh: 2026"
                >
            </div>

            <button type="submit">Tampilkan</button>

            <a href="riwayat.php" class="reset">Reset</a>

        </form>
    </section>

    <section class="panel">

        <h3>Daftar Transaksi</h3>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal Bayar</th>
                        <th>Nomor Induk</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Periode</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Potongan</th>
                        <th>Total Gaji</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($riwayat) > 0): ?>

                        <?php foreach ($riwayat as $i => $data): ?>

                            <tr>
                                <td><?= $i + 1 ?></td>

                                <td>
                                    <?= e($data['tanggal_bayar']) ?>
                                </td>

                                <td>
                                    <?= e($data['nomor_induk']) ?>
                                </td>

                                <td>
                                    <?= e($data['nama']) ?>
                                </td>

                                <td>
                                    <?= e($data['jabatan']) ?>
                                </td>

                                <td>
                                    <?= e($namaBulan[(int) $data['bulan']]) ?>
                                    <?= e($data['tahun']) ?>
                                </td>

                                <td>
                                    <?= rupiah($data['gaji_pokok']) ?>
                                </td>

                                <td>
                                    <?= rupiah($data['tunjangan']) ?>
                                </td>

                                <td>
                                    <?= rupiah($data['potongan']) ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= rupiah($data['total_gaji']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <a href="slip_gaji.php?id=<?= (int) $data['id'] ?>" class="btn-slip">
                                        Slip Gaji
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="11">
                                Belum ada transaksi penggajian.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>

        <hr style="border:0;border-top:1px solid #e5eaf1;margin:22px 0;">

        <p>
            Total transaksi:
            <strong><?= count($riwayat) ?></strong>
        </p>

        <p>
            Total gaji:
            <span class="total">
                <?= rupiah($totalGaji) ?>
            </span>
        </p>

    </section>

</main>

</body>
</html>