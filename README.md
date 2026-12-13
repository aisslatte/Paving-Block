# 🧱 Sistem Pemesanan & Manajemen Pemasangan Paving Block

Aplikasi web berbasis **Laravel** untuk mengelola alur bisnis penjualan dan jasa pemasangan paving block secara terintegrasi—mulai dari katalog produk, kalkulator estimasi kebutuhan material, negosiasi harga, pengiriman, hingga penjadwalan tukang di lapangan.

---

## ✨ Fitur Utama

### 1. Katalog & Pelanggan
- **Katalog & Detail Produk:** Daftar varian paving block lengkap dengan spesifikasi dan halaman FAQ.
- **Kalkulator Estimasi Paving:** Menghitung perkiraan kebutuhan jumlah paving block berdasarkan luas area pemasangan.
- **Keranjang & Checkout:** Pemesanan produk beserta penentuan titik lokasi pengiriman dan perhitungan ongkos kirim otomatis.
- **Negosiasi & Kesepakatan:** Fitur diskusi/chat langsung di dalam detail pesanan untuk menyepakati harga maupun jadwal sebelum pembayaran.
- **Pelacakan Pesanan & Notifikasi:** Pemantauan status pesanan, pembayaran, pembatalan, hingga progres pemasangan.

### 2. Koordinator & Operasional Kantor
- **Papan Koordinasi (*Coordinator Board* & *Plan*):** Mengatur alur pesanan masuk, verifikasi kesepakatan, dan perencanaan proyek.
- **Perencanaan Kru (*Crew Planner*):** Pembagian jadwal kerja tukang/pekerja lapangan secara terstruktur.

### 3. Tim Lapangan
- **Panel Lapangan:** Pemantauan tugas instalasi/pemasangan di lokasi proyek dan pembaruan progres pengerjaan.

### 4. Owner & Admin
- **Dashboard Monitoring:** Ringkasan performa penjualan, pesanan aktif, dan operasional.
- **Manajemen Produk & Staf:** Pengelolaan data katalog paving block, data pekerja/tukang, serta akun staf.

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP, Laravel Framework
- **Frontend:** Laravel Blade, CSS / JavaScript, Vite
- **Database:** MySQL / MariaDB (dengan Laravel Migrations & Seeders)

---

## Aturan penting yang sudah diterapkan
- Total akhir = (harga satuan × luas terukur) + ongkir + biaya pasang, **dihitung server**, bukan diketik manual.
- Billing ditolak bila total material di bawah batas nego, kecuali owner menyetujui tawaran itu.
- Pelanggan tidak melihat angka batas nego; hanya kantor & owner.
- Pemasangan hanya bisa dijadwalkan setelah DP terverifikasi; karyawan lapangan tidak bisa dijadwalkan bentrok.
- Biaya (ongkir, biaya pasang/m², persen DP, rekening, nomor WA) diatur di `config/paving.php`.

