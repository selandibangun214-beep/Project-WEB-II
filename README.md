# Sistem Informasi Kasir Minimarket & Penggajian Karyawan

Dokumentasi lengkap untuk dua modul aplikasi berbasis web menggunakan **PHP** dan **MySQL (PDO)** yang dirancang secara terpisah namun saling melengkapi operasional usaha: **Modul Kasir Minimarket (POS)** dan **Modul Penggajian Karyawan (Payroll)**.

## Ringkasan Modul

| Aspek | Tugas 1: Kasir Minimarket | Tugas 2: Penggajian Karyawan |
| :--- | :--- | :--- |
| **Fokus Utama** | Transaksi penjualan harian, stok barang, dan cetak struk belanja. | Manajemen data karyawan, perhitungan gaji bulanan, slip gaji, dan laporan. |
| **Folder Proyek** | `kasir_minimarket/` | `penggajian_baru/` |
| **Database** | `db_kasir_minimarket` | `db_penggajian_baru` |
| **Aturan Khusus** | Pengurangan stok barang otomatis setiap transaksi berhasil. | Pemblokiran input penggajian untuk **Bulan 12 (Desember)** karena belum waktunya gajian & pencegahan gaji ganda per periode. |

---

## Tugas 1: Aplikasi Kasir Minimarket (Point of Sale)

Aplikasi untuk menangani transaksi penjualan harian di kasir minimarket, mengelola stok barang, menghitung total belanja serta kembalian, hingga mencetak struk dan laporan penjualan.

### Fitur Utama Kasir Minimarket

* **Dashboard Kasir (`index.php`)**: Ringkasan total produk, jumlah transaksi hari ini, dan total omzet harian.
* **Manajemen Produk / Barang (`produk.php`)**: Tambah, ubah, hapus, dan pantau ketersediaan stok barang (`kode_barang`, `nama_barang`, `harga`, `stok`).
* **Transaksi Kasir (`kasir.php`)**: Pemilihan barang, pengaturan jumlah beli (`qty`), kalkulasi subtotal, total belanja, input uang bayar, dan hitung kembalian otomatis.
* **Update Stok Otomatis**: Setiap transaksi yang disimpan akan langsung mengurangi jumlah stok barang terkait di database.
* **Riwayat & Cetak Struk (`riwayat_kasir.php` & `struk.php`)**: Daftar riwayat transaksi kasir lengkap dengan halaman struk belanja yang siap dicetak (`window.print()`).
* **Laporan Penjualan Kasir (`laporan_kasir.php`)**: Rekapitulasi transaksi dan pendapatan kasir berdasarkan filter tanggal/periode.

### Struktur Folder Kasir Minimarket

```text
kasir_minimarket/
├── config.php              # Koneksi database PDO & fungsi helper
├── index.php               # Dashboard utama kasir
├── produk.php              # Kelola data barang & stok
├── kasir.php               # Halaman transaksi kasir (POS)
├── riwayat_kasir.php       # Daftar riwayat transaksi kasir
├── struk.php               # Tampilan & cetak struk pembayaran
├── laporan_kasir.php       # Laporan rekapitulasi penjualan
└── README.md               # Dokumentasi proyek
```

### Struktur Tabel Database (`db_kasir_minimarket`)

1. **`produk`**:
   * `id` (`INT`, PK, Auto Increment)
   * `kode_barang` (`VARCHAR`, Unique)
   * `nama_barang` (`VARCHAR`)
   * `harga` (`INT` / `DECIMAL`)
   * `stok` (`INT`)
   * `created_at` (`TIMESTAMP`)

2. **`transaksi_kasir`**:
   * `id` (`INT`, PK, Auto Increment)
   * `no_transaksi` (`VARCHAR`, Unique)
   * `tanggal_transaksi` (`DATETIME`)
   * `total_belanja` (`INT` / `DECIMAL`)
   * `uang_bayar` (`INT` / `DECIMAL`)
   * `kembalian` (`INT` / `DECIMAL`)

