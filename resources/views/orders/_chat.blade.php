@php $me = auth()->user(); $canNego = $order->status === 'sudah_diukur' && in_array($me->role, ['pelanggan', 'kantor']); @endphp
<div class="card p-5">
    <div class="flex items-center justify-between">
        <h3 class="h-display text-lg">💬 Chat & Negosiasi</h3>
        @if ($order->agreed_total)<span class="badge bg-emerald-100 text-emerald-800">Harga disepakati: @rp($order->agreed_total)</span>@endif
    </div>
    <div id="chatbox" data-lenis-prevent class="mt-4 grid max-h-96 gap-3 overflow-y-auto rounded-xl bg-sand-100 p-4">
        @forelse ($order->messages as $m)
            @if ($m->kind === 'system')
                <div class="mx-auto max-w-[90%] rounded-full bg-white px-4 py-1.5 text-center text-xs text-stone-500 shadow-sm">🔔 {{ $m->body }} <span class="text-stone-300">· {{ $m->created_at->format('d/m H:i') }}</span></div>
            @else
                @php $mine = $m->user_id === $me->id; @endphp
                <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[85%] rounded-2xl px-4 py-2.5 text-sm shadow-sm {{ $mine ? 'rounded-br-sm bg-ink text-white' : 'rounded-bl-sm bg-white' }}">
                        <div class="mb-0.5 text-[11px] font-bold {{ $mine ? 'text-terra-300' : 'text-terra-600' }}">{{ $m->user?->name }} · {{ $m->user?->roleLabel() }}</div>
                        @if ($m->kind === 'offer')
                            <div class="rounded-xl p-3 {{ $mine ? 'bg-white/10' : 'bg-terra-50' }}">
                                <div class="text-[11px] font-bold uppercase tracking-wide opacity-70">Tawaran harga material</div>
                                <div class="h-display text-xl">@rp($m->amount)</div>
                                <div class="mt-1 flex flex-wrap gap-1">
                                    @if ($m->decision === 'accepted')<span class="badge bg-emerald-100 text-emerald-800">✔ Disepakati</span>
                                    @elseif ($m->decision === 'rejected')<span class="badge bg-red-100 text-red-700">Ditolak owner</span>
                                    @elseif ($m->decision === 'approved')<span class="badge bg-lime-100 text-lime-800">Disetujui owner</span>
                                    @elseif ($m->needs_owner)<span class="badge bg-amber-100 text-amber-800">⏳ Menunggu keputusan owner</span>@endif
                                </div>
                            </div>
                        @endif
                        @if ($m->body)<div class="mt-1 whitespace-pre-line">{{ $m->body }}</div>@endif
                        @php $acceptable = $m->kind === 'offer' && $order->status === 'sudah_diukur' && !$mine && in_array($me->role, ['pelanggan', 'kantor']) && (($m->decision === null && !$m->needs_owner) || $m->decision === 'approved'); @endphp
                        @if ($acceptable)
                            <form method="post" action="{{ route('offers.accept', $m) }}" class="mt-2">@csrf<button class="btn btn-ok !py-1.5">✔ Setujui harga ini</button></form>
                        @endif
                        @if ($m->kind === 'offer' && $m->needs_owner && $m->decision === null && $me->role === 'owner')
                            <div class="mt-2 flex gap-2">
                                @foreach (['approved' => ['Setujui', 'btn-ok'], 'rejected' => ['Tolak', 'btn-danger']] as $v => [$l, $cl])
                                    <form method="post" action="{{ route('offers.decide', $m) }}">@csrf<input type="hidden" name="decision" value="{{ $v }}"><button class="btn {{ $cl }} !py-1.5">{{ $l }}</button></form>
                                @endforeach
                            </div>
                        @endif
                        <div class="mt-1 text-right text-[10px] opacity-50">{{ $m->created_at->format('d/m H:i') }}</div>
                    </div>
                </div>
            @endif
        @empty
            <div class="text-center text-sm text-stone-400">Belum ada percakapan.</div>
        @endforelse
    </div>

    @if (!in_array($order->status, ['batal', 'selesai']) && $me->role !== 'lapangan')
        <form method="post" action="{{ route('orders.message', $order) }}" class="mt-3 flex gap-2">@csrf<input type="hidden" name="kind" value="chat">
            <input class="input" name="body" placeholder="Tulis pesan…" required><button class="btn btn-dark">Kirim</button></form>
    @endif
    @if ($canNego)
        <form method="post" action="{{ route('orders.message', $order) }}" class="mt-3 grid gap-2 rounded-xl border border-dashed border-terra-300 bg-terra-50/50 p-3 sm:grid-cols-5">@csrf<input type="hidden" name="kind" value="offer">
            <div class="sm:col-span-2"><label class="label">Tawaran total material (Rp)</label><input class="input" type="number" min="1" name="amount" required placeholder="mis. {{ (int) $order->baseTotal() }}"></div>
            <div class="sm:col-span-2"><label class="label">Catatan</label><input class="input" name="body" placeholder="opsional"></div>
            <div class="flex items-end"><button class="btn btn-primary w-full">Ajukan Tawaran</button></div>
            <div class="text-xs text-stone-500 sm:col-span-5">Harga normal material: <b>@rp($order->baseTotal())</b>
                @if (in_array($me->role, ['kantor', 'owner'])) · Batas nego: <b>@rp($order->floor())</b>@endif</div>
        </form>
    @endif
</div>
<script>document.getElementById('chatbox').scrollTop = 99999;</script>
