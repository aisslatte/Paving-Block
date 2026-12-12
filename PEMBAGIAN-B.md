# Paket B — Aditya Rafelmagilang

**Isi pekerjaan:** Halaman owner: dashboard, daftar pesanan, kelola produk, kelola karyawan, notifikasi

## File baru di tahap ini

- `app/Http/Controllers/NoticeController.php`
- `app/Http/Controllers/OrderController.php`
- `app/Http/Controllers/OwnerController.php`
- `app/Http/Controllers/ProductAdminController.php`
- `app/Http/Controllers/StaffController.php`
- `resources/views/admin/dashboard.blade.php`
- `resources/views/admin/products/form.blade.php`
- `resources/views/admin/products/index.blade.php`
- `resources/views/admin/staff/form.blade.php`
- `resources/views/admin/staff/index.blade.php`
- `resources/views/notices/index.blade.php`
- `resources/views/orders/index.blade.php`

## Catatan

- Zip ini sudah berisi paket A, ditambah paket B.
- `orders/index.blade.php` dipakai semua peran (Semua Pesanan, Pesanan Saya, Pesanan Masuk, Tugas Saya).
- `notices/index.blade.php` dan `NoticeController` juga dipakai pelanggan dan karyawan.
- `OrderController` ikut di paket ini karena daftar pesanan ada di dalamnya. Method `checkout`, `store`, `cancel`, `show` adalah bagian paket C; `nota` bagian paket D.
