@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<div class="mx-auto max-w-md px-4 py-12">
    <div class="card p-8">
        <h1 class="h-display text-3xl">Daftar Pelanggan</h1>
        <p class="mt-1 text-sm text-stone-500">Akun karyawan dibuat oleh owner.</p>
        <form method="post" action="{{ route('register') }}" class="mt-6 grid gap-4">@csrf
            <div><label class="label">Nama lengkap</label><input class="input" name="name" value="{{ old('name') }}" required></div>
            <div><label class="label">Email</label><input class="input" type="email" name="email" value="{{ old('email') }}" required></div>
            <div><label class="label">No. WhatsApp</label><input class="input" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="label">Kata sandi</label><input class="input" type="password" name="password" required></div>
                <div><label class="label">Ulangi</label><input class="input" type="password" name="password_confirmation" required></div>
            </div>
            <button class="btn btn-primary">Buat Akun</button>
        </form>
    </div>
</div>
@endsection
