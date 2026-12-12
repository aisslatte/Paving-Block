@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="mx-auto grid max-w-5xl gap-0 px-4 py-12 md:grid-cols-2">
    <div class="relative hidden overflow-hidden rounded-l-3xl md:block">
        @include('partials.paving', ['p' => (object) ['id' => 1, 'color_hex' => '#b5523b', 'pattern' => 'bata'], 'class' => 'h-full min-h-[460px]'])
        <div class="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-black/70 to-transparent p-8 text-white">
            <div class="h-display text-3xl">Pesan paving,<br>pantau sampai terpasang.</div>
            <p class="mt-2 text-sm text-white/80">Satu akun untuk katalog, nego, nota, jadwal, dan status pemasangan.</p>
        </div>
    </div>
    <div class="card rounded-3xl p-8 md:rounded-l-none">
        <h1 class="h-display text-3xl">Masuk</h1>
        <form method="post" action="{{ route('login') }}" class="mt-6 grid gap-4">@csrf
            <div><label class="label">Email</label><input class="input" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
            <div><label class="label">Kata sandi</label><input class="input" type="password" name="password" required></div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="rounded"> Ingat saya</label>
            <button class="btn btn-primary">Masuk</button>
        </form>
        <p class="mt-4 text-sm text-stone-600">Belum punya akun? <a class="font-bold text-terra-600" href="{{ route('register') }}">Daftar sebagai pelanggan</a></p>
        <div class="mt-6 rounded-xl bg-sand-100 p-4 text-xs text-stone-600">
            <b>Akun demo</b> (sandi: <code>password</code>)<br>
            owner@paving.test · kantor@paving.test · lapangan@paving.test · andi@paving.test
        </div>
    </div>
</div>
@endsection
