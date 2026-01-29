# Test IT - Laravel Sales App

Project ini memenuhi kebutuhan:
- CRUD Produk
- CRUD Customer
- CRUD Transaksi (header + detail)
- Validasi kode unik + alphanumeric
- Invoice auto-generate `INV/YYMM/0001`
- Stok berkurang saat transaksi, restore saat edit/hapus

## Setup
1. Copy env: `copy .env.example .env`
2. Edit `.env` untuk MySQL:
   - `DB_DATABASE=...`
   - `DB_USERNAME=...`
   - `DB_PASSWORD=...`
3. Generate key: `php artisan key:generate`
4. Migrate: `php artisan migrate`
5. Seed demo data: `php artisan db:seed`
6. Run server: `php artisan serve`

## Catatan Implementasi
- Validasi kode produk/customer hanya alphanumeric.
- Tidak bisa hapus produk/customer jika sudah dipakai transaksi.
- Transaksi menyimpan snapshot customer (kode, nama, alamat).
- Harga net dihitung diskon bertingkat (disc1 -> disc2 -> disc3).
- Laporan penjualan bulanan: `/reports/sales`

## Struktur
- Produk: `app/Models/Product.php`, `app/Http/Controllers/ProductController.php`
- Customer: `app/Models/Customer.php`, `app/Http/Controllers/CustomerController.php`
- Transaksi: `app/Models/Transaction.php`, `app/Models/TransactionItem.php`,
  `app/Http/Controllers/TransactionController.php`
- Views: `resources/views/*`
