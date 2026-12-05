<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>OVEnoma - Riwayat Pesanan</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,600&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "background": "#FFF8F5",
                        "surface": "#FAF6EF",
                        "surface-card": "#FFFFFF",
                        "primary": "#493022",
                        "primary-dark": "#311B0F",
                        "secondary": "#80552F",
                        "secondary-soft": "#FEF1EA",
                        "secondary-pill": "#F8ECE5",
                        "accent-peach": "#FFDCC2",
                        "on-surface": "#201A17",
                        "on-surface-muted": "#50443F",
                        "outline-soft": "#D3C3BC",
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
<body class="bg-background text-on-surface font-sans antialiased">
@php
    $cartCount = auth()->user()?->cart?->items()->sum('quantity') ?? 0;
    $tabs = [
        'all' => ['label' => 'Semua', 'count' => $counts['all']],
        'pending_payment' => ['label' => 'Menunggu Pembayaran', 'count' => $counts['pending_payment']],
        'processing' => ['label' => 'Diproses', 'count' => $counts['processing']],
        'ready_for_pickup' => ['label' => 'Siap Diambil', 'count' => $counts['ready_for_pickup']],
        'completed' => ['label' => 'Selesai', 'count' => $counts['completed']],
        'cancelled' => ['label' => 'Dibatalkan', 'count' => $counts['cancelled']],
    ];
@endphp

