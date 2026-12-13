<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>OVEnoma - Artisan Bakery &amp; Pastry</title>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,600&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "background": "#FAF6EF",
                        "surface": "#FAF6EF",
                        "surface-card": "#FFFFFF",
                        "primary": "#493022",
                        "primary-dark": "#311B0F",
                        "secondary": "#A9784F",
                        "secondary-light": "#F4EADB",
                        "on-surface": "#29231F",
                        "on-surface-muted": "#6E6259",
                        "outline-soft": "#EADBCE",
                    },
                    fontFamily: {
                        serif: ["Playfair Display", "serif"],
                        sans: ["Plus Jakarta Sans", "sans-serif"],
                    }
                }
            }
        }
    </script>

    <style>
        .reveal-item {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal-item.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        @media (prefers-reduced-motion: reduce) {
            .reveal-item {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }
        .loyalty-card-3d {
            transition: transform 0.25s ease-out, box-shadow 0.25s ease-out;
            transform-style: preserve-3d;
        }
    </style>
</head>
<body class="bg-background text-on-surface font-sans antialiased selection:bg-secondary-light selection:text-primary">

<!-- ==================== 1. NAVBAR ==================== -->
<header id="mainNavbar" class="sticky top-0 z-50 bg-[#FAF6EF]/95 backdrop-blur-md border-b border-outline-soft transition-shadow duration-300">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 h-20 flex items-center justify-between gap-4">
        <!-- Left: Hamburger (Mobile) + Brand Logo -->
        <div class="flex items-center gap-3">
            <button type="button"
                    id="mobileMenuToggle"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="mobileDrawer"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl bg-surface-card border border-outline-soft text-primary hover:bg-secondary-light/60 transition-colors">
                <svg id="hamburgerIconOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="hamburgerIconClose" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <a class="group flex items-center gap-3" href="{{ route('home') }}">
                <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-[#FAF6EF] font-serif font-bold text-xl tracking-wider transition-transform duration-300 group-hover:scale-105">
                    O
                </div>
                <div class="flex flex-col">
                    <span class="font-serif font-bold text-2xl text-primary tracking-tight leading-none">OVEnoma</span>
                    <span class="text-[10px] uppercase tracking-[0.2em] text-secondary font-semibold mt-0.5">Artisan Bakehouse</span>
                </div>
            </a>
        </div>

        <!-- Center: Desktop Navigation Menu -->
        <nav class="hidden md:flex items-center gap-8 lg:gap-10" aria-label="Navigasi Utama">
            <a data-nav-target="hero"
               class="nav-link relative py-2 font-serif text-base lg:text-lg font-semibold text-primary transition-colors after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-secondary after:transition-transform after:duration-300 after:scale-x-100"
               href="#hero">
                Home
            </a>
            <a data-nav-target="produk-terlaris"
               class="nav-link relative py-2 text-sm font-medium text-on-surface-muted hover:text-primary transition-colors after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-secondary after:transition-transform after:duration-300 after:scale-x-0"
               href="#produk-terlaris">
                Produk
            </a>
            <a data-nav-target="loyalty"
               class="nav-link relative py-2 text-sm font-medium text-on-surface-muted hover:text-primary transition-colors after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-secondary after:transition-transform after:duration-300 after:scale-x-0"
               href="#loyalty">
                Loyalty Card
            </a>
            <a data-nav-target="promo"
               class="nav-link relative py-2 text-sm font-medium text-on-surface-muted hover:text-primary transition-colors after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-secondary after:transition-transform after:duration-300 after:scale-x-0"
               href="#promo">
                Promo
            </a>
            <a data-nav-target="about"
               class="nav-link relative py-2 text-sm font-medium text-on-surface-muted hover:text-primary transition-colors after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-secondary after:transition-transform after:duration-300 after:scale-x-0"
               href="#about">
                About Us
            </a>
            <a class="relative py-2 text-sm font-medium text-on-surface-muted hover:text-primary transition-colors"
               href="{{ route('catalog') }}">
                Katalog Produk
            </a>
        </nav>

        <!-- Right Action Items (Cart & Account) -->
        <div class="flex items-center gap-3 sm:gap-4">
            <!-- Cart Button (Dynamic Count from User Cart DB) -->
            <button type="button"
                    id="cartButton"
                    aria-label="Keranjang Belanja ({{ $cartCount }} item)"
                    onclick="handleCartClick({{ $cartCount }}, {{ auth()->check() ? 'true' : 'false' }})"
                    class="relative flex items-center justify-center w-11 h-11 rounded-full bg-surface-card border border-outline-soft text-primary hover:border-secondary hover:scale-105 transition-all shadow-sm group">
                <span class="material-symbols-outlined text-[22px] group-hover:text-secondary transition-colors">shopping_bag</span>
                <span id="cartCountBadge"
                      class="absolute -top-1 -right-1 flex items-center justify-center min-w-[20px] h-5 px-1 rounded-full {{ $cartCount > 0 ? 'bg-secondary text-white' : 'bg-outline-soft text-primary' }} text-[11px] font-bold transition-transform">
                    {{ $cartCount }}
                </span>
            </button>

            <!-- User / Login Access (Desktop) -->
            <div class="hidden sm:flex items-center gap-2 pl-1">
                @auth
                    @include('checkout.partials.account_button')
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-full border border-outline-soft bg-surface-card text-xs font-semibold text-primary hover:bg-secondary-light/40 transition-colors">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="px-4 py-2 rounded-full bg-primary text-white text-xs font-semibold hover:bg-primary-dark transition-colors">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobileDrawer"
         class="md:hidden hidden border-t border-outline-soft bg-[#FAF6EF] px-5 py-5 space-y-4 shadow-lg">
        <div class="flex flex-col space-y-1">
            <a href="#hero" class="mobile-nav-link px-3 py-2.5 rounded-xl text-sm font-semibold text-primary bg-secondary-light/60">Home</a>
            <a href="#produk-terlaris" class="mobile-nav-link px-3 py-2.5 rounded-xl text-sm font-medium text-on-surface-muted hover:text-primary hover:bg-secondary-light/40 transition-colors">Produk Pilihan</a>
            <a href="#loyalty" class="mobile-nav-link px-3 py-2.5 rounded-xl text-sm font-medium text-on-surface-muted hover:text-primary hover:bg-secondary-light/40 transition-colors">Loyalty Card</a>
            <a href="#promo" class="mobile-nav-link px-3 py-2.5 rounded-xl text-sm font-medium text-on-surface-muted hover:text-primary hover:bg-secondary-light/40 transition-colors">Promo Spesial</a>
            <a href="#about" class="mobile-nav-link px-3 py-2.5 rounded-xl text-sm font-medium text-on-surface-muted hover:text-primary hover:bg-secondary-light/40 transition-colors">About Us</a>
            <a href="{{ route('catalog') }}" class="px-3 py-2.5 rounded-xl text-sm font-semibold text-secondary hover:bg-secondary-light/40 transition-colors flex items-center justify-between">
                <span>Katalog Produk</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>

        <div class="pt-3 border-t border-outline-soft flex flex-wrap items-center gap-2">
            @auth
                <a href="{{ route('profile.index') }}"
                   class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-outline-soft bg-surface-card text-xs font-semibold text-primary">
                    <span class="w-6 h-6 rounded-full bg-primary text-[#FAF6EF] font-serif font-bold text-xs flex items-center justify-center">{{ mb_strtoupper(mb_substr(trim(auth()->user()->name ?? 'O'), 0, 1)) }}</span>
                    <span>{{ auth()->user()->name }}</span>
                </a>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex-1 text-center px-4 py-2.5 rounded-xl bg-secondary-light text-xs font-semibold text-primary">
                        Admin Panel
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}"
                   class="flex-1 text-center px-4 py-2.5 rounded-xl border border-outline-soft bg-surface-card text-xs font-semibold text-primary">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="flex-1 text-center px-4 py-2.5 rounded-xl bg-primary text-white text-xs font-semibold">
                    Daftar
                </a>
            @endauth
        </div>
    </div>
</header>

<main class="w-full">

    <!-- ==================== 2. HERO SECTION / BANNER UTAMA ==================== -->
    <section id="hero" class="relative max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 pt-8 pb-14 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">

            <!-- Text & Headline Column -->
            <div class="lg:col-span-6 space-y-6 reveal-item">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-secondary-light text-primary text-xs font-semibold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                    Artisan Bakery &amp; Pastry
                </div>

                <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl text-primary font-bold leading-[1.15]">
                    Kemurnian Rasa dari <br/>
                    <span class="italic font-normal text-secondary">Tungku Tradisional.</span>
                </h1>

                <p class="text-base sm:text-lg text-on-surface-muted leading-relaxed max-w-xl">
                    Setiap pagi dimulai dari fermentasi alami 48 jam, tepung gandum murni tanpa zat tambahan, dan mentega Prancis AOP. Dibuat hangat dan segar setiap hari untuk menyajikan kelezatan artisan sejati ke meja Anda.
                </p>

                <div class="pt-2">
                    <a class="inline-flex items-center justify-center gap-3 px-7 py-4 rounded-xl bg-primary hover:bg-primary-dark text-white font-medium text-base tracking-wide transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5"
                       href="{{ route('catalog') }}">
                        <span>Jelajahi Produk</span>
                        <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                    </a>
                </div>
            </div>

            <!-- Visual Banner Column -->
            <div class="lg:col-span-6 reveal-item">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl bg-surface-card border border-outline-soft group">
                    <img alt="Artisan Croissant Emas dan Sourdough Segar OVEnoma"
                         class="w-full h-[360px] sm:h-[460px] object-cover transition-transform duration-700 group-hover:scale-105"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuCPFOQtapOGKarfOfjjYPK94iWD18cDANDyVTEKpVTtwIC8yalOixvOIaepkhUG0sfKxKr6C_RCschQvoDlVtZLVwNZL1qSUCP8yZz6owm-H-eLQMq_EhRIeRD_f3CHsgG9F2HGVCdkOJkrl8gE-fRdKVbeCc93OpTIrBAYzlckBp_He2iADnmAPRxtSS6rlRTZUXBQFxIYgSpCHpduupR7iHpMJAGNb4_6sJyaqZ0"/>
                    <div class="absolute top-4 right-4 px-3.5 py-1.5 rounded-full bg-[#FAF6EF]/95 backdrop-blur-sm border border-outline-soft text-xs font-semibold text-primary flex items-center gap-1.5 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Freshly Baked Setiap 05:00
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-primary/75 via-transparent to-transparent flex items-end p-6 sm:p-8">
                        <div class="text-white space-y-1">
                            <span class="text-xs uppercase tracking-widest text-[#FAF6EF]/90 font-medium">Bakehouse Senopati</span>
                            <p class="font-serif text-2xl sm:text-3xl font-bold">100% French AOP Butter &amp; Levain Alami</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Thin Section Divider -->
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16" aria-hidden="true">
        <div class="flex items-center gap-4">
            <span class="h-px flex-1 bg-gradient-to-r from-transparent via-outline-soft to-outline-soft"></span>
            <span class="w-1.5 h-1.5 rounded-full bg-secondary/45"></span>
            <span class="h-px flex-1 bg-gradient-to-l from-transparent via-outline-soft to-outline-soft"></span>
        </div>
    </div>

    @php
        $loyaltyScheme = $loyaltySettings ?? (object) ['minimum_purchase' => 10000, 'points_earned' => 1, 'is_active' => true];
        $calcProductPoints = function (float $price) use ($loyaltyScheme): int {
            if (! $loyaltyScheme->is_active || $price <= 0) {
                return 0;
            }
            return (int) floor($price / max(1, (int) $loyaltyScheme->minimum_purchase)) * max(1, (int) $loyaltyScheme->points_earned);
        };

        $resolveProductImage = function (?string $imagePath): ?string {
            if (! $imagePath) {
                return null;
            }
            if (str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://') || str_starts_with($imagePath, '/')) {
                return $imagePath;
            }
            if (str_starts_with($imagePath, 'uploads/')) {
                return asset($imagePath);
            }
            return asset('storage/' . ltrim($imagePath, '/'));
        };

        $fallbackBestSellers = [
            [
                'name' => 'Almond Croissant de Paris',
                'price' => 38000,
                'category' => 'Viennoiserie',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAUMc1gk2aovxuSNbYsbaFjnHPAVgRj12-daN_mBEYkntccjjDCSG1uWAqo6DTr0hLGxi9XD5qTN_AL5y4P1Gh33q2kfLkZ-wqLDHjtHOwHAkLUrPbaZE27fskwe3wnkqqW7JtT0QCKMXTzTg8jCDIn850tHnkMXX3vayLJmCewO9tnJrV3rDpeiyyCiHHx9knmdD-reilMLE5EpsLsF3u1cW_75LC7KokNXYT15To',
            ],
            [
                'name' => 'Campagne Sourdough Loaf',
                'price' => 55000,
                'category' => 'Sourdough',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCEaDk9VFvzItrPVlBdIV3WK3cLItr_58B0YkYu2uIkDsXmj2CtU4w0Sdau98Cq5Yn112W_IXUnIhT4CZ3QmLR7kVD9b3UOE7vEXaGwinS5dRDUYeEM3cqmTNK8y7NDnCDGrm8J6G21fknasXWbkrguSkj2zs6tapld2oItRGS8DicoQ3Md59AAhF-doT215nAERg1VKY3VGnls0vlg-MdwaV8qDfjeIoPa5TjWWbs',
            ],
            [
                'name' => 'Valrhona Chocolate Babka',
                'price' => 62000,
                'category' => 'Artisan Bread',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBswH65lKELbEpqL169AXv9ewbfREb9IMcrlft8OmbIZcKCqAXZlhJCbgYK7Cqmk2xtGei1e-gUlJC8bX4aH8udZhqRFj-xM-2weytpMnGs9XYQVRZguT4QSXFCatfMeOJT428Xor2BlGFRBzjVeEmJ5fNSi2oizEQzT2PBPy_lMQpOvHOnWsFE8HPDntkFDDHMIxlXz38uyQwNIOVY6oUgylGvUvi-msyJrCRFBc8',
            ],
            [
                'name' => 'Canelé de Bordeaux',
                'price' => 38000,
                'category' => 'Pastry Klasik',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDXHVMPJJ6M5p1fxidFQboWquWXuAyaWxAygOaaF1eKXIiN96ECbySYq_gMIEkvz6VsnrMC13lf0APoq8wr83R7uFOsWfSpc6Sm8etaDhG-qzH0JTtivruh08DXtBaSQLyT5thzHGk4xs3wPC9PsawITz55QVWsxu19ustyHAhXdleVWceq_iAghlAk_f35nhThUeW8W9o7Tow6v32YIgbBslf32uIQ3pFbuthZhGo',
            ],
        ];

        $fallbackLatest = [
            [
                'name' => 'Pistachio Cruffin',
                'price' => 42000,
                'category' => 'Viennoiserie',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBEFKfY9ord75t_aw5X9bUNVkcUWjsZTlaM5BwJP6LdfTWTkUZxZLWHTMnaWnps22yE3KoT2psh8JSKSsCPDyoGyiKhXHw4_oYwK1sthwuddviVwXyvv50Iezu3u5_Q5Cq8zBZWxm7du8BWs-AlrQObJMAsjbc5h9peaNpp3flOfGV-QBXNqXDQyoTazxQu9ADlQBY-54m5RZsLJpeoi1MvHGUGrU7vSGMf4CSwqj8',
            ],
            [
                'name' => 'Pain au Chocolat Gianduja',
                'price' => 36000,
                'category' => 'Viennoiserie',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDUlJMAB4c9TETGpKHok7EkkoxvsekMHhSXUG66vDnSrr0WfAU8TTCD65YKb8qQgQeUw_2obZ6tN8I8hmBZlPZSIlzHVfpZgvYGjEzCkuDzZaq6IzazCxBBmEXrOCf66uWJ7qxNIFnffnZRgbNOI_2z0DH-pyzDlGXcIso2rZagCwneeWxUMuRvfLuCdxR2BdEBhqilbaQm4kkqmDZ0nZzJh3Y--GT-Wl-1-QKvyak',
            ],
            [
                'name' => 'Caramelized Kouign-Amann',
                'price' => 34000,
                'category' => 'Pastry Klasik',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDlAKoYZH-VBeidT9FzaOfMHofaSBUdtyxC-xppyBsoHQY-SUfkXiDtTZr1pFyeb6-Y9dlnOuepAA8FCwl_prEA49PjBJ13SdznCaR1VTiThuMRhUi9krEVGP4SN_m7hICOQu5E6cooAUCdkvh9W8MUtKr4MXJgqvv1mjWNRcNA8_3AJ9iHaF22yEU2L1_3UJQVNQdRIZ1H_GrFKDQFofisx-b8hkfnzY0MKA6bKxE',
            ],
            [
                'name' => 'Burnt Basque Cheesecake Slice',
                'price' => 48000,
                'category' => 'Cake',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD1NJxFZ2KCAzq1O4kjQp5k-GLmt8Qb2LOqTiBQ54apn6x7SuVgMyM8N5KFJQ97dvBEDdOb_SfzdZbX68MYmzONotS2sKIQQveWM_Xak0HDKfbwWjpExcovYeS5cjY6m41PogS0C_H3WgCZdSyc1tIphnPVpO1GGF6BDtPg80AKQrGEDJdk1D1wADJxuzrpklcZn183E8iWv9_3dNP59SWBFWOa-JsqltXYYM4LF20',
            ],
        ];
    @endphp

    <!-- ==================== 3. SECTION PRODUK TERLARIS (BEST SELLER) ==================== -->
    <section id="produk-terlaris" class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-12 sm:py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 sm:mb-10 reveal-item">
            <div class="space-y-2">
                <span class="text-xs uppercase font-semibold tracking-wider text-secondary">Produk Unggulan</span>
                <h2 class="font-serif text-3xl sm:text-4xl text-primary font-bold tracking-tight">Produk Terlaris</h2>
                <p class="text-sm sm:text-base text-on-surface-muted">Koleksi roti dan viennoiserie favorit pelanggan kami setiap subuh.</p>
            </div>
            <a href="{{ route('catalog') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-secondary transition-colors">
                <span>Lihat Semua Katalog</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
            @if ($bestSellers->isNotEmpty())
                @foreach ($bestSellers as $product)
                    @php
                        $imgUrl = $resolveProductImage($product->image);
                        $earnedPts = $calcProductPoints((float) $product->price);
                    @endphp
                    <a class="reveal-item group relative bg-surface-card rounded-2xl overflow-hidden border border-outline-soft p-3 sm:p-4 flex flex-col transition-all duration-300 hover:shadow-xl hover:-translate-y-1 hover:border-secondary"
                       href="{{ route('product.detail', $product->id) }}">
                        <span class="absolute top-5 left-5 z-10 inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-primary/90 text-white text-[10px] sm:text-[11px] font-semibold shadow-sm">
                            <span class="material-symbols-outlined text-[13px]">local_fire_department</span>
                            Terlaris
                        </span>

                        <div class="aspect-[4/3] rounded-xl overflow-hidden bg-background mb-3.5">
                            @if ($imgUrl)
                                <img alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $imgUrl }}"/>
                            @else
                                <div class="w-full h-full bg-secondary-light/60 flex flex-col items-center justify-center text-secondary">
                                    <span class="material-symbols-outlined text-[32px]">bakery_dining</span>
                                    <span class="text-[11px] font-medium mt-1">OVEnoma</span>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-col flex-1 justify-between pt-0.5 space-y-2">
                            <div>
                                @if ($product->category)
                                    <span class="text-[10px] uppercase tracking-wider font-semibold text-secondary">{{ $product->category->name }}</span>
                                @endif
                                <h3 class="font-serif text-sm sm:text-lg font-bold text-primary group-hover:text-secondary transition-colors line-clamp-2 mt-0.5">
                                    {{ $product->name }}
                                </h3>
                            </div>

                            <div class="flex items-center justify-between gap-2 pt-2 border-t border-outline-soft/60">
                                <p class="font-sans text-sm sm:text-base font-bold text-secondary">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                                @if ($earnedPts > 0)
                                    <span class="hidden sm:inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-secondary-light text-primary text-[10px] font-semibold">
                                        +{{ $earnedPts }} Poin
                                    </span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            @else
                @foreach ($fallbackBestSellers as $item)
                    <a class="reveal-item group relative bg-surface-card rounded-2xl overflow-hidden border border-outline-soft p-3 sm:p-4 flex flex-col transition-all duration-300 hover:shadow-xl hover:-translate-y-1 hover:border-secondary"
                       href="{{ route('catalog') }}">
                        <span class="absolute top-5 left-5 z-10 inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-primary/90 text-white text-[10px] sm:text-[11px] font-semibold shadow-sm">
                            <span class="material-symbols-outlined text-[13px]">local_fire_department</span>
                            Terlaris
                        </span>
                        <div class="aspect-[4/3] rounded-xl overflow-hidden bg-background mb-3.5">
                            <img alt="{{ $item['name'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $item['image'] }}"/>
                        </div>
                        <div class="flex flex-col flex-1 justify-between pt-0.5 space-y-2">
                            <div>
                                <span class="text-[10px] uppercase tracking-wider font-semibold text-secondary">{{ $item['category'] }}</span>
                                <h3 class="font-serif text-sm sm:text-lg font-bold text-primary group-hover:text-secondary transition-colors line-clamp-2 mt-0.5">
                                    {{ $item['name'] }}
                                </h3>
                            </div>
                            <div class="flex items-center justify-between gap-2 pt-2 border-t border-outline-soft/60">
                                <p class="font-sans text-sm sm:text-base font-bold text-secondary">
                                    Rp {{ number_format($item['price'], 0, ',', '.') }}
                                </p>
                                @php $fallbackPts = $calcProductPoints((float) $item['price']); @endphp
                                @if ($fallbackPts > 0)
                                    <span class="hidden sm:inline-flex items-center px-2 py-0.5 rounded-full bg-secondary-light text-primary text-[10px] font-semibold">
                                        +{{ $fallbackPts }} Poin
                                    </span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            @endif
        </div>
    </section>

    <!-- Thin Section Divider -->
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16" aria-hidden="true">
        <div class="flex items-center gap-4">
            <span class="h-px flex-1 bg-gradient-to-r from-transparent via-outline-soft to-outline-soft"></span>
            <span class="w-1.5 h-1.5 rounded-full bg-secondary/45"></span>
            <span class="h-px flex-1 bg-gradient-to-l from-transparent via-outline-soft to-outline-soft"></span>
        </div>
    </div>

    <!-- ==================== 4. SECTION LOYALTY CARD BANNER (SIMPLE) ==================== -->
    <section id="loyalty" class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-12 sm:py-14 reveal-item">
        <div class="space-y-2 mb-7">
            <span class="text-xs uppercase font-semibold tracking-wider text-secondary">Program Member</span>
            <h2 class="font-serif text-3xl sm:text-4xl text-primary font-bold tracking-tight">Loyalty Card OVEnoma</h2>
            <p class="text-sm sm:text-base text-on-surface-muted">Kumpulkan poin dari setiap transaksi dan tukarkan menjadi voucher belanja menarik.</p>
        </div>
        <div class="relative rounded-3xl bg-primary text-[#FAF6EF] p-7 sm:p-10 lg:p-12 overflow-hidden shadow-xl border border-primary-dark">
            <div class="absolute -right-24 -top-24 w-72 h-72 rounded-full bg-secondary/20 blur-2xl pointer-events-none"></div>
            <div class="absolute -left-20 -bottom-24 w-64 h-64 rounded-full bg-[#FAF6EF]/5 blur-2xl pointer-events-none"></div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <!-- Left Copy -->
                <div class="lg:col-span-7 space-y-4">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-semibold uppercase tracking-wider text-secondary-light">
                        <span class="material-symbols-outlined text-[16px] text-secondary">loyalty</span>
                        OVEnoma Loyalty Card
                    </span>

                    <h2 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-bold leading-snug">
                        Setiap Pembelian Memberi Poin, <br class="hidden sm:inline"/>Tukarkan Jadi Voucher Spesial.
                    </h2>

                    <p class="text-sm sm:text-base text-[#FAF6EF]/85 leading-relaxed max-w-2xl">
                        @if ($loyaltyScheme->is_active)
                            Nikmati keuntungan eksklusif sebagai member OVEnoma. Dapatkan <strong>{{ $loyaltyScheme->points_earned }} poin untuk setiap kelipatan Rp {{ number_format($loyaltyScheme->minimum_purchase, 0, ',', '.') }} belanja</strong> (dihitung dari subtotal setelah diskon, belum termasuk PPN 11%) saat pesanan selesai diambil, lalu tukarkan menjadi reward pilihan.
                        @else
                            Kumpulkan saldo poin OVEnoma Loyalty Card Anda dan tukarkan menjadi berbagai reward pilihan di halaman Loyalty Card.
                        @endif
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-3">
                        @auth
                            <div class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 border border-white/20 text-sm">
                                <span class="material-symbols-outlined text-[18px] text-secondary">stars</span>
                                <span>Saldo Kamu: <strong>{{ number_format($loyaltyPoints ?? 0, 0, ',', '.') }} Poin</strong></span>
                            </div>
                            <a href="{{ route('catalog') }}"
                               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-secondary hover:bg-[#946640] text-white text-sm font-semibold transition-all shadow-md">
                                <span>Belanja &amp; Tambah Poin</span>
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </a>
                            <a href="{{ route('loyalty.index') }}"
                               class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-sm font-medium transition-colors">
                                <span>Lihat &amp; Tukar Reward</span>
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-secondary hover:bg-[#946640] text-white text-sm font-semibold transition-all shadow-md">
                                <span>Daftar &amp; Aktifkan Loyalty Card</span>
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </a>
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-sm font-medium transition-colors">
                                Sudah Punya Akun
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Right Stylized Loyalty Card -->
                <div class="lg:col-span-5 flex justify-center lg:justify-end">
                    <div id="loyaltyCardVisual"
                         class="loyalty-card-3d w-full max-w-sm rounded-2xl bg-gradient-to-br from-[#5C3D2C] via-[#493022] to-[#2B190F] border border-[#A9784F]/50 p-6 shadow-2xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-secondary/20 rounded-full -mr-10 -mt-10 pointer-events-none"></div>

                        <div class="flex items-center justify-between mb-8">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-secondary flex items-center justify-center text-white font-serif font-bold text-sm">O</div>
                                <div>
                                    <p class="font-serif font-bold text-base leading-none text-white">OVEnoma</p>
                                    <p class="text-[9px] uppercase tracking-[0.2em] text-secondary-light/80 mt-0.5">Member Card</p>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-secondary-light/80 text-[24px]">contactless</span>
                        </div>

                        <div class="space-y-1 mb-6">
                            <p class="text-[11px] uppercase tracking-wider text-secondary-light/70">Aturan Poin</p>
                            <p class="font-serif text-xl font-bold text-white">
                                {{ $loyaltyScheme->is_active ? 'Rp ' . number_format($loyaltyScheme->minimum_purchase, 0, ',', '.') . ' = ' . $loyaltyScheme->points_earned . ' Poin' : 'Sementara Nonaktif' }}
                            </p>
                        </div>

                        <div class="flex items-end justify-between pt-4 border-t border-white/15 text-xs">
                            <div>
                                <p class="text-[10px] uppercase tracking-wider text-secondary-light/70">Pemilik Kartu</p>
                                <p class="font-semibold text-white mt-0.5">{{ auth()->user()->name ?? 'Artisan Member' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] uppercase tracking-wider text-secondary-light/70">Reward</p>
                                <p class="font-semibold text-secondary-light mt-0.5">Tukar Voucher</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Thin Section Divider -->
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16" aria-hidden="true">
        <div class="flex items-center gap-4">
            <span class="h-px flex-1 bg-gradient-to-r from-transparent via-outline-soft to-outline-soft"></span>
            <span class="w-1.5 h-1.5 rounded-full bg-secondary/45"></span>
            <span class="h-px flex-1 bg-gradient-to-l from-transparent via-outline-soft to-outline-soft"></span>
        </div>
    </div>

    <!-- ==================== 5. SECTION PRODUK TERBARU ==================== -->
    <section id="produk-terbaru" class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-12 sm:py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 sm:mb-10 reveal-item">
            <div class="space-y-2">
                <span class="text-xs uppercase font-semibold tracking-wider text-secondary">Baru Dari Oven</span>
                <h2 class="font-serif text-3xl sm:text-4xl text-primary font-bold tracking-tight">Produk Terbaru</h2>
                <p class="text-sm sm:text-base text-on-surface-muted">Kreasi terbaru baker kami dari oven musim ini.</p>
            </div>
            <a href="{{ route('catalog') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:text-secondary transition-colors">
                <span>Eksplorasi Menu</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
            @if ($latestProducts->isNotEmpty())
                @foreach ($latestProducts as $product)
                    @php
                        $imgUrl = $resolveProductImage($product->image);
                        $earnedPts = $calcProductPoints((float) $product->price);
                    @endphp
                    <a class="reveal-item group relative bg-surface-card rounded-2xl overflow-hidden border border-outline-soft p-3 sm:p-4 flex flex-col transition-all duration-300 hover:shadow-xl hover:-translate-y-1 hover:border-secondary"
                       href="{{ route('product.detail', $product->id) }}">
                        <span class="absolute top-5 left-5 z-10 inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary text-white text-[10px] sm:text-[11px] font-semibold shadow-sm">
                            Baru
                        </span>

                        <div class="aspect-[4/3] rounded-xl overflow-hidden bg-background mb-3.5">
                            @if ($imgUrl)
                                <img alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $imgUrl }}"/>
                            @else
                                <div class="w-full h-full bg-secondary-light/60 flex flex-col items-center justify-center text-secondary">
                                    <span class="material-symbols-outlined text-[32px]">bakery_dining</span>
                                    <span class="text-[11px] font-medium mt-1">OVEnoma</span>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-col flex-1 justify-between pt-0.5 space-y-2">
                            <div>
                                @if ($product->category)
                                    <span class="text-[10px] uppercase tracking-wider font-semibold text-secondary">{{ $product->category->name }}</span>
                                @endif
                                <h3 class="font-serif text-sm sm:text-lg font-bold text-primary group-hover:text-secondary transition-colors line-clamp-2 mt-0.5">
                                    {{ $product->name }}
                                </h3>
                            </div>

                            <div class="flex items-center justify-between gap-2 pt-2 border-t border-outline-soft/60">
                                <p class="font-sans text-sm sm:text-base font-bold text-secondary">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                                @if ($earnedPts > 0)
                                    <span class="hidden sm:inline-flex items-center px-2 py-0.5 rounded-full bg-secondary-light text-primary text-[10px] font-semibold">
                                        +{{ $earnedPts }} Poin
                                    </span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            @else
                @foreach ($fallbackLatest as $item)
                    <a class="reveal-item group relative bg-surface-card rounded-2xl overflow-hidden border border-outline-soft p-3 sm:p-4 flex flex-col transition-all duration-300 hover:shadow-xl hover:-translate-y-1 hover:border-secondary"
                       href="{{ route('catalog') }}">
                        <span class="absolute top-5 left-5 z-10 inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary text-white text-[10px] sm:text-[11px] font-semibold shadow-sm">
                            Baru
                        </span>
                        <div class="aspect-[4/3] rounded-xl overflow-hidden bg-background mb-3.5">
                            <img alt="{{ $item['name'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $item['image'] }}"/>
                        </div>
                        <div class="flex flex-col flex-1 justify-between pt-0.5 space-y-2">
                            <div>
                                <span class="text-[10px] uppercase tracking-wider font-semibold text-secondary">{{ $item['category'] }}</span>
                                <h3 class="font-serif text-sm sm:text-lg font-bold text-primary group-hover:text-secondary transition-colors line-clamp-2 mt-0.5">
                                    {{ $item['name'] }}
                                </h3>
                            </div>
                            <div class="flex items-center justify-between gap-2 pt-2 border-t border-outline-soft/60">
                                <p class="font-sans text-sm sm:text-base font-bold text-secondary">
                                    Rp {{ number_format($item['price'], 0, ',', '.') }}
                                </p>
                                @php $fallbackPts = $calcProductPoints((float) $item['price']); @endphp
                                @if ($fallbackPts > 0)
                                    <span class="hidden sm:inline-flex items-center px-2 py-0.5 rounded-full bg-secondary-light text-primary text-[10px] font-semibold">
                                        +{{ $fallbackPts }} Poin
                                    </span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            @endif
        </div>
    </section>

    <!-- Thin Section Divider -->
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16" aria-hidden="true">
        <div class="flex items-center gap-4">
            <span class="h-px flex-1 bg-gradient-to-r from-transparent via-outline-soft to-outline-soft"></span>
            <span class="w-1.5 h-1.5 rounded-full bg-secondary/45"></span>
            <span class="h-px flex-1 bg-gradient-to-l from-transparent via-outline-soft to-outline-soft"></span>
        </div>
    </div>

    <!-- ==================== 6. SECTION PROMO (INTERACTIVE + DB CONNECTED) ==================== -->
    @php
        $promoItems = $promotions->isNotEmpty()
            ? $promotions->map(function ($promo) {
                $discountText = $promo->discount_type === 'percentage'
                    ? 'Diskon ' . rtrim(rtrim(number_format((float) $promo->discount_value, 2, '.', ''), '0'), '.') . '%'
                    : 'Potongan Rp ' . number_format((float) $promo->discount_value, 0, ',', '.');

                return [
                    'badge' => $discountText,
                    'title' => $promo->name,
                    'description' => $promo->description ?: 'Gunakan kode promo ini saat melakukan pemesanan untuk menikmati penawaran spesial dari OVEnoma.',
                    'code' => $promo->code,
                    'period' => 'Berlaku hingga ' . $promo->end_at->translatedFormat('d M Y'),
                ];
            })->values()->all()
            : [[
                'badge' => 'Promo Spesial',
                'title' => 'Diskon 15% untuk Paket Pagi Sourdough & Croissant',
                'description' => 'Nikmati kehangatan sarapan artisan setiap pemesanan sebelum jam 10:00 WIB. Gunakan kode promo saat checkout atau tunjukkan saat datang ke Senopati Bakehouse.',
                'code' => 'PAGIHANGAT15',
                'period' => 'Penawaran Pagi Spesial',
            ]];
    @endphp

    <section id="promo" class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-12 sm:py-14 reveal-item">
        <div class="space-y-2 mb-7">
            <span class="text-xs uppercase font-semibold tracking-wider text-secondary">Penawaran Terbatas</span>
            <h2 class="font-serif text-3xl sm:text-4xl text-primary font-bold tracking-tight">Promo Spesial</h2>
            <p class="text-sm sm:text-base text-on-surface-muted">Gunakan kode promo pilihan untuk menikmati potongan harga produk artisan kami.</p>
        </div>
        <div class="relative rounded-3xl bg-secondary text-white p-7 sm:p-12 lg:p-14 overflow-hidden shadow-lg">
            <div id="promoSlidesContainer" class="relative z-10">
                @foreach ($promoItems as $idx => $promo)
                    <div class="promo-slide {{ $idx === 0 ? 'block' : 'hidden' }}" data-promo-index="{{ $idx }}">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                            <div class="space-y-4 max-w-2xl">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 backdrop-blur-sm text-xs font-semibold uppercase tracking-wider text-white">
                                        <span class="material-symbols-outlined text-[16px]">local_offer</span>
                                        {{ $promo['badge'] }}
                                    </span>
                                    <span class="text-xs text-[#FAF6EF]/85 font-medium">{{ $promo['period'] }}</span>
                                </div>

                                <h2 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-bold leading-snug">
                                    {{ $promo['title'] }}
                                </h2>

                                <p class="text-[#FAF6EF]/90 text-sm sm:text-base leading-relaxed">
                                    {{ $promo['description'] }}
                                </p>
                            </div>

                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3.5 flex-shrink-0">
                                <button type="button"
                                        onclick="copyPromoCode('{{ $promo['code'] }}', this)"
                                        class="group flex items-center justify-between gap-4 px-5 py-3 rounded-xl bg-white/15 hover:bg-white/25 border border-white/30 backdrop-blur-md text-left transition-all cursor-pointer"
                                        title="Klik untuk menyalin kode promo">
                                    <div>
                                        <span class="text-[11px] block uppercase tracking-wider text-white/80">Klik untuk Salin Kode</span>
                                        <span class="font-mono text-lg font-bold tracking-widest text-white">{{ $promo['code'] }}</span>
                                    </div>
                                    <span class="material-symbols-outlined text-[20px] text-white/90 group-hover:scale-110 transition-transform promo-copy-icon">content_copy</span>
                                </button>

                                <a class="inline-flex items-center justify-center gap-2 px-6 py-4 rounded-xl bg-primary hover:bg-primary-dark text-white font-medium text-sm transition-all shadow-md"
                                   href="{{ route('catalog') }}">
                                    <span>Pakai di Katalog</span>
                                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if (count($promoItems) > 1)
                <div class="relative z-10 mt-6 pt-5 border-t border-white/20 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        @foreach ($promoItems as $idx => $promo)
                            <button type="button"
                                    onclick="goToPromoSlide({{ $idx }})"
                                    aria-label="Promo {{ $idx + 1 }}"
                                    class="promo-dot h-2 rounded-full transition-all {{ $idx === 0 ? 'w-6 bg-white' : 'w-2 bg-white/40 hover:bg-white/70' }}"></button>
                        @endforeach
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button"
                                onclick="changePromoSlide(-1)"
                                aria-label="Promo sebelumnya"
                                class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center transition-colors">
                            <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                        </button>
                        <button type="button"
                                onclick="changePromoSlide(1)"
                                aria-label="Promo berikutnya"
                                class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center transition-colors">
                            <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Thin Section Divider -->
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16" aria-hidden="true">
        <div class="flex items-center gap-4">
            <span class="h-px flex-1 bg-gradient-to-r from-transparent via-outline-soft to-outline-soft"></span>
            <span class="w-1.5 h-1.5 rounded-full bg-secondary/45"></span>
            <span class="h-px flex-1 bg-gradient-to-l from-transparent via-outline-soft to-outline-soft"></span>
        </div>
    </div>

    <!-- ==================== 7. SECTION ABOUT US ==================== -->
    <section class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-14 lg:py-24" id="about">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-center">
            <!-- Left: Bakery Photography -->
            <div class="lg:col-span-6 reveal-item">
                <div class="relative rounded-2xl overflow-hidden shadow-xl border border-outline-soft bg-surface-card aspect-[4/3] group">
                    <img alt="Proses Pembuatan Roti Artisan OVEnoma"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuCc9CROoi0newmhgqryH6ii9665eUq7OM6RfInFxrL7lQqabX2cmatdw3m1KJH9YZ3vZRY-nRkkM-0Gt10HIHUYdxnwchqai8FI6E5Wr9WYQyRT5LyfOTreBZpedPO_1epD7hqQwlTNF2OzDi8yyAJaQWWGkctCchTKblA399ZBDBjBR2k8egEEGfEZLdrYyXI0arl4-7sQOGW1sO_xXJYtU3AJEiu55yjpgjBMKbg"/>
                </div>
            </div>

            <!-- Right: Story & Philosophy -->
            <div class="lg:col-span-6 space-y-6 reveal-item">
                <div class="space-y-2">
                    <span class="text-xs uppercase font-semibold tracking-wider text-secondary">Cerita Dapur Kami</span>
                    <h2 class="font-serif text-3xl sm:text-4xl text-primary font-bold">Tentang OVEnoma</h2>
                </div>
                <p class="text-base text-on-surface-muted leading-relaxed">
                    Berawal dari kecintaan mendalam akan seni pembuatan roti klasik Eropa, OVEnoma hadir untuk menghidupkan kembali cita rasa roti autentik di tengah denyut Jakarta. Kami meyakini bahwa roti terbaik lahir dari kesabaran dan bahan baku yang tanpa kompromi.
                </p>
                <p class="text-base text-on-surface-muted leading-relaxed">
                    Setiap adonan dibuat secara cermat menggunakan <strong>100% French AOP butter</strong>, tepung gandum berkualitas tinggi, dan ragi alami (wild levain) yang difermentasi lambat selama 48 jam. Tanpa bahan pengawet sintetis, tanpa pemutih, dan selalu dipanggang segar di tungku kami setiap subuh.
                </p>
                <div class="pt-4 border-t border-outline-soft grid grid-cols-3 gap-4 sm:gap-8">
                    <div>
                        <p class="font-serif text-2xl sm:text-3xl font-bold text-primary">
                            <span class="count-up" data-target="100" data-suffix="%">100%</span>
                        </p>
                        <p class="text-xs text-on-surface-muted mt-0.5">Bahan Alami Pilihan</p>
                    </div>
                    <div>
                        <p class="font-serif text-2xl sm:text-3xl font-bold text-primary">
                            <span class="count-up" data-target="48" data-suffix=" Jam">48 Jam</span>
                        </p>
                        <p class="text-xs text-on-surface-muted mt-0.5">Fermentasi Dingin</p>
                    </div>
                    <div>
                        <p class="font-serif text-2xl sm:text-3xl font-bold text-primary">05:00</p>
                        <p class="text-xs text-on-surface-muted mt-0.5">Dipanggang Segar Tiap Hari</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<!-- ==================== 8. FOOTER ==================== -->
<footer class="border-t border-outline-soft bg-[#F5EDE1]/60 pt-16 pb-12">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-outline-soft">
            <!-- Info Ringkas Brand & Alamat -->
            <div class="md:col-span-6 lg:col-span-5 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-[#FAF6EF] font-serif font-bold text-base">
                        O
                    </div>
                    <span class="font-serif font-bold text-xl text-primary tracking-tight">OVEnoma</span>
                </div>
                <p class="text-sm text-on-surface-muted leading-relaxed max-w-sm">
                    Toko bakery &amp; patisserie artisan yang menyajikan roti sourdough fermentasi alami, pastry bermentega Prancis, dan kue klasik berkualitas tinggi.
                </p>
                <div class="pt-1 text-sm text-on-surface-muted space-y-1">
                    <p><strong class="text-primary font-medium">Bakehouse Senopati:</strong> Jl. Senopati No. 42, Kebayoran Baru, Jakarta Selatan 12190</p>
                    <p><strong class="text-primary font-medium">Jam Operasional:</strong> Setiap Hari, 07:00 – 20:00 WIB</p>
                </div>
            </div>

            <!-- Tautan Navigasi Dasar -->
            <div class="md:col-span-3 lg:col-span-3 space-y-3">
                <h4 class="font-serif text-base font-bold text-primary">Menu Navigasi</h4>
                <ul class="space-y-2 text-sm text-on-surface-muted">
                    <li><a class="hover:text-primary transition-colors" href="#hero">Home</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#loyalty">Loyalty Card</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#promo">Promo Spesial</a></li>
                    <li><a class="hover:text-primary transition-colors" href="#about">About Us</a></li>
                    <li><a class="hover:text-primary transition-colors" href="{{ route('catalog') }}">Katalog Produk</a></li>
                </ul>
            </div>

            <!-- Kontak & Pemesanan -->
            <div class="md:col-span-3 lg:col-span-4 space-y-3">
                <h4 class="font-serif text-base font-bold text-primary">Layanan Pelanggan</h4>
                <p class="text-sm text-on-surface-muted leading-relaxed">
                    Menerima pesanan pre-order, catering acara, dan pengiriman kurir instan seluruh wilayah Jakarta &amp; Tangerang Selatan.
                </p>
                <p class="text-sm font-medium text-primary pt-1">
                    WhatsApp: +62 812-3456-7890
                </p>
            </div>
        </div>

        <!-- Copyright Bar -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-on-surface-muted">
            <p>© 2025 OVEnoma Artisan Bakery &amp; Pastry. Hak Cipta Dilindungi.</p>
            <p class="text-[11px]">Dipanggang dengan cinta, fermentasi alami &amp; mentega Prancis murni.</p>
        </div>
    </div>
</footer>

<!-- Floating Back-to-Top Button -->
<button type="button"
        id="backToTopBtn"
        aria-label="Kembali ke atas"
        class="fixed bottom-6 right-6 z-40 w-11 h-11 rounded-full bg-primary hover:bg-primary-dark text-white shadow-lg flex items-center justify-center opacity-0 pointer-events-none translate-y-3 transition-all duration-300">
    <span class="material-symbols-outlined text-[20px]">arrow_upward</span>
</button>

<!-- Toast Notification Container -->
<div id="toastContainer"
     aria-live="polite"
     class="fixed bottom-6 left-1/2 -translate-x-1/2 sm:left-auto sm:right-20 sm:translate-x-0 z-50 flex flex-col gap-2 pointer-events-none"></div>

<script>
    // 1. Mobile Hamburger Menu Toggle
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mobileDrawer = document.getElementById('mobileDrawer');
    const hamburgerOpen = document.getElementById('hamburgerIconOpen');
    const hamburgerClose = document.getElementById('hamburgerIconClose');

    function setMobileMenu(open) {
        if (!mobileDrawer || !mobileMenuToggle) return;
        mobileDrawer.classList.toggle('hidden', !open);
        hamburgerOpen.classList.toggle('hidden', open);
        hamburgerClose.classList.toggle('hidden', !open);
        mobileMenuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', () => {
            const isOpen = !mobileDrawer.classList.contains('hidden');
            setMobileMenu(!isOpen);
        });
    }

    document.querySelectorAll('.mobile-nav-link').forEach((link) => {
        link.addEventListener('click', () => setMobileMenu(false));
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') setMobileMenu(false);
    });

    // 2. Navbar Scroll Elevation + Back-to-Top Visibility
    const navbar = document.getElementById('mainNavbar');
    const backToTopBtn = document.getElementById('backToTopBtn');

    function handleScrollUI() {
        const y = window.scrollY;
        if (navbar) {
            navbar.classList.toggle('shadow-md', y > 16);
        }
        if (backToTopBtn) {
            const showTop = y > 400;
            backToTopBtn.classList.toggle('opacity-0', !showTop);
            backToTopBtn.classList.toggle('pointer-events-none', !showTop);
            backToTopBtn.classList.toggle('translate-y-3', !showTop);
        }
    }

    window.addEventListener('scroll', handleScrollUI, { passive: true });
    handleScrollUI();

    if (backToTopBtn) {
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 3. Active Nav Indicator on Scroll
    const navLinks = document.querySelectorAll('.nav-link');
    const sectionIds = ['hero', 'produk-terlaris', 'loyalty', 'promo', 'about'];
    const sectionObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const activeId = entry.target.id;
            navLinks.forEach((link) => {
                const isMatch = link.dataset.navTarget === activeId;
                link.classList.toggle('text-primary', isMatch);
                link.classList.toggle('font-semibold', isMatch);
                link.classList.toggle('text-on-surface-muted', !isMatch);
                link.classList.toggle('after:scale-x-100', isMatch);
                link.classList.toggle('after:scale-x-0', !isMatch);
            });
        });
    }, { rootMargin: '-35% 0px -55% 0px' });

    sectionIds.forEach((id) => {
        const el = document.getElementById(id);
        if (el) sectionObserver.observe(el);
    });

    // 4. Scroll Reveal Animations + Count-Up Numbers
    const revealItems = document.querySelectorAll('.reveal-item');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedMotion) {
        revealItems.forEach((el) => el.classList.add('is-visible'));
    } else {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.12 });

        revealItems.forEach((el, idx) => {
            el.style.transitionDelay = `${(idx % 4) * 60}ms`;
            revealObserver.observe(el);
        });
    }

    // Count-up animation for About Us stats
    const counters = document.querySelectorAll('.count-up');
    if (counters.length > 0 && !prefersReducedMotion) {
        const counterObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.target || '0', 10);
                const suffix = el.dataset.suffix || '';
                const duration = 900;
                const startTime = performance.now();

                function tick(now) {
                    const progress = Math.min((now - startTime) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = Math.round(eased * target) + suffix;
                    if (progress < 1) requestAnimationFrame(tick);
                }

                requestAnimationFrame(tick);
                observer.unobserve(el);
            });
        }, { threshold: 0.5 });

        counters.forEach((c) => counterObserver.observe(c));
    }

    // 5. Subtle 3D Tilt on Loyalty Card Visual (Desktop only)
    const loyaltyCard = document.getElementById('loyaltyCardVisual');
    if (loyaltyCard && !prefersReducedMotion) {
        loyaltyCard.addEventListener('mousemove', (e) => {
            const rect = loyaltyCard.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            loyaltyCard.style.transform = `perspective(700px) rotateX(${(-y * 8).toFixed(2)}deg) rotateY(${(x * 8).toFixed(2)}deg) translateY(-2px)`;
        });
        loyaltyCard.addEventListener('mouseleave', () => {
            loyaltyCard.style.transform = 'perspective(700px) rotateX(0deg) rotateY(0deg) translateY(0)';
        });
    }

    // 6. Toast Helper
    function showToast(message, icon = 'check_circle') {
        const container = document.getElementById('toastContainer');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = 'pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl bg-primary text-white text-xs sm:text-sm font-medium shadow-xl border border-secondary/40 transition-all duration-300 opacity-0 translate-y-2';
        toast.innerHTML = `<span class="material-symbols-outlined text-[18px] text-secondary-light">${icon}</span><span></span>`;
        toast.querySelector('span:last-child').textContent = message;

        container.appendChild(toast);
        requestAnimationFrame(() => {
            toast.classList.remove('opacity-0', 'translate-y-2');
        });

        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 300);
        }, 2800);
    }

    // 7. Copy Promo Code
    function copyPromoCode(code, buttonEl) {
        const onCopied = () => {
            const iconEl = buttonEl.querySelector('.promo-copy-icon');
            if (iconEl) {
                iconEl.textContent = 'check';
                setTimeout(() => { iconEl.textContent = 'content_copy'; }, 1800);
            }
            showToast(`Kode promo "${code}" berhasil disalin!`, 'content_paste_go');
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(code).then(onCopied).catch(() => fallbackCopy(code, onCopied));
        } else {
            fallbackCopy(code, onCopied);
        }
    }

    function fallbackCopy(text, callback) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        try {
            document.execCommand('copy');
            callback();
        } catch (err) {
            showToast(`Salin manual kode promo: ${text}`, 'info');
        }
        textarea.remove();
    }

    // 8. Promo Carousel (if multiple active promos exist in DB)
    let currentPromoIndex = 0;
    const promoSlides = document.querySelectorAll('.promo-slide');
    const promoDots = document.querySelectorAll('.promo-dot');

    function goToPromoSlide(index) {
        if (promoSlides.length <= 1) return;
        currentPromoIndex = (index + promoSlides.length) % promoSlides.length;

        promoSlides.forEach((slide, idx) => {
            slide.classList.toggle('hidden', idx !== currentPromoIndex);
            slide.classList.toggle('block', idx === currentPromoIndex);
        });

        promoDots.forEach((dot, idx) => {
            dot.classList.toggle('w-6', idx === currentPromoIndex);
            dot.classList.toggle('bg-white', idx === currentPromoIndex);
            dot.classList.toggle('w-2', idx !== currentPromoIndex);
            dot.classList.toggle('bg-white/40', idx !== currentPromoIndex);
        });
    }

    function changePromoSlide(step) {
        goToPromoSlide(currentPromoIndex + step);
    }

    // 9. Dynamic Cart Navigation & Feedback
    function handleCartClick(count, isAuthenticated) {
        if (!isAuthenticated) {
            showToast('Silakan masuk terlebih dahulu untuk melihat keranjang belanja.', 'shopping_bag');
            setTimeout(() => {
                window.location.href = @json(route('login'));
            }, 700);
            return;
        }
        window.location.href = @json(route('cart.index'));
    }
</script>
</body>
</html>
