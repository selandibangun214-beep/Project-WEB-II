# Aplikasi Kasir Minimarket

Aplikasi berbasis web (PHP & MySQL) untuk menangani transaksi penjualan harian kasir minimarket, pengelolaan barang/produk, perhitungan total belanja & kembalian, serta riwayat/laporan transaksi kasir.

## Fitur Utama
- **Manajemen Produk / Barang**: Menambah, mengubah, menghapus, dan memantau stok barang minimarket.
- **Transaksi Kasir (POS)**: Memilih barang, mengatur jumlah beli, menghitung subtotal, total bayar, dan uang kembalian secara otomatis.
- **Pengurangan Stok Otomatis**: Stok barang berkurang otomatis saat transaksi kasir berhasil disimpan.
- **Struk / Riwayat Transaksi**: Melihat daftar transaksi kasir dan mencetak bukti/struk transaksi.
- **Laporan Kasir**: Rekap transaksi penjualan berdasarkan tanggal/periode tertentu.

## Struktur Folder (Contoh)
```text
kasir_minimarket/
├── config.php          # Koneksi database & fungsi bantuan
├── index.php           # Dashboard kasir
├── produk.php          # Kelola data barang & stok
├── kasir.php           # Halaman transaksi kasir
├── riwayat_kasir.php   # Riwayat transaksi kasir
├── struk.php           # Tampilan & cetak struk transaksi
├── laporan_kasir.php   # Laporan pendapatan kasir
└── README.md