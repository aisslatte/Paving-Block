@extends('layouts.app')
@section('content')
{{-- HERO --}}
<section class="relative overflow-hidden bg-ink text-white">
    <div class="absolute inset-0 opacity-30">@include('partials.paving', ['p' => (object) ['id' => 9, 'color_hex' => '#2a2f2c', 'pattern' => 'hexagon'], 'class' => 'h-full'])</div>
    <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 md:grid-cols-5 md:py-24">
        <div class="md:col-span-3">
            <span class="badge bg-terra-600/20 text-terra-300 ring-1 ring-terra-500/40">Survei lokasi gratis · Nego lewat chat · Dipasang rapi</span>
            <h1 data-split class="h-display mt-5 text-5xl leading-[1.05] md:text-7xl">Halaman rumahmu,<br>dipasang <span class="text-terra-400">rapi</span><br>tanpa ribet.</h1>
            <p class="mt-5 max-w-xl text-lg text-stone-300">Pilih paving block dari katalog, ajukan pesanan lengkap dengan titik lokasi, pantau survei, nego harga, bayar DP, hingga tanggal selesai pemasangan, semuanya di satu tempat.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('catalog') }}" class="btn btn-primary !px-6 !py-3 text-base">Lihat Katalog →</a>
                <a href="{{ route('calculator') }}" class="btn border border-white/30 !px-6 !py-3 text-base text-white hover:bg-white/10">Hitung Estimasi</a>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-3 md:col-span-2">
            @foreach ($products->take(4) as $i => $p)
                <a href="{{ route('product.show', $p) }}" class="group overflow-hidden rounded-2xl ring-1 ring-white/10 {{ $i % 2 ? 'mt-6' : '' }}">
                    @include('partials.paving', ['p' => $p, 'class' => 'h-36 transition group-hover:scale-105'])
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ALUR --}}
<section class="mx-auto max-w-7xl px-4 py-16">
    <h2 data-split class="h-display text-3xl md:text-4xl">Dari pilih sampai terpasang, <span class="text-terra-600">terlihat jelas.</span></h2>
    <div class="mt-8 grid gap-4 md:grid-cols-5">
        @foreach ([['🧱','Pilih & pesan','Pilih paving, isi perkiraan luas, tandai titik lokasi di peta.'],['📐','Survei & ukur','Tim lapangan mengukur lokasi, luas dan kebutuhan dihitung otomatis.'],['💬','Nego harga','Tawar lewat chat pesanan, kesepakatan tersimpan rapi.'],['🧾','Nota & DP','Total dihitung sistem, bayar DP dan pantau statusnya.'],['🏠','Pasang & selesai','Lihat estimasi selesai, notifikasi, lalu pelunasan.']] as $i => [$ic,$t,$d])
            <div class="card relative p-5">
                <div class="absolute -top-3 right-4 h-display text-5xl text-sand-300">{{ $i + 1 }}</div>
                <div class="text-3xl">{{ $ic }}</div>
                <div class="mt-3 font-bold">{{ $t }}</div>
                <p class="mt-1 text-sm text-stone-600">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- PRODUK --}}
<section class="bg-sand-100 py-16">
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex items-end justify-between"><h2 data-split class="h-display text-3xl md:text-4xl">Pilihan favorit</h2><a href="{{ route('catalog') }}" class="font-bold text-terra-600">Semua produk →</a></div>
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($products as $p) @include('catalog._card', ['p' => $p]) @endforeach
        </div>
    </div>
</section>

{{-- PROFIL --}}
<section class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 md:grid-cols-2">
    <div>
        <h2 data-split class="h-display text-3xl md:text-4xl">Tentang {{ config('paving.name') }}</h2>
        <p class="mt-4 text-stone-600">Usaha paving block keluarga yang melayani penjualan sekaligus pemasangan. Kini seluruh proses dari survei sampai pelunasan tercatat dalam satu sistem sehingga pelanggan tak perlu menunggu antrean chat dan tidak ada pesanan yang terlewat.</p>
        <div class="mt-6 grid grid-cols-3 gap-4 text-center">
            @foreach ([['Gratis','Survei lokasi'],['K-300+','Mutu paving'],[config('paving.dp_percent').'%','DP pemesanan']] as [$n,$l])
                <div class="card p-4"><div class="h-display text-2xl text-terra-600">{{ $n }}</div><div class="text-xs font-semibold text-stone-500">{{ $l }}</div></div>
            @endforeach
        </div>
    </div>
    <div class="grid grid-cols-3 gap-2">
        @foreach (['kotak' => '#9aa0a6', 'bata' => '#b5523b', 'diamond' => '#8a5a3c', 'hexagon' => '#6b7075', 'kotak ' => '#d9c9a6', 'bata ' => '#2f3237'] as $pat => $col)
            <div class="overflow-hidden rounded-2xl">@include('partials.paving', ['p' => (object) ['id' => $loop->index, 'color_hex' => $col, 'pattern' => trim($pat)], 'class' => 'h-32'])</div>
        @endforeach
    </div>
</section>
@endsection
