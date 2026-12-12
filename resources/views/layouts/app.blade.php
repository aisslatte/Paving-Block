<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('paving.name')) · {{ config('paving.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#1d211f',
                        terra: {
                            50: '#fdf3ef',
                            100: '#fbe3d9',
                            200: '#f6c5b1',
                            300: '#ef9f80',
                            400: '#e57d56',
                            500: '#d9633f',
                            600: '#c4512f',
                            700: '#a24026',
                            800: '#833524',
                            900: '#6b2f22'
                        },
                        sand: {
                            50: '#fbf8f3',
                            100: '#f6f0e6',
                            200: '#eee3d1',
                            300: '#e0d0b5',
                            400: '#cbb48e'
                        },
                        moss: {
                            500: '#5f8a5c',
                            600: '#4f7a52',
                            700: '#3f6243'
                        },
                    },
                    fontFamily: {
                        display: ['"Bricolage Grotesque"', 'sans-serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif']
                    },
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .btn { @apply inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition active:scale-95 disabled:opacity-50 }
            .btn-primary { @apply bg-terra-600 text-white hover:bg-terra-700 shadow-sm shadow-terra-600/30 }
            .btn-dark { @apply bg-ink text-white hover:bg-black }
            .btn-soft { @apply bg-sand-200 text-ink hover:bg-sand-300 }
            .btn-ghost { @apply border border-stone-300 bg-white text-ink hover:bg-sand-100 }
            .btn-danger { @apply bg-red-600 text-white hover:bg-red-700 }
            .btn-ok { @apply bg-moss-600 text-white hover:bg-moss-700 }
            .card { @apply rounded-2xl border border-stone-200 bg-white shadow-sm }
            .input { @apply w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm outline-none focus:border-terra-500 focus:ring-2 focus:ring-terra-200 }
            .label { @apply mb-1 block text-xs font-bold uppercase tracking-wide text-stone-500 }
            .badge { @apply inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-bold }
            .h-display { @apply font-display font-extrabold tracking-tight }
        }
    </style>
    <script>document.documentElement.classList.add('js')</script>
    <style>
        /* Lenis */
        html.lenis, html.lenis body { height: auto; }
        .lenis.lenis-smooth { scroll-behavior: auto !important; }
        .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior: contain; }
        .lenis.lenis-stopped { overflow: hidden; }

        /* Judul per kata: sembunyikan sampai dipecah, supaya tidak berkedip */
        .js [data-split]:not(.is-split) { visibility: hidden; }
        .split-word { display: inline-block; overflow: hidden; vertical-align: top; padding-bottom: .14em; margin-bottom: -.14em; }
        .split-word > span { display: inline-block; will-change: transform; }
    </style>
    @stack('head')
</head>

