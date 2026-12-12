<?php
namespace Database\Seeders;

use App\Models\{Notice, Order, Product, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Roslaini', 'email' => 'owner@paving.test', 'phone' => '081200000001', 'role' => 'owner', 'password' => 'password']);
        User::create(['name' => 'Kharina', 'email' => 'kantor@paving.test', 'phone' => '081200000002', 'role' => 'kantor', 'password' => 'password']);
        User::create(['name' => 'Fajar', 'email' => 'lapangan@paving.test', 'phone' => '081200000003', 'role' => 'lapangan', 'password' => 'password']);
        $andi = User::create(['name' => 'Andi', 'email' => 'andi@paving.test', 'phone' => '081200000004', 'role' => 'pelanggan', 'password' => 'password']);

        $rows = [
            ['Paving Kotak Abu Natural', 'Kotak', 'Abu-abu', '#9aa0a6', 'kotak', '20 × 20 cm, tebal 6 cm', 'K-300 · Pejalan kaki & carport', 'Klasik, rapi, cocok untuk halaman dan teras. Permukaan halus, mudah dibersihkan.', 95000, 86000],
            ['Paving Bata Merah Holland', 'Bata', 'Merah Bata', '#b5523b', 'bata', '21 × 10,5 cm, tebal 6 cm', 'K-350 · Kendaraan ringan', 'Gaya Holland dengan nuansa hangat. Pola susun bisa running bond atau herringbone.', 110000, 100000],
            ['Paving Hexagon Abu Tua', 'Hexagon', 'Abu Tua', '#6b7075', 'hexagon', 'Sisi 14 cm, tebal 6 cm', 'K-300 · Taman & jalan setapak', 'Bentuk segi enam yang tampil modern dan mengunci rapat.', 125000, 114000],
            ['Paving Bata Hitam Premium', 'Bata', 'Hitam', '#2f3237', 'bata', '21 × 10,5 cm, tebal 8 cm', 'K-400 · Kendaraan berat', 'Kekuatan tinggi untuk garasi dan area parkir. Tampilan elegan.', 115000, 105000],
            ['Paving Diamond Cokelat', 'Diamond', 'Cokelat', '#8a5a3c', 'diamond', '20 × 20 cm, tebal 6 cm', 'K-300 · Pejalan kaki', 'Pola belah ketupat yang memberi kesan lapang pada halaman sempit.', 130000, 118000],
            ['Paving Kotak Cream Terang', 'Kotak', 'Cream', '#d9c9a6', 'kotak', '30 × 30 cm, tebal 6 cm', 'K-300 · Teras & taman', 'Warna terang yang membuat halaman terasa sejuk dan bersih.', 120000, 110000],
        ];
        foreach ($rows as $r) {
            Product::create(['name' => $r[0], 'type' => $r[1], 'color' => $r[2], 'color_hex' => $r[3], 'pattern' => $r[4], 'size' => $r[5],
                'quality' => $r[6], 'description' => $r[7], 'base_price' => $r[8], 'nego_min_price' => $r[9]]);
        }

        $o = Order::create(['code' => Order::makeCode(), 'user_id' => $andi->id, 'address' => 'Jl. Contoh No. 12, Pekanbaru, Riau',
            'lat' => 0.5071, 'lng' => 101.4478, 'note' => 'Halaman depan rumah, tanah datar.', 'est_area' => 25]);
        $o->items()->create(['product_id' => 1, 'est_area' => 25, 'unit_price' => 95000]);
        Notice::toRole('kantor', 'Pesanan baru', "Pesanan {$o->code} dari Andi menunggu dijadwalkan survei.", $o->id);
    }
}
