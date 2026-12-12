@extends('layouts.app')
@section('title', $order->code)
@section('content')
@php
    $me = auth()->user(); $role = $me->role; $st = $order->status; $O = \App\Models\Order::class;
    $surfaces = ['tanah' => 'Tanah', 'semen' => 'Semen / cor', 'aspal' => 'Aspal', 'paving_lama' => 'Paving lama', 'lainnya' => 'Lainnya'];
    $pendingPay = $order->payments->firstWhere('status', 'pending');
@endphp
<div class="mx-auto max-w-7xl px-4 py-8">
    <a href="{{ route('orders.index') }}" class="text-sm font-bold text-terra-600">← Daftar pesanan</a>

    <div class="mt-3 flex flex-wrap items-center gap-3">
        <h1 class="h-display font-mono text-3xl">{{ $order->code }}</h1>
        <span class="badge {{ $O::BADGE[$st] }} !text-sm">{{ $order->status_label }}</span>
        <span class="badge {{ $O::PAY_BADGE[$order->payment_status] }} !text-sm">{{ $order->payment_label }}</span>
        <div class="ml-auto flex gap-2">
            @if ($order->billed_at)<a class="btn btn-ghost" target="_blank" href="{{ route('orders.nota', $order) }}">🧾 Lihat Nota</a>@endif
            <a class="btn btn-ghost" target="_blank" href="{{ $order->maps_url }}">📍 Google Maps</a>
        </div>
    </div>

    @if ($order->isLate())
        <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-semibold text-red-700">⚠ Pemasangan melewati estimasi selesai ({{ $order->est_finish->format('d M Y') }}).</div>
    @endif

    <div class="card mt-5 p-5">@include('orders._timeline')</div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        {{-- ═════════ KOLOM KIRI ═════════ --}}
        <div class="grid content-start gap-6 lg:col-span-2">

            {{-- Rincian pesanan --}}
            <div class="card overflow-hidden">
                <div class="border-b p-4 font-bold">Rincian Pesanan</div>
                <div class="overflow-x-auto"><table class="w-full min-w-[560px] text-sm">
                    <thead class="bg-sand-100 text-left text-xs uppercase text-stone-500"><tr><th class="p-3">Produk</th><th class="p-3 text-right">Perkiraan</th><th class="p-3 text-right">Hasil ukur</th><th class="p-3 text-right">Harga/m²</th><th class="p-3 text-right">Subtotal</th></tr></thead>
                    <tbody class="divide-y">
                    @foreach ($order->items as $i)
                        <tr>
                            <td class="p-3"><div class="flex items-center gap-3"><div class="h-10 w-10 shrink-0 overflow-hidden rounded-lg">@include('partials.paving', ['p' => $i->product, 'class' => 'h-10 w-10'])</div><div><div class="font-semibold">{{ $i->product->name }}</div><div class="text-xs text-stone-400">{{ $i->product->size }}</div></div></div></td>
                            <td class="p-3 text-right">{{ (float) $i->est_area }} m²</td>
                            <td class="p-3 text-right font-bold {{ $i->final_area !== null && (float) $i->final_area != (float) $i->est_area ? 'text-amber-700' : '' }}">{{ $i->final_area !== null ? (float) $i->final_area . ' m²' : '—' }}</td>
                            <td class="p-3 text-right">@rp($order->billed_at ? $i->unit_price : $i->product->base_price)</td>
                            <td class="p-3 text-right font-bold">@rp($i->qty * ($order->billed_at ? $i->unit_price : $i->product->base_price))</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table></div>
                <div class="grid gap-1 border-t bg-sand-50 p-4 text-sm sm:ml-auto sm:max-w-sm">
                    @if ($order->billed_at)
                        <div class="flex justify-between"><span>Material</span><b>@rp($order->material_total)</b></div>
                        <div class="flex justify-between"><span>Ongkos kirim</span><b>@rp($order->shipping_fee)</b></div>
                        <div class="flex justify-between"><span>Biaya pasang</span><b>@rp($order->install_fee)</b></div>
                        <div class="flex justify-between border-t pt-1 text-base"><span>Total</span><b class="text-terra-700">@rp($order->grand_total)</b></div>
                        <div class="flex justify-between text-stone-500"><span>Terbayar</span><b>@rp($order->paidTotal())</b></div>
                        <div class="flex justify-between"><span>Sisa</span><b>@rp($order->remaining())</b></div>
                    @else
                        <div class="flex justify-between"><span>Estimasi material</span><b>@rp($order->baseTotal())</b></div>
                        <div class="text-xs text-stone-500">Total final dihitung otomatis setelah harga disepakati & billing terbit.</div>
                    @endif
                </div>
            </div>

            {{-- Hasil ukur --}}
            @if ($order->area)
                <div class="card p-5">
                    <h3 class="h-display text-lg">📐 Hasil Survei & Pengukuran</h3>
                    <div class="mt-4 grid items-center gap-4 sm:grid-cols-3">
                        <div class="rounded-xl bg-sand-100 p-4 text-center"><div class="text-xs font-bold uppercase text-stone-500">Perkiraan pelanggan</div><div class="h-display text-2xl">{{ (float) $order->est_area }} m²</div></div>
                        <div class="rounded-xl bg-terra-50 p-4 text-center ring-1 ring-terra-200"><div class="text-xs font-bold uppercase text-terra-700">Hasil ukur</div><div class="h-display text-2xl text-terra-700">{{ (float) $order->area }} m²</div><div class="text-xs text-stone-500">{{ (float) $order->length }} m × {{ (float) $order->width }} m</div></div>
                        @php $d = (float) $order->area - (float) $order->est_area; @endphp
                        <div class="rounded-xl p-4 text-center {{ $d == 0 ? 'bg-emerald-50' : 'bg-amber-50' }}"><div class="text-xs font-bold uppercase text-stone-500">Selisih</div><div class="h-display text-2xl">{{ $d > 0 ? '+' : '' }}{{ round($d, 2) }} m²</div><div class="text-xs text-stone-500">jumlah pesanan disesuaikan</div></div>
                    </div>
                    <div class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                        <div><div class="label">Kondisi permukaan</div><b>{{ $surfaces[$order->surface] ?? $order->surface }}</b><p class="text-stone-600">{{ $order->surface_note }}</p><div class="mt-1 text-xs text-stone-400">Diukur {{ $order->surveyor?->name }} · {{ $order->surveyed_at?->format('d M Y H:i') }}</div></div>
                        @if ($order->survey_photo)<a href="{{ asset('storage/' . $order->survey_photo) }}" target="_blank"><img class="h-32 w-full rounded-xl object-cover ring-1 ring-stone-200" src="{{ asset('storage/' . $order->survey_photo) }}" alt="Foto lokasi"></a>@endif
                    </div>
                </div>
            @endif

            {{-- Chat & nego --}}
            @if ($role !== 'lapangan') @include('orders._chat') @endif

            {{-- Pembayaran --}}
            @if ($order->payments->count())
                <div class="card p-5">
                    <h3 class="h-display text-lg">💳 Riwayat Pembayaran</h3>
                    <div class="mt-3 grid gap-3">
                    @foreach ($order->payments as $p)
                        <div class="rounded-xl border border-stone-200 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div><b>{{ $p->type === 'dp' ? 'Uang Muka (DP)' : 'Pelunasan' }}</b> · <span class="h-display text-lg">@rp($p->amount)</span>
                                    <div class="text-xs text-stone-500">{{ $p->bank }} a.n. {{ $p->sender }} · {{ $p->paid_on->format('d M Y') }}</div></div>
                                <span class="badge {{ ['pending' => 'bg-amber-100 text-amber-800', 'verified' => 'bg-emerald-100 text-emerald-800', 'rejected' => 'bg-red-100 text-red-700'][$p->status] }}">{{ ['pending' => 'Menunggu verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak'][$p->status] }}</span>
                            </div>
                            @if ($p->proof)<a class="mt-2 inline-block text-xs font-bold text-terra-600" target="_blank" href="{{ asset('storage/' . $p->proof) }}">📎 Lihat bukti transfer</a>@endif
                            @if ($p->reject_note)<div class="mt-1 text-xs text-red-600">Alasan: {{ $p->reject_note }}</div>@endif
                            @if ($role === 'kantor' && $p->status === 'pending')
                                <form method="post" action="{{ route('payments.verify', $p) }}" class="mt-3 flex flex-wrap gap-2">@csrf
                                    <input class="input !w-56" name="note" placeholder="Catatan bila ditolak">
                                    <button name="decision" value="approve" class="btn btn-ok">✔ Verifikasi</button>
                                    <button name="decision" value="reject" class="btn btn-danger">✖ Tolak</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- ═════════ KOLOM KANAN ═════════ --}}
        <aside class="grid content-start gap-6">
            <div class="card p-5 text-sm">
                <div class="label">Pelanggan</div><div class="font-bold">{{ $order->user->name }}</div><div class="text-stone-500">{{ $order->user->phone }}</div>
                <div class="label mt-4">Alamat pemasangan</div><div>{{ $order->address }}</div>
                @if ($order->note)<div class="mt-1 text-xs italic text-stone-500">“{{ $order->note }}”</div>@endif
                <a class="mt-2 inline-block text-xs font-bold text-terra-600" target="_blank" href="{{ $order->maps_url }}">Buka lokasi di Google Maps →</a>
                <hr class="my-4">
                <div class="label">Jadwal</div>
                <div class="grid gap-1">
                    <div class="flex justify-between"><span class="text-stone-500">Survei</span><b>{{ $order->survey_date?->format('d M Y') ?? 'Belum dijadwalkan' }}</b></div>
                    <div class="flex justify-between"><span class="text-stone-500">Petugas survei</span><b>{{ $order->surveyor?->name ?? '—' }}</b></div>
                    <div class="flex justify-between"><span class="text-stone-500">Mulai pasang</span><b>{{ $order->install_date?->format('d M Y') ?? '—' }}</b></div>
                    <div class="flex justify-between"><span class="text-stone-500">Estimasi selesai</span><b class="{{ $order->isLate() ? 'text-red-600' : 'text-terra-700' }}">{{ $order->est_finish?->format('d M Y') ?? '—' }}</b></div>
                    <div class="flex justify-between"><span class="text-stone-500">Petugas pasang</span><b>{{ $order->installer?->name ?? '—' }}</b></div>
                </div>
                @if ($order->est_finish && $role === 'pelanggan')<p class="mt-3 rounded-lg bg-sand-100 p-2 text-xs text-stone-600">Estimasi selesai adalah perkiraan. Anda akan diberi tahu bila ada perubahan.</p>@endif
            </div>

            {{-- ===== PANEL PELANGGAN ===== --}}
            @if ($role === 'pelanggan')
                @if ($st === 'baru')
                    <div class="card p-5 text-sm"><b>Menunggu penjadwalan survei</b><p class="mt-1 text-stone-600">Karyawan kantor akan menentukan tanggal survei lokasi.</p>
                        <form method="post" action="{{ route('orders.cancel', $order) }}" class="mt-3" onsubmit="return confirm('Batalkan pesanan ini?')">@csrf<button class="btn btn-ghost text-red-600">Batalkan pesanan</button></form></div>
                @elseif ($st === 'sudah_diukur')
                    <div class="card p-5 text-sm"><b>Saatnya negosiasi harga</b><p class="mt-1 text-stone-600">Hasil ukur sudah masuk. Ajukan tawaran pada kolom chat di sebelah kiri.</p></div>
                @endif
                @if (in_array($st, ['menunggu_dp', 'selesai_pasang']))
                    @php $isDp = $st === 'menunggu_dp'; $nominal = $isDp ? max(0, (float) $order->dp_amount - $order->paidTotal()) : $order->remaining(); @endphp
                    <div class="card border-2 border-terra-300 p-5">
                        <h3 class="h-display text-lg">{{ $isDp ? 'Bayar Uang Muka (DP)' : 'Pelunasan' }}</h3>
                        <div class="mt-3 rounded-xl bg-ink p-4 text-white">
                            <div class="text-xs uppercase text-stone-400">Transfer ke</div>
                            <div class="font-bold">{{ config('paving.bank.name') }}</div>
                            <div class="font-mono text-lg tracking-wider">{{ config('paving.bank.number') }}</div>
                            <div class="text-xs text-stone-300">a.n. {{ config('paving.bank.holder') }}</div>
                            <div class="mt-2 border-t border-white/10 pt-2 text-sm">Nominal {{ $isDp ? 'DP' : 'pelunasan' }}: <b class="text-terra-300">@rp($nominal)</b></div>
                        </div>
                        @if ($pendingPay)
                            <p class="mt-3 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">Konfirmasi Anda <b>@rp($pendingPay->amount)</b> sedang menunggu verifikasi karyawan kantor.</p>
                        @else
                            <form method="post" enctype="multipart/form-data" action="{{ route('orders.pay', $order) }}" class="mt-4 grid gap-3">@csrf
                                <div><label class="label">Nominal yang ditransfer (Rp)</label><input class="input" type="number" name="amount" value="{{ old('amount', (int) $nominal) }}" required></div>
                                <div class="grid grid-cols-2 gap-2"><div><label class="label">Bank asal</label><input class="input" name="bank" value="{{ old('bank') }}" required></div><div><label class="label">Tgl bayar</label><input class="input" type="date" name="paid_on" value="{{ old('paid_on', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required></div></div>
                                <div><label class="label">Nama pengirim</label><input class="input" name="sender" value="{{ old('sender', $me->name) }}" required></div>
                                <div><label class="label">Bukti transfer (opsional)</label><input class="input" type="file" name="proof" accept="image/*"></div>
                                <button class="btn btn-primary">Konfirmasi Pembayaran</button>
                            </form>
                        @endif
                    </div>
                @endif
            @endif

            {{-- ===== PANEL KANTOR ===== --}}
            @if ($role === 'kantor')
                @if (in_array($st, ['baru', 'survei_dijadwalkan']))
                    <div class="card p-5">
                        <h3 class="h-display text-lg">📅 {{ $st === 'baru' ? 'Jadwalkan Survei' : 'Ubah Jadwal Survei' }}</h3>
                        <form method="post" action="{{ route('orders.survey', $order) }}" class="mt-3 grid gap-3">@csrf
                            <div><label class="label">Tanggal survei</label><input class="input" type="date" name="survey_date" min="{{ date('Y-m-d') }}" value="{{ old('survey_date', $order->survey_date?->format('Y-m-d')) }}" required></div>
                            <div><label class="label">Karyawan lapangan</label><select class="input" name="survey_officer_id" required>@foreach ($officers as $f)<option value="{{ $f->id }}" @selected(old('survey_officer_id', $order->survey_officer_id) == $f->id)>{{ $f->name }}</option>@endforeach</select></div>
                            <button class="btn btn-primary">Jadwalkan & kirim tautan lokasi</button>
                        </form>
                    </div>
                @endif

                @if ($st === 'sudah_diukur')
                    <div class="card p-5">
                        <h3 class="h-display text-lg">🧾 Buat Billing</h3>
                        @if ($order->agreed_total)<p class="mt-1 rounded-lg bg-emerald-50 p-2 text-xs text-emerald-800">Harga disepakati @rp($order->agreed_total). Harga satuan terisi proporsional otomatis.</p>
                        @else<p class="mt-1 rounded-lg bg-amber-50 p-2 text-xs text-amber-800">Belum ada harga yang disepakati lewat nego.</p>@endif
                        <form method="post" action="{{ route('orders.billing', $order) }}" class="mt-3 grid gap-3" id="billForm">@csrf
                            @foreach ($order->items as $i)
                                <div><label class="label">{{ $i->product->name }} · {{ $i->qty }} m²</label>
                                    <input class="input bill-unit" data-qty="{{ $i->qty }}" type="number" min="1" name="unit[{{ $i->id }}]" value="{{ old('unit.' . $i->id, $prefill[$i->id]) }}" required>
                                    <div class="mt-0.5 text-[11px] text-stone-400">harga normal @rp($i->product->base_price)/m² · batas nego @rp($i->product->nego_min_price)/m²</div></div>
                            @endforeach
                            <div class="rounded-xl bg-sand-100 p-3 text-sm">
                                <div class="flex justify-between"><span>Material</span><b id="bMat">-</b></div>
                                <div class="flex justify-between"><span>Ongkir</span><b>@rp(config('paving.shipping_fee'))</b></div>
                                <div class="flex justify-between"><span>Pasang ({{ $order->qtyTotal() }} m²)</span><b>@rp($order->qtyTotal() * config('paving.install_per_m2'))</b></div>
                                <div class="flex justify-between border-t border-stone-300 pt-1"><span>Total (dihitung sistem)</span><b id="bTot" class="text-terra-700">-</b></div>
                            </div>
                            <button class="btn btn-primary">Terbitkan Billing & Nota</button>
                        </form>
                    </div>
                @endif

                @if (in_array($st, ['dp_diterima', 'dijadwalkan']))
                    <div class="card p-5">
                        <h3 class="h-display text-lg">🗓 {{ $st === 'dp_diterima' ? 'Jadwalkan Pemasangan' : 'Ubah Estimasi Selesai' }}</h3>
                        <form method="post" action="{{ route('orders.install', $order) }}" class="mt-3 grid gap-3">@csrf
                            <div><label class="label">Karyawan lapangan</label><select class="input" name="install_officer_id">@foreach ($officers as $f)<option value="{{ $f->id }}" @selected(old('install_officer_id', $order->install_officer_id) == $f->id)>{{ $f->name }}</option>@endforeach</select></div>
                            <div class="grid grid-cols-2 gap-2">
                                <div><label class="label">Mulai</label><input id="instDate" class="input" type="date" name="install_date" min="{{ date('Y-m-d') }}" value="{{ old('install_date', $order->install_date?->format('Y-m-d')) }}" required></div>
                                <div><label class="label">Estimasi selesai</label><input id="finDate" class="input" type="date" name="est_finish" value="{{ old('est_finish', $order->est_finish?->format('Y-m-d')) }}" required></div>
                            </div>
                            <p class="text-xs text-stone-500">Saran otomatis: kapasitas ±{{ config('paving.capacity_m2_day') }} m²/hari untuk {{ $order->qtyTotal() }} m².</p>
                            <button class="btn btn-primary">Simpan Jadwal</button>
                        </form>
                    </div>
                @endif

                @if ($busy->count())
                    <div class="card p-5 text-sm"><div class="label">Jadwal karyawan lapangan (aktif)</div>
                        <div class="mt-2 grid gap-2">
                            @foreach ($busy->sortBy(fn ($b) => $b->install_date ?? $b->survey_date)->take(8) as $b)
                                <div class="rounded-lg bg-sand-100 p-2 text-xs">
                                    @if ($b->install_date && in_array($b->status, ['dijadwalkan', 'dipasang']))<b>{{ $b->installer?->name }}</b> · pasang {{ $b->code }}<br>{{ $b->install_date->format('d M') }} → {{ $b->est_finish?->format('d M') }}
                                    @elseif ($b->survey_date && $b->status === 'survei_dijadwalkan')<b>{{ $b->surveyor?->name }}</b> · survei {{ $b->code }}<br>{{ $b->survey_date->format('d M') }}
                                    @else <span class="text-stone-400">{{ $b->code }}</span> @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif

            {{-- ===== PANEL LAPANGAN ===== --}}
            @if ($role === 'lapangan')
                @if ($st === 'survei_dijadwalkan' && $order->survey_officer_id === $me->id)
                    <div class="card border-2 border-terra-300 p-5">
                        <h3 class="h-display text-lg">📐 Input Hasil Ukur</h3>
                        <form method="post" enctype="multipart/form-data" action="{{ route('orders.measure', $order) }}" class="mt-3 grid gap-3">@csrf
                            <div class="grid grid-cols-2 gap-2">
                                <div><label class="label">Panjang (m)</label><input id="mLen" class="input" type="number" step="0.01" min="0.1" name="length" value="{{ old('length') }}" required></div>
                                <div><label class="label">Lebar (m)</label><input id="mWid" class="input" type="number" step="0.01" min="0.1" name="width" value="{{ old('width') }}" required></div>
                            </div>
                            <div class="rounded-xl bg-terra-50 p-3 text-center ring-1 ring-terra-200"><div class="text-xs font-bold uppercase text-terra-700">Luas otomatis</div><div id="mArea" class="h-display text-3xl text-terra-700">0 m²</div><div class="text-xs text-stone-500">Perkiraan pelanggan: {{ (float) $order->est_area }} m²</div></div>
                            <div><label class="label">Kondisi permukaan</label><select class="input" name="surface">@foreach ($surfaces as $k => $v)<option value="{{ $k }}" @selected(old('surface') == $k)>{{ $v }}</option>@endforeach</select></div>
                            <div><label class="label">Catatan kondisi</label><textarea class="input" rows="2" name="surface_note" placeholder="Mis. tanah miring, ada saluran air…">{{ old('surface_note') }}</textarea></div>
                            <div><label class="label">Foto lokasi</label><input class="input" type="file" name="photo" accept="image/*" capture="environment"></div>
                            <button class="btn btn-primary">Simpan Hasil Ukur</button>
                        </form>
                    </div>
                @endif
                @if (in_array($st, ['dijadwalkan', 'dipasang']) && $order->install_officer_id === $me->id)
                    <div class="card border-2 border-terra-300 p-5">
                        <h3 class="h-display text-lg">🧱 Status Pemasangan</h3>
                        <p class="mt-1 text-sm text-stone-600">{{ $order->items->map(fn ($i) => $i->product->name . ' ' . $i->qty . ' m²')->join(', ') }}</p>
                        <form method="post" action="{{ route('orders.progress', $order) }}" class="mt-3">@csrf
                            <button class="btn btn-primary w-full">{{ $st === 'dijadwalkan' ? '▶ Mulai Pemasangan' : '✔ Tandai Selesai Dipasang' }}</button></form>
                    </div>
                @endif
            @endif
        </aside>
    </div>
