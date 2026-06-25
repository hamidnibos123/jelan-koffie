# Jelang Dashboard

Dashboard operasional dan Business Intelligence sederhana untuk **Jelang Koffie**, dibangun menggunakan Laravel 12 dan Filament 3.

## Fitur utama

- Dashboard berbeda untuk Owner dan Admin
- Pencatatan penjualan dan status pembayaran
- Master menu dengan kategori terpusat
- Closing kas dan pembukaan hari operasional baru
- Laporan PDF dan Excel
- Grafik pendapatan, produk terlaris, jam ramai, dan Business Insights
- Tema Filament kustom bernuansa kopi

## Persyaratan

- PHP 8.2 atau lebih baru
- Composer 2
- Node.js 20 atau lebih baru
- MySQL/MariaDB

## Instalasi lokal

Jalankan perintah berikut dari folder project:

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Buat database bernama `jelang_dashboard`, lalu sesuaikan konfigurasi database pada `.env`. Setelah itu jalankan:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan optimize:clear
php artisan serve
```

Untuk mode development dengan Vite:

```bash
npm run dev
```

Buka `http://127.0.0.1:8000/admin`.

## Akun demo

| Role | Email | Password |
|---|---|---|
| Admin | `admin@cafe.com` | `password` |
| Owner | `owner@cafe.com` | `password` |

Ganti password akun demo sebelum aplikasi digunakan secara nyata.

## Update project lama

Sebelum menjalankan migration baru, buat backup database. Kemudian jalankan:

```bash
git pull
composer install
npm install
php artisan migrate
npm run build
php artisan optimize:clear
php artisan test
```

Migration baru akan menyimpan `unit_price` pada transaksi lama, melindungi riwayat penjualan dari penghapusan menu, dan memberi constraint unik pada nomor hari operasional.

## Catatan struktur transaksi

Saat ini satu baris pada tabel `sales` masih dianggap satu transaksi/menu. Untuk tahap pengembangan berikutnya, struktur ideal adalah memisahkan tabel `transactions` dan `transaction_items` agar satu nota dapat memiliki beberapa menu. Refactor ini sengaja belum dilakukan agar data dan alur aplikasi lama tetap kompatibel.

## Pengujian

```bash
php artisan test
```

Pengujian integritas dasar mencakup redirect panel, perhitungan harga oleh server, dan perlindungan penghapusan menu yang sudah memiliki riwayat transaksi.
