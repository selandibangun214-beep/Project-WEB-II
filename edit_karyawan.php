
<?php
require_once __DIR__ . '/includes/config.php';

// Ambil ID karyawan dari URL
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id <= 0) {
    set_flash('danger', 'ID karyawan tidak valid.');
    redirect('karyawan.php');
}

// Ambil data karyawan
$stmt = $pdo->prepare("SELECT * FROM karyawan WHERE id = ?");
$stmt->execute([$id]);
$karyawan = $stmt->fetch();

if (!$karyawan) {
    set_flash('danger', 'Data karyawan tidak ditemukan.');
    redirect('karyawan.php');
}

// Proses perubahan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor = trim($_POST['nomor_induk'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $gaji = (float) ($_POST['gaji_pokok'] ?? 0);

    if ($nomor === '' || $nama === '' || $jabatan === '' || $gaji <= 0) {
        set_flash('danger', 'Semua kolom wajib diisi dan gaji harus lebih dari 0.');
        redirect('edit_karyawan.php?id=' . $id);
    }

    try {
        $stmt = $pdo->prepare(
            "UPDATE karyawan
             SET nomor_induk = ?, nama = ?, jabatan = ?, gaji_pokok = ?
             WHERE id = ?"
        );

        $stmt->execute([$nomor, $nama, $jabatan, $gaji, $id]);

        set_flash('success', 'Data karyawan berhasil diperbarui.');
        redirect('karyawan.php');

    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            set_flash('danger', 'Nomor induk tersebut sudah digunakan karyawan lain.');
        } else {
            set_flash('danger', 'Gagal memperbarui data karyawan.');
        }

        redirect('edit_karyawan.php?id=' . $id);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Karyawan</title>

    <style>
        * { box-sizing: border-box; }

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

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
        }

        .panel {
            background: white;
            padding: 28px;
            border-radius: 14px;
            max-width: 750px;
            box-shadow: 0 4px 18px rgba(0,0,0,.04);
        }

        .field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #dbe2ea;
            border-radius: 8px;
        }

        button {
            padding: 13px 20px;
            border: 0;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .kembali {
            display: inline-block;
            margin-left: 10px;
            color: #2563eb;
            text-decoration: none;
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
    <a href="karyawan.php" class="active">Data Karyawan</a>
    <a href="penggajian.php">Penggajian</a>
    <a href="riwayat.php">Riwayat Gaji</a>
</aside>

<main class="main">
    <h1>Edit Data Karyawan</h1>
    <p>Perbarui informasi karyawan.</p>

    <?php tampilkan_flash(); ?>

    <section class="panel">
        <form method="POST">

            <input type="hidden" name="id" value="<?= (int) $karyawan['id'] ?>">

            <div class="field">
                <label>Nomor Induk Karyawan</label>
                <input
                    type="text"
                    name="nomor_induk"
                    value="<?= e($karyawan['nomor_induk']) ?>"
                    required
                >
            </div>

            <div class="field">
                <label>Nama Karyawan</label>
                <input
                    type="text"
                    name="nama"
                    value="<?= e($karyawan['nama']) ?>"
                    required
                >
            </div>

            <div class="field">
                <label>Jabatan</label>
                <input
                    type="text"
                    name="jabatan"
                    value="<?= e($karyawan['jabatan']) ?>"
                    required
                >
            </div>

            <div class="field">
                <label>Gaji Pokok</label>
                <input
                    type="number"
                    name="gaji_pokok"
                    min="1"
                    value="<?= e($karyawan['gaji_pokok']) ?>"
                    required
                >
            </div>

            <button type="submit">Simpan Perubahan</button>

            <a href="karyawan.php" class="kembali">Kembali</a>

        </form>
    </section>
</main>

</body>
</html>
