### `README.md` — Penggajian Karyawan

Salin ke file `README.md` di folder proyek **Penggajian Karyawan** (`penggajian_baru`):

```markdown
# Aplikasi Penggajian Karyawan

Aplikasi berbasis web (PHP & MySQL) untuk mengelola data karyawan, memproses penggajian bulanan, mencetak slip gaji, serta melihat riwayat dan laporan gaji karyawan.

## Fitur Utama
- **Data Karyawan**: Mengelola data karyawan (nomor induk, nama, jabatan, gaji pokok).
- **Proses Penggajian (`penggajian.php`)**: Menghitung total gaji otomatis dari gaji pokok, tunjangan, dan potongan, serta mencegah penggajian ganda pada bulan dan tahun yang sama untuk karyawan yang sama.
- **Validasi Bulan 12 (Desember)**: Memblokir transaksi penggajian pada bulan 12 (Desember) beserta notifikasi bahwa belum waktunya gajian.
- **Riwayat & Slip Gaji (`riwayat.php`, `slip_gaji.php`)**: Melihat riwayat penggajian dan membuka halaman slip gaji lengkap dengan tombol cetak.
- **Laporan Gaji (`laporan.php`)**: Menyaring laporan berdasarkan bulan dan tahun, menampilkan ringkasan transaksi dan total pengeluaran gaji, serta mendukung cetak laporan.

## Struktur Folder
```text
penggajian_baru/
├── config.php        # Koneksi database (db_penggajian_baru) & helper
├── index.php         # Dashboard penggajian
├── karyawan.php      # Kelola data karyawan
├── penggajian.php    # Form & proses penggajian + validasi bulan 12
├── riwayat.php       # Riwayat penggajian & akses slip gaji
├── slip_gaji.php     # Halaman detail & cetak slip gaji
├── laporan.php       # Filter & cetak laporan penggajian
└── README.md