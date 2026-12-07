
<?php
require_once __DIR__ . '/config.php';

// Simpan data karyawan baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $nomor_induk = trim($_POST['nomor_induk'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $gaji_pokok = (int) ($_POST['gaji_pokok'] ?? 0);

    if ($nomor_induk === '' || $nama === '' || $jabatan === '' || $gaji_pokok <= 0) {
        set_flash('error', 'Semua data harus diisi dengan benar.');
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO karyawan (nomor_induk, nama, jabatan, gaji_pokok)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$nomor_induk, $nama, $jabatan, $gaji_pokok]);

            set_flash('success', 'Data karyawan berhasil ditambahkan.');
        } catch (PDOException $e) {
            set_flash('error', 'Gagal menyimpan. Nomor induk mungkin sudah digunakan.');
        }
    }

    redirect('karyawan.php');
}

// Hapus data karyawan
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    try {
        $stmt = $pdo->prepare("DELETE FROM karyawan WHERE id = ?");
        $stmt->execute([$id]);

        set_flash('success', 'Data karyawan berhasil dihapus.');
    } catch (PDOException $e) {
        set_flash('error', 'Data tidak bisa dihapus karena sudah memiliki riwayat penggajian.');
    }

    redirect('karyawan.php');
}

// Ambil seluruh data karyawan
$stmt = $pdo->query("SELECT * FROM karyawan ORDER BY id DESC");
$karyawan = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Karyawan - Aplikasi Penggajian</title>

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

        input {
            width: 100%;
            padding: 11px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f1f5f9;
        }

        .aksi {
            display: flex;
            gap: 7px;
        }

        .btn-edit, .btn-hapus {
            color: white;
            text-decoration: none;
            padding: 7px 11px;
            border-radius: 5px;
            font-size: 13px;
        }

        .btn-edit {
            background: #2563eb;
        }

        .btn-hapus {
            background: #dc2626;
        }

        .alert {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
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

            .card {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>Penggajian</h2>
    <a href="index.php">Dashboard</a>
    <a href="karyawan.php" class="active">Data Karyawan</a>
    <a href="penggajian.php">Penggajian</a>
    <a href="riwayat.php">Riwayat Gaji</a>
    <a href="laporan.php">Laporan Gaji</a>
</div>

<div class="main">

    <h1>Data Karyawan</h1>

    <?php tampilkan_flash(); ?>

    <div class="card">
        <h3>Tambah Karyawan</h3>

        <form method="POST" action="karyawan.php">
            <label>Nomor Induk</label>
            <input type="text" name="nomor_induk" required>

            <label>Nama Karyawan</label>
            <input type="text" name="nama" required>

            <label>Jabatan</label>
            <input type="text" name="jabatan" required>

            <label>Gaji Pokok</label>
            <input type="number" name="gaji_pokok" min="1" required>

            <button type="submit" name="simpan">Simpan Karyawan</button>
        </form>
    </div>

    <div class="card">
        <h3>Daftar Karyawan</h3>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Induk</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Gaji Pokok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($karyawan) > 0): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($karyawan as $row): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= e($row['nomor_induk']); ?></td>
                            <td><?= e($row['nama']); ?></td>
                            <td><?= e($row['jabatan']); ?></td>
                            <td><?= rupiah($row['gaji_pokok']); ?></td>

                            <td>
                                <div class="aksi">
                                    <!-- Tombol Edit menuju edit_karyawan.php -->
                                    <a class="btn-edit"
                                       href="edit_karyawan.php?id=<?= (int) $row['id']; ?>">
                                        Edit
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <a class="btn-hapus"
                                       href="karyawan.php?hapus=<?= (int) $row['id']; ?>"
                                       onclick="return confirm('Yakin ingin menghapus karyawan ini?')">
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">Belum ada data karyawan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
