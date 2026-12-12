# Paket A — Aisyah

**Isi pekerjaan:** Halaman publik: halaman depan, katalog, login (+ pondasi project)

## File baru di tahap ini

- `app/Http/Controllers/AuthController.php`
- `app/Http/Controllers/Controller.php`
- `app/Http/Controllers/PublicController.php`
- `app/Http/Middleware/RoleMiddleware.php`
- `app/Models/Message.php`
- `app/Models/Notice.php`
- `app/Models/Order.php`
- `app/Models/OrderItem.php`
- `app/Models/Payment.php`
- `app/Models/Product.php`
- `app/Models/User.php`
- `app/Providers/AppServiceProvider.php`
- `config/paving.php`
- `database/migrations/2026_01_01_000000_create_paving_tables.php`
- `database/seeders/DatabaseSeeder.php`
- `resources/views/auth/login.blade.php`
- `resources/views/auth/register.blade.php`
- `resources/views/catalog/_card.blade.php`
- `resources/views/catalog/calculator.blade.php`
- `resources/views/catalog/faq.blade.php`
- `resources/views/catalog/index.blade.php`
- `resources/views/home.blade.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/partials/paving.blade.php`
- `routes/console.php`
- `routes/web.php`

## Catatan

- Tahap pertama estafet. Berisi juga bagian yang dipakai bersama: route, model, database, layout, config.
- Setup: `composer install`, salin `.env.example` jadi `.env`, atur database, `php artisan key:generate`, `php artisan migrate --seed`, `php artisan storage:link`, `php artisan serve`.
- Sebelum paket lain ditambahkan, halaman yang belum ada (detail produk, keranjang, dashboard, pesanan) akan error. Itu wajar.
- Yang dipegang untuk responsi: `PublicController` (home, catalog, calculator, faq), `AuthController`, view `home`, `catalog/*`, `auth/*`.
