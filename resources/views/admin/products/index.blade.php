@extends('layouts.app')
@section('title', 'Kelola Produk')
@section('content')
<div class="mx-auto max-w-7xl px-4 py-10">
    <div class="flex items-center justify-between"><div><h1 class="h-display text-4xl">Kelola Katalog</h1><p class="text-stone-600">Harga dasar dan batas nego per m² dipakai untuk menjaga harga saat nego.</p></div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">＋ Produk Baru</a></div>
    <div class="card mt-6 overflow-x-auto"><table class="w-full min-w-[760px] text-left text-sm">
        <thead class="bg-sand-100 text-xs uppercase text-stone-500"><tr><th class="p-3">Produk</th><th class="p-3">Ukuran</th><th class="p-3 text-right">Harga dasar</th><th class="p-3 text-right">Batas nego</th><th class="p-3">Status</th><th class="p-3"></th></tr></thead>
        <tbody class="divide-y">
        @foreach ($products as $p)
            <tr>
                <td class="p-3"><div class="flex items-center gap-3"><div class="h-12 w-12 shrink-0 overflow-hidden rounded-lg">@include('partials.paving', ['p' => $p, 'class' => 'h-12 w-12'])</div><div><b>{{ $p->name }}</b><div class="text-xs text-stone-500">{{ $p->type }} · {{ $p->color }}</div></div></div></td>
                <td class="p-3 text-xs">{{ $p->size }}</td>
                <td class="p-3 text-right font-bold">@rp($p->base_price)</td><td class="p-3 text-right font-bold text-terra-700">@rp($p->nego_min_price)</td>
                <td class="p-3"><span class="badge {{ $p->active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600' }}">{{ $p->active ? 'Tampil' : 'Disembunyikan' }}</span></td>
                <td class="p-3"><div class="flex justify-end gap-2"><a class="btn btn-soft !py-1.5" href="{{ route('admin.products.edit', $p) }}">Ubah</a>
                    <form method="post" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="btn btn-ghost !py-1.5 text-red-600">Hapus</button></form></div></td>
            </tr>
        @endforeach
        </tbody></table></div>
</div>
@endsection
