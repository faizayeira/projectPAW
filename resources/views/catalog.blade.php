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
<body class="bg-background text-on-surface font-sans antialiased selection:bg-secondary-light selection:text-primary">
    <!-- Navbar (same as welcome) -->
    <header class="sticky top-0 z-50 bg-[#FAF6EF]/95 backdrop-blur-md border-b border-outline-soft">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 h-20 flex items-center justify-between">
            <div class="flex items-center">
                <a class="group flex items-center gap-3" href="{{ route('home') }}">
                    <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-[#FAF6EF] font-serif font-bold text-xl tracking-wider transition-transform duration-300 group-hover:scale-105">O</div>
                    <div class="flex flex-col">
                        <span class="font-serif font-bold text-2xl text-primary tracking-tight leading-none">OVEnoma</span>
                        <span class="text-[10px] uppercase tracking-[0.2em] text-secondary font-semibold mt-0.5">Artisan Bakehouse</span>
                    </div>
                </a>
            </div>
            <nav class="hidden md:flex items-center gap-10">
                <!-- Menu Home -->
                <a class="relative py-2 font-{{ request()->routeIs('home') ? 'serif text-lg font-semibold text-primary' : 'sans text-sm font-medium text-on-surface-muted hover:text-primary' }} transition-colors {{ request()->routeIs('home') ? "after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-secondary" : '' }}" href="{{ route('home') }}">Home</a>
                
                <!-- Menu About Us -->
                <a class="relative py-2 text-sm font-medium text-on-surface-muted hover:text-primary transition-colors" href="#about">About Us</a>
                
                <!-- Menu Katalog -->
                <a class="relative py-2 font-{{ request()->routeIs('catalog') || request()->routeIs('product.detail') ? 'serif text-lg font-semibold text-primary' : 'sans text-sm font-medium text-on-surface-muted hover:text-primary' }} transition-colors {{ request()->routeIs('catalog') || request()->routeIs('product.detail') ? "after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-secondary" : '' }}" href="{{ route('catalog') }}">Katalog Produk</a>
            </nav>
            <div class="flex items-center gap-4">
                <a aria-label="Keranjang Belanja" class="relative flex items-center justify-center w-11 h-11 rounded-full bg-surface-card border border-outline-soft text-primary hover:border-secondary transition-all shadow-sm group" href="#">
                    <span class="material-symbols-outlined text-[22px] group-hover:text-secondary transition-colors">shopping_bag</span>
                    <span class="absolute -top-1 -right-1 flex items-center justify-center min-w-[20px] h-5 px-1 rounded-full bg-secondary text-white text-[11px] font-bold">3</span>
                </a>
                @auth
                    <span class="text-xs font-semibold text-primary hidden sm:inline-block">Halo, {{ auth()->user()->name }}</span>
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
    </header>

    <main class="w-full max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16 py-16">
        <h2 class="font-serif text-3xl sm:text-4xl text-primary font-bold tracking-tight mb-8">Katalog Produk</h2>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            @forelse($products as $product)
                <a class="relative group bg-surface-card rounded-2xl overflow-hidden border border-outline-soft p-4 flex flex-col transition-all duration-300 hover:shadow-xl hover:border-secondary" href="{{ route('product.detail', $product->id) }}">
                    {{-- Badge for best seller --}}
                    @if(isset($product->is_best_seller) && $product->is_best_seller)
                        <span class="absolute top-2 left-2 bg-primary text-white text-xs font-semibold px-2 py-1 rounded">Best Seller</span>
                    @endif
                    <div class="aspect-[4/3] rounded-xl overflow-hidden bg-background mb-4">
                        @if($product->image)
                            <img alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" src="{{ $product->image }}"/>
                        @else
                            <div class="w-full h-full bg-outline-soft flex items-center justify-center text-on-surface-muted">No Image</div>
                        @endif
                    </div>
                    <div class="flex flex-col flex-1 justify-between pt-1">
                        <p class="text-xs text-on-surface-muted font-medium mb-1">{{ $product->category->name }}</p>
                        <h3 class="font-serif text-lg font-bold text-primary group-hover:text-secondary transition-colors">{{ $product->name }}</h3>
                        <p class="font-sans text-base font-semibold text-secondary mt-3">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                </a>
            @empty
                <p class="col-span-full text-center text-on-surface-muted">Tidak ada produk tersedia.</p>
            @endforelse
        </div>
    </main>

    <!-- Footer (reuse from welcome) -->
    <footer class="border-t border-outline-soft bg-[#F5EDE1]/60 pt-16 pb-12">
        <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:px-16">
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
                        <li><a class="hover:text-primary transition-colors" href="#about">About Us</a></li>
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
</body>
</html>