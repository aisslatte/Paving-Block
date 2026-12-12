@php $keys = array_slice(array_keys(\App\Models\Order::STATUS), 0, 9); $cur = array_search($order->status, $keys); @endphp
@if ($order->status === 'batal')
    <div class="rounded-xl bg-stone-200 p-3 text-center text-sm font-bold text-stone-600">Pesanan ini dibatalkan</div>
@else
<ol class="flex gap-0 overflow-x-auto pb-1">
    @foreach ($keys as $i => $k)
        <li class="relative min-w-[92px] flex-1 text-center">
            @if ($i > 0)<span class="absolute left-0 right-1/2 top-4 h-0.5 {{ $i <= $cur ? 'bg-terra-500' : 'bg-stone-200' }}"></span>@endif
            @if ($i < count($keys) - 1)<span class="absolute left-1/2 right-0 top-4 h-0.5 {{ $i < $cur ? 'bg-terra-500' : 'bg-stone-200' }}"></span>@endif
            <span class="relative z-10 mx-auto grid h-8 w-8 place-items-center rounded-full text-xs font-bold ring-4 ring-white
                {{ $i < $cur ? 'bg-terra-500 text-white' : ($i == $cur ? 'bg-ink text-white scale-110' : 'bg-stone-200 text-stone-500') }}">{{ $i < $cur ? '✓' : $i + 1 }}</span>
            <div class="mt-2 px-1 text-[11px] font-semibold leading-tight {{ $i == $cur ? 'text-ink' : 'text-stone-500' }}">{{ \App\Models\Order::STATUS[$k] }}</div>
        </li>
    @endforeach
</ol>
@endif
