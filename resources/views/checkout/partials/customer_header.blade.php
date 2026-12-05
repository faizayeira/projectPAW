@php
    $resolvedCartCount = $cartCount ?? (auth()->user()?->cart?->items()->sum('quantity') ?? 0);
    $active = $activeNav ?? '';
    $desktopClass = fn (string $key): string => $active === $key
        ? "relative py-2 font-serif text-lg font-semibold text-primary transition-colors after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-secondary"
        : 'relative py-2 text-sm font-medium text-on-surface-muted hover:text-primary transition-colors';
    $mobileClass = fn (string $key): string => $active === $key
        ? 'px-3 py-2.5 rounded-xl text-sm font-semibold text-primary bg-secondary-light/60'
        : 'px-3 py-2.5 rounded-xl text-sm font-medium text-on-surface-muted hover:text-primary hover:bg-secondary-light/40 transition-colors';
@endphp

<header class="sticky top-0 z-50 bg-[#FAF6EF]/95 backdrop-blur-md border-b border-outline-soft transition-shadow duration-300 print:hidden">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 h-20 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <button type="button"
                    id="mraMobileToggle"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    aria-controls="mraMobileDrawer"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl bg-surface-card border border-outline-soft text-primary hover:bg-secondary-light/60 transition-colors">
                <svg id="mraHamburgerOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="mraHamburgerClose" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <a class="group flex items-center gap-3" href="{{ route('home') }}">
                <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-[#FAF6EF] font-serif font-bold text-xl tracking-wider transition-transform duration-300 group-hover:scale-105">O</div>
                <div class="flex flex-col">
                    <span class="font-serif font-bold text-2xl text-primary tracking-tight leading-none">OVEnoma</span>
                    <span class="text-[10px] uppercase tracking-[0.2em] text-secondary font-semibold mt-0.5">Artisan Bakehouse</span>
                </div>
            </a>
        </div>

        <nav class="hidden md:flex items-center gap-8" aria-label="Navigasi Pelanggan">
            <a class="{{ $desktopClass('home') }}" href="{{ route('home') }}">Home</a>
            <a class="{{ $desktopClass('catalog') }}" href="{{ route('catalog') }}">Katalog Produk</a>
            <a class="{{ $desktopClass('orders') }}" href="{{ route('orders.index') }}">Riwayat Pesanan</a>
            <a class="{{ $desktopClass('profile') }}" href="{{ route('profile.index') }}">Profil</a>
        </nav>

        <div class="flex items-center gap-3 sm:gap-4">
            <a aria-label="Keranjang Belanja ({{ $resolvedCartCount }} item)"
               href="{{ route('checkout.index') }}"
               class="relative flex items-center justify-center w-11 h-11 rounded-full bg-surface-card border border-outline-soft text-primary hover:border-secondary hover:scale-105 transition-all shadow-sm group">
                <span class="material-symbols-outlined text-[22px] group-hover:text-secondary transition-colors">shopping_bag</span>
                <span class="absolute -top-1 -right-1 flex items-center justify-center min-w-[20px] h-5 px-1 rounded-full {{ $resolvedCartCount > 0 ? 'bg-secondary text-white' : 'bg-outline-soft text-primary' }} text-[11px] font-bold">
                    {{ $resolvedCartCount }}
                </span>
            </a>

            <div class="hidden sm:flex items-center gap-2 pl-1">
                <span class="text-xs font-semibold text-primary hidden lg:inline-block">Halo, {{ auth()->user()->name }}</span>
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-full bg-secondary-light text-xs font-semibold text-primary hover:bg-outline-soft transition-colors">Admin Panel</a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-full border border-outline-soft bg-surface-card text-xs font-semibold text-primary hover:bg-secondary-light/40 transition-colors">Logout</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer -->
    <div id="mraMobileDrawer" class="md:hidden hidden border-t border-outline-soft bg-[#FAF6EF] px-5 py-5 space-y-4 shadow-lg">
        <div class="flex flex-col space-y-1">
            <a href="{{ route('home') }}" class="{{ $mobileClass('home') }}">Home</a>
            <a href="{{ route('catalog') }}" class="{{ $mobileClass('catalog') }}">Katalog Produk</a>
            <a href="{{ route('orders.index') }}" class="{{ $mobileClass('orders') }}">Riwayat Pesanan</a>
            <a href="{{ route('profile.index') }}" class="{{ $mobileClass('profile') }}">Profil</a>
        </div>
        <div class="pt-3 border-t border-outline-soft flex flex-wrap items-center gap-2">
            <span class="w-full text-xs font-semibold text-primary mb-1">Halo, {{ auth()->user()->name }}</span>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="flex-1 text-center px-4 py-2.5 rounded-xl bg-secondary-light text-xs font-semibold text-primary">Admin Panel</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="flex-1">
                @csrf
                <button type="submit" class="w-full px-4 py-2.5 rounded-xl border border-outline-soft bg-surface-card text-xs font-semibold text-primary">Logout</button>
            </form>
        </div>
    </div>
</header>

<script>
    (function () {
        const toggle = document.getElementById('mraMobileToggle');
        const drawer = document.getElementById('mraMobileDrawer');
        const openIcon = document.getElementById('mraHamburgerOpen');
        const closeIcon = document.getElementById('mraHamburgerClose');

        if (toggle && drawer && openIcon && closeIcon) {
            toggle.addEventListener('click', () => {
                const open = drawer.classList.contains('hidden');
                drawer.classList.toggle('hidden', !open);
                openIcon.classList.toggle('hidden', open);
                closeIcon.classList.toggle('hidden', !open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }
    })();
</script>
