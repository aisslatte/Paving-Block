@extends('layouts.app')
@section('title', $product->name)
@section('content')
<div class="mx-auto max-w-7xl px-4 py-10">
    <a href="{{ route('catalog') }}" class="text-sm font-bold text-terra-600">← Kembali ke katalog</a>
    <div class="mt-4 grid gap-8 lg:grid-cols-2">
        <div class="overflow-hidden rounded-3xl shadow-xl ring-1 ring-stone-200">@include('partials.paving', ['p' => $product, 'class' => 'h-80 lg:h-[28rem]'])</div>
        <div>
            <span class="badge bg-sand-200 text-stone-700">{{ $product->type }} · {{ $product->color }}</span>
            <h1 data-split class="h-display mt-3 text-4xl">{{ $product->name }}</h1>
            <p class="mt-3 text-stone-600">{{ $product->description }}</p>
            <div class="mt-5 flex items-end gap-2"><span class="h-display text-4xl text-terra-700">@rp($product->base_price)</span><span class="pb-1 text-stone-500">/ m² · harga normal</span></div>

            <dl class="card mt-5 grid grid-cols-2 gap-px overflow-hidden bg-stone-200 text-sm">
                @foreach (['Jenis' => $product->type, 'Warna' => $product->color, 'Ukuran' => $product->size, 'Kualitas' => $product->quality ?: '-'] as $k => $v)
                    <div class="bg-white p-3"><dt class="text-xs font-bold uppercase text-stone-500">{{ $k }}</dt><dd class="font-semibold">{{ $v }}</dd></div>
                @endforeach
            </dl>

            <div class="card mt-5 p-5">
                <div class="font-bold">Perkiraan kebutuhan</div>
                <form method="post" action="{{ route('cart.add', $product) }}" class="mt-3 flex flex-wrap items-end gap-3">@csrf
                    <div class="w-36"><label class="label">Luas area (m²)</label><input id="area" class="input" type="number" step="0.5" min="1" name="area" value="10"></div>
                    <button class="btn btn-primary">🛒 Tambah ke Keranjang</button>
                </form>
                <div id="est" class="mt-4 grid gap-1 rounded-xl bg-sand-100 p-4 text-sm"></div>
                <p class="mt-2 text-xs text-stone-500">Ini <b>estimasi awal</b>, bukan harga final. Harga akhir ditetapkan setelah survei dan nego.</p>
            </div>

            <div class="mt-5 flex flex-wrap gap-2">
                <a class="btn btn-ghost" target="_blank" href="https://wa.me/?text={{ urlencode($product->name . ' - ' . route('product.show', $product)) }}">📤 Bagikan via WhatsApp</a>
                <button type="button" class="btn btn-ghost" onclick="navigator.clipboard.writeText(location.href); this.textContent='✅ Tautan disalin'">🔗 Salin tautan</button>
            </div>
        </div>
    </div>
    @if ($related->count())
        <h2 data-split class="h-display mt-14 text-2xl">Pilihan serupa</h2>
        <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach ($related as $p) @include('catalog._card', ['p' => $p]) @endforeach</div>
    @endif
</div>
@endsection
@push('scripts')
<script>
const price = {{ (float) $product->base_price }}, ship = {{ config('paving.shipping_fee') }}, inst = {{ config('paving.install_per_m2') }};
const rp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
function calc() {
    const a = parseFloat(document.getElementById('area').value) || 0;
    document.getElementById('est').innerHTML =
      `<div class="flex justify-between"><span>Paving (${a} m² × ${rp(price)})</span><b>${rp(a*price)}</b></div>
       <div class="flex justify-between"><span>Ongkos kirim</span><b>${rp(ship)}</b></div>
       <div class="flex justify-between"><span>Biaya pasang (${rp(inst)}/m²)</span><b>${rp(a*inst)}</b></div>
       <div class="mt-1 flex justify-between border-t border-stone-300 pt-2 text-base"><span>Estimasi total</span><b class="text-terra-700">${rp(a*price+ship+a*inst)}</b></div>`;
}
document.getElementById('area').addEventListener('input', calc); calc();
</script>
@endpush
