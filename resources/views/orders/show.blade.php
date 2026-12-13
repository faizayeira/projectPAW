<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>OVEnoma - Detail Pesanan #{{ $order->order_number }}</title>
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
                        "background": "#FAF6EF",
                        "surface": "#FAF6EF",
                        "surface-card": "#FFFFFF",
                        "primary": "#493022",
                        "primary-dark": "#311B0F",
                        "secondary": "#A9784F",
                        "secondary-light": "#F4EADB",
                        "secondary-soft": "#FBF7F0",
                        "secondary-pill": "#F4EADB",
                        "accent-peach": "#EAD8C3",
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
<body class="min-h-screen flex flex-col bg-background text-on-surface font-sans antialiased selection:bg-secondary-light selection:text-primary">
@php
    $cartCount = auth()->user()?->cart?->items()->sum('quantity') ?? 0;
    $totalQty = (int) $order->items->sum('quantity');

    $statusText = match ($order->order_status) {
        'pending_payment' => 'Menunggu Pembayaran',
        'paid' => 'Pembayaran Terverifikasi',
        'processing' => 'Sedang Diproses',
        'ready_for_pickup' => 'Siap Diambil',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'expired' => 'Kedaluwarsa',
        default => ucfirst($order->order_status),
    };

    $stepIndex = match ($order->order_status) {
        'pending_payment' => 1,
        'paid' => 2,
        'processing' => 3,
        'ready_for_pickup', 'completed' => 4,
        default => 0,
    };

    $progressPercent = match ($order->order_status) {
        'pending_payment' => '15%',
        'paid' => '45%',
        'processing' => '70%',
        'ready_for_pickup', 'completed' => '100%',
        default => '0%',
    };
@endphp

@include('checkout.partials.customer_header', ['activeNav' => 'orders', 'cartCount' => $cartCount])

