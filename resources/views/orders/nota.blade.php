<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title>Nota {{ $order->code }}</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>body{font-family:'Plus Jakarta Sans',sans-serif}.d{font-family:'Bricolage Grotesque',sans-serif}@media print{.no-print{display:none}}</style></head>
<body class="bg-stone-100 p-4 text-stone-800">
<div class="no-print mx-auto mb-4 flex max-w-2xl justify-between"><a href="{{ route('orders.show', $order) }}" class="text-sm font-bold">← Kembali</a><button onclick="print()" class="rounded-lg bg-stone-900 px-4 py-2 text-sm font-bold text-white">🖨 Cetak / Simpan PDF</button></div>
<div class="mx-auto max-w-2xl rounded-2xl bg-white p-8 shadow">
    <div class="flex items-start justify-between border-b-2 border-stone-900 pb-4">
        <div><div class="d text-2xl">{{ config('paving.name') }}</div><div class="text-xs text-stone-500">{{ config('paving.tagline') }}</div></div>
        <div class="text-right"><div class="d text-xl">NOTA</div><div class="font-mono text-sm font-bold">{{ $order->code }}</div><div class="text-xs text-stone-500">{{ $order->billed_at->format('d M Y') }}</div></div>
    </div>
    <div class="mt-4 grid grid-cols-2 gap-4 text-sm">
        <div><div class="text-xs font-bold uppercase text-stone-400">Pelanggan</div><b>{{ $order->user->name }}</b><div>{{ $order->user->phone }}</div></div>
        <div><div class="text-xs font-bold uppercase text-stone-400">Lokasi pemasangan</div>{{ $order->address }}<div class="text-xs text-stone-500">Luas terukur: {{ (float) ($order->area ?? $order->est_area) }} m²</div></div>
    </div>
    <table class="mt-6 w-full text-sm">
        <thead><tr class="border-b text-left text-xs uppercase text-stone-400"><th class="py-2">Item</th><th class="text-right">Jumlah</th><th class="text-right">Harga/m²</th><th class="text-right">Subtotal</th></tr></thead>
        <tbody>@foreach ($order->items as $i)<tr class="border-b"><td class="py-2">{{ $i->product->name }}</td><td class="text-right">{{ $i->qty }} m²</td><td class="text-right">@rp($i->unit_price)</td><td class="text-right font-semibold">@rp($i->qty * $i->unit_price)</td></tr>@endforeach</tbody>
    </table>
    <div class="ml-auto mt-4 grid max-w-xs gap-1 text-sm">
        <div class="flex justify-between"><span>Material</span><b>@rp($order->material_total)</b></div>
        <div class="flex justify-between"><span>Ongkos kirim</span><b>@rp($order->shipping_fee)</b></div>
        <div class="flex justify-between"><span>Biaya pemasangan</span><b>@rp($order->install_fee)</b></div>
        <div class="d flex justify-between border-t-2 border-stone-900 pt-2 text-lg"><span>TOTAL</span><span>@rp($order->grand_total)</span></div>
        <div class="flex justify-between text-stone-500"><span>DP ({{ config('paving.dp_percent') }}%)</span><b>@rp($order->dp_amount)</b></div>
        <div class="flex justify-between text-stone-500"><span>Terbayar (terverifikasi)</span><b>@rp($order->paidTotal())</b></div>
        <div class="flex justify-between"><span>Sisa tagihan</span><b>@rp($order->remaining())</b></div>
        <div class="mt-1 text-right"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $order->payment_status === 'lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ strtoupper($order->payment_label) }}</span></div>
    </div>
    <div class="mt-6 rounded-xl bg-stone-50 p-4 text-xs text-stone-600">Transfer ke <b>{{ config('paving.bank.name') }} {{ config('paving.bank.number') }}</b> a.n. {{ config('paving.bank.holder') }}, lalu konfirmasi nominal pada halaman pesanan.</div>
</div>
</body></html>
