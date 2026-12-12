@extends('layouts.app')
@section('title', 'Pesanan')
@section('content')
@php $role = auth()->user()->role; @endphp
<div class="mx-auto max-w-7xl px-4 py-10">
    <h1 class="h-display text-4xl">{{ ['pelanggan' => 'Pesanan Saya', 'kantor' => 'Pesanan Masuk', 'lapangan' => 'Tugas Saya', 'owner' => 'Semua Pesanan'][$role] }}</h1>

    <div class="mt-5 flex flex-wrap gap-2">
        <a href="{{ route('orders.index') }}" class="badge {{ request('status') ? 'bg-sand-200 text-stone-600' : 'bg-ink text-white' }} !px-3 !py-1.5">Semua ({{ $counts->sum() }})</a>
        @foreach ($counts as $st => $n)
            <a href="{{ route('orders.index', ['status' => $st]) }}" class="badge !px-3 !py-1.5 {{ request('status') == $st ? 'bg-ink text-white' : \App\Models\Order::BADGE[$st] }}">{{ \App\Models\Order::STATUS[$st] ?? $st }} ({{ $n }})</a>
        @endforeach
    </div>
    @if ($role !== 'pelanggan')
        <form class="mt-4 flex max-w-md gap-2"><input class="input" name="q" value="{{ request('q') }}" placeholder="Cari kode / nama pelanggan…">@if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif<button class="btn btn-dark">Cari</button></form>
    @endif

    <div class="card mt-6 overflow-x-auto">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="bg-sand-100 text-xs uppercase tracking-wide text-stone-500">
                <tr><th class="p-3">Kode</th>@if ($role !== 'pelanggan')<th class="p-3">Pelanggan</th>@endif<th class="p-3">Produk</th><th class="p-3">Status</th><th class="p-3">Pembayaran</th><th class="p-3">Jadwal</th><th class="p-3 text-right">Total</th><th class="p-3"></th></tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
            @forelse ($orders as $o)
                <tr class="hover:bg-sand-50">
                    <td class="p-3 font-mono text-xs font-bold">{{ $o->code }}<div class="font-sans font-normal text-stone-400">{{ $o->created_at->format('d M Y') }}</div></td>
                    @if ($role !== 'pelanggan')<td class="p-3 font-semibold">{{ $o->user->name }}</td>@endif
                    <td class="p-3 text-stone-600">{{ $o->items->map(fn ($i) => $i->product->name)->take(2)->join(', ') }}{{ $o->items->count() > 2 ? ' …' : '' }}<div class="text-xs text-stone-400">{{ (float) ($o->area ?? $o->est_area) }} m²</div></td>
                    <td class="p-3"><span class="badge {{ \App\Models\Order::BADGE[$o->status] }}">{{ $o->status_label }}</span>@if ($o->isLate())<div class="mt-1 text-xs font-bold text-red-600">⚠ Lewat estimasi</div>@endif</td>
                    <td class="p-3"><span class="badge {{ \App\Models\Order::PAY_BADGE[$o->payment_status] }}">{{ $o->payment_label }}</span></td>
                    <td class="p-3 text-xs text-stone-600">
                        @if ($o->survey_date && in_array($o->status, ['survei_dijadwalkan']))Survei {{ $o->survey_date->format('d M') }}@endif
                        @if ($o->est_finish && !in_array($o->status, ['baru','survei_dijadwalkan','sudah_diukur','menunggu_dp']))Pasang {{ $o->install_date?->format('d M') }} → {{ $o->est_finish->format('d M') }}@endif
                    </td>
                    <td class="p-3 text-right font-bold">{{ $o->grand_total ? 'Rp ' . number_format($o->grand_total, 0, ',', '.') : '—' }}</td>
                    <td class="p-3 text-right"><a href="{{ route('orders.show', $o) }}" class="btn btn-soft !py-1.5">Buka</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="p-12 text-center text-stone-500">Belum ada pesanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
</div>
@endsection
