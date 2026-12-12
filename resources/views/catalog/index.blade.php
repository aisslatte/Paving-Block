@extends('layouts.app')
@section('title', 'Katalog Paving Block')
@section('content')
<div class="mx-auto max-w-7xl px-4 py-10">
    <h1 data-split class="h-display text-4xl">Katalog Paving Block</h1>
    <p class="mt-1 text-stone-600">Harga normal per m². Harga akhir disepakati setelah survei dan nego.</p>

    <form method="get" class="card mt-6 grid gap-3 p-4 md:grid-cols-6">
        <input class="input md:col-span-2" name="q" value="{{ request('q') }}" placeholder="🔍 Cari nama / deskripsi paving…">
        <select class="input" name="type"><option value="">Semua jenis</option>@foreach ($types as $t)<option @selected(request('type') == $t)>{{ $t }}</option>@endforeach</select>
        <select class="input" name="color"><option value="">Semua warna</option>@foreach ($colors as $c)<option @selected(request('color') == $c)>{{ $c }}</option>@endforeach</select>
        <input class="input" name="size" value="{{ request('size') }}" placeholder="Ukuran, mis. 20">
        <div class="flex gap-2">
            <select class="input" name="sort"><option value="">Terbaru</option><option value="murah" @selected(request('sort')=='murah')>Termurah</option><option value="mahal" @selected(request('sort')=='mahal')>Termahal</option></select>
            <button class="btn btn-dark">Cari</button>
        </div>
    </form>

    @if ($products->isEmpty())
        <div class="card mt-8 p-12 text-center text-stone-500">Tidak ada paving yang cocok. <a class="font-bold text-terra-600" href="{{ route('catalog') }}">Reset filter</a></div>
    @else
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach ($products as $p) @include('catalog._card', ['p' => $p]) @endforeach</div>
        <div class="mt-8">{{ $products->links() }}</div>
    @endif
</div>
@endsection
