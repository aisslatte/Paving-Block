<?php
use App\Http\Controllers\{AuthController, CartController, NoticeController, OrderActionController, OrderController,
    OwnerController, ProductAdminController, PublicController, StaffController};
use App\Http\Middleware\RoleMiddleware as R;
use Illuminate\Support\Facades\Route;

// ── Publik (F-01, F-02) ──
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/katalog', [PublicController::class, 'catalog'])->name('catalog');
Route::get('/katalog/{product}', [PublicController::class, 'show'])->name('product.show');
Route::get('/kalkulator', [PublicController::class, 'calculator'])->name('calculator');
Route::get('/faq', [PublicController::class, 'faq'])->name('faq');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    // Notifikasi (F-09)
    Route::get('/notifikasi', [NoticeController::class, 'index'])->name('notices');
    Route::post('/notifikasi/baca-semua', [NoticeController::class, 'readAll'])->name('notices.readAll');
    Route::get('/notifikasi/{notice}', [NoticeController::class, 'read'])->name('notices.read');

    // Riwayat & status pesanan (F-04)
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show')->whereNumber('order');
    Route::get('/pesanan/{order}/nota', [OrderController::class, 'nota'])->name('orders.nota')->whereNumber('order');

    // ── Pelanggan: keranjang, checkout, pembayaran (F-03, F-06) ──
    Route::middleware(R::class . ':pelanggan')->group(function () {
        Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
        Route::post('/keranjang/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::patch('/keranjang/{product}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/keranjang/{product}', [CartController::class, 'remove'])->name('cart.remove');
        Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
        Route::post('/checkout', [OrderController::class, 'store'])->name('orders.store');
        Route::post('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
        Route::post('/pesanan/{order}/bayar', [OrderActionController::class, 'pay'])->name('orders.pay');
    });

    // ── Chat & nego (F-05): pelanggan, kantor, owner ──
    Route::middleware(R::class . ':pelanggan,kantor,owner')->group(function () {
        Route::post('/pesanan/{order}/pesan', [OrderActionController::class, 'message'])->name('orders.message');
    });
    Route::post('/tawaran/{message}/setuju', [OrderActionController::class, 'accept'])->name('offers.accept')
        ->middleware(R::class . ':pelanggan,kantor');
    Route::post('/tawaran/{message}/keputusan', [OrderActionController::class, 'decide'])->name('offers.decide')
        ->middleware(R::class . ':owner');

    // ── Karyawan kantor (F-06, F-08, F-09) ──
    Route::middleware(R::class . ':kantor')->group(function () {
        Route::post('/pesanan/{order}/survei', [OrderActionController::class, 'scheduleSurvey'])->name('orders.survey');
        Route::post('/pesanan/{order}/billing', [OrderActionController::class, 'billing'])->name('orders.billing');
        Route::post('/pembayaran/{payment}/verifikasi', [OrderActionController::class, 'verify'])->name('payments.verify');
        Route::post('/pesanan/{order}/pemasangan', [OrderActionController::class, 'scheduleInstall'])->name('orders.install');
    });

    // ── Karyawan lapangan (F-07, F-09) ──
    Route::middleware(R::class . ':lapangan')->group(function () {
        Route::post('/pesanan/{order}/ukur', [OrderActionController::class, 'measure'])->name('orders.measure');
        Route::post('/pesanan/{order}/progres', [OrderActionController::class, 'progress'])->name('orders.progress');
    });

    // ── Owner (F-10, F-11) ──
    Route::middleware(R::class . ':owner')->prefix('owner')->group(function () {
        Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/rekap.csv', [OwnerController::class, 'rekapCsv'])->name('admin.rekap');
        Route::resource('produk', ProductAdminController::class)->parameters(['produk' => 'product'])->except('show')->names('admin.products');
        Route::resource('karyawan', StaffController::class)->parameters(['karyawan' => 'user'])->except('show')->names('admin.staff');
    });
});
