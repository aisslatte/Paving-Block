# E-Commerce Paving Block (Laravel + MySQL)

Implementasi **F-01 s.d. F-11** dari dokumen *Empathize, Define, Ideate*: 4 peran (Owner, Karyawan Kantor, Karyawan Lapangan, Pelanggan).
UI: Tailwind CDN (tanpa `npm`), pola paving SVG, peta Leaflet/OpenStreetMap (tanpa API key), grafik Chart.js.

> Folder ini hanya **lapisan aplikasi** (`app`, `config`, `database`, `resources`, `routes`). Framework Laravel dipasang lewat Composer.

## Cara pasang (Windows XAMPP / Laragon, atau Linux/Mac)

Syarat: PHP ≥ 8.2, Composer, MySQL/MariaDB.

```bash
# 1. Buat proyek Laravel baru
composer create-project laravel/laravel paving-block
cd paving-block

# 2. Salin isi folder ini ke dalam proyek (TIMPA bila ditanya):
#    app/  config/  database/  resources/  routes/

# 3. Buat database kosong 'paving_block' (phpMyAdmin / mysql), lalu edit .env:
#    APP_NAME="Paving Roslaini"
#    APP_LOCALE=id
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=paving_block
#    DB_USERNAME=root
#    DB_PASSWORD=
#    (di Laravel 11/12 baris DB_* ada tapi diberi tanda #, hapus tanda # nya)

# 4. Zona waktu: buka config/app.php, ubah 'timezone' => 'Asia/Jakarta'

# 5. Migrasi + data contoh + link storage (untuk upload foto)
php artisan migrate --seed
php artisan storage:link

# 6. Jalankan
php artisan serve        # buka http://127.0.0.1:8000
```
Opsional (notifikasi keterlambatan otomatis): `php artisan schedule:work`.

## Akun demo (sandi: `password`)
| Peran | Email |
|---|---|
| Owner (Roslaini) | owner@paving.test |
| Karyawan Kantor (Kharina) | kantor@paving.test |
| Karyawan Lapangan (Fajar) | lapangan@paving.test |
| Pelanggan (Andi) | andi@paving.test |

## Peta fitur
| Fitur | Di mana |
|---|---|
| **F-01** Katalog & detail paving (cari/filter, FAQ, profil, bagikan tautan) | `/katalog`, `/katalog/{id}`, `/faq`, beranda |
| **F-02** Kalkulator estimasi awal | `/kalkulator` + panel di detail produk |
| **F-03** Keranjang, pemesanan, titik lokasi di peta | `/keranjang`, `/checkout` |
| **F-04** Riwayat & status pesanan (pelanggan, kantor, owner) | `/pesanan`, `/pesanan/{id}` (timeline 9 tahap) |
| **F-05** Chat & nego, batas nego → diteruskan ke owner | panel chat di `/pesanan/{id}`, keputusan owner di dashboard |
| **F-06** Billing, nota, konfirmasi & verifikasi pembayaran (Belum bayar → DP → Lunas) | panel billing/bayar di `/pesanan/{id}`, `/pesanan/{id}/nota` |
| **F-07** Hasil ukur & kondisi lokasi (HP, luas otomatis, foto) | panel "Input Hasil Ukur" (login lapangan) |
| **F-08** Tautan Google Maps otomatis & penugasan lapangan | tombol 📍 + notifikasi penugasan |
| **F-09** Jadwal survei, estimasi selesai, notifikasi (bayar diterima, telat) | panel jadwal kantor, `/notifikasi`, `orders:check-late` |
| **F-10** Dashboard pemantauan & rekap pendapatan harian/bulanan (+CSV) | `/owner/dashboard` |
| **F-11** Kelola harga dasar, batas nego, katalog, akun karyawan | `/owner/produk`, `/owner/karyawan` |

F-12 (payment gateway) dan F-13 (pelacakan posisi) **sengaja tidak dibuat** karena berstatus *Delete/tunda* di matriks prioritas.

## Alur uji cepat (sesuai dokumen)
1. **Andi**: katalog → tambah ke keranjang → checkout, klik peta → ajukan.
2. **Kharina**: buka pesanan → jadwalkan survei (pilih Fajar).
3. **Fajar**: buka tugas → isi panjang × lebar → simpan (luas & jumlah paving berubah otomatis).
4. **Andi/Kharina**: chat nego → ajukan tawaran total material. Coba tawaran di bawah batas → masuk ke **Roslaini** untuk disetujui.
5. **Kharina**: setujui tawaran → *Buat Billing* → nota terbit.
6. **Andi**: bayar DP (isi nominal) → **Kharina** verifikasi → status *Sudah bayar DP*.
7. **Kharina**: jadwalkan pemasangan + estimasi selesai (sistem cek bentrok jadwal).
8. **Fajar**: Mulai → Selesai dipasang. **Andi** melunasi → **Kharina** verifikasi → *Lunas*.
9. **Roslaini**: lihat dashboard & rekap.

## Aturan penting yang sudah diterapkan
- Total akhir = (harga satuan × luas terukur) + ongkir + biaya pasang, **dihitung server**, bukan diketik manual.
- Billing ditolak bila total material di bawah batas nego, kecuali owner menyetujui tawaran itu.
- Pelanggan tidak melihat angka batas nego; hanya kantor & owner.
- Pemasangan hanya bisa dijadwalkan setelah DP terverifikasi; karyawan lapangan tidak bisa dijadwalkan bentrok.
- Biaya (ongkir, biaya pasang/m², persen DP, rekening, nomor WA) diatur di `config/paving.php`.

## Struktur penting
```
app/Models                  Order, OrderItem, Product, Message, Payment, Notice, User
app/Http/Controllers        Public, Auth, Cart, Order, OrderAction, Owner, ProductAdmin, Staff, Notice
app/Http/Middleware         RoleMiddleware (akses per peran)
database/migrations         satu file untuk semua tabel
resources/views             layouts, catalog, cart, orders (show = pusat semua peran), admin
```

## Catatan perbaikan (review terhadap dokumen Empathize–Define–Ideate)
- Hapus produk: foto tidak lagi terhapus bila produk hanya dinonaktifkan (sudah dipakai pesanan).
- Verifikasi DP kini memeriksa nominal (persona kantor: "memverifikasi pembayaran sesuai nominal"); DP kurang → status tetap *Menunggu DP* dan pelanggan diminta menambah.
- Keranjang/checkout mengabaikan produk nonaktif; `est_area` pesanan dihitung dari item yang benar-benar masuk.
- Tawaran pelanggan di bawah batas nego juga memberi notifikasi ke karyawan kantor.
- Edit akun karyawan tanpa isi sandi tidak lagi berisiko error; registrasi pelanggan meregenerasi sesi.