3. **`detail_transaksi_kasir`**:
   * `id` (`INT`, PK, Auto Increment)
   * `transaksi_id` (`INT`, FK -> `transaksi_kasir.id`)
   * `produk_id` (`INT`, FK -> `produk.id`)
   * `qty` (`INT`)
   * `harga_satuan` (`INT` / `DECIMAL`)
   * `subtotal` (`INT` / `DECIMAL`)

---

## Tugas 2: Aplikasi Penggajian Karyawan (Payroll)

Aplikasi untuk mengelola data master karyawan, memproses penggajian bulanan dengan aturan validasi periode, melihat riwayat pembayaran, mencetak laporan gaji, serta mencetak slip gaji individu karyawan.

### Fitur Utama Penggajian Karyawan

* **Dashboard Penggajian (`index.php`)**: Ringkasan total karyawan, jumlah transaksi penggajian bulan berjalan, total pengeluaran gaji bulan berjalan, dan 5 transaksi terbaru.
* **Manajemen Data Karyawan (`karyawan.php` & `edit_karyawan.php`)**: Tambah, ubah, dan hapus data karyawan (`nomor_induk`, `nama`, `jabatan`, `gaji_pokok`) dengan proteksi hapus jika sudah memiliki riwayat gaji.
* **Proses Penggajian (`penggajian.php`)**:
  * Kalkulasi otomatis `Total Gaji = Gaji Pokok + Tunjangan - Potongan` secara *real-time*.
  * **Validasi Bulan 12 (Desember)**: Sistem memblokir penggajian untuk bulan Desember (notifikasi langsung di antarmuka, menonaktifkan tombol simpan, dan validasi di sisi server) karena belum waktunya gajian.
  * Mencegah penggajian ganda untuk karyawan pada bulan dan tahun yang sama.
* **Riwayat Gaji (`riwayat.php`)**: Menampilkan seluruh riwayat pembayaran gaji dengan filter bulan dan tahun, dilengkapi tombol akses cepat **Slip Gaji**.
* **Slip Gaji Karyawan (`slip_gaji.php`)**: Rincian gaji resmi per karyawan (nomor slip, tanggal bayar, rincian pendapatan/potongan, kolom tanda tangan) dengan tombol cetak (`window.print()`).
* **Laporan Gaji (`laporan.php`)**: Rekapitulasi penggajian berdasarkan filter bulan dan tahun beserta ringkasan total transaksi dan total pengeluaran gaji yang siap cetak.

### Struktur Folder Penggajian Karyawan

```text
penggajian_baru/
├── config.php              # Koneksi database (db_penggajian_baru) & fungsi helper
├── index.php               # Dashboard utama penggajian
├── karyawan.php            # Daftar & tambah data karyawan
├── edit_karyawan.php       # Form ubah data karyawan
├── penggajian.php          # Form input penggajian & validasi bulan 12
├── riwayat.php             # Daftar riwayat gaji & akses slip gaji
├── slip_gaji.php           # Halaman detail & cetak slip gaji per karyawan
├── laporan.php             # Filter & cetak laporan rekapitulasi gaji
└── README.md               # Dokumentasi proyek
```

### Struktur Tabel Database (`db_penggajian_baru`)

1. **`karyawan`**:
   * `id` (`INT`, PK, Auto Increment)
   * `nomor_induk` (`VARCHAR`, Unique)
   * `nama` (`VARCHAR`)
   * `jabatan` (`VARCHAR`)
   * `gaji_pokok` (`INT` / `DECIMAL`)

2. **`penggajian`**:
   * `id` (`INT`, PK, Auto Increment)
   * `karyawan_id` (`INT`, FK -> `karyawan.id`)
   * `bulan` (`TINYINT` / `INT`, `1` - `12`)
   * `tahun` (`INT`)
   * `gaji_pokok` (`INT` / `DECIMAL`)
   * `tunjangan` (`INT` / `DECIMAL`)
   * `potongan` (`INT` / `DECIMAL`)
   * `total_gaji` (`INT` / `DECIMAL`)
   * `tanggal_bayar` (`DATE`)
   * `created_at` (`TIMESTAMP`)

---

## Kebutuhan Sistem & Cara Menjalankan (XAMPP)

### Kebutuhan Sistem

* **Web Server**: Apache (XAMPP / Laragon /