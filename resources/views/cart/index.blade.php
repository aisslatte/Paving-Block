@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
<div class="mx-auto max-w-5xl px-4 py-10">
    <h1 class="h-display text-4xl">Keranjang</h1>
    @if (!$cart)
        <div class="card mt-8 p-12 text-center"><div class="text-5xl">🧱</div><p class="mt-3 text-stone-600">Keranjang masih kosong.</p><a href="{{ route('catalog') }}" class="btn btn-primary mt-4">Lihat Katalog</a></div>
    @else
        @php $totArea = 0; $mat = 0; @endphp
        <div class="mt-6 grid gap-4 lg:grid-cols-3">
            <div class="grid gap-4 lg:col-span-2">
                @foreach ($cart as $pid => $area)
                    @php $p = $products[$pid] ?? null; if (!$p) continue; $totArea += $area; $mat += $area * $p->base_price; @endphp
                    <div class="card flex gap-4 overflow-hidden">
                        <div class="w-32 shrink-0">@include('partials.paving', ['p' => $p, 'class' => 'h-full min-h-[8rem]'])</div>
                        <div class="flex-1 py-3 pr-4">
                            <div class="font-bold">{{ $p->name }}</div>
                            <div class="text-xs text-stone-500">{{ $p->size }} · @rp($p->base_price)/m²</div>
                            <div class="mt-3 flex flex-wrap items-end gap-2">
                                <form method="post" action="{{ route('cart.update', $p) }}" class="flex items-end gap-2">@csrf @method('PATCH')
                                    <div class="w-28"><label class="label">Luas (m²)</label><input class="input" type="number" step="0.5" min="1" name="area" value="{{ $area }}"></div>
                                    <button class="btn btn-soft">Ubah</button>
                                </form>
                                <form method="post" action="{{ route('cart.remove', $p) }}">@csrf @method('DELETE')<button class="btn btn-ghost text-red-600">Hapus</button></form>
                                <div class="ml-auto h-display text-lg text-terra-700">@rp($area * $p->base_price)</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <aside class="card h-fit p-5">
                <div class="font-bold">Ringkasan estimasi</div>
                <div class="mt-3 grid gap-1 text-sm">
                    <div class="flex justify-between"><span>Total luas</span><b>{{ $totArea }} m²</b></div>
                    <div class="flex justify-between"><span>Paving</span><b>@rp($mat)</b></div>
                    <div class="flex justify-between"><span>Ongkos kirim</span><b>@rp(config('paving.shipping_fee'))</b></div>
                    <div class="flex justify-between"><span>Biaya pasang</span><b>@rp($totArea * config('paving.install_per_m2'))</b></div>
                    <div class="mt-2 flex justify-between border-t pt-2 text-base"><span>Estimasi total</span><b class="text-terra-700">@rp($mat + config('paving.shipping_fee') + $totArea * config('paving.install_per_m2'))</b></div>
                </div>
                <p class="mt-3 text-xs text-stone-500">Estimasi awal. Harga final menyusul setelah survei & nego.</p>
                <a href="{{ route('checkout') }}" class="btn btn-primary mt-4 w-full">Lanjut: Isi Lokasi →</a>
            </aside>
        </div>
    @endif
</div>
@endsection
