<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'Admin Panel') - OVEnoma</title>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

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
                        "sidebar": "#F5EDE1",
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
</head>
<body class="bg-background text-on-surface font-sans antialiased selection:bg-secondary-light selection:text-primary">
<div class="min-h-screen flex bg-background">
    <!-- Mobile Backdrop -->
    <div id="sidebarBackdrop"
         onclick="toggleMobileSidebar(false)"
         class="fixed inset-0 z-30 bg-[#29231F]/40 backdrop-blur-[1px] hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="adminSidebar"
           class="fixed lg:sticky top-0 left-0 z-40 h-screen w-[264px] shrink-0 bg-sidebar border-r border-outline-soft flex flex-col justify-between transition-all duration-300 ease-in-out -translate-x-full lg:translate-x-0">
        <div class="flex flex-col flex-1 min-h-0 overflow-y-auto">
            <!-- Brand + Collapse Button -->
            <div class="px-5 pt-5 pb-4">
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-[#FAF6EF] font-serif font-bold text-xl shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                            O
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-serif font-bold text-xl text-primary tracking-tight leading-none truncate">OVEnoma</span>
                            <span class="text-[9px] uppercase tracking-[0.2em] text-secondary font-semibold mt-1 truncate">Bakehouse Atelier</span>
                        </div>
                    </a>

                    <!-- Button to collapse sidebar (desktop) / close drawer (mobile) -->
                    <button type="button"
                            onclick="handleSidebarCollapse()"
                            aria-label="Kecilkan sidebar"
                            title="Kecilkan sidebar"
                            class="p-1.5 rounded-lg text-on-surface-muted hover:text-primary hover:bg-secondary-light/70 transition-colors shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>

                <!-- Workspace Indicator -->
                <div class="mt-4 flex items-center justify-between px-3 py-2 rounded-xl bg-surface-card/70 border border-outline-soft">
                    <span class="text-[11px] font-medium text-on-surface-muted">Workspace</span>
                    <span class="px-2 py-0.5 rounded-md bg-secondary-light text-[10px] font-semibold text-primary">Portal Admin</span>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="px-3 pb-6 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white shadow-sm' : 'text-on-surface-muted hover:bg-secondary-light/70 hover:text-primary' }}">
                    <span class="material-symbols-outlined text-[19px]">grid_view</span>
                    <span>Dashboard</span>
                </a>

                <a href="#"
                   title="Halaman Manajemen Produk belum tersedia"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-on-surface-muted hover:bg-secondary-light/70 hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[19px]">bakery_dining</span>
                    <span>Manajemen Produk</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-primary text-white shadow-sm' : 'text-on-surface-muted hover:bg-secondary-light/70 hover:text-primary' }}">
                    <span class="material-symbols-outlined text-[19px]">category</span>
                    <span>Kelola Kategori</span>
                </a>

                <a href="#"
                   title="Halaman Manajemen Pesanan belum tersedia"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-on-surface-muted hover:bg-secondary-light/70 hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[19px]">receipt_long</span>
                    <span>Manajemen Pesanan</span>
                </a>

                <a href="#"
                   title="Halaman Manajemen Pelanggan belum tersedia"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-on-surface-muted hover:bg-secondary-light/70 hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[19px]">group</span>
                    <span>Manajemen Pelanggan</span>
                </a>

                <a href="#"
                   title="Halaman Kelola Loyalty Card belum tersedia"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-on-surface-muted hover:bg-secondary-light/70 hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[19px]">loyalty</span>
                    <span>Kelola Loyalty Card</span>
                </a>

                <a href="#"
                   title="Halaman Laporan Penjualan belum tersedia"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-on-surface-muted hover:bg-secondary-light/70 hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[19px]">bar_chart</span>
                    <span>Laporan Penjualan</span>
                </a>

                <a href="#"
                   title="Halaman Kelola Promo & Diskon belum tersedia"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-on-surface-muted hover:bg-secondary-light/70 hover:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[19px]">sell</span>
                    <span>Kelola Promo &amp; Diskon</span>
                </a>
            </nav>
        </div>

        <!-- Bottom Sidebar Actions -->
        <div class="p-3 border-t border-outline-soft space-y-2.5 bg-sidebar">
            <a href="{{ route('home') }}"
               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-surface-card/80 border border-outline-soft text-xs font-semibold text-primary hover:bg-secondary-light/70 transition-colors">
                <span class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[17px] text-secondary">storefront</span>
                    <span>Lihat Website Toko</span>
                </span>
                <span class="material-symbols-outlined text-[16px] text-on-surface-muted">north_east</span>
            </a>

            @php
                $adminUser = auth()->user();
                $adminName = $adminUser?->name ?? 'Admin';
                $initials = collect(explode(' ', trim($adminName)))
                    ->filter()
                    ->take(2)
                    ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                    ->implode('') ?: 'A';
            @endphp
            <div class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl bg-surface-card border border-outline-soft">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-secondary-light text-primary font-bold text-xs flex items-center justify-center shrink-0 border border-outline-soft">
                        {{ $initials }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-primary truncate">{{ $adminName }}</p>
                        <p class="text-[11px] text-on-surface-muted truncate">Admin</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit"
                            title="Keluar"
                            aria-label="Keluar"
                            class="p-1.5 rounded-lg text-on-surface-muted hover:text-red-700 hover:bg-red-50 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Column -->
    <div class="flex-1 min-w-0 flex flex-col">
        <!-- Minimal Empty Header (Only shows 3-line toggle when sidebar is collapsed or on mobile) -->
        <header id="minimalHeader" class="px-4 sm:px-8 lg:px-10 pt-4 pb-1 flex items-center min-h-[44px]">
            <button type="button"
                    id="sidebarExpandBtn"
                    onclick="handleSidebarExpand()"
                    aria-label="Buka menu sidebar"
                    title="Buka menu"
                    class="lg:hidden inline-flex items-center justify-center p-2 rounded-xl bg-surface-card border border-outline-soft text-primary hover:bg-secondary-light/60 transition-colors shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </header>

        <!-- Page Body -->
        <main class="flex-1 px-4 sm:px-8 lg:px-10 pb-12 pt-2 max-w-[1400px] w-full mx-auto">
            @yield('content')
        </main>
    </div>
</div>

<script>
    const sidebar = document.getElementById('adminSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const expandBtn = document.getElementById('sidebarExpandBtn');
    const STORAGE_KEY = 'ovenoma_admin_sidebar_collapsed';

    function isDesktop() {
        return window.innerWidth >= 1024;
    }

    function applyDesktopCollapsedState(collapsed) {
        if (!isDesktop()) return;

        if (collapsed) {
            sidebar.classList.add('lg:hidden');
            expandBtn.classList.remove('lg:hidden');
        } else {
            sidebar.classList.remove('lg:hidden');
            expandBtn.classList.add('lg:hidden');
        }
    }

    function toggleMobileSidebar(open) {
        if (open) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }

    function handleSidebarCollapse() {
        if (isDesktop()) {
            localStorage.setItem(STORAGE_KEY, '1');
            applyDesktopCollapsedState(true);
        } else {
            toggleMobileSidebar(false);
        }
    }

    function handleSidebarExpand() {
        if (isDesktop()) {
            localStorage.setItem(STORAGE_KEY, '0');
            applyDesktopCollapsedState(false);
        } else {
            toggleMobileSidebar(true);
        }
    }

    // Initialize state on load
    document.addEventListener('DOMContentLoaded', () => {
        if (isDesktop() && localStorage.getItem(STORAGE_KEY) === '1') {
            applyDesktopCollapsedState(true);
        }
    });

    window.addEventListener('resize', () => {
        if (isDesktop()) {
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            applyDesktopCollapsedState(localStorage.getItem(STORAGE_KEY) === '1');
        } else {
            sidebar.classList.remove('lg:hidden');
            expandBtn.classList.remove('lg:hidden');
        }
    });
</script>
@stack('scripts')
</body>
</html>
