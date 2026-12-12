<a href="{{ route('product.show', $p) }}" class="card group block overflow-hidden transition hover:-translate-y-1 hover:shadow-lg">
    <div class="overflow-hidden">@include('partials.paving', ['p' => $p, 'class' => 'h-48 transition duration-500 group-hover:scale-105'])</div>
    <div class="p-4">
        <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-stone-500">
            <span class="inline-block h-3 w-3 rounded-full ring-1 ring-stone-300" style="background: {{ $p->color_hex }}"></span>{{ $p->type }} · {{ $p->color }}
        </div>
        <div class="mt-1 font-bold leading-snug">{{ $p->name }}</div>
        <div class="mt-0.5 text-xs text-stone-500">{{ $p->size }}</div>
        <div class="mt-3 flex items-end justify-between">
            <div><span class="h-display text-xl text-terra-700">@rp($p->base_price)</span><span class="text-xs text-stone-500"> /m²</span></div>
            <span class="text-sm font-bold text-terra-600">Detail →</span>
        </div>
    </div>
</a>
