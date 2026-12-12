@extends('layouts.app')
@section('title', 'Kalkulator Estimasi')
@section('content')
<div class="mx-auto max-w-5xl px-4 py-10">
    <h1 data-split class="h-display text-4xl">Kalkulator Estimasi Biaya</h1>
    <p class="mt-1 text-stone-600">Masukkan perkiraan ukuran area. Hasilnya <b>perkiraan awal</b>, harga final ditentukan setelah survei dan nego.</p>

    <div class="mt-8 grid gap-6 md:grid-cols-5">
        <div class="card p-6 md:col-span-2">
            <div class="grid gap-4">
                <div><label class="label">Jenis paving</label>
                    <select id="prod" class="input">@foreach ($products as $p)<option value="{{ $p->id }}" data-price="{{ $p->base_price }}">{{ $p->name }}</option>@endforeach</select></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="label">Panjang (m)</label><input id="len" type="number" step="0.1" min="0" class="input" value="5"></div>
                    <div><label class="label">Lebar (m)</label><input id="wid" type="number" step="0.1" min="0" class="input" value="4"></div>
                </div>
                <div><label class="label">Atau langsung luas (m²)</label><input id="areaDirect" type="number" step="0.5" min="0" class="input" placeholder="kosongkan bila pakai panjang × lebar"></div>
                <label class="flex items-center gap-2 text-sm"><input id="withInst" type="checkbox" checked class="rounded"> Termasuk jasa pasang</label>
            </div>
        </div>
        <div class="card p-6 md:col-span-3">
            <div class="text-xs font-bold uppercase tracking-wide text-stone-500">Hasil estimasi</div>
            <div id="out" class="mt-3 grid gap-2 text-sm"></div>
            <a href="{{ route('catalog') }}" class="btn btn-primary mt-5">Pilih Produk & Pesan →</a>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const ship = {{ config('paving.shipping_fee') }}, inst = {{ config('paving.install_per_m2') }}, dp = {{ config('paving.dp_percent') }};
const rp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID'), $ = id => document.getElementById(id);
function calc() {
    const direct = parseFloat($('areaDirect').value);
    const area = direct > 0 ? direct : (parseFloat($('len').value) || 0) * (parseFloat($('wid').value) || 0);
    const price = parseFloat($('prod').selectedOptions[0].dataset.price);
    const mat = area * price, pasang = $('withInst').checked ? area * inst : 0, total = mat + ship + pasang;
    $('out').innerHTML = `
      <div class="flex justify-between"><span>Luas area</span><b>${area.toFixed(2)} m²</b></div>
      <div class="flex justify-between"><span>Harga paving (${rp(price)}/m²)</span><b>${rp(mat)}</b></div>
      <div class="flex justify-between"><span>Ongkos kirim</span><b>${rp(ship)}</b></div>
      <div class="flex justify-between"><span>Biaya pemasangan</span><b>${rp(pasang)}</b></div>
      <div class="flex justify-between border-t border-stone-300 pt-3 text-lg"><span>Estimasi total</span><b class="h-display text-terra-700">${rp(total)}</b></div>
      <div class="flex justify-between rounded-xl bg-sand-100 p-3"><span>Estimasi DP (${dp}%)</span><b>${rp(total*dp/100)}</b></div>`;
}
document.querySelectorAll('input,select').forEach(e => e.addEventListener('input', calc)); calc();
</script>
@endpush
