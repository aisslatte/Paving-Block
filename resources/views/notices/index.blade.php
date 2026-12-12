@extends('layouts.app')
@section('title', 'Notifikasi')
@section('content')
<div class="mx-auto max-w-3xl px-4 py-10">
    <div class="flex items-center justify-between"><h1 class="h-display text-4xl">Notifikasi</h1>
        <form method="post" action="{{ route('notices.readAll') }}">@csrf<button class="btn btn-soft">Tandai semua dibaca</button></form></div>
    <div class="mt-6 grid gap-3">
        @forelse ($notices as $n)
            <a href="{{ route('notices.read', $n) }}" class="card flex gap-3 p-4 transition hover:shadow-md {{ $n->read_at ? 'opacity-60' : 'border-l-4 border-l-terra-500' }}">
                <div class="text-2xl">{{ str_contains(strtolower($n->title), 'bayar') || str_contains(strtolower($n->title), 'dp') ? '💳' : (str_contains(strtolower($n->title), 'survei') || str_contains(strtolower($n->title), 'ukur') ? '📐' : (str_contains(strtolower($n->title), 'lewat') ? '⚠️' : '🔔')) }}</div>
                <div class="flex-1"><div class="font-bold">{{ $n->title }}</div><div class="text-sm text-stone-600">{{ $n->body }}</div><div class="mt-1 text-xs text-stone-400">{{ $n->created_at->diffForHumans() }}</div></div>
            </a>
        @empty
            <div class="card p-12 text-center text-stone-500">Belum ada notifikasi.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $notices->links() }}</div>
</div>
@endsection