<body class="flex min-h-screen flex-col bg-sand-50 font-sans text-ink antialiased">
    @php
    $u = auth()->user();
    $links = match ($u->role ?? 'guest') {
    'owner' => [['Dashboard', 'admin.dashboard'], ['Pesanan', 'orders.index'], ['Produk', 'admin.products.index'], ['Karyawan', 'admin.staff.index'], ['Katalog', 'catalog']],
    'kantor' => [['Pesanan Masuk', 'orders.index'], ['Katalog', 'catalog'], ['Kalkulator', 'calculator']],
    'lapangan' => [['Tugas Saya', 'orders.index']],
    'pelanggan' => [['Katalog', 'catalog'], ['Kalkulator', 'calculator'], ['Pesanan Saya', 'orders.index'], ['FAQ', 'faq']],
    default => [['Katalog', 'catalog'], ['Kalkulator', 'calculator'], ['FAQ', 'faq']],
    };
    $cartCount = ($u && $u->role === 'pelanggan') ? count(session('cart', [])) : 0;
    @endphp

    <header class="sticky top-0 z-40 border-b border-stone-200/80 bg-sand-50/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center gap-4 px-4 py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-ink">
                    <svg viewBox="0 0 24 24" class="h-5 w-5 text-terra-400" fill="currentColor">
                        <path d="M3 3h8v5H3zM13 3h8v5h-8zM3 10h5v5H3zM10 10h11v5H10zM3 17h11v4H3zM16 17h5v4h-5z" />
                    </svg>
                </span>
                <span class="h-display text-lg leading-none">{{ config('paving.name') }}</span>
            </a>
            <nav class="ml-4 hidden gap-1 md:flex">
                @foreach ($links as [$label, $route])
                <a href="{{ route($route) }}" class="rounded-lg px-3 py-2 text-sm font-semibold {{ request()->routeIs($route.'*') ? 'bg-ink text-white' : 'text-stone-600 hover:bg-sand-200' }}">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="ml-auto flex items-center gap-2">
                @if ($u && $u->role === 'pelanggan')
                <a href="{{ route('cart.index') }}" class="btn btn-ghost relative !px-3" title="Keranjang">🛒
                    @if ($cartCount)<span class="absolute -right-1.5 -top-1.5 grid h-5 w-5 place-items-center rounded-full bg-terra-600 text-[10px] text-white">{{ $cartCount }}</span>@endif
                </a>
                @endif
                @auth
                <a href="{{ route('notices') }}" class="btn btn-ghost relative !px-3" title="Notifikasi">🔔
                    @if ($u->unreadCount())<span class="absolute -right-1.5 -top-1.5 grid h-5 min-w-5 place-items-center rounded-full bg-terra-600 px-1 text-[10px] text-white">{{ $u->unreadCount() }}</span>@endif
                </a>
                <div class="hidden text-right leading-tight sm:block">
                    <div class="text-sm font-bold">{{ $u->name }}</div>
                    <div class="text-[11px] font-semibold uppercase tracking-wide text-terra-600">{{ $u->roleLabel() }}</div>
                </div>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-soft">Keluar</button></form>
                @else
                <a href="{{ route('login') }}" class="btn btn-ghost">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary hidden sm:inline-flex">Daftar</a>
                @endauth
            </div>
        </div>
        <nav class="flex gap-1 overflow-x-auto px-4 pb-2 md:hidden">
            @foreach ($links as [$label, $route])
            <a href="{{ route($route) }}" class="whitespace-nowrap rounded-lg px-3 py-1.5 text-sm font-semibold {{ request()->routeIs($route.'*') ? 'bg-ink text-white' : 'bg-sand-200 text-stone-700' }}">{{ $label }}</a>
            @endforeach
        </nav>
    </header>

    @if (session('ok') || session('err'))
    <div class="mx-auto mt-4 w-full max-w-7xl px-4">
        <div class="rounded-xl border px-4 py-3 text-sm font-semibold {{ session('ok') ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-red-200 bg-red-50 text-red-700' }}">
            {{ session('ok') ?? session('err') }}
        </div>
    </div>
    @endif
    @if ($errors->any())
    <div class="mx-auto mt-4 w-full max-w-7xl px-4">
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <b>Periksa kembali isian Anda:</b>
            <ul class="mt-1 list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    </div>
    @endif

    <main class="flex-1">@yield('content')</main>

    <footer class="mt-16 bg-ink text-sand-200">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 md:grid-cols-3">
            <div>
                <div class="h-display text-xl text-white">{{ config('paving.name') }}</div>
                <p class="mt-2 max-w-xs text-sm text-stone-400">{{ config('paving.tagline') }}</p>
            </div>
            <div class="text-sm">
                <div class="mb-2 font-bold text-white">Navigasi</div>
                <div class="grid gap-1 text-stone-400"><a href="{{ route('catalog') }}" class="hover:text-white">Katalog Produk</a><a href="{{ route('calculator') }}" class="hover:text-white">Kalkulator Estimasi</a><a href="{{ route('faq') }}" class="hover:text-white">Pertanyaan Umum</a></div>
            </div>
            <div class="text-sm">
                <div class="mb-2 font-bold text-white">Hubungi Kami</div>
                <a class="btn btn-primary" target="_blank" href="https://wa.me/{{ config('paving.whatsapp') }}">💬 WhatsApp</a>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-xs text-stone-500">© {{ date('Y') }} {{ config('paving.name') }} · Proyek IMK E-Commerce Paving Block</div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.3.4/dist/lenis.min.js"></script>
    <script>
        (function () {
            var titles = document.querySelectorAll('[data-split]');
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var showAll = function () { titles.forEach(function (el) { el.classList.add('is-split'); }); };

            // CDN gagal / user minta animasi dikurangi: tampilkan judul biasa
            if (reduce || !window.gsap || !window.ScrollTrigger || !window.Lenis) { showAll(); return; }

            gsap.registerPlugin(ScrollTrigger);

            // ---- Lenis smooth scroll, disinkronkan dengan ScrollTrigger ----
            var lenis = new Lenis({ lerp: 0.1, smoothWheel: true, anchors: true });
            lenis.on('scroll', ScrollTrigger.update);
            gsap.ticker.add(function (t) { lenis.raf(t * 1000); });
            gsap.ticker.lagSmoothing(0);
            window.lenis = lenis;

            // ---- Pecah teks jadi kata (tetap menjaga <br> dan <span> berwarna) ----
            function splitNode(node, words) {
                Array.from(node.childNodes).forEach(function (child) {
                    if (child.nodeType === 3) {
                        var frag = document.createDocumentFragment();
                        child.textContent.split(/(\s+)/).forEach(function (part) {
                            if (!part) return;
                            if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(' ')); return; }
                            var w = document.createElement('span');
                            w.className = 'split-word';
                            var inner = document.createElement('span');
                            inner.textContent = part;
                            w.appendChild(inner);
                            frag.appendChild(w);
                            words.push(inner);
                        });
                        node.replaceChild(frag, child);
                    } else if (child.nodeType === 1 && child.tagName !== 'BR') {
                        splitNode(child, words);
                    }
                });
            }

            titles.forEach(function (el) {
                var label = el.textContent.replace(/\s+/g, ' ').trim();
                var words = [];
                splitNode(el, words);
                el.setAttribute('aria-label', label);
                el.classList.add('is-split');
                el.querySelectorAll('.split-word').forEach(function (w) { w.setAttribute('aria-hidden', 'true'); });

                gsap.set(words, { yPercent: 115 });
                var scrub = el.hasAttribute('data-split-scrub');
                var tween = {
                    yPercent: 0, ease: 'power3.out', stagger: 0.08,
                    duration: scrub ? 1 : 0.9
                };
                if (scrub) {
                    tween.scrollTrigger = { trigger: el, start: 'top 90%', end: 'top 45%', scrub: 0.6 };
                    tween.ease = 'none';
                } else {
                    tween.scrollTrigger = { trigger: el, start: 'top 88%', once: true };
                }
                gsap.to(words, tween);
            });

            // Font web & Tailwind CDN bisa mengubah tinggi halaman setelah load
            window.addEventListener('load', function () { ScrollTrigger.refresh(); });
            if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { ScrollTrigger.refresh(); });
        })();
    </script>
    @stack('scripts')
</body>

</html>