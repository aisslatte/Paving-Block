@extends('layouts.app')
@section('title', 'Akun Karyawan')
@section('content')
<div class="mx-auto max-w-xl px-4 py-10">
    <a href="{{ route('admin.staff.index') }}" class="text-sm font-bold text-terra-600">← Kembali</a>
    <h1 class="h-display mt-2 text-4xl">{{ $user->exists ? 'Ubah Karyawan' : 'Karyawan Baru' }}</h1>
    <form method="post" action="{{ $user->exists ? route('admin.staff.update', $user) : route('admin.staff.store') }}" class="card mt-6 grid gap-4 p-6">
        @csrf @if ($user->exists) @method('PUT') @endif
        <div><label class="label">Nama</label><input class="input" name="name" value="{{ old('name', $user->name) }}" required></div>
        <div><label class="label">Email (untuk masuk)</label><input class="input" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
        <div><label class="label">No. HP</label><input class="input" name="phone" value="{{ old('phone', $user->phone) }}"></div>
        <div><label class="label">Peran</label><select class="input" name="role"><option value="kantor" @selected(old('role', $user->role) == 'kantor')>Kantor, mengelola pemesanan</option><option value="lapangan" @selected(old('role', $user->role) == 'lapangan')>Lapangan, mengukur & memasang</option></select></div>
        <div><label class="label">Kata sandi {{ $user->exists ? '(kosongkan bila tidak diubah)' : '' }}</label><input class="input" type="password" name="password" {{ $user->exists ? '' : 'required' }}></div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
