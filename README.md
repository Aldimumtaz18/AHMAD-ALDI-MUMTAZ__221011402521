# Aplikasi Pengadaan Barang & Perlengkapan Rumah Tangga (Koperasi)

Ini adalah starter kit minimal berbasis **PHP 8 + MySQL** untuk memenuhi tugas:
- Modul: Customer, Item, Transaction (Sales Header + Detail), Petugas/Level, Identitas.
- Login & Role (admin/kasir/manager).
- Keranjang sementara via `transaction_temp`, commit ke `sales` + `transaction_detail`.
- UI sederhana memakai Bootstrap 5 + DataTables (CDN).

## Cara Menjalankan
1. Import `sql/schema.sql` ke MySQL.
   - Ubah hash password admin menggunakan PHP:
     ```php
     echo password_hash('admin123', PASSWORD_BCRYPT);
     ```
     Lalu update kolom `users.password_hash`.
2. Set DocumentRoot ke folder `public/` (atau buka `public/login.php`).
3. Sesuaikan kredensial DB via environment variable:
   - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` (opsional, default `root` tanpa password).

## Struktur
- `app/Database.php` : Koneksi PDO.
- `includes/auth.php`, `includes/csrf.php`, `includes/layout.php` : sesi, CSRF, layout.
- `public/login.php`, `public/logout.php`, `public/index.php` : entry point.
- `pages/customers.php`, `pages/items.php`, `pages/sales_new.php`, `pages/sales_view.php`, `pages/users.php` : modul.
- `sql/schema.sql` : skema DB.

## Catatan
- Tambahkan validasi & sanitasi input lanjutan untuk produksi.
- Untuk cetak invoice/PDF, tambahkan `dompdf/dompdf` via Composer dan buat `pages/print_invoice.php`.
- Tambahkan laporan penjualan, filter tanggal, dan export CSV sesuai kebutuhan.