<main class="flex-1 w-full max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 py-8 space-y-6">
    <!-- Breadcrumb -->
    <nav class="flex flex-wrap items-center gap-2 text-xs text-on-surface-muted print:hidden">
        <a href="{{ route('home') }}" class="hover:text-primary-dark font-semibold">Home</a>
        <span>/</span>
        <a href="{{ route('orders.index') }}" class="hover:text-primary-dark font-semibold">Riwayat Pesanan</a>
        <span>/</span>
        <span class="text-primary-dark font-semibold">Detail Pesanan #{{ $order->order_number }}</span>
    </nav>

    <!-- Title & Top Actions -->
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <p class="text-[11px] font-bold uppercase tracking-wider text-secondary">TRANSACTION OVERVIEW</p>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-primary-dark">Detail Pesanan</h1>
            <p class="text-sm text-on-surface-muted">Informasi lengkap rincian transaksi dan status penyiapan pesanan Anda.</p>
        </div>

        <div class="flex items-center gap-3 print:hidden">
            <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-secondary-light border border-outline-soft text-xs font-semibold text-primary-dark hover:bg-accent-peach transition-colors">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Kembali ke Riwayat</span>
            </a>
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-white border border-outline-soft/60 text-xs font-semibold text-primary-dark hover:bg-secondary-pill transition-colors">
                <span class="material-symbols-outlined text-[16px]">print</span>
                <span>Cetak Bukti</span>
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Status Summary & Stepper Timeline -->
    <section class="bg-white rounded-xl shadow-xs border border-outline-soft/20 p-6 sm:p-8 space-y-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 pb-6 border-b border-secondary-pill">
            <div>
                <p class="text-[11px] uppercase tracking-wider text-on-surface-muted">NOMOR PESANAN</p>
                <p class="text-base font-bold text-primary-dark mt-1">#{{ $order->order_number }}</p>
                <p class="text-xs text-on-surface-muted mt-1">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
            </div>
            <div>
                <p class="text-[11px] uppercase tracking-wider text-on-surface-muted">STATUS PESANAN</p>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-light border border-outline-soft text-primary-dark text-xs font-semibold mt-1.5">
                    <span class="w-2 h-2 rounded-full bg-secondary"></span>
                    {{ $statusText }}
                </span>
            </div>
            <div>
                <p class="text-[11px] uppercase tracking-wider text-on-surface-muted">METODE AMBIL</p>
                <p class="text-sm font-semibold text-primary-dark mt-1 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[17px] text-secondary">storefront</span>
                    Pick-up di Toko
                </p>
                <p class="text-xs text-on-surface-muted mt-0.5">
                    Bakehouse Senopati • {{ $order->pickupSlot->pickup_date->translatedFormat('d M Y') }} ({{ $order->pickupSlot->formattedTimeRange() }})
                </p>
            </div>
            <div>
                <p class="text-[11px] uppercase tracking-wider text-on-surface-muted">STATUS PEMBAYARAN</p>
                <div class="flex items-center gap-2 mt-1">
                    <span class="text-sm font-semibold text-primary-dark uppercase">{{ $order->payment?->payment_method ?? 'QRIS' }}</span>
                    <span class="px-2 py-0.5 rounded-full bg-secondary-light border border-outline-soft text-[10px] font-bold uppercase text-primary-dark">
                        {{ strtoupper($order->payment?->status ?? 'pending') }}
                    </span>
                </div>
                @if ($order->payment?->paid_at)
                    <p class="text-xs text-on-surface-muted mt-0.5">Terverifikasi {{ $order->payment->paid_at->translatedFormat('d M Y, H:i') }}</p>
                @endif
            </div>
        </div>

        @if ($stepIndex > 0)
            <div class="relative pt-2">
                <div class="hidden sm:block absolute left-8 right-8 top-6 h-1 bg-secondary-pill">
                    <div class="h-full bg-secondary transition-all" style="width: {{ $progressPercent }};"></div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 relative">
                    <!-- Step 1 -->
                    <div class="flex flex-col items-center text-center gap-2">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center {{ $stepIndex >= 1 ? 'bg-primary-dark text-white shadow-sm' : 'bg-secondary-pill text-on-surface-muted' }}">
                            <span class="material-symbols-outlined text-[18px]">check</span>
                        </div>
                        <p class="text-xs font-semibold text-primary-dark">Pesanan Dibuat</p>
                        <p class="text-[11px] text-on-surface-muted">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="flex flex-col items-center text-center gap-2 {{ $stepIndex < 2 ? 'opacity-60' : '' }}">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center {{ $stepIndex >= 2 ? 'bg-primary-dark text-white shadow-sm' : 'bg-secondary-pill text-on-surface-muted' }}">
                            <span class="material-symbols-outlined text-[18px]">{{ $stepIndex >= 2 ? 'check' : 'qr_code_2' }}</span>
                        </div>
                        <p class="text-xs font-semibold text-primary-dark">Pembayaran Sah</p>
                        <p class="text-[11px] text-on-surface-muted">
                            {{ $order->payment?->paid_at ? $order->payment->paid_at->translatedFormat('H:i') . ' via QRIS' : 'Menunggu QRIS' }}
                        </p>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex flex-col items-center text-center gap-2 {{ $stepIndex < 3 ? 'opacity-60' : '' }}">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center {{ $stepIndex === 3 ? 'bg-secondary text-white ring-4 ring-accent-peach/60' : ($stepIndex > 3 ? 'bg-primary-dark text-white' : 'bg-secondary-pill text-on-surface-muted') }}">
                            <span class="material-symbols-outlined text-[18px]">local_fire_department</span>
                        </div>
                        <p class="text-xs font-semibold text-primary-dark">Sedang Dipanggang</p>
                        <p class="text-[11px] text-on-surface-muted">Bakehouse Oven</p>
                    </div>

                    <!-- Step 4 -->
                    <div class="flex flex-col items-center text-center gap-2 {{ $stepIndex < 4 ? 'opacity-60' : '' }}">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center {{ $stepIndex >= 4 ? 'bg-primary-dark text-white shadow-sm' : 'bg-secondary-pill text-on-surface-muted' }}">
                            <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                        </div>
                        <p class="text-xs font-semibold text-primary-dark">
                            {{ $order->order_status === 'completed' ? 'Pesanan Selesai' : 'Siap Diambil' }}
                        </p>
                        <p class="text-[11px] text-on-surface-muted">{{ $order->pickupSlot->formattedTimeRange() }}</p>
                    </div>
                </div>
            </div>
        @else
            <div class="rounded-lg bg-red-50 border border-red-200 p-4 text-xs text-red-800 flex items-center gap-2.5">
                <span class="material-symbols-outlined text-[20px]">cancel</span>
                <span>Pesanan ini berstatus <strong>{{ $statusText }}</strong> dan reservasi stok sudah dilepaskan.</span>
            </div>
        @endif
    </section>

    <!-- Main 2-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left Column -->
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-xl shadow-xs border border-outline-soft/20 overflow-hidden">
                <div class="bg-secondary-soft p-6 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-primary-dark/10 flex items-center justify-center text-primary-dark">
                        <span class="material-symbols-outlined text-[18px]">inventory_2</span>
                    </div>
                    <div>
                        <h2 class="font-serif text-lg font-semibold text-primary-dark">Item Pesanan</h2>
                        <p class="text-xs text-on-surface-muted">{{ $totalQty }} produk dipesan dalam transaksi ini</p>
                    </div>
                </div>

                <div class="p-6 divide-y divide-secondary-pill">
                    @foreach ($order->items as $item)
                        <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                            <div class="flex items-start gap-4">
                                <div class="w-20 h-20 rounded-lg bg-secondary-pill border border-outline-soft/30 overflow-hidden shrink-0 flex items-center justify-center">
                                    @if ($item->product?->imageUrl())
                                        <img src="{{ $item->product->imageUrl() }}" alt="{{ $item->product_name }}" class="w-full h-full object-cover"/>
                                    @else
                                        <span class="material-symbols-outlined text-secondary text-[28px]">bakery_dining</span>
                                    @endif
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-secondary">
                                        {{ $item->product?->category?->name ?? 'ARTISAN BAKERY' }}
                                    </p>
                                    <h3 class="text-base font-semibold text-primary-dark">{{ $item->product_name }}</h3>
                                    <p class="text-xs text-on-surface-muted">
                                        Rp {{ number_format($item->unit_price, 0, ',', '.') }} / pcs • Qty: {{ $item->quantity }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-on-surface-muted">SUBTOTAL</p>
                                <p class="text-base font-bold text-primary-dark">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach

                    @if ($order->notes)
                        <div class="pt-5 mt-4">
                            <div class="rounded-lg bg-secondary-soft p-4 flex items-start gap-3">
                                <span class="material-symbols-outlined text-secondary text-[18px] mt-0.5">sticky_note_2</span>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-secondary">CATATAN PESANAN</p>
                                    <p class="text-sm text-primary-dark mt-0.5">{{ $order->notes }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order Status History Log -->
            <div class="bg-white rounded-xl shadow-xs border border-outline-soft/20 p-6 space-y-4">
                <h2 class="font-serif text-lg font-semibold text-primary-dark">Log Perubahan Status</h2>
                <div class="space-y-3">
                    @forelse ($order->statusHistories as $history)
                        <div class="flex items-start justify-between gap-4 text-xs pb-3 border-b border-secondary-pill last:border-0 last:pb-0">
                            <div>
                                <p class="font-semibold text-primary-dark">
                                    {{ $history->old_status ? "{$history->old_status} → {$history->new_status}" : $history->new_status }}
                                </p>
                                @if ($history->note)
                                    <p class="text-on-surface-muted mt-0.5">{{ $history->note }}</p>
                                @endif
                            </div>
                            <span class="text-on-surface-muted shrink-0">{{ $history->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-on-surface-muted">Belum ada riwayat perubahan status.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-xl shadow-xs border border-outline-soft/20 p-6 space-y-4">
                <div class="flex items-center justify-between pb-4 border-b border-secondary-pill">
                    <h2 class="font-serif text-xl font-semibold text-primary-dark">Rincian Pembayaran</h2>
                    <span class="material-symbols-outlined text-secondary text-[20px]">payments</span>
                </div>

                <div class="space-y-2 pb-4 border-b border-secondary-pill text-xs">
                    <div class="flex justify-between">
                        <span class="text-on-surface-muted">Metode</span>
                        <span class="font-semibold text-primary-dark uppercase">{{ $order->payment?->payment_method ?? 'QRIS' }} Instant</span>
                    </div>
                    @if ($order->payment?->provider_reference)
                        <div class="flex justify-between">
                            <span class="text-on-surface-muted">Ref ID</span>
                            <span class="font-mono text-primary-dark">{{ $order->payment->provider_reference }}</span>
                        </div>
                    @endif
                    @if ($order->payment?->paid_at)
                        <div class="flex justify-between">
                            <span class="text-on-surface-muted">Waktu Pelunasan</span>
                            <span class="text-primary-dark">{{ $order->payment->paid_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                    @endif
                </div>

                <div class="space-y-2.5 text-[13px] pb-4 border-b border-secondary-pill">
                    <div class="flex justify-between">
                        <span class="text-on-surface-muted">Subtotal Produk ({{ $totalQty }} item)</span>
                        <span class="font-medium text-primary-dark">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if ($order->discount_amount > 0)
                        <div class="flex justify-between text-secondary">
                            <span>{{ $order->discountLabel() }}</span>
                            <span class="font-semibold">-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-on-surface-muted">PPN (11%)</span>
                        <span class="font-medium text-primary-dark">Rp {{ number_format($taxAmount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-on-surface-muted">Biaya Ambil di Toko</span>
                        <span class="font-semibold text-secondary">Gratis (Rp 0)</span>
                    </div>
                </div>

                <div class="flex items-end justify-between pt-1">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-on-surface-muted">TOTAL AKHIR</p>
                        <p class="text-[11px] text-secondary">Termasuk semua pajak</p>
                    </div>
                    <p class="font-serif text-2xl font-bold text-primary-dark">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>

                @if (! in_array($order->order_status, ['cancelled', 'expired'], true) && (($earnedOrderPoints ?? 0) > 0 || (($loyaltySettings->is_active ?? true) && ($estimatedOrderPoints ?? 0) > 0)))
                    @php
                        $displayOrderPoints = $order->order_status === 'completed'
                            ? ($earnedOrderPoints ?? 0)
                            : ($estimatedOrderPoints ?? 0);
                    @endphp
                    @if ($displayOrderPoints > 0)
                        <div class="rounded-lg bg-secondary-soft border border-outline-soft/50 px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs">
                            <span class="inline-flex items-center gap-1.5 text-on-surface-muted">
                                <span class="material-symbols-outlined text-[16px] text-secondary">stars</span>
                                <span>
                                    @if ($order->order_status === 'completed')
                                        Poin masuk ke <a href="{{ route('loyalty.index') }}" class="font-semibold text-primary-dark underline">Loyalty Card</a>
                                    @else
                                        Estimasi poin (masuk saat <strong class="text-primary-dark">Selesai</strong>)
                                    @endif
                                </span>
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-secondary-light text-primary font-bold shrink-0">
                                +{{ number_format($displayOrderPoints, 0, ',', '.') }} Poin
                            </span>
                        </div>
                    @endif
                @endif

                @if ($order->order_status === 'pending_payment')
                    <div class="pt-3 space-y-2 print:hidden">
                        @if ($order->expires_at->isFuture())
                            <a href="{{ route('checkout.payment', $order) }}"
                               class="w-full py-3 px-4 rounded-full bg-primary hover:bg-primary-dark text-white text-xs font-bold flex items-center justify-center gap-2 transition-colors">
                                <span class="material-symbols-outlined text-[16px]">qr_code_2</span>
                                <span>Lanjutkan Pembayaran QRIS</span>
                            </a>
                        @endif
                        <form action="{{ route('orders.cancel', $order) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-full border border-red-200 text-red-700 hover:bg-red-50 text-xs font-semibold transition-colors">
                                Batalkan Pesanan
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-xl shadow-xs border border-outline-soft/20 p-6 space-y-3">
                <h3 class="font-serif text-lg font-semibold text-primary-dark pb-2 border-b border-secondary-pill">Informasi Pemesan</h3>
                <div class="space-y-2.5 text-xs">
                    <div>
                        <p class="text-[10px] uppercase tracking-wider text-on-surface-muted">NAMA LENGKAP</p>
                        <p class="font-semibold text-primary-dark mt-0.5">{{ $order->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase tracking-wider text-on-surface-muted">NO. WHATSAPP / HP</p>
                        <p class="font-semibold text-primary-dark mt-0.5">{{ $order->user->phone }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase tracking-wider text-on-surface-muted">EMAIL</p>
                        <p class="font-semibold text-primary-dark mt-0.5">{{ $order->user->email }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@include('checkout.partials.customer_footer')
</body>
</html>
