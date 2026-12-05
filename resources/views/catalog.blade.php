<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>OVEnoma - Katalog Produk</title>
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
<body class="bg-background text-on-surface font-sans antialiased selection:bg-secondary-light selection:text-primary min-h-screen flex flex-col">
    <!-- ==================== 1. NAVBAR (2 Menu: Home & Katalog Produk) ==================== -->
    <header id="catalogNavbar" class="sticky top-0 z-50 bg-[#FAF6EF]/95 backdrop-blur-md border-b border-outline-soft transition-shadow duration-300">
        <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 h-20 flex items-center justify-between gap-4">
            <!-- Left: Mobile Hamburger + Brand Logo -->
            <div class="flex items-center gap-3">
                <button type="button"
                        id="catalogMobileToggle"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        aria-controls="catalogMobileDrawer"
                        class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl bg-surface-card border border-outline-soft text-primary hover:bg-secondary-light/60 transition-colors">
                    <svg id="catalogHamburgerOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="catalogHamburgerClose" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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

            <!-- Center: 2 Nav Items Only (Home & Katalog Produk) -->
            <nav class="hidden md:flex items-center gap-10" aria-label="Navigasi Katalog">
                <a class="relative py-2 text-sm font-medium text-on-surface-muted hover:text-primary transition-colors" href="{{ route('home') }}">
                    Home
                </a>
                <a class="relative py-2 font-serif text-lg font-semibold text-primary transition-colors after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-secondary" href="{{ route('catalog') }}">
                    Katalog Produk
                </a>
            </nav>

            <!-- Right: Dynamic Cart Badge + Auth -->
            <div class="flex items-center gap-3 sm:gap-4">
                <button type="button"
                        id="catalogCartBtn"
                        aria-label="Keranjang Belanja ({{ $cartCount }} item)"
                        onclick="handleCartClick({{ $cartCount }}, {{ auth()->check() ? 'true' : 'false' }})"
                        class="relative flex items-center justify-center w-11 h-11 rounded-full bg-surface-card border border-outline-soft text-primary hover:border-secondary hover:scale-105 transition-all shadow-sm group">
                    <span class="material-symbols-outlined text-[22px] group-hover:text-secondary transition-colors">shopping_bag</span>
                    <span class="absolute -top-1 -right-1 flex items-center justify-center min-w-[20px] h-5 px-1 rounded-full {{ $cartCount > 0 ? 'bg-secondary text-white' : 'bg-outline-soft text-primary' }} text-[11px] font-bold">
                        {{ $cartCount }}
                    </span>
                </button>

                <div class="hidden sm:flex items-center gap-2 pl-1">
                    @auth
                        <span class="text-xs font-semibold text-primary hidden lg:inline-block">Halo, {{ auth()->user()->name }}</span>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('admin.categories.index') }}" class="px-3.5 py-2 rounded-full bg-secondary-light text-xs font-semibold text-primary hover:bg-outline-soft transition-colors">Admin Panel</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-full border border-outline-soft bg-surface-card text-xs font-semibold text-primary hover:bg-secondary-light/40 transition-colors">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-full border border-outline-soft bg-surface-card text-xs font-semibold text-primary hover:bg-secondary-light/40 transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-primary text-white text-xs font-semibold hover:bg-primary-dark transition-colors">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="catalogMobileDrawer" class="md:hidden hidden border-t border-outline-soft bg-[#FAF6EF] px-5 py-5 space-y-4 shadow-lg">
            <div class="flex flex-col space-y-1">
                <a href="{{ route('home') }}" class="px-3 py-2.5 rounded-xl text-sm font-medium text-on-surface-muted hover:text-primary hover:bg-secondary-light/40 transition-colors">Home</a>
                <a href="{{ route('catalog') }}" class="px-3 py-2.5 rounded-xl text-sm font-semibold text-primary bg-secondary-light/60">Katalog Produk</a>
            </div>
            <div class="pt-3 border-t border-outline-soft flex flex-wrap items-center gap-2">
                @auth
                    <span class="w-full text-xs font-semibold text-primary mb-1">Halo, {{ auth()->user()->name }}</span>
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.categories.index') }}" class="flex-1 text-center px-4 py-2.5 rounded-xl bg-secondary-light text-xs font-semibold text-primary">Admin Panel</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2.5 rounded-xl border border-outline-soft bg-surface-card text-xs font-semibold text-primary">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2.5 rounded-xl border border-outline-soft bg-surface-card text-xs font-semibold text-primary">Masuk</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2.5 rounded-xl bg-primary text-white text-xs font-semibold">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- ==================== 2. MAIN CONTENT ==================== -->
    <main class="flex-1 w-full max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-10 sm:py-14">
        <div class="mb-7 space-y-2">
            <h1 class="font-serif text-3xl sm:text-4xl text-primary font-bold tracking-tight">Katalog Produk</h1>
            <p class="text-sm sm:text-base text-on-surface-muted max-w-2xl">
                Jelajahi kelezatan roti artisan, viennoiserie berlapis renyah, dan kue istimewa yang dipanggang segar setiap pagi.
            </p>
        </div>

        <!-- Search, Category Filter & Sort Toolbar -->
        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 sm:p-5 mb-8 shadow-sm">
            <form id="catalogFilterForm" action="{{ route('catalog') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-center">
                <!-- Search Input -->
                <div class="md:col-span-5 relative">
                    <span class="material-symbols-outlined text-[20px] text-on-surface-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari nama, deskripsi, atau komposisi produk..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-outline-soft bg-background/60 text-sm text-on-surface placeholder:text-on-surface-muted/70 focus:border-secondary focus:ring-secondary/30"/>
                </div>

                <!-- Category Filter -->
                <div class="md:col-span-3">
                    <label for="categoryFilter" class="sr-only">Filter Kategori</label>
                    <select id="categoryFilter"
                            name="category"
                            onchange="this.form.submit()"
                            class="w-full rounded-xl border border-outline-soft bg-background/60 py-2.5 px-3.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30">
                        <option value="all" {{ $selectedCategory === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) $selectedCategory === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Sort by Category / Price -->
                <div class="md:col-span-3">
                    <label for="sortFilter" class="sr-only">Urutkan Produk</label>
                    <select id="sortFilter"
                            name="sort"
                            onchange="this.form.submit()"
                            class="w-full rounded-xl border border-outline-soft bg-background/60 py-2.5 px-3.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30">
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                        <option value="category_asc" {{ $sort === 'category_asc' ? 'selected' : '' }}>Kategori (A–Z)</option>
                        <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga Termurah</option>
                        <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga Termahal</option>
                        <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>Nama (A–Z)</option>
                    </select>
                </div>

                <!-- Submit / Reset -->
                <div class="md:col-span-1 flex items-center justify-end gap-2">
                    <button type="submit"
                            class="w-full md:w-auto px-4 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs sm:text-sm font-semibold transition-colors">
                        Cari
                    </button>
                </div>
            </form>

            @if ($search !== '' || $selectedCategory !== 'all' || $sort !== 'latest')
                <div class="mt-3 pt-3 border-t border-outline-soft/70 flex flex-wrap items-center justify-between gap-2 text-xs text-on-surface-muted">
                    <span>Menampilkan <strong class="text-primary">{{ $products->count() }}</strong> produk</span>
                    <a href="{{ route('catalog') }}" class="inline-flex items-center gap-1 font-semibold text-secondary hover:text-primary transition-colors">
                        <span class="material-symbols-outlined text-[15px]">restart_alt</span>
                        <span>Reset Pencarian &amp; Filter</span>
                    </a>
                </div>
            @endif
        </div>

        @php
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
        @endphp

        <!-- Product Grid: 4 per row on desktop, 2 per row on mobile -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
            @forelse($products as $product)
                @php
                    $imgUrl = $resolveProductImage($product->image);
                    $earnedPts = (int) floor($product->price / 10000);
                @endphp
                <a class="relative group bg-surface-card rounded-2xl overflow-hidden border border-outline-soft p-3 sm:p-4 flex flex-col transition-all duration-300 hover:shadow-xl hover:-translate-y-1 hover:border-secondary"
                   href="{{ route('product.detail', $product->id) }}">
                    @if(isset($product->is_best_seller) && $product->is_best_seller)
                        <span class="absolute top-5 left-5 z-10 bg-primary text-white text-[10px] sm:text-xs font-semibold px-2.5 py-1 rounded-full shadow-sm">Best Seller</span>
                    @endif

                    @if($product->stock <= 0)
                        <span class="absolute top-5 right-5 z-10 bg-stone-700/90 text-white text-[10px] sm:text-xs font-semibold px-2.5 py-1 rounded-full">Habis</span>
                    @elseif($product->stock <= 5)
                        <span class="absolute top-5 right-5 z-10 bg-amber-600/90 text-white text-[10px] sm:text-xs font-semibold px-2.5 py-1 rounded-full">Sisa {{ $product->stock }}</span>
                    @endif

                    <div class="aspect-[4/3] rounded-xl overflow-hidden bg-background mb-3.5">
                        @if($imgUrl)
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
                            @if($product->category)
                                <span class="text-[10px] uppercase tracking-wider font-semibold text-secondary">
                                    {{ $product->category->name }}
                                </span>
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
            @empty
                <div class="col-span-full py-16 px-6 bg-surface-card rounded-2xl border border-outline-soft text-center space-y-3">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-secondary-light flex items-center justify-center text-secondary">
                        <span class="material-symbols-outlined text-[28px]">search_off</span>
                    </div>
                    <p class="font-serif text-xl font-bold text-primary">Produk tidak ditemukan</p>
                    <p class="text-sm text-on-surface-muted max-w-md mx-auto">
                        @if ($search !== '' || $selectedCategory !== 'all')
                            Coba ubah kata kunci pencarian atau pilih kategori lain.
                        @else
                            Belum ada produk aktif yang tersedia di katalog saat ini.
                        @endif
                    </p>
                    @if ($search !== '' || $selectedCategory !== 'all')
                        <a href="{{ route('catalog') }}"
                           class="inline-flex items-center gap-1.5 mt-2 px-5 py-2.5 rounded-xl bg-primary text-white text-xs font-semibold hover:bg-primary-dark transition-colors">
                            Tampilkan Semua Produk
                        </a>
                    @endif
                </div>
            @endforelse
        </div>
    </main>

    <!-- ==================== 3. FOOTER ==================== -->
    <footer class="border-t border-outline-soft bg-[#F5EDE1]/60 pt-16 pb-12 mt-auto">
        <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-outline-soft">
                <div class="md:col-span-6 lg:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-[#FAF6EF] font-serif font-bold text-base">O</div>
                        <span class="font-serif font-bold text-xl text-primary tracking-tight">OVEnoma</span>
                    </div>
                    <p class="text-sm text-on-surface-muted leading-relaxed max-w-sm">Toko bakery &amp; patisserie artisan yang menyajikan roti sourdough fermentasi alami, pastry bermentega Prancis, dan kue klasik berkualitas tinggi.</p>
                    <div class="pt-1 text-sm text-on-surface-muted space-y-1">
                        <p><strong class="text-primary font-medium">Bakehouse Senopati:</strong> Jl. Senopati No. 42, Kebayoran Baru, Jakarta Selatan 12190</p>
                        <p><strong class="text-primary font-medium">Jam Operasional:</strong> Setiap Hari, 07:00 – 20:00 WIB</p>
                    </div>
                </div>
                <div class="md:col-span-3 lg:col-span-3 space-y-3">
                    <h4 class="font-serif text-base font-bold text-primary">Menu Navigasi</h4>
                    <ul class="space-y-2 text-sm text-on-surface-muted">
                        <li><a class="hover:text-primary transition-colors" href="{{ route('home') }}">Home</a></li>
                        <li><a class="hover:text-primary transition-colors" href="{{ route('catalog') }}">Katalog Produk</a></li>
                    </ul>
                </div>
                <div class="md:col-span-3 lg:col-span-4 space-y-3">
                    <h4 class="font-serif text-base font-bold text-primary">Layanan Pelanggan</h4>
                    <p class="text-sm text-on-surface-muted leading-relaxed">Menerima pesanan pre-order, catering acara, dan pengiriman kurir instan seluruh wilayah Jakarta &amp; Tangerang Selatan.</p>
                    <p class="text-sm font-medium text-primary pt-1">WhatsApp: +62 812-3456-7890</p>
                </div>
            </div>
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-on-surface-muted">
                <p>© 2025 OVEnoma Artisan Bakery &amp; Pastry. Hak Cipta Dilindungi.</p>
                <p class="text-[11px]">Dipanggang dengan cinta, fermentasi alami &amp; mentega Prancis murni.</p>
            </div>
        </div>
    </footer>

    <!-- Toast Container -->
    <div id="toastContainer"
         aria-live="polite"
         class="fixed bottom-6 left-1/2 -translate-x-1/2 sm:left-auto sm:right-8 sm:translate-x-0 z-50 flex flex-col gap-2 pointer-events-none"></div>

    <script>
        const catalogToggle = document.getElementById('catalogMobileToggle');
        const catalogDrawer = document.getElementById('catalogMobileDrawer');
        const catalogOpenIcon = document.getElementById('catalogHamburgerOpen');
        const catalogCloseIcon = document.getElementById('catalogHamburgerClose');

        if (catalogToggle && catalogDrawer) {
            catalogToggle.addEventListener('click', () => {
                const open = catalogDrawer.classList.contains('hidden');
                catalogDrawer.classList.toggle('hidden', !open);
                catalogOpenIcon.classList.toggle('hidden', open);
                catalogCloseIcon.classList.toggle('hidden', !open);
                catalogToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }

        function showToast(message, icon = 'shopping_bag') {
            const container = document.getElementById('toastContainer');
            if (!container) return;

            const toast = document.createElement('div');
            toast.className = 'pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl bg-primary text-white text-xs sm:text-sm font-medium shadow-xl border border-secondary/40 transition-all duration-300 opacity-0 translate-y-2';
            toast.innerHTML = `<span class="material-symbols-outlined text-[18px] text-secondary-light">${icon}</span><span></span>`;
            toast.querySelector('span:last-child').textContent = message;

            container.appendChild(toast);
            requestAnimationFrame(() => toast.classList.remove('opacity-0', 'translate-y-2'));

            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 300);
            }, 2800);
        }

        function handleCartClick(count, isAuthenticated) {
            if (!isAuthenticated) {
                showToast('Silakan masuk terlebih dahulu untuk melihat keranjang belanja.');
                return;
            }
            if (count === 0) {
                showToast('Keranjang belanjamu masih kosong. Yuk pilih pastry favorit!');
                return;
            }
            showToast(`Kamu memiliki ${count} item di keranjang belanja.`);
        }
    </script>
</body>
</html>
