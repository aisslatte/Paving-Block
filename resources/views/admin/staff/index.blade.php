@extends('layouts.app')
@section('title', 'Akun Karyawan')
@section('content')
<div class="mx-auto max-w-4xl px-4 py-10">
    <div class="flex items-center justify-between"><h1 class="h-display text-4xl">Akun Karyawan</h1><a href="{{ route('admin.staff.create') }}" class="btn btn-primary">＋ Karyawan Baru</a></div>
    <div class="mt-6 grid gap-3">
        @foreach ($staff as $s)
            <div class="card flex items-center gap-4 p-4">
                <div class="grid h-12 w-12 place-items-center rounded-full bg-ink text-lg font-bold text-white">{{ strtoupper(substr($s->name, 0, 1)) }}</div>
                <div class="flex-1"><div class="font-bold">{{ $s->name }}</div><div class="text-xs text-stone-500">{{ $s->email }} · {{ $s->phone }}</div></div>
                <span class="badge {{ $s->role === 'kantor' ? 'bg-indigo-100 text-indigo-800' : 'bg-teal-100 text-teal-800' }}">{{ $s->role === 'kantor' ? 'Peran Kantor' : 'Peran Lapangan' }}</span>
                <a class="btn btn-soft !py-1.5" href="{{ route('admin.staff.edit', $s) }}">Ubah</a>
                <form method="post" action="{{ route('admin.staff.destroy', $s) }}" onsubmit="return confirm('Hapus akun ini?')">@csrf @method('DELETE')<button class="btn btn-ghost !py-1.5 text-red-600">Hapus</button></form>
            </div>
        @endforeach
    </div>
</div>
@endsection
