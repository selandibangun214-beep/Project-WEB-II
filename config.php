
<?php
session_start();

$host = 'localhost';
$dbname = 'db_penggajian_baru';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
}

// Mengamankan teks sebelum ditampilkan ke halaman
function e($value): string
{
    if (is_array($value) || is_object($value)) {
        $value = json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Format angka menjadi rupiah
function rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

// Menyimpan pesan sementara
function set_flash($jenis, $pesan): void
{
    $_SESSION['flash'] = [
        'jenis' => $jenis,
        'pesan' => $pesan
    ];
}

// Menampilkan pesan sementara
function tampilkan_flash(): void
{
    if (!isset($_SESSION['flash'])) {
        return;
    }

    $flash = $_SESSION['flash'];

    echo '<div class="alert alert-' . e($flash['jenis'] ?? 'info') . '">';
    echo e($flash['pesan'] ?? '');
    echo '</div>';

    unset($_SESSION['flash']);
}

// Mengarahkan halaman
function redirect($halaman): void
{
    header('Location: ' . $halaman);
    exit;
}
