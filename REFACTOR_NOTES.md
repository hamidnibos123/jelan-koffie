# Catatan Refactor Jelang Dashboard

Tanggal refactor: 25 Juni 2026

## Perubahan logic

1. Harga transaksi dihitung ulang di server melalui `SalePricingService`.
2. Transaksi baru ditolak ketika kas masih tertutup.
3. Transaksi yang sudah masuk periode closing tidak dapat diedit.
4. Harga satuan transaksi disimpan pada kolom `unit_price`.
5. Menu yang sudah memiliki riwayat penjualan tidak dapat dihapus.
6. Foreign key penjualan menggunakan `restrictOnDelete`.
7. Closing kas dan pembukaan hari baru memakai transaksi database serta row locking.
8. Nomor hari operasional dibuat unik.
9. Filter tanggal laporan menggunakan awal dan akhir hari.
10. Filter kategori diteruskan ke export Excel dan PDF.
11. Query analitik yang khusus MySQL diganti dengan pengelompokan yang kompatibel lintas database.
12. Harga dan mini-chart KPI memakai data nyata, bukan angka contoh.
13. Kategori lama `Non-Coffee` dan `Food` dinormalisasi.
14. Riwayat closing tidak ikut terhapus saat akun penutup dihapus.

## Perubahan tampilan

1. Tema Filament kustom dengan sidebar gelap bernuansa kopi.
2. Card, tabel, tombol, form, badge, dan topbar mendapat hierarchy visual yang lebih kuat.
3. Dashboard memiliki hero section, informasi periode, dan filter yang lebih rapi.
4. Halaman login ditulis ulang dan struktur HTML-nya diseimbangkan.
5. Halaman closing dan laporan dirapikan.
6. Tag HTML pada PDF laporan diperbaiki.

## File penting baru

- `app/Services/SalePricingService.php`
- `app/Support/MenuCategories.php`
- `database/migrations/2026_06_25_000001_add_unit_price_to_sales_table.php`
- `database/migrations/2026_06_25_000002_protect_sales_history.php`
- `database/migrations/2026_06_25_000003_normalize_menu_categories.php`
- `database/migrations/2026_06_25_000004_protect_closing_history.php`
- `tests/Feature/SaleIntegrityTest.php`

## Batas refactor tahap ini

Struktur transaksi belum dipecah menjadi header nota dan detail item. Akibatnya metrik “jumlah transaksi” masih menghitung jumlah baris penjualan. Perubahan struktur tersebut sebaiknya dilakukan sebagai tahap terpisah karena membutuhkan migration data dan perubahan form kasir yang lebih besar.
