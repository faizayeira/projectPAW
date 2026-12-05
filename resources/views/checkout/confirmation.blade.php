<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>OVEnoma - Pesanan Berhasil &amp; Struk Invoice</title>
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
    $totalQty = (int) $order->items->sum('quantity');
    $statusLabel = match ($order->order_status) {
        'paid' => 'Dibayar Lunas',
        'processing' => 'Sedang Diproses',
        'ready_for_pickup' => 'Siap Diambil',
        'completed' => 'Selesai',
        default => ucfirst(str_replace('_', ' ', $order->order_status)),
    };
@endphp

<header class="sticky top-0 z-50 bg-[#FFF8F5]/95 backdrop-blur-md border-b border-outline-soft/30 print:hidden">
    <div class="max-w-[1320px] mx-auto px-6 sm:px-10 lg:px-12 h-20 flex items-center justify-between">
        <a class="group flex items-center gap-3" href="{{ route('home') }}">
            <div class="w-10 h-10 rounded-full bg-primary-dark flex items-center justify-center text-[#FFF8F5] font-serif font-semibold text-xl">O</div>
            <div class="flex flex-col">
                <span class="font-serif font-semibold text-xl text-primary-dark tracking-tight leading-none">OVEnoma</span>
                <span class="text-[10px] uppercase tracking-[0.2em] text-secondary font-normal mt-1">Artisan Bakehouse</span>
            </div>
        </a>

        <nav class="hidden md:flex items-center gap-10">
            <a class="text-sm font-semibold text-on-surface-muted hover:text-primary-dark" href="{{ route('home') }}">Home</a>
            <a class="text-sm font-semibold text-on-surface-muted hover:text-primary-dark" href="{{ route('catalog') }}">Katalog Produk</a>
            <a class="text-sm font-semibold text-on-surface-muted hover:text-primary-dark" href="{{ route('orders.index') }}">Riwayat Pesanan</a>
        </nav>

        <div class="flex items-center gap-4">
            <a aria-label="Keranjang Belanja" class="relative flex items-center justify-center w-11 h-11 rounded-full bg-white border border-outline-soft/60 text-primary-dark" href="{{ route('checkout.index') }}">
                <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                <span class="absolute -top-1 -right-1 flex items-center justify-center min-w-[20px] h-5 px-1 rounded-full bg-secondary text-[#FFF8F5] text-[11px] font-bold">{{ $cartCount }}</span>
            </a>
            <span class="text-xs font-semibold text-primary-dark hidden sm:inline-block">Halo, {{ auth()->user()->name }}</span>
        </div>
    </div>
</header>

