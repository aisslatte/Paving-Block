{{-- Pola paving berbasis SVG. Pakai: @include('partials.paving', ['p' => $product, 'class' => 'h-44']) --}}
@php $pid = 'pt' . ($p->id ?? 0) . random_int(100, 999); $c = $p->color_hex ?? '#9aa0a6'; @endphp
@if (!empty($p->image))
    <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->name }}" class="w-full object-cover {{ $class ?? 'h-44' }}">
@else
    <div class="relative overflow-hidden {{ $class ?? 'h-44' }}" style="background: {{ $c }}">
        <svg class="absolute inset-0 h-full w-full" xmlns="http://www.w3.org/2000/svg">
            <defs>
                @switch($p->pattern ?? 'kotak')
                    @case('bata')
                        <pattern id="{{ $pid }}" width="64" height="40" patternUnits="userSpaceOnUse"><path d="M0 20H64M0 40H64M32 0V20M0 20V40M64 20V40" stroke="rgba(255,255,255,.45)" stroke-width="2.5" fill="none"/></pattern>
                        @break
                    @case('hexagon')
                        <pattern id="{{ $pid }}" width="56" height="100" patternUnits="userSpaceOnUse" patternTransform="scale(.8)"><path d="M28 66L0 50L0 16L28 0L56 16L56 50L28 66L28 100M28 0L28 34L0 50L0 84L28 100L56 84L56 50L28 34" stroke="rgba(255,255,255,.45)" stroke-width="2.5" fill="none"/></pattern>
                        @break
                    @case('diamond')
                        <pattern id="{{ $pid }}" width="44" height="44" patternUnits="userSpaceOnUse"><path d="M22 0L44 22L22 44L0 22Z" stroke="rgba(255,255,255,.45)" stroke-width="2.5" fill="none"/></pattern>
                        @break
                    @default
                        <pattern id="{{ $pid }}" width="44" height="44" patternUnits="userSpaceOnUse"><path d="M0 0H44V44H0Z" stroke="rgba(255,255,255,.45)" stroke-width="2.5" fill="none"/></pattern>
                @endswitch
            </defs>
            <rect width="100%" height="100%" fill="url(#{{ $pid }})"/>
        </svg>
        <div class="absolute inset-0 bg-gradient-to-tr from-black/25 via-transparent to-white/20"></div>
    </div>
@endif
