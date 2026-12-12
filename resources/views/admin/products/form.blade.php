@extends('layouts.app')
@section('title', $product->exists ? 'Ubah Produk' : 'Produk Baru')
@section('content')
<div class="mx-auto max-w-3xl px-4 py-10">
    <a href="{{ route('admin.products.index') }}" class="text-sm font-bold text-terra-600">← Kembali</a>
    <h1 class="h-display mt-2 text-4xl">{{ $product->exists ? 'Ubah Produk' : 'Produk Baru' }}</h1>
    <form method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="card mt-6 grid gap-4 p-6 sm:grid-cols-2">
        @csrf @if ($product->exists) @method('PUT') @endif
        <div class="sm:col-span-2"><label class="label">Nama produk</label><input class="input" name="name" value="{{ old('name', $product->name) }}" required></div>
        <div><label class="label">Jenis</label><input class="input" name="type" list="types" value="{{ old('type', $product->type) }}" required><datalist id="types">
                <option>Kotak</option>
                <option>Bata</option>
                <option>Hexagon</option>
                <option>Diamond</option>
            </datalist></div>
        <div><label class="label">Warna</label><input class="input" name="color" value="{{ old('color', $product->color) }}" required></div>
        <div><label class="label">Pola tampilan</label><select class="input" name="pattern">@foreach (['kotak', 'bata', 'hexagon', 'diamond'] as $pt)<option @selected(old('pattern', $product->pattern) == $pt)>{{ $pt }}</option>@endforeach</select></div>
        <div><label class="label">Warna tampilan</label><input class="input !h-11 !p-1" type="color" name="color_hex" value="{{ old('color_hex', $product->color_hex) }}"></div>
        <div class="sm:col-span-2"><label class="label">Ukuran</label><input class="input" name="size" value="{{ old('size', $product->size) }}" placeholder="20 × 20 cm, tebal 6 cm" required></div>
        <div class="sm:col-span-2"><label class="label">Kualitas</label><input class="input" name="quality" value="{{ old('quality', $product->quality) }}" placeholder="K-300 · Pejalan kaki & carport"></div>
        <div class="sm:col-span-2"><label class="label">Deskripsi</label><textarea class="input" rows="3" name="description">{{ old('description', $product->description) }}</textarea></div>
        <div><label class="label">Harga dasar / m² (Rp)</label><input class="input" type="number" name="base_price" value="{{ old('base_price', (int) $product->base_price ?: '') }}" required></div>
        <div><label class="label">Batas nego / m² (Rp)</label><input class="input" type="number" name="nego_min_price" value="{{ old('nego_min_price', (int) $product->nego_min_price ?: '') }}" required></div>
        <div class="sm:col-span-2"><label class="label">Foto produk (opsional, menggantikan pola)</label><input class="input" type="file" name="image" accept="image/*"></div>
        <label class="flex items-center gap-2 text-sm font-semibold sm:col-span-2"><input type="checkbox" name="active" value="1" class="rounded" @checked(old('active', $product->active))> Tampilkan di katalog</label>
        <div class="sm:col-span-2"><button class="btn btn-primary">Simpan</button></div>
    </form>
</div>
@endsection