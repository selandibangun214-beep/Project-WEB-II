<?php
require_once __DIR__ . '/config.php';

$errors = [];

// Mengambil data karyawan untuk pilihan form
$stmt = $pdo->query("SELECT id, nomor_induk, nama, jabatan, gaji_pokok FROM karyawan ORDER BY nama ASC");
$daftar_karyawan = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Proses simpan penggajian
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $karyawan_id = (int) ($_POST['karyawan_id'] ?? 0);
    $bulan = (int) ($_POST['bulan'] ?? 0);
    $tahun = (int) ($_POST['tahun'] ?? 0);
    $tanggal_bayar = $_POST['tanggal_bayar'] ?? '';
    $tunjangan = (int) ($_POST['tunjangan'] ?? 0);
    $potongan = (int) ($_POST['potongan'] ?? 0);

    // Validasi karyawan
    $stmt = $pdo->prepare("SELECT * FROM karyawan WHERE id = ?");
    $stmt->execute([$karyawan_id]);
    $karyawan = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$karyawan) {
        $errors[] = 'Silakan pilih karyawan yang valid.';
    }

    if ($bulan < 1 || $bulan > 12) {
        $errors[] = 'Bulan penggajian tidak valid.';
    } elseif ($bulan === 12) {
        $errors[] = 'Bulan 12 (Desember) tidak bisa digunakan karena belum waktunya gajian.';
    }

    if ($tahun < 2000 || $tahun > 2100) {
        $errors[] = 'Tahun penggajian tidak valid.';
    }

    if ($tanggal_bayar === '') {
        $errors[] = 'Tanggal pembayaran harus diisi.';
    } else {
        $tanggal_valid = DateTime::createFromFormat('Y-m-d', $tanggal_bayar);
        if (!$tanggal_valid || $tanggal_valid->format('Y-m-d') !== $tanggal_bayar) {
            $errors[] = 'Format tanggal pembayaran tidak valid.';
        }
    }

    if ($tunjangan < 0 || $potongan < 0) {
        $errors[] = 'Tunjangan dan potongan tidak boleh negatif.';
    }

    if ($karyawan && $potongan > ((int) $karyawan['gaji_pokok'] + $tunjangan)) {
        $errors[] = 'Potongan tidak boleh lebih besar dari jumlah gaji dan tunjangan.';
    }

    if (empty($errors)) {
        $gaji_pokok = (int) $karyawan['gaji_pokok'];
        $total_gaji = $gaji_pokok + $tunjangan - $potongan;

        try {
            $stmt = $pdo->prepare("
                INSERT INTO penggajian
                (karyawan_id, bulan, tahun, gaji_pokok, tunjangan, potongan, total_gaji, tanggal_bayar)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $karyawan_id,
                $bulan,
                $tahun,
                $gaji_pokok,
                $tunjangan,
                $potongan,
                $total_gaji,
                $tanggal_bayar
            ]);

            set_flash('success', 'Penggajian berhasil disimpan.');
            redirect('penggajian.php');

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'Penggajian untuk karyawan tersebut pada bulan dan tahun itu sudah pernah dibuat.';
            } else {
                $errors[] = 'Terjadi kesalahan saat menyimpan penggajian.';
            }
        }
    }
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
    <title>Penggajian - Aplikasi Penggajian</title>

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

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .info-gaji {
            background: #eff6ff;
            padding: 16px;
            border-radius: 7px;
            margin-top: 18px;
            line-height: 1.8;
        }

        .info-gaji strong {
            color: #1d4ed8;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 20px;
        }

        button:hover {
            background: #1d4ed8;
        }

        .alert {
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        #notifBulan12 {
            display: none;
            margin-top: 15px;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Penggajian</h2>
    <a href="index.php">Dashboard</a>
    <a href="karyawan.php">Data Karyawan</a>
    <a href="penggajian.php" class="active">Penggajian</a>
    <a href="riwayat.php">Riwayat Gaji</a>
    <a href="laporan.php">Laporan Gaji</a>
</div>

<div class="main">

    <h1>Penggajian Karyawan</h1>

    <?php tampilkan_flash(); ?>

    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <?php foreach ($errors as $error): ?>
                <div><?= e($error); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h3>Form Penggajian</h3>

        <?php if (count($daftar_karyawan) > 0): ?>

            <form method="POST" action="penggajian.php" id="formPenggajian">

                <div class="form-grid">

                    <div class="form-group full">
                        <label for="karyawan_id">Pilih Karyawan</label>

                        <select name="karyawan_id" id="karyawan_id" required>
                            <option value="">-- Pilih Karyawan --</option>

                            <?php foreach ($daftar_karyawan as $k): ?>
                                <option
                                    value="<?= (int) $k['id']; ?>"
                                    data-gaji="<?= (int) $k['gaji_pokok']; ?>"
                                    <?= isset($_POST['karyawan_id']) && (int) $_POST['karyawan_id'] === (int) $k['id'] ? 'selected' : ''; ?>
                                >
                                    <?= e($k['nomor_induk']); ?> -
                                    <?= e($k['nama']); ?> -
                                    <?= e($k['jabatan']); ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="bulan">Bulan Penggajian</label>

                        <select name="bulan" id="bulan" required>
                            <option value="">-- Pilih Bulan --</option>

                            <?php foreach ($nama_bulan as $nomor => $nama): ?>
                                <option value="<?= $nomor; ?>"
                                    <?= isset($_POST['bulan']) && (int) $_POST['bulan'] === $nomor ? 'selected' : ''; ?>>
                                    <?= e($nama); ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tahun">Tahun Penggajian</label>

                        <input
                            type="number"
                            name="tahun"
                            id="tahun"
                            min="2000"
                            max="2100"
                            value="<?= e($_POST['tahun'] ?? date('Y')); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="tanggal_bayar">Tanggal Pembayaran</label>

                        <input
                            type="date"
                            name="tanggal_bayar"
                            id="tanggal_bayar"
                            value="<?= e($_POST['tanggal_bayar'] ?? date('Y-m-d')); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="gaji_pokok_tampil">Gaji Pokok</label>

                        <input
                            type="text"
                            id="gaji_pokok_tampil"
                            value="Rp 0"
                            readonly
                        >
                    </div>

                    <div class="form-group">
                        <label for="tunjangan">Tunjangan (Rp)</label>

                        <input
                            type="number"
                            name="tunjangan"
                            id="tunjangan"
                            min="0"
                            value="<?= e($_POST['tunjangan'] ?? 0); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="potongan">Potongan (Rp)</label>

                        <input
                            type="number"
                            name="potongan"
                            id="potongan"
                            min="0"
                            value="<?= e($_POST['potongan'] ?? 0); ?>"
                            required
                        >
                    </div>

                </div>

                <div id="notifBulan12" class="alert error">
                    Notif: Bulan 12 (Desember) tidak bisa digunakan karena belum waktunya gajian!
                </div>

                <div class="info-gaji">
                    <div>Gaji Pokok: <strong id="info_pokok">Rp 0</strong></div>
                    <div>Tunjangan: <strong id="info_tunjangan">Rp 0</strong></div>
                    <div>Potongan: <strong id="info_potongan">Rp 0</strong></div>
                    <hr>
                    <div>Total Gaji: <strong id="info_total">Rp 0</strong></div>
                </div>

                <button type="submit" name="simpan" id="btnSimpan">
                    Simpan Penggajian
                </button>

            </form>

        <?php else: ?>

            <div class="alert error">
                Belum ada data karyawan. Silakan tambahkan karyawan terlebih dahulu.
            </div>

            <a href="karyawan.php">Buka Data Karyawan</a>

        <?php endif; ?>

    </div>

</div>

<script>
const pilihanKaryawan = document.getElementById('karyawan_id');
const pilihanBulan = document.getElementById('bulan');
const notifBulan12 = document.getElementById('notifBulan12');
const btnSimpan = document.getElementById('btnSimpan');
const inputTunjangan = document.getElementById('tunjangan');
const inputPotongan = document.getElementById('potongan');
const tampilGajiPokok = document.getElementById('gaji_pokok_tampil');

function formatRupiah(nilai) {
    return 'Rp ' + Number(nilai).toLocaleString('id-ID');
}

function cekBulan12() {
    if (!pilihanBulan || !notifBulan12) return;

    const adalahBulan12 = Number(pilihanBulan.value) === 12;
    notifBulan12.style.display = adalahBulan12 ? 'block' : 'none';

    if (btnSimpan) {
        btnSimpan.disabled = adalahBulan12;
        btnSimpan.style.opacity = adalahBulan12 ? '0.6' : '1';
        btnSimpan.style.cursor = adalahBulan12 ? 'not-allowed' : 'pointer';
    }
}

function hitungGaji() {
    if (!pilihanKaryawan) return;

    const opsi = pilihanKaryawan.options[pilihanKaryawan.selectedIndex];

    const pokok = Number(opsi?.dataset.gaji || 0);
    const tunjangan = Math.max(0, Number(inputTunjangan.value || 0));
    const potongan = Math.max(0, Number(inputPotongan.value || 0));
    const total = pokok + tunjangan - potongan;

    tampilGajiPokok.value = formatRupiah(pokok);

    document.getElementById('info_pokok').textContent = formatRupiah(pokok);
    document.getElementById('info_tunjangan').textContent = formatRupiah(tunjangan);
    document.getElementById('info_potongan').textContent = formatRupiah(potongan);
    document.getElementById('info_total').textContent = formatRupiah(total);
}

if (pilihanBulan) {
    pilihanBulan.addEventListener('change', function () {
        cekBulan12();
        if (Number(pilihanBulan.value) === 12) {
            alert('Bulan 12 (Desember) tidak bisa digunakan karena belum waktunya gajian.');
        }
    });
    cekBulan12();
}

if (pilihanKaryawan) {
    pilihanKaryawan.addEventListener('change', hitungGaji);
    inputTunjangan.addEventListener('input', hitungGaji);
    inputPotongan.addEventListener('input', hitungGaji);

    hitungGaji();
}
</script>

</body>
</html>
```[cite: 5]

Begitu **Desember** dipilih pada dropdown bulan, popup `alert` dan kotak notif merah langsung muncul, tombol simpan ikut terkunci, dan validasi PHP di server juga tetap melindunginya[cite: 5].