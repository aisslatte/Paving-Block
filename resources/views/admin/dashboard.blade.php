@extends('layouts.app')
@section('title', 'Dashboard Owner')
@section('content')
@php $O = \App\Models\Order::class; @endphp
<div class="mx-auto max-w-7xl px-4 py-10">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div><h1 class="h-display text-4xl">Halo, {{ auth()->user()->name }} 👋</h1><p class="text-stone-600">Ringkasan pesanan, pembayaran, dan pendapatan usaha.</p></div>
        <div class="flex gap-2"><a href="{{ route('admin.rekap') }}" class="btn btn-ghost">⬇ Unduh Rekap CSV</a><a href="{{ route('admin.products.index') }}" class="btn btn-dark">Kelola Produk</a></div>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-5">
        @foreach ([['Pesanan baru', $newCount, 'bg-sky-50 text-sky-700'], ['Pesanan aktif', $active, 'bg-amber-50 text-amber-700'], ['Pendapatan bulan ini', 'Rp ' . number_format($monthRev, 0, ',', '.'), 'bg-emerald-50 text-emerald-700'], ['Total pendapatan', 'Rp ' . number_format($totalRev, 0, ',', '.'), 'bg-terra-50 text-terra-700'], ['Piutang (belum dibayar)', 'Rp ' . number_format($receivable, 0, ',', '.'), 'bg-red-50 text-red-700']] as [$l, $v, $c])
            <div class="card p-4 {{ $c }}"><div class="text-[11px] font-bold uppercase tracking-wide opacity-70">{{ $l }}</div><div class="h-display mt-1 text-2xl">{{ $v }}</div></div>
        @endforeach
    </div>

    @if ($pending->count())
        <div class="card mt-6 border-2 border-amber-300 bg-amber-50/50 p-5">
            <h2 class="h-display text-lg">⏳ Menunggu keputusan Anda ({{ $pending->count() }})</h2>
            <p class="text-xs text-stone-600">Tawaran di bawah batas nego yang diteruskan karyawan kantor.</p>
            <div class="mt-3 grid gap-3 md:grid-cols-2">
                @foreach ($pending as $m)
                    <div class="rounded-xl bg-white p-4 text-sm shadow-sm">
                        <div class="flex justify-between"><b class="font-mono">{{ $m->order->code }}</b><span class="text-stone-500">{{ $m->order->user->name }}</span></div>
                        <div class="mt-2 grid grid-cols-3 gap-2 text-center text-xs">
                            <div class="rounded-lg bg-sand-100 p-2"><div class="text-stone-500">Harga normal</div><b>@rp($m->order->baseTotal())</b></div>
                            <div class="rounded-lg bg-sand-100 p-2"><div class="text-stone-500">Batas nego</div><b>@rp($m->order->minTotal())</b></div>
                            <div class="rounded-lg bg-terra-50 p-2 ring-1 ring-terra-200"><div class="text-terra-700">Tawaran</div><b>@rp($m->amount)</b></div>
                        </div>
                        <div class="mt-1 text-xs text-stone-500">Diajukan oleh {{ $m->user?->name }} ({{ $m->user?->roleLabel() }})</div>
                        <div class="mt-3 flex gap-2">
                            @foreach (['approved' => ['✔ Setujui', 'btn-ok'], 'rejected' => ['✖ Tolak', 'btn-danger']] as $v => [$lb, $cl])
                                <form method="post" action="{{ route('offers.decide', $m) }}">@csrf<input type="hidden" name="decision" value="{{ $v }}"><button class="btn {{ $cl }} !py-1.5">{{ $lb }}</button></form>
                            @endforeach
                            <a class="btn btn-ghost !py-1.5" href="{{ route('orders.show', $m->order) }}">Lihat</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="card p-5 lg:col-span-2">
            <div class="flex items-center justify-between"><h2 class="h-display text-lg">Rekap Pendapatan</h2>
                <div class="flex gap-1 rounded-lg bg-sand-100 p-1 text-xs font-bold"><button id="tM" class="rounded-md bg-ink px-3 py-1 text-white">Bulanan</button><button id="tD" class="rounded-md px-3 py-1">Harian (14 hari)</button></div></div>
            <div class="mt-4 h-64"><canvas id="rev"></canvas></div>
        </div>
        <div class="card p-5">
            <h2 class="h-display text-lg">Status Pesanan</h2>
            <div class="mt-3 grid gap-2 text-sm">
                @forelse ($byStatus as $s => $n)
                    <div class="flex items-center justify-between"><span class="badge {{ $O::BADGE[$s] }}">{{ $O::STATUS[$s] }}</span><b>{{ $n }}</b></div>
                @empty <div class="text-stone-400">Belum ada data.</div> @endforelse
            </div>
            <h2 class="h-display mt-6 text-lg">Status Pembayaran</h2>
            <div class="mt-3 grid gap-2 text-sm">
                @foreach ($O::PAYMENT as $k => $l)<div class="flex items-center justify-between"><span class="badge {{ $O::PAY_BADGE[$k] }}">{{ $l }}</span><b>{{ $byPayment[$k] ?? 0 }}</b></div>@endforeach
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-5">
        <div class="card overflow-hidden lg:col-span-3">
            <div class="flex items-center justify-between border-b p-4"><h2 class="h-display text-lg">Pesanan Terbaru</h2><a class="text-sm font-bold text-terra-600" href="{{ route('orders.index') }}">Semua →</a></div>
            <div class="overflow-x-auto"><table class="w-full min-w-[520px] text-sm"><tbody class="divide-y">
                @foreach ($orders as $o)
                    <tr class="hover:bg-sand-50"><td class="p-3 font-mono text-xs font-bold"><a href="{{ route('orders.show', $o) }}">{{ $o->code }}</a></td><td class="p-3">{{ $o->user->name }}</td>
                        <td class="p-3"><span class="badge {{ $O::BADGE[$o->status] }}">{{ $o->status_label }}</span></td><td class="p-3"><span class="badge {{ $O::PAY_BADGE[$o->payment_status] }}">{{ $o->payment_label }}</span></td>
                        <td class="p-3 text-right font-bold">{{ $o->grand_total ? 'Rp ' . number_format($o->grand_total, 0, ',', '.') : '—' }}</td></tr>
                @endforeach
                @if ($orders->isEmpty())<tr><td class="p-8 text-center text-stone-400">Belum ada pesanan.</td></tr>@endif
            </tbody></table></div>
        </div>
        <div class="card p-5 lg:col-span-2">
            <h2 class="h-display text-lg">Pembayaran Terverifikasi</h2>
            <div class="mt-3 grid gap-2 text-sm">
                @forelse ($payments as $p)
                    <div class="flex items-center justify-between rounded-lg bg-sand-100 p-3"><div><b>{{ $p->order->code }}</b> <span class="text-xs text-stone-500">{{ $p->type === 'dp' ? 'DP' : 'Pelunasan' }} · {{ $p->paid_on->format('d M') }}</span></div><b class="text-emerald-700">@rp($p->amount)</b></div>
                @empty <div class="text-stone-400">Belum ada pembayaran terverifikasi.</div> @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const M = @json($monthly), D = @json($daily);
const chart = new Chart(document.getElementById('rev'), {
    type: 'bar',
    data: { labels: Object.keys(M), datasets: [{ label: 'Pendapatan (Rp)', data: Object.values(M), backgroundColor: '#c4512f', borderRadius: 8 }] },
    options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { ticks: { callback: v => (v / 1e6) + ' jt' } } } }
});
function show(src, on, off) {
    chart.data.labels = Object.keys(src); chart.data.datasets[0].data = Object.values(src); chart.update();
    on.className = 'rounded-md bg-ink px-3 py-1 text-white'; off.className = 'rounded-md px-3 py-1';
}
tM.onclick = () => show(M, tM, tD); tD.onclick = () => show(D, tD, tM);
</script>
@endpush
