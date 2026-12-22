@php
    $seo = $seo ?? [];
    $title = $seo['title'] ?? $site['site_name'];
    $desc = $seo['description'] ?? $site['about_short'];
    $ogImage = $seo['image'] ?? asset('images/logo.png');
    $nav = fn (...$patterns) => request()->routeIs(...$patterns) ? 'active' : '';
@endphp
<!DOCTYPE html>
<html lang="en" data-fallback-img="{{ route('art', ['kind' => 'chip', 'seed' => 1]) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($desc, 160) }}">
    <meta name="theme-color" content="#0b0f14">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $site['site_name'] }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($desc, 200) }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $site['site_name'],
        'url' => url('/'),
        'logo' => asset('images/logo.png'),
        'telephone' => $site['phone'],
        'email' => $site['email'],
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => '25 Hulbert Rd, New Centre, Selby', 'addressLocality' => 'Johannesburg', 'postalCode' => '2001', 'addressCountry' => 'ZA'],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    @stack('head')
</head>
<body class="min-h-screen">
    <div id="nav-progress"></div>

    {{-- general page loader --}}
    <div id="page-loader" aria-hidden="true">
        <div class="relative flex h-24 w-24 items-center justify-center">
            <span class="glow-ring"></span><span class="glow-ring" style="animation-delay:1.1s"></span>
            <span class="logo-plate relative animate-pulse"><img src="{{ asset('images/logo-mark.png') }}" alt="" class="h-10 w-auto"></span>
        </div>
        <div class="h-1 w-40 overflow-hidden rounded-full bg-white/10"><span class="block h-full w-1/2 animate-[shimmer_1.1s_infinite] rounded-full bg-gold-500"></span></div>
        <p class="text-[11px] uppercase tracking-[.3em] text-ink-400">Loading</p>
    </div>

    {{-- top bar --}}
    <div class="hidden bg-ink-900 text-[12px] text-ink-300 md:block">
        <div class="wrap flex items-center justify-between py-2">
            <div class="flex items-center gap-5">
                <a href="tel:{{ preg_replace('/\s+/', '', $site['phone']) }}" class="hover:text-gold-300"><i class="fa-solid fa-phone mr-1.5 text-gold-500"></i>{{ $site['phone'] }}</a>
                <a href="mailto:{{ $site['email'] }}" class="hover:text-gold-300"><i class="fa-solid fa-envelope mr-1.5 text-gold-500"></i>{{ $site['email'] }}</a>
                <span class="hidden lg:inline"><i class="fa-regular fa-clock mr-1.5 text-gold-500"></i>{{ $site['hours'] }}</span>
            </div>
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center gap-1" title="Show all prices in one currency (indicative conversion)">
                    <i class="fa-solid fa-coins mr-1 text-gold-500"></i>
                    @foreach(['AUTO' => 'Local', 'ZAR' => 'ZAR', 'MZN' => 'MZN'] as $code => $lab)
                        <a href="{{ route('currency', $code) }}" data-no-spin class="rounded px-1.5 py-0.5 font-semibold {{ (\App\Support\Site::displayCurrency() ?? 'AUTO') === $code ? 'bg-gold-500 text-ink-900' : 'hover:text-gold-300' }}">{{ $lab }}</a>
                    @endforeach
                </span>
                <a href="{{ \App\Support\Site::whatsapp('Hi ISP Technologies, I need some help.') }}" target="_blank" rel="noopener" class="hover:text-[#25d366]"><i class="fa-brands fa-whatsapp mr-1"></i>WhatsApp us</a>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('account.dashboard') }}" class="hover:text-gold-300"><i class="fa-solid fa-user mr-1"></i>{{ auth()->user()->isAdmin() ? 'Admin' : 'My account' }}</a>
                    <form method="post" action="{{ route('logout') }}" class="inline" data-no-spin>@csrf<button class="hover:text-gold-300">Logout</button></form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-gold-300"><i class="fa-solid fa-right-to-bracket mr-1"></i>Login</a>
                    <a href="{{ route('register') }}" class="hover:text-gold-300">Register</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- header --}}
    <header id="site-header" class="sticky top-0 z-40 border-b border-ink-100 bg-white/90 backdrop-blur transition">
        <div class="wrap flex h-[84px] items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center" aria-label="{{ $site['site_name'] }} home">
                <img src="{{ asset('images/logo.png') }}" alt="{{ $site['site_name'] }}" class="h-[62px] w-auto">
            </a>

            <nav class="hidden items-center lg:flex" aria-label="Main">
                <a href="{{ route('home') }}" class="nav-link {{ $nav('home') }}">Home</a>
                <a href="{{ route('about') }}" class="nav-link {{ $nav('about') }}">About</a>
                <div class="has-dropdown relative">
                    <a href="{{ route('services') }}" class="nav-link {{ $nav('services*') }}">Services <i class="fa-solid fa-chevron-down text-[9px] text-ink-400"></i></a>
                    <div class="dropdown w-80">
                        @foreach($navServices as $s)
                            <a href="{{ route('services.show', $s->slug) }}"><i class="{{ $s->icon ?: 'fa-solid fa-gear' }}"></i>{{ $s->title }}</a>
                        @endforeach
                        <a href="{{ route('services') }}" class="!text-gold-700 font-semibold"><i class="fa-solid fa-arrow-right"></i>All services</a>
                    </div>
                </div>
                <div class="has-dropdown relative">
                    <a href="{{ route('products') }}" class="nav-link {{ $nav('products*', 'cart', 'checkout*') }}">Shop <i class="fa-solid fa-chevron-down text-[9px] text-ink-400"></i></a>
                    <div class="dropdown">
                        @foreach($navCategories as $c)
                            <a href="{{ route('products', ['category' => $c->slug]) }}"><i class="{{ $c->icon ?: 'fa-solid fa-box' }}"></i>{{ $c->name }}</a>
                        @endforeach
                        <a href="{{ route('products') }}" class="!text-gold-700 font-semibold"><i class="fa-solid fa-arrow-right"></i>All products</a>
                    </div>
                </div>
                <a href="{{ $ownBrand ? route('brand.show', $ownBrand->slug) : route('brands') }}" class="nav-link {{ $nav('brands', 'brand.show') }}">Our Brand</a>
                <a href="{{ route('specials') }}" class="nav-link {{ $nav('specials') }} !text-gold-700"><i class="fa-solid fa-fire text-gold-500"></i> Specials</a>
                <a href="{{ route('news') }}" class="nav-link {{ $nav('news*') }}">Tech News</a>
                <a href="{{ route('support') }}" class="nav-link {{ $nav('support') }}">Support</a>
                <a href="{{ route('contact') }}" class="nav-link {{ $nav('contact') }}">Contact</a>
            </nav>

            <div class="flex items-center gap-1.5">
                <button type="button" data-toggle="#search-overlay" data-lock class="flex h-10 w-10 items-center justify-center rounded-lg text-ink-700 transition hover:bg-ink-50 hover:text-gold-700" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                <a href="{{ route('cart') }}" class="relative flex h-10 w-10 items-center justify-center rounded-lg text-ink-700 transition hover:bg-ink-50 hover:text-gold-700" aria-label="Cart">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span data-cart-count class="{{ $cartCount ? '' : 'hidden' }} absolute -right-0.5 -top-0.5 flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-gold-500 px-1 text-[10px] font-bold text-ink-900">{{ $cartCount }}</span>
                </a>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('account.dashboard') }}" class="btn btn-dark btn-sm hidden sm:inline-flex"><i class="fa-solid fa-user"></i> Account</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-dark btn-sm hidden sm:inline-flex"><i class="fa-solid fa-lock"></i> Client login</a>
                @endauth
                <a href="{{ route('contact') }}" class="btn btn-gold btn-sm hidden xl:inline-flex">Get a quote</a>
                <button type="button" data-toggle="#mobile-menu" data-lock class="flex h-10 w-10 items-center justify-center rounded-lg bg-ink-900 text-gold-400 lg:hidden" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
            </div>
        </div>
    </header>

    {{-- search overlay --}}
    <div id="search-overlay" data-esc class="fixed inset-0 z-[90] hidden bg-ink-950/80 backdrop-blur-sm">
        <div class="wrap pt-24">
            <div class="mx-auto max-w-2xl rounded-2xl bg-white p-5 shadow-lift">
                <div class="mb-3 flex items-center justify-between">
                    <span class="eyebrow">Search the site</span>
                    <button data-close="#search-overlay" class="text-ink-400 hover:text-ink-900" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div data-vue="SearchBox" data-props="{{ json_encode(["action" => route("search"), "suggestUrl" => route("search.suggest"), "autofocus" => false]) }}">
                    <form action="{{ route('search') }}" method="get"><input type="search" name="q" class="input" placeholder="Search products, services, news..."></form>
                </div>
                <p class="mt-3 text-xs text-ink-400">Try: <a class="text-gold-700 hover:underline" href="{{ route('search', ['q' => 'data erasure']) }}">data erasure</a>, <a class="text-gold-700 hover:underline" href="{{ route('search', ['q' => 'laptop']) }}">laptop</a>, <a class="text-gold-700 hover:underline" href="{{ route('search', ['q' => 'server']) }}">server</a>, <a class="text-gold-700 hover:underline" href="{{ route('search', ['q' => 'POPIA']) }}">POPIA</a></p>
            </div>
        </div>
        <div class="absolute inset-0 -z-10" data-close="#search-overlay"></div>
    </div>

    {{-- mobile menu --}}
    <div id="mobile-menu" data-esc class="fixed inset-0 z-[80] hidden lg:hidden">
        <div class="absolute inset-0 bg-ink-950/70" data-close="#mobile-menu"></div>
        <aside class="absolute right-0 top-0 flex h-full w-[86%] max-w-sm flex-col overflow-y-auto bg-ink-900 text-ink-200 shadow-lift">
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
                <span class="logo-plate"><img src="{{ asset('images/logo.png') }}" alt="{{ $site['site_name'] }}" class="h-12 w-auto"></span>
                <button data-close="#mobile-menu" class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 text-white" aria-label="Close menu"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="p-4">
                <form action="{{ route('search') }}" method="get" class="relative mb-4" data-no-spin>
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-ink-400"></i>
                    <input type="search" name="q" placeholder="Search..." class="w-full rounded-lg border border-white/10 bg-white/5 py-2.5 pl-9 pr-3 text-sm text-white placeholder:text-ink-400 focus:border-gold-500 focus:outline-none">
                </form>
                <nav class="space-y-1 text-[14px]">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 hover:bg-white/5"><i class="fa-solid fa-house w-5 text-gold-500"></i>Home</a>
                    <a href="{{ route('about') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 hover:bg-white/5"><i class="fa-solid fa-circle-info w-5 text-gold-500"></i>About us</a>
                    <div>
                        <button data-acc class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left hover:bg-white/5"><i class="fa-solid fa-screwdriver-wrench w-5 text-gold-500"></i>Services<i class="acc-chevron fa-solid fa-chevron-down ml-auto text-[10px] transition"></i></button>
                        <div class="hidden space-y-0.5 border-l border-white/10 pb-1 pl-4 ml-5 text-[13px]">
                            @foreach($navServices as $s)<a href="{{ route('services.show', $s->slug) }}" class="block rounded-lg px-3 py-2 text-ink-300 hover:bg-white/5 hover:text-white">{{ $s->title }}</a>@endforeach
                            <a href="{{ route('services') }}" class="block px-3 py-2 font-semibold text-gold-400">All services →</a>
                        </div>
                    </div>
                    <div>
                        <button data-acc class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left hover:bg-white/5"><i class="fa-solid fa-store w-5 text-gold-500"></i>Shop<i class="acc-chevron fa-solid fa-chevron-down ml-auto text-[10px] transition"></i></button>
                        <div class="hidden space-y-0.5 border-l border-white/10 pb-1 pl-4 ml-5 text-[13px]">
                            @foreach($navCategories as $c)<a href="{{ route('products', ['category' => $c->slug]) }}" class="block rounded-lg px-3 py-2 text-ink-300 hover:bg-white/5 hover:text-white">{{ $c->name }}</a>@endforeach
                            <a href="{{ route('products') }}" class="block px-3 py-2 font-semibold text-gold-400">All products →</a>
                        </div>
                    </div>
                    <a href="{{ $ownBrand ? route('brand.show', $ownBrand->slug) : route('brands') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 hover:bg-white/5"><i class="fa-solid fa-award w-5 text-gold-500"></i>Our Brand</a>
                    <a href="{{ route('specials') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 hover:bg-white/5"><i class="fa-solid fa-fire w-5 text-gold-500"></i>Specials</a>
                    <a href="{{ route('news') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 hover:bg-white/5"><i class="fa-solid fa-newspaper w-5 text-gold-500"></i>Tech news</a>
                    <a href="{{ route('support') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 hover:bg-white/5"><i class="fa-solid fa-headset w-5 text-gold-500"></i>Support</a>
                    <a href="{{ route('contact') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 hover:bg-white/5"><i class="fa-solid fa-location-dot w-5 text-gold-500"></i>Contact</a>
                </nav>
                <div class="mt-5 grid grid-cols-2 gap-2">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('account.dashboard') }}" class="btn btn-gold btn-sm col-span-2">My account</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-gold btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-ghost-light btn-sm">Register</a>
                    @endauth
                    <a href="{{ \App\Support\Site::whatsapp('Hi ISP Technologies') }}" target="_blank" rel="noopener" class="btn btn-wa btn-sm col-span-2"><i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp</a>
                </div>
            </div>
        </aside>
    </div>

    {{-- flash messages --}}
    @if(session('success') || session('error') || $errors->any() && !isset($hideErrorBanner))
        <div class="wrap mt-4 space-y-2">
            @if(session('success'))<div class="alert alert-success"><i class="fa-solid fa-circle-check mt-0.5"></i><span>{{ session('success') }}</span></div>@endif
            @if(session('error'))<div class="alert alert-error"><i class="fa-solid fa-circle-exclamation mt-0.5"></i><span>{{ session('error') }}</span></div>@endif
        </div>
    @endif

    <main>@yield('content')</main>

    {{-- footer --}}
    <footer class="dark-surface mt-0">
        <div class="bg-grid absolute inset-0 opacity-40"></div>
        <svg class="pointer-events-none absolute -right-10 -top-10 h-72 w-72 opacity-60" viewBox="0 0 200 200" fill="none" aria-hidden="true"><path d="M40 20A120 120 0 0 1 180 160" stroke="#f5b301" stroke-opacity=".25" stroke-width="3" stroke-linecap="round"/><path d="M40 -4A144 144 0 0 1 204 160" stroke="#f5b301" stroke-opacity=".18" stroke-width="4" stroke-linecap="round"/></svg>
        <div class="wrap relative py-14">
            <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <a href="{{ route('home') }}" class="logo-plate !p-2.5" aria-label="{{ $site['site_name'] }} home">
                        <img src="{{ asset('images/logo.png') }}" alt="{{ $site['site_name'] }}" class="h-16 w-auto">
                    </a>
                    <p class="mt-4 max-w-sm text-[13px] leading-relaxed text-ink-300">{{ $site['about_short'] }}</p>
                    <div class="mt-5 flex gap-2">
                        @foreach(['facebook' => 'fa-facebook-f', 'twitter' => 'fa-x-twitter', 'instagram' => 'fa-instagram', 'youtube' => 'fa-youtube', 'linkedin' => 'fa-linkedin-in'] as $k => $ic)
                            @if(!empty($site[$k]))<a href="{{ $site[$k] }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($k) }}" class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-sm text-ink-300 transition hover:border-gold-500 hover:bg-gold-500 hover:text-ink-900"><i class="fa-brands {{ $ic }}"></i></a>@endif
                        @endforeach
                        <a href="{{ \App\Support\Site::whatsapp() }}" target="_blank" rel="noopener" aria-label="WhatsApp" class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/10 bg-white/5 text-sm text-ink-300 transition hover:border-[#25d366] hover:bg-[#25d366] hover:text-white"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="lg:col-span-2">
                    <h4 class="mb-4 text-xs font-semibold uppercase tracking-[.18em] text-gold-400">Quick links</h4>
                    <ul class="space-y-2.5 text-[13px]">
                        @foreach([['home','Home'],['about','About us'],['services','Services'],['products','Shop'],['brands','Our Brand'],['specials','Specials'],['track','Track order'],['news','Tech news'],['gallery','Gallery'],['faqs','FAQs'],['support','Support'],['contact','Contact']] as [$r,$l])
                            <li><a href="{{ route($r) }}" class="text-ink-300 transition hover:translate-x-1 hover:text-gold-300 inline-block">{{ $l }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="lg:col-span-3">
                    <h4 class="mb-4 text-xs font-semibold uppercase tracking-[.18em] text-gold-400">Services</h4>
                    <ul class="space-y-2.5 text-[13px]">
                        @foreach($navServices as $s)<li><a href="{{ route('services.show', $s->slug) }}" class="inline-block text-ink-300 transition hover:translate-x-1 hover:text-gold-300">{{ $s->title }}</a></li>@endforeach
                    </ul>
                </div>
                <div class="lg:col-span-3">
                    <h4 class="mb-4 text-xs font-semibold uppercase tracking-[.18em] text-gold-400">Get in touch</h4>
                    <ul class="space-y-3 text-[13px] text-ink-300">
                        <li class="flex gap-3"><i class="fa-solid fa-location-dot mt-1 text-gold-500"></i><span>{{ $site['address'] }}</span></li>
                        <li class="flex gap-3"><i class="fa-solid fa-phone mt-1 text-gold-500"></i><a href="tel:{{ preg_replace('/\s+/', '', $site['phone']) }}" class="hover:text-gold-300">{{ $site['phone'] }}</a></li>
                        <li class="flex gap-3"><i class="fa-solid fa-envelope mt-1 text-gold-500"></i><a href="mailto:{{ $site['email'] }}" class="hover:text-gold-300">{{ $site['email'] }}</a></li>
                        <li class="flex gap-3"><i class="fa-regular fa-clock mt-1 text-gold-500"></i><span>{{ $site['hours'] }}</span></li>
                        <li class="flex gap-3"><i class="fa-solid fa-globe mt-1 text-gold-500"></i><span>South Africa · Mozambique · Partner network</span></li>
                    </ul>
                    <form data-subscribe action="{{ route('subscribe') }}" method="post" class="mt-5 flex gap-2">
                        @csrf
                        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
                        <input type="email" name="email" required placeholder="Your email" class="min-w-0 flex-1 rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-sm text-white placeholder:text-ink-400 focus:border-gold-500 focus:outline-none">
                        <button type="submit" class="btn btn-gold btn-sm">Join</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="relative border-t border-white/10">
            <div class="wrap flex flex-col items-center justify-between gap-3 py-5 text-xs text-ink-400 md:flex-row">
                <p>&copy; {{ date('Y') }} {{ $site['site_name'] }}. All rights reserved. <span class="text-ink-500">{{ $site['tagline'] }}.</span></p>
                <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1">
                    @foreach($footerPages as $fp)<a href="{{ route('page', $fp->slug) }}" class="hover:text-gold-300">{{ $fp->title }}</a>@endforeach
                    <a href="{{ route('sitemap') }}" class="hover:text-gold-300">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- floating actions --}}
    <a href="{{ \App\Support\Site::whatsapp('Hi ISP Technologies, I have a question about your website.') }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp" class="group fixed bottom-5 right-5 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-[#25d366] text-3xl text-white shadow-lift transition hover:scale-110">
        <span class="absolute inset-0 animate-ping rounded-full bg-[#25d366] opacity-30"></span>
        <i class="fa-brands fa-whatsapp relative"></i>
        <span class="pointer-events-none absolute right-16 hidden whitespace-nowrap rounded-lg bg-ink-900 px-3 py-1.5 text-xs font-medium text-white opacity-0 transition group-hover:opacity-100 md:block">Chat with us</span>
    </a>
    <button id="back-to-top" type="button" aria-label="Back to top" class="pointer-events-none fixed bottom-24 right-6 z-50 flex h-11 w-11 translate-y-3 items-center justify-center rounded-full border border-gold-500/40 bg-ink-900 text-gold-400 opacity-0 shadow-lift transition duration-300 hover:bg-gold-500 hover:text-ink-900">
        <i class="fa-solid fa-chevron-up"></i>
    </button>

    @stack('scripts')
</body>
</html>