</div>
@endsection
@push('scripts')
<script>
const rp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
// hasil ukur
const mL = document.getElementById('mLen'), mW = document.getElementById('mWid');
if (mL) { const f = () => document.getElementById('mArea').textContent = ((parseFloat(mL.value)||0) * (parseFloat(mW.value)||0)).toFixed(2) + ' m²'; mL.oninput = mW.oninput = f; f(); }
// billing
const units = document.querySelectorAll('.bill-unit');
if (units.length) {
    const ship = {{ config('paving.shipping_fee') }}, inst = {{ $order->qtyTotal() * config('paving.install_per_m2') }};
    const f = () => { let m = 0; units.forEach(u => m += (parseFloat(u.value)||0) * parseFloat(u.dataset.qty));
        document.getElementById('bMat').textContent = rp(m); document.getElementById('bTot').textContent = rp(m + ship + inst); };
    units.forEach(u => u.oninput = f); f();
}
// estimasi selesai otomatis
const iD = document.getElementById('instDate'), fD = document.getElementById('finDate');
if (iD) iD.addEventListener('change', () => {
    if (!iD.value || fD.value) return;
    const days = Math.max(1, Math.ceil({{ $order->qtyTotal() }} / {{ config('paving.capacity_m2_day') }}));
    const d = new Date(iD.value); d.setDate(d.getDate() + days - 1); fD.value = d.toISOString().slice(0, 10);
});
</script>
@endpush