<main class="max-w-[1320px] mx-auto px-6 sm:px-12 py-10 flex justify-center">
    <div class="w-full max-w-[672px] space-y-6">
        <!-- 1. Notifikasi Pesanan Berhasil -->
        <div class="text-center space-y-4">
            <div class="w-16 h-16 mx-auto rounded-full bg-accent-peach/50 shadow-xs flex items-center justify-center text-secondary">
                <span class="material-symbols-outlined text-[34px]">check_circle</span>
            </div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-accent-peach/40">
                <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#653E1A]">TRANSAKSI SUKSES</span>
            </div>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-primary-dark tracking-tight">Pesanan Berhasil!</h1>
            <p class="text-sm text-on-surface-muted max-w-md mx-auto leading-relaxed">
                Terima kasih atas pesanan Anda di <strong class="font-medium text-primary-dark">OVEnoma</strong>. Pesanan Anda telah berhasil dibayar, tersimpan di sistem, dan segera disiapkan.
            </p>
        </div>

        <!-- 2 & 3. Card Informasi Pesanan & Ringkasan Pesanan -->
        <div class="bg-white rounded-xl border border-outline-soft/40 shadow-xs overflow-hidden">
            <!-- Order Meta Header -->
            <div class="bg-secondary-soft/70 border-b border-outline-soft/30 p-6">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-on-surface-muted">NOMOR PESANAN</p>
                        <p class="text-sm font-bold text-primary-dark mt-0.5 break-all">#{{ $order->order_number }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-on-surface-muted">TANGGAL</p>
                        <p class="text-[13px] font-medium text-primary-dark mt-0.5">
                            {{ ($order->payment?->paid_at ?? $order->created_at)->translatedFormat('d M Y, H:i') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-on-surface-muted">METODE PEMBAYARAN</p>
                        <p class="text-[13px] font-medium text-primary-dark mt-0.5 uppercase">{{ $order->payment?->payment_method ?? 'QRIS' }}</p>
                    </div>
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-on-surface-muted">STATUS PESANAN</p>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-accent-peach text-[#2E1500] text-[11px] font-semibold mt-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                            {{ $statusLabel }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Items Summary List -->
            <div class="p-6 space-y-4">
                <h2 class="text-base font-semibold text-primary-dark">Ringkasan Pesanan</h2>

                <div class="divide-y divide-secondary-pill">
                    @foreach ($order->items as $item)
                        <div class="py-3 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-lg border border-outline-soft/30 bg-secondary-pill overflow-hidden shrink-0 flex items-center justify-center">
                                    @if ($item->product?->image)
                                        <img src="{{ $item->product->image }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover"/>
                                    @else
                                        <span class="material-symbols-outlined text-secondary text-[20px]">bakery_dining</span>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-primary-dark">{{ $item->product_name }}</p>
                                    <p class="text-xs text-on-surface-muted">{{ $item->quantity }} × Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <span class="text-base font-bold text-primary-dark">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                @if ($order->notes)
                    <div class="rounded-lg bg-secondary-soft p-3 text-xs text-on-surface-muted">
                        <strong class="text-primary-dark">Catatan Pesanan:</strong> {{ $order->notes }}
                    </div>
                @endif

                <!-- Calculations Breakdown -->
                <div class="pt-4 border-t border-outline-soft/40 space-y-2.5 text-[13px]">
                    <div class="flex items-center justify-between">
                        <span class="text-on-surface-muted">Subtotal Produk ({{ $totalQty }} item)</span>
                        <span class="font-medium text-primary-dark">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>

                    @if ($order->discount_amount > 0)
                        <div class="flex items-center justify-between text-secondary">
                            <span>Diskon Promo {{ $order->promotion ? "({$order->promotion->code})" : '' }}</span>
                            <span class="font-semibold">-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="flex items-center justify-between">
                        <span class="text-on-surface-muted">PPN (11%)</span>
                        <span class="font-medium text-primary-dark">Rp {{ number_format($taxAmount, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-on-surface-muted">Pengambilan (Self Pick-up)</span>
                                <span class="px-1.5 py-0.5 rounded bg-accent-peach text-[#2E1500] text-[10px] font-bold uppercase tracking-wider">DIRECT STORE</span>
                            </div>
                            <div class="flex items-center gap-1 text-xs font-medium text-primary-dark mt-1">
                                <span class="material-symbols-outlined text-[14px] text-secondary">event</span>
                                <span>
                                    {{ $order->pickupSlot->pickup_date->translatedFormat('d M Y') }} ({{ $order->pickupSlot->formattedTimeRange() }})
                                </span>
                            </div>
                        </div>
                        <span class="font-semibold text-secondary shrink-0">Gratis (Rp 0)</span>
                    </div>

                    <div class="pt-4 mt-2 border-t border-outline-soft/40 flex items-center justify-between">
                        <div>
                            <p class="text-base font-semibold text-primary-dark">Total Pembayaran</p>
                            <p class="text-[11px] text-on-surface-muted">
                                Telah Dibayar Lunas via QRIS
                                @if ($order->payment?->provider_reference)
                                    • Ref: {{ $order->payment->provider_reference }}
                                @endif
                            </p>
                        </div>
                        <span class="font-serif text-[26px] font-bold text-primary-dark tracking-tight">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Action Buttons -->
        <div class="space-y-3 pt-2 print:hidden">
            <a href="{{ route('orders.show', $order) }}"
               class="w-full py-3.5 px-6 rounded-full bg-primary hover:bg-primary-dark text-white text-sm font-semibold shadow-xs transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                <span>Lihat Detail Pesanan</span>
            </a>
            <button type="button" onclick="window.print()"
                    class="w-full py-3 px-6 rounded-full bg-secondary-pill hover:bg-accent-peach text-primary-dark text-sm font-semibold transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[18px]">print</span>
                <span>Cetak / Simpan Struk Pesanan</span>
            </button>
            <div class="flex items-center justify-center gap-5 pt-1">
                <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-secondary hover:text-primary-dark py-1">
                    <span>Riwayat Pesanan</span>
                </a>
                <span class="w-1 h-1 rounded-full bg-outline-soft"></span>
                <a href="{{ route('catalog') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-secondary hover:text-primary-dark py-1">
                    <span class="material-symbols-outlined text-[15px]">arrow_back</span>
                    <span>Kembali ke Katalog Produk</span>
                </a>
            </div>
        </div>
    </div>
</main>
</body>
</html>