<header class="sticky top-0 z-50 bg-[#FFF8F5]/95 backdrop-blur-md border-b border-outline-soft/30">
    <div class="max-w-[1320px] mx-auto px-6 sm:px-10 lg:px-12 h-20 flex items-center justify-between">
        <a class="group flex items-center gap-3" href="{{ route('home') }}">
            <div class="w-10 h-10 rounded-full bg-primary-dark flex items-center justify-center text-[#FFF8F5] font-serif font-semibold text-xl">O</div>
            <div class="flex flex-col">
                <span class="font-serif font-semibold text-xl text-primary-dark tracking-tight leading-none">OVEnoma</span>
                <span class="text-[10px] uppercase tracking-[0.2em] text-secondary font-normal mt-1">Artisan Bakehouse</span>
            </div>
        </a>

        <nav class="hidden md:flex items-center gap-10">
            <a class="text-sm font-semibold text-on-surface-muted hover:text-primary-dark transition-colors" href="{{ route('home') }}">Home</a>
            <a class="text-sm font-semibold text-on-surface-muted hover:text-primary-dark transition-colors" href="{{ route('catalog') }}">Katalog Produk</a>
            <a class="text-sm font-semibold text-primary-dark border-b-2 border-secondary py-1" href="{{ route('orders.index') }}">Riwayat Pesanan</a>
            @if (auth()->user()->role === 'admin')
                <a class="text-sm font-semibold text-secondary hover:text-primary-dark transition-colors" href="{{ route('admin.orders.index') }}">Portal Admin</a>
            @endif
        </nav>

        <div class="flex items-center gap-4">
            <a aria-label="Keranjang Belanja" class="relative flex items-center justify-center w-11 h-11 rounded-full bg-white border border-outline-soft/60 text-primary-dark hover:border-secondary transition-all shadow-xs" href="{{ route('checkout.index') }}">
                <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                <span class="absolute -top-1 -right-1 flex items-center justify-center min-w-[20px] h-5 px-1 rounded-full bg-secondary text-[#FFF8F5] text-[11px] font-bold">{{ $cartCount }}</span>
            </a>
            <span class="text-xs font-semibold text-primary-dark hidden sm:inline-block">Halo, {{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-full border border-outline-soft/60 bg-white text-xs font-semibold text-primary-dark hover:bg-secondary-pill transition-colors">Logout</button>
            </form>
        </div>
    </div>
</header>

<main class="max-w-[1320px] mx-auto px-6 sm:px-10 lg:px-12 pt-6 pb-16 space-y-6">
    <!-- Breadcrumb & Header -->
    <nav class="flex items-center gap-2 text-xs font-semibold text-on-surface-muted">
        <a href="{{ route('home') }}" class="hover:text-primary-dark">Home</a>
        <span>/</span>
        <span class="text-primary-dark">Riwayat Pesanan</span>
    </nav>

    <div class="space-y-2 pb-2">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#F2E6DF]">
            <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
            <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">PESANAN &amp; PENGAMBILAN</span>
        </div>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-primary-dark">Riwayat Pesanan</h1>
        <p class="text-sm sm:text-base text-on-surface-muted">
            Pantau status pesanan terkini dan riwayat pembelian roti &amp; pastry artisan Anda.
        </p>
    </div>

    <!-- Filter Tabs Bar -->
    <div class="border-b border-outline-soft/40 overflow-x-auto">
        <div class="flex items-center gap-2 min-w-max pb-2">
            @foreach ($tabs as $key => $tab)
                @php $isActive = $activeTab === $key; @endphp
                <a href="{{ route('orders.index', ['status' => $key]) }}"
                   class="px-4 py-2 text-xs sm:text-sm font-semibold whitespace-nowrap border-b-2 transition-colors flex items-center gap-2 {{ $isActive ? 'border-primary-dark text-primary-dark' : 'border-transparent text-on-surface-muted hover:text-primary-dark' }}">
                    <span>{{ $tab['label'] }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] {{ $isActive ? 'bg-primary-dark text-white' : 'bg-secondary-pill text-on-surface-muted' }}">
                        {{ $tab['count'] }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Orders List -->
    @if ($orders->isEmpty())
        <div class="bg-white rounded-xl border border-outline-soft/30 p-10 text-center shadow-xs space-y-4">
            <div class="w-14 h-14 mx-auto rounded-full bg-secondary-pill flex items-center justify-center text-secondary">
                <span class="material-symbols-outlined text-[28px]">receipt_long</span>
            </div>
            <h2 class="font-serif text-xl font-semibold text-primary-dark">Belum Ada Pesanan</h2>
            <p class="text-sm text-on-surface-muted max-w-md mx-auto">
                Tidak ada pesanan pada kategori ini. Jelajahi katalog kami untuk memesan roti &amp; pastry segar dari oven.
            </p>
            <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-primary text-white text-sm font-semibold hover:bg-primary-dark transition-colors">
                <span>Jelajahi Katalog Produk</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($orders as $order)
                @php
                    $firstItem = $order->items->first();
                    $extraCount = max(0, $order->items->count() - 1);
                    $totalQty = (int) $order->items->sum('quantity');

                    [$badgeLabel, $badgeClass, $dotClass] = match ($order->order_status) {
                        'pending_payment' => ['Menunggu Pembayaran', 'bg-amber-50 text-amber-900 border border-amber-200', 'bg-amber-600'],
                        'paid' => ['Dibayar • Menunggu Oven', 'bg-[#F2E6DF] text-primary-dark', 'bg-secondary'],
                        'processing' => ['Sedang Diproses', 'bg-accent-peach text-[#2E1500]', 'bg-secondary'],
                        'ready_for_pickup' => ['Siap Diambil', 'bg-emerald-50 text-emerald-900 border border-emerald-200', 'bg-emerald-600'],
                        'completed' => ['Selesai', 'bg-secondary-pill text-primary-dark', 'bg-primary-dark'],
                        'cancelled' => ['Dibatalkan', 'bg-red-50 text-red-800 border border-red-200', 'bg-red-600'],
                        'expired' => ['Kedaluwarsa', 'bg-stone-100 text-stone-700 border border-stone-200', 'bg-stone-500'],
                        default => [ucfirst($order->order_status), 'bg-secondary-pill text-primary-dark', 'bg-secondary'],
                    };

                    $paymentSubtext = match ($order->payment?->status) {
                        'paid' => 'Pembayaran Terverifikasi',
                        'pending' => 'Menunggu Pelunasan QRIS',
                        'refunded' => 'Dana Dikembalikan',
                        'expired', 'failed' => 'Pembayaran Dibatalkan / Kedaluwarsa',
                        default => 'QRIS',
                    };
                @endphp

                <article class="bg-white rounded-xl border {{ $order->order_status === 'pending_payment' ? 'border-secondary/40' : 'border-outline-soft/30' }} shadow-xs p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-outline-soft/20">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-on-surface-muted">
                            <span class="font-bold text-sm text-primary-dark">#{{ $order->order_number }}</span>
                            <span>•</span>
                            <span>{{ $order->created_at->translatedFormat('d M Y, H:i') }}</span>
                            @if ($order->pickupSlot)
                                <span>•</span>
                                <span class="text-secondary font-medium">
                                    Pick-up: {{ $order->pickupSlot->pickup_date->translatedFormat('d M Y') }} ({{ $order->pickupSlot->formattedTimeRange() }})
                                </span>
                            @endif
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }}"></span>
                            {{ $badgeLabel }}
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-lg bg-secondary-pill border border-outline-soft/30 overflow-hidden shrink-0 flex items-center justify-center">
                                @if ($firstItem?->product?->image)
                                    <img src="{{ $firstItem->product->image }}" alt="{{ $firstItem->product_name }}" class="w-full h-full object-cover"/>
                                @else
                                    <span class="material-symbols-outlined text-secondary text-[24px]">bakery_dining</span>
                                @endif
                            </div>
                            <div>
                                <h2 class="text-base font-semibold text-primary-dark">
                                    {{ $firstItem?->product_name ?? 'Pesanan OVEnoma' }}
                                    @if ($extraCount > 0)
                                        <span class="text-xs font-normal text-on-surface-muted">(+{{ $extraCount }} produk lainnya)</span>
                                    @endif
                                </h2>
                                <p class="text-xs text-on-surface-muted mt-1">{{ $totalQty }} item • {{ $paymentSubtext }}</p>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-xs text-on-surface-muted">Total Pembayaran</p>
                            <p class="font-serif text-xl font-bold text-primary-dark">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-outline-soft/20 flex flex-wrap items-center justify-end gap-3">
                        <a href="{{ route('orders.show', $order) }}"
                           class="px-5 py-2 rounded-full border border-outline-soft/80 text-xs font-semibold text-primary-dark hover:bg-secondary-pill transition-colors">
                            Lihat Detail
                        </a>
                        @if ($order->order_status === 'pending_payment' && $order->expires_at->isFuture())
                            <a href="{{ route('checkout.payment', $order) }}"
                               class="px-5 py-2 rounded-full bg-secondary hover:bg-primary text-white text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px]">qr_code_2</span>
                                <span>Bayar Sekarang</span>
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $orders->links() }}
        </div>
    @endif
</main>
</body>
</html>
