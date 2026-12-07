<?php
require_once __DIR__ . '/config.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    set_flash('error', 'ID transaksi penggajian tidak valid.');
    redirect('riwayat.php');
}

$stmt = $pdo->prepare("
    SELECT
        p.*,
        k.nomor_induk,
        k.nama,
        k.jabatan
    FROM penggajian p
    INNER JOIN karyawan k ON p.karyawan_id = k.id
    WHERE p.id = ?
");
$stmt->execute([$id]);
$slip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$slip) {
    set_flash('error', 'Data slip gaji tidak ditemukan.');
    redirect('riwayat.php');
}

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

$periode = ($namaBulan[(int) $slip['bulan']] ?? '-') . ' ' . $slip['tahun'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - <?= e($slip['nama']) ?> (<?= e($periode) ?>)</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #243047;
            padding: 30px 15px;
        }

        .actions {
            max-width: 720px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .btn {
            padding: 11px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .btn-kembali {
            background: #64748b;
            color: white;
        }

        .btn-cetak {
            background: #2563eb;
            color: white;
        }

        .btn-cetak:hover {
            background: #1d4ed8;
        }

        .slip-card {
            max-width: 720px;
            margin: 0 auto;
            background: white;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        .slip-header {
            text-align: center;
            border-bottom: 2px solid #172554;
            padding-bottom: 16px;
            margin-bottom: 25px;
        }

        .slip-header h1 {
            margin: 0 0 6px;
            font-size: 23px;
            color: #172554;
        }

        .slip-header p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px 24px;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 6px;
        }

        .info-item span {
            color: #64748b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            font-size: 14px;
        }

        th, td {
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
            text-align: left;
        }

        .kanan {
            text-align: right;
        }

        .potongan {
            color: #dc2626;
        }

        .total-row th,
        .total-row td {
            background: #eff6ff;
            font-size: 16px;
            color: #172554;
        }

        .ttd {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            text-align: center;
            font-size: 14px;
        }

        .ttd-col {
            width: 210px;
        }

        .ttd-space {
            height: 65px;
        }

        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .slip-card {
                padding: 20px;
            }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .actions {
                display: none;
            }

            .slip-card {
                box-shadow: none;
                max-width: 100%;
                padding: 10px;
            }
        }
    </style>
</head>

<body>

<div class="actions">
    <a href="riwayat.php" class="btn btn-kembali">Kembali ke Riwayat</a>
    <button type="button" onclick="window.print()" class="btn btn-cetak">Cetak Slip Gaji</button>
</div>

<div class="slip-card">

    <div class="slip-header">
        <h1>SLIP GAJI KARYAWAN</h1>
        <p>Periode: <strong><?= e($periode) ?></strong></p>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <span>Nomor Induk</span>
            <strong><?= e($slip['nomor_induk']) ?></strong>
        </div>

        <div class="info-item">
            <span>Tanggal Bayar</span>
            <strong><?= e($slip['tanggal_bayar']) ?></strong>
        </div>

        <div class="info-item">
            <span>Nama Karyawan</span>
            <strong><?= e($slip['nama']) ?></strong>
        </div>

        <div class="info-item">
            <span>No. Slip</span>
            <strong>#SLIP-<?= str_pad((string) $slip['id'], 5, '0', STR_PAD_LEFT) ?></strong>
        </div>

        <div class="info-item">
            <span>Jabatan</span>
            <strong><?= e($slip['jabatan']) ?></strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Rincian Gaji</th>
                <th class="kanan">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Gaji Pokok</td>
                <td class="kanan"><?= rupiah($slip['gaji_pokok']) ?></td>
            </tr>
            <tr>
                <td>Tunjangan</td>
                <td class="kanan"><?= rupiah($slip['tunjangan']) ?></td>
            </tr>
            <tr>
                <td>Potongan</td>
                <td class="kanan potongan">- <?= rupiah($slip['potongan']) ?></td>
            </tr>
            <tr class="total-row">
                <th>Total Gaji Diterima</th>
                <th class="kanan"><?= rupiah($slip['total_gaji']) ?></th>
            </tr>
        </tbody>
    </table>

    <div class="ttd">
        <div class="ttd-col">
            <div>Penerima,</div>
            <div class="ttd-space"></div>
            <div><strong>( <?= e($slip['nama']) ?> )</strong></div>
        </div>

        <div class="ttd-col">
            <div>Mengetahui,</div>
            <div class="ttd-space"></div>
            <div><strong>( Bagian Keuangan )</strong></div>
        </div>
    </div>

</div>

</body>
</html>