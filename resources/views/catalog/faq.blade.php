@extends('layouts.app')
@section('title', 'Pertanyaan Umum')
@section('content')
<div class="mx-auto max-w-3xl px-4 py-10">
    <h1 data-split class="h-display text-4xl">Pertanyaan yang Sering Diajukan</h1>
    <div class="mt-8 grid gap-3">
        @foreach ([
            ['Berapa harga paving block?', 'Harga normal per m² tercantum di katalog. Harga akhir disepakati lewat nego setelah tim kami mengukur lokasi Anda.'],
            ['Apa saja jenis dan kualitas paving?', 'Tersedia model kotak, bata, hexagon, dan diamond dengan mutu K-300 hingga K-400. Detail ada di halaman setiap produk.'],
            ['Bagaimana proses pemesanan?', 'Pilih produk → ajukan pesanan dengan titik lokasi → survei & pengukuran → nego harga → nota & bayar DP → pemasangan → pelunasan.'],
            ['Apakah survei lokasi berbayar?', 'Survei dan pengukuran dilakukan sebelum pesanan dikonfirmasi, supaya jumlah paving akurat.'],
            ['Kenapa jumlah pesanan bisa berubah?', 'Perkiraan luas dari Anda bisa berbeda dengan hasil ukur. Sistem menampilkan perkiraan dan hasil ukur berdampingan agar perubahan jelas.'],
            ['Bagaimana cara menawar harga?', 'Setelah hasil ukur masuk, tawar lewat chat pada halaman pesanan. Tawaran di bawah batas akan diteruskan ke owner untuk disetujui.'],
            ['Berapa DP dan bagaimana membayarnya?', 'DP ' . config('paving.dp_percent') . '% dari total. Transfer ke rekening yang tampil di halaman pesanan, lalu konfirmasi nominal dan bukti. Karyawan kantor akan memverifikasi.'],
            ['Bagaimana saya tahu tanggal pemasangan?', 'Tanggal survei dan estimasi selesai tampil di halaman status pesanan. Anda juga mendapat notifikasi, termasuk bila pemasangan melewati estimasi.'],
        ] as [$q, $a])
            <details class="card group p-5 open:shadow-md">
                <summary class="flex cursor-pointer list-none items-center justify-between font-bold">{{ $q }}<span class="text-terra-600 transition group-open:rotate-45">＋</span></summary>
                <p class="mt-3 text-stone-600">{{ $a }}</p>
            </details>
        @endforeach
    </div>
</div>
@endsection
