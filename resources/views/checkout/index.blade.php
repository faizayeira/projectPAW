<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>OVEnoma - Checkout &amp; Pembayaran QRIS</title>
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
    $totalQuantity = (int) $items->sum('quantity');
@endphp

@include('checkout.partials.customer_header', ['activeNav' => 'checkout', 'cartCount' => $cartCount])

<main class="flex-1 w-full max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 pt-8 pb-16">
    <!-- Top Progress & Breadcrumb Ribbon -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold tracking-wide text-on-surface-muted">
            <a href="{{ route('home') }}" class="hover:text-primary-dark transition-colors">Home</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            @if ($mode === 'direct' && $directProduct)
                <a href="{{ route('product.detail', $directProduct) }}" class="hover:text-primary-dark transition-colors">{{ $directProduct->name }}</a>
            @else
                <a href="{{ route('catalog') }}" class="hover:text-primary-dark transition-colors">Katalog &amp; Keranjang</a>
            @endif
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-primary-dark">Checkout &amp; Pembayaran QRIS</span>
        </nav>

        <div class="flex items-center gap-4">
            <a href="{{ $mode === 'direct' && $directProduct ? route('product.detail', $directProduct) : route('catalog') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-secondary hover:text-primary-dark transition-colors">
                <span class="material-symbols-outlined text-[15px]">arrow_back</span>
                <span>{{ $mode === 'direct' ? 'Kembali ke Detail Produk' : 'Kembali ke Katalog' }}</span>
            </a>
            <span class="w-1 h-1 rounded-full bg-outline-soft"></span>
            <div class="flex items-center gap-2">
                <span class="w-5 h-5 rounded-full bg-secondary text-[#FAF6EF] text-[10px] font-bold flex items-center justify-center">1</span>
                <span class="text-[11px] font-bold uppercase tracking-wider text-secondary">Konfirmasi Pesanan</span>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="font-semibold mb-1">Periksa kembali data checkout Anda:</p>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($items->isEmpty())
        <div class="bg-white rounded-xl border border-outline-soft/30 p-10 text-center max-w-xl mx-auto shadow-xs">
            <div class="w-14 h-14 mx-auto rounded-full bg-secondary-pill flex items-center justify-center text-secondary mb-4">
                <span class="material-symbols-outlined text-[28px]">shopping_bag</span>
            </div>
            <h1 class="font-serif text-2xl font-semibold text-primary-dark mb-2">Keranjang Belanja Kosong</h1>
            <p class="text-sm text-on-surface-muted mb-6">
                Anda belum memiliki produk di keranjang. Silakan jelajahi katalog roti dan pastry artisan kami untuk memulai pemesanan.
            </p>
            <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-primary text-white text-sm font-semibold hover:bg-primary-dark transition-colors">
                <span>Jelajahi Katalog Produk</span>
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>
    @else
        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            @csrf
            <input type="hidden" name="mode" value="{{ $mode }}">
            @if ($mode === 'direct' && $directProduct)
                <input type="hidden" name="product_id" value="{{ $directProduct->id }}">
                <input type="hidden" name="quantity" id="direct-qty-input" value="{{ $directQuantity }}">
            @endif

            <!-- LEFT COLUMN: Customer & Pickup Details -->
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white rounded-xl p-6 sm:p-8 shadow-xs border border-outline-soft/20 space-y-6">
                    <div class="flex items-start justify-between gap-4 pb-6 border-b border-outline-soft/30">
                        <div class="space-y-1">
                            <span class="text-[11px] font-bold uppercase tracking-[1.1px] text-secondary">DETAIL PENGANTARAN &amp; PENGAMBILAN</span>
                            <h1 class="font-serif text-2xl sm:text-[26px] font-medium text-primary-dark leading-snug">Informasi Pengambilan &amp; Pelanggan</h1>
                            <p class="text-[13px] text-on-surface-muted leading-relaxed">
                                Pesanan Anda akan disiapkan langsung dari Bakehouse Senopati dalam kondisi hangat dan tersegel rapi.
                            </p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-secondary-light flex items-center justify-center text-secondary shrink-0">
                            <span class="material-symbols-outlined text-[20px]">storefront</span>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <!-- Nama Lengkap -->
                        <div class="space-y-1.5">
                            <label for="name" class="block text-xs font-semibold tracking-wide text-on-surface">
                                Nama Lengkap Penerima <span class="text-[#BA1A1A]">*</span>
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined text-[18px] text-on-surface-muted absolute left-3.5 top-1/2 -translate-y-1/2">person</span>
                                <input id="name" name="name" type="text" required
                                       value="{{ old('name', $user->name) }}"
                                       placeholder="Nama lengkap penerima"
                                       class="w-full pl-11 pr-4 py-2.5 rounded-lg bg-secondary-soft border border-outline-soft/80 text-sm text-on-surface focus:border-secondary focus:ring-secondary"/>
                            </div>
                        </div>

                        <!-- WhatsApp & Email -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="phone" class="block text-xs font-semibold tracking-wide text-on-surface">
                                    Nomor WhatsApp / HP <span class="text-[#BA1A1A]">*</span>
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined text-[18px] text-on-surface-muted absolute left-3.5 top-1/2 -translate-y-1/2">call</span>
                                    <input id="phone" name="phone" type="text" required
                                           value="{{ old('phone', $user->phone) }}"
                                           placeholder="0812-3456-7890"
                                           class="w-full pl-11 pr-4 py-2.5 rounded-lg bg-secondary-soft border border-outline-soft/80 text-sm text-on-surface focus:border-secondary focus:ring-secondary"/>
                                </div>
                                <p class="text-[11px] text-on-surface-muted">Untuk update real-time status baking &amp; konfirmasi ambil.</p>
                            </div>

                            <div class="space-y-1.5">
                                <label for="email" class="block text-xs font-semibold tracking-wide text-on-surface">
                                    Alamat Email <span class="text-[#BA1A1A]">*</span>
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined text-[18px] text-on-surface-muted absolute left-3.5 top-1/2 -translate-y-1/2">mail</span>
                                    <input id="email" name="email" type="email" required
                                           value="{{ old('email', $user->email) }}"
                                           placeholder="email@domain.com"
                                           class="w-full pl-11 pr-4 py-2.5 rounded-lg bg-secondary-soft border border-outline-soft/80 text-sm text-on-surface focus:border-secondary focus:ring-secondary"/>
                                </div>
                                <p class="text-[11px] text-on-surface-muted">Struk &amp; bukti transaksi tersimpan di akun Anda.</p>
                            </div>
                        </div>

                        <!-- Metode Pengambilan & Pemilih Slot Pickup Dinamis -->
                        <div class="space-y-3 pt-1">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-semibold tracking-wide text-on-surface">
                                    Metode &amp; Jadwal Pengambilan Pesanan <span class="text-[#BA1A1A]">*</span>
                                </label>
                                <span class="text-[11px] font-medium text-secondary">Self Pick-up Toko</span>
                            </div>

                            <div class="rounded-xl border border-secondary/40 bg-secondary-soft/40 p-4 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3.5">
                                    <span class="w-4 h-4 rounded-full border-4 border-primary bg-white shrink-0"></span>
                                    <div>
                                        <p class="text-sm font-semibold text-primary-dark">Ambil di Toko / Pick Up Bakehouse Senopati</p>
                                        <p class="text-xs text-on-surface-muted">Jl. Senopati No. 42, Jakarta Selatan</p>
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-primary-dark shrink-0">Rp 0</span>
                            </div>

                            @if ($pickupSlots->isEmpty())
                                <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-xs text-amber-900">
                                    Saat ini belum ada jadwal slot pengambilan yang tersedia. Silakan hubungi admin atau coba beberapa saat lagi.
                                </div>
                            @else
                                <div class="space-y-2">
                                    <label for="pickup_slot_id" class="block text-xs font-medium text-on-surface-muted">
                                        Pilih Tanggal &amp; Sesi Jam Pengambilan
                                    </label>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                        @foreach ($pickupSlots as $slot)
                                            @php
                                                $isSelected = (string) old('pickup_slot_id', $pickupSlots->first()?->id) === (string) $slot->id;
                                            @endphp
                                            <label class="pickup-slot-card relative flex items-start gap-3 p-3 rounded-lg border cursor-pointer transition-all {{ $isSelected ? 'border-secondary bg-secondary-soft shadow-xs' : 'border-outline-soft/50 bg-white hover:border-secondary/60' }}">
                                                <input type="radio" name="pickup_slot_id" value="{{ $slot->id }}"
                                                       {{ $isSelected ? 'checked' : '' }} required
                                                       class="mt-0.5 text-primary focus:ring-secondary border-outline-soft"/>
                                                <div class="text-xs leading-snug">
                                                    <p class="font-semibold text-primary-dark">
                                                        {{ $slot->pickup_date->translatedFormat('d M Y') }}
                                                    </p>
                                                    <p class="text-on-surface-muted mt-0.5">{{ $slot->formattedTimeRange() }}</p>
                                                    <p class="text-[11px] text-secondary font-medium mt-1">Tersisa {{ $slot->remaining_capacity }} kuota</p>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Catatan Khusus -->
                        <div class="space-y-1.5 pt-1">
                            <div class="flex items-center justify-between">
                                <label for="notes" class="block text-xs font-semibold tracking-wide text-on-surface">
                                    Catatan Khusus untuk Baker &amp; Kemasan
                                </label>
                                <span class="text-[11px] text-on-surface-muted">Opsional</span>
                            </div>
                            <textarea id="notes" name="notes" rows="2"
                                      placeholder="Contoh: Tolong sertakan kartu ucapan / pisahkan packaging croissant dengan sourdough."
                                      class="w-full px-4 py-2.5 rounded-lg bg-secondary-soft border border-outline-soft/80 text-sm text-on-surface focus:border-secondary focus:ring-secondary">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Kitchen Assurance Box -->
                <div class="bg-secondary-soft rounded-xl p-5 flex items-center gap-4 border border-outline-soft/30">
                    <div class="w-12 h-12 rounded-full bg-accent-peach flex items-center justify-center text-primary-dark shrink-0">
                        <span class="material-symbols-outlined text-[24px]">bakery_dining</span>
                    </div>
                    <div class="space-y-0.5">
                        <h2 class="text-sm sm:text-base font-bold text-primary-dark">Jaminan Mutu Fermentasi OVEnoma</h2>
                        <p class="text-xs sm:text-[13px] text-on-surface-muted leading-relaxed">
                            Sourdough difermentasi alami 48 jam dengan starter wild levain. Croissant menggunakan butter Prancis AOP murni tanpa margarin sintetis.
                        </p>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Order Summary & Promo -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-xl p-6 shadow-xs border border-outline-soft/20">
                    <div class="flex items-center justify-between pb-4 border-b border-outline-soft/30">
                        <h2 class="font-serif text-xl font-semibold text-primary-dark">Ringkasan Pesanan</h2>
                        <span class="px-2.5 py-1 rounded-full bg-secondary-pill text-[11px] font-medium text-on-surface-muted">
                            {{ $items->count() }} Macam Produk
                        </span>
                    </div>

                    <!-- Product Item List -->
                    <div class="py-4 space-y-3.5 border-b border-outline-soft/30">
                        @foreach ($items as $item)
                            @php
                                $product = $item['product'];
                            @endphp
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-12 h-12 rounded-lg bg-secondary-pill overflow-hidden shrink-0 flex items-center justify-center">
                                        @if ($product->imageUrl())
                                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-full h-full object-cover"/>
                                        @else
                                            <span class="material-symbols-outlined text-secondary text-[20px]">cookie</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-semibold text-primary-dark truncate">{{ $product->name }}</h3>
                                        <div class="flex items-center gap-2 text-[11px] text-on-surface-muted mt-0.5">
                                            <span class="font-semibold" id="item-qty-label-{{ $product->id }}">
                                                {{ $item['quantity'] }} × Rp {{ number_format($item['unit_price'], 0, ',', '.') }}
                                            </span>
                                            <span class="w-1 h-1 rounded-full bg-outline-soft"></span>
                                            <span class="text-secondary">{{ $product->category?->name ?? 'Artisan' }}</span>
                                        </div>
                                        @if ($mode === 'direct')
                                            <div class="flex items-center gap-1.5 mt-1.5">
                                                <button type="button" id="qty-dec" class="w-6 h-6 rounded-full bg-secondary-pill text-primary-dark text-xs font-bold hover:bg-accent-peach transition-colors">-</button>
                                                <span id="qty-display" class="text-xs font-semibold px-2">{{ $directQuantity }}</span>
                                                <button type="button" id="qty-inc" class="w-6 h-6 rounded-full bg-secondary-pill text-primary-dark text-xs font-bold hover:bg-accent-peach transition-colors">+</button>
                                                <span class="text-[10px] text-on-surface-muted ml-1">(Stok tersedia: {{ $item['available_stock'] }})</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <span class="text-sm sm:text-base font-bold text-primary-dark shrink-0" id="item-subtotal-{{ $product->id }}">
                                    Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Kupon Promo & Voucher -->
                    <div class="py-4 space-y-3 border-b border-outline-soft/30">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-on-surface">
                                <span class="material-symbols-outlined text-[16px] text-secondary">confirmation_number</span>
                                Kupon Promo &amp; Voucher
                            </span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-secondary">
                                {{ $activePromosCount }} TERSEDIA
                            </span>
                        </div>

                        <input type="hidden" id="reward-redemption-input" name="reward_redemption_id" value="{{ $rewardRedemptionId ?? '' }}"/>

                        <div class="flex gap-2">
                            <input type="text" id="promo-code-input" name="promo_code" value="{{ $promoCode }}"
                                   placeholder="Masukkan kode (cth: OVENOMA10)"
                                   class="flex-1 px-3 py-2 rounded-lg bg-secondary-soft border border-outline-soft/60 text-xs uppercase tracking-wider text-on-surface focus:border-secondary focus:ring-secondary"/>
                            <button type="button" id="apply-promo-btn"
                                    class="px-4 py-2 rounded-lg bg-secondary-pill text-xs font-semibold text-primary-dark hover:bg-accent-peach transition-colors">
                                Terapkan
                            </button>
                        </div>

                        <div id="promo-feedback" class="{{ $promoError ? '' : 'hidden' }} text-xs text-[#BA1A1A]">
                            {{ $promoError }}
                        </div>

                        @php
                            $hasActiveDiscount = ($appliedPromo || $appliedVoucher);
                            $activeDiscountTitle = $appliedPromo?->code ?? $appliedVoucher?->reward?->name;
                        @endphp
                        <div id="active-promo-badge" class="{{ $hasActiveDiscount ? 'flex' : 'hidden' }} items-center justify-between p-2.5 rounded-lg bg-secondary-soft border border-secondary/30">
                            <div class="flex items-center gap-2 text-xs min-w-0">
                                <span class="material-symbols-outlined text-[16px] text-secondary shrink-0">verified</span>
                                <span class="font-bold text-primary-dark truncate" id="active-promo-code-text">{{ $activeDiscountTitle }}</span>
                                <span class="text-[11px] text-secondary shrink-0" id="active-promo-desc-text">
                                    @if ($hasActiveDiscount)
                                        (Potongan Rp {{ number_format($totals['discount_amount'], 0, ',', '.') }})
                                    @endif
                                </span>
                            </div>
                            <button type="button" id="clear-promo-btn" class="text-on-surface-muted hover:text-primary-dark shrink-0" title="Hapus diskon / voucher">
                                <span class="material-symbols-outlined text-[16px]">close</span>
                            </button>
                        </div>

                        @if (($availableVouchers ?? collect())->isNotEmpty() || ($activePromotions ?? collect())->isNotEmpty())
                            @php
                                $firstOptionSummary = null;
                                if ($appliedPromo) {
                                    $firstOptionSummary = "Dipakai: {$appliedPromo->code}";
                                } elseif ($appliedVoucher?->reward) {
                                    $firstOptionSummary = "Dipakai: {$appliedVoucher->reward->name}";
                                } else {
                                    $firstOptionSummary = "Pilih Promo / Voucher Reward ({$activePromosCount} tersedia)";
                                }
                            @endphp
                            <div id="discount-dropdown-wrapper" class="relative pt-0.5">
                                <button type="button"
                                        id="discount-dropdown-trigger"
                                        aria-expanded="false"
                                        class="w-full rounded-lg border border-outline-soft bg-white hover:border-secondary px-3 py-2.5 flex items-center justify-between gap-2 text-left transition-colors cursor-pointer">
                                    <span class="inline-flex items-center gap-2 min-w-0">
                                        <span class="material-symbols-outlined text-[16px] text-secondary shrink-0">sell</span>
                                        <span id="discount-dropdown-label" class="text-xs font-medium text-primary-dark truncate">
                                            {{ $firstOptionSummary }}
                                        </span>
                                    </span>
                                    <span id="discount-dropdown-chevron" class="material-symbols-outlined text-[18px] text-on-surface-muted transition-transform duration-150 shrink-0">
                                        expand_more
                                    </span>
                                </button>

                                <div id="discount-dropdown-menu"
                                     class="hidden mt-1.5 rounded-xl border border-outline-soft bg-white shadow-lg max-h-56 overflow-y-auto divide-y divide-outline-soft/30">
                                    @if (($availableVouchers ?? collect())->isNotEmpty())
                                        <div class="px-3 py-1.5 bg-secondary-soft/70 text-[10px] font-bold uppercase tracking-wider text-secondary">
                                            Voucher Reward Saya (Loyalty)
                                        </div>
                                        @foreach ($availableVouchers as $voucher)
                                            @php
                                                $vReward = $voucher->reward;
                                                $isVSelected = $appliedVoucher && $appliedVoucher->id === $voucher->id;
                                            @endphp
                                            <button type="button"
                                                    data-discount-source="voucher"
                                                    data-reward-redemption-id="{{ $voucher->id }}"
                                                    data-promo-code=""
                                                    data-option-title="{{ $vReward->name }}"
                                                    class="discount-option-btn w-full text-left px-3 py-2.5 flex items-center justify-between gap-2 transition-colors cursor-pointer {{ $isVSelected ? 'bg-secondary-soft' : 'bg-white hover:bg-secondary-soft/40' }}">
                                                <div class="min-w-0 space-y-0.5">
                                                    <div class="flex flex-wrap items-center gap-1.5">
                                                        <span class="text-xs font-semibold text-primary-dark truncate">{{ $vReward->name }}</span>
                                                        <span class="px-1.5 py-0.5 rounded bg-secondary-pill text-[10px] font-semibold text-secondary">
                                                            {{ $vReward->discountLabel() }}
                                                        </span>
                                                    </div>
                                                    <p class="text-[11px] text-on-surface-muted truncate">
                                                        Voucher Loyalty Card • Tanpa minimum belanja
                                                    </p>
                                                </div>
                                                <span class="discount-option-status shrink-0 text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $isVSelected ? 'bg-primary text-white' : 'bg-secondary-pill text-primary-dark' }}">
                                                    {{ $isVSelected ? 'Dipakai' : 'Pilih' }}
                                                </span>
                                            </button>
                                        @endforeach
                                    @endif

                                    @if (($activePromotions ?? collect())->isNotEmpty())
                                        <div class="px-3 py-1.5 bg-secondary-soft/70 text-[10px] font-bold uppercase tracking-wider text-secondary">
                                            Promo &amp; Diskon Toko
                                        </div>
                                        @foreach ($activePromotions as $promo)
                                            @php
                                                $isSelected = $appliedPromo && $appliedPromo->id === $promo->id;
                                                $minOrder = (float) $promo->minimum_order;
                                                $isEligible = $totals['subtotal'] >= $minOrder;
                                                $discountBadge = $promo->discount_type === 'percentage'
                                                    ? 'Diskon ' . rtrim(rtrim(number_format((float) $promo->discount_value, 2, '.', ''), '0'), '.') . '%'
                                                    : 'Potongan Rp ' . number_format((float) $promo->discount_value, 0, ',', '.');
                                            @endphp
                                            <button type="button"
                                                    data-discount-source="promo"
                                                    data-promo-code="{{ $promo->code }}"
                                                    data-reward-redemption-id=""
                                                    data-min-order="{{ $minOrder }}"
                                                    data-option-title="{{ $promo->code }}"
                                                    class="discount-option-btn w-full text-left px-3 py-2.5 flex items-center justify-between gap-2 transition-colors cursor-pointer {{ $isSelected ? 'bg-secondary-soft' : 'bg-white hover:bg-secondary-soft/40' }}">
                                                <div class="min-w-0 space-y-0.5">
                                                    <div class="flex flex-wrap items-center gap-1.5">
                                                        <span class="font-mono text-[11px] font-bold text-primary-dark">{{ $promo->code }}</span>
                                                        <span class="px-1.5 py-0.5 rounded bg-secondary-pill text-[10px] font-semibold text-secondary">
                                                            {{ $discountBadge }}
                                                        </span>
                                                    </div>
                                                    <p class="text-[11px] text-on-surface-muted truncate">
                                                        {{ $promo->name }} • {{ $minOrder > 0 ? 'Min. Rp ' . number_format($minOrder, 0, ',', '.') : 'Tanpa minimum belanja' }}
                                                    </p>
                                                </div>
                                                <span class="discount-option-status shrink-0 text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $isSelected ? 'bg-primary text-white' : ($isEligible ? 'bg-secondary-pill text-primary-dark' : 'bg-stone-100 text-on-surface-muted') }}">
                                                    @if ($isSelected)
                                                        Dipakai
                                                    @elseif ($isEligible)
                                                        Pilih
                                                    @else
                                                        Min. Rp {{ number_format($minOrder, 0, ',', '.') }}
                                                    @endif
                                                </span>
                                            </button>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        @endif

                        <p class="text-[10px] text-on-surface-muted">
                            * Setiap transaksi checkout dapat menggunakan <strong>1 kode promo</strong> atau <strong>1 voucher reward</strong>.
                        </p>

                        <div class="rounded-lg bg-secondary-soft/60 border border-outline-soft/40 p-3 flex items-start gap-2.5 text-[11px] text-on-surface-muted">
                            <span class="material-symbols-outlined text-[16px] text-secondary shrink-0">stars</span>
                            <div class="space-y-1 flex-1">
                                @if ($loyaltySettings->is_active ?? true)
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-semibold text-primary-dark">Estimasi Poin Loyalty</span>
                                        <span id="summary-estimated-points" class="inline-flex items-center px-2 py-0.5 rounded-full bg-secondary-light text-primary font-bold text-[11px]">
                                            +{{ number_format($estimatedPoints ?? 0, 0, ',', '.') }} Poin
                                        </span>
                                    </div>
                                    <p>
                                        Dihitung <strong class="text-primary-dark">{{ $loyaltySettings->points_earned ?? 1 }} poin per kelipatan Rp {{ number_format($loyaltySettings->minimum_purchase ?? 10000, 0, ',', '.') }}</strong> dari subtotal setelah diskon (belum termasuk PPN 11%). Poin otomatis masuk ke <strong class="text-primary-dark">Loyalty Card</strong> saat pesanan berstatus <strong class="text-primary-dark">Selesai</strong>.
                                    </p>
                                @else
                                    <p>
                                        Penukaran poin <strong class="text-primary-dark">OVEnoma Rewards</strong> dilakukan pada modul Loyalty Card. Program penambahan poin belanja sedang dijeda sementara.
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Price Calculations -->
                    <div class="py-4 space-y-2 border-b border-outline-soft/30 text-[13px]">
                        <div class="flex items-center justify-between">
                            <span class="text-on-surface-muted" id="summary-subtotal-label">Subtotal Produk ({{ $totalQuantity }} item)</span>
                            <span class="font-medium text-primary-dark" id="summary-subtotal">Rp {{ number_format($totals['subtotal'], 0, ',', '.') }}</span>
                        </div>

                        <div id="summary-discount-row" class="{{ $totals['discount_amount'] > 0 ? 'flex' : 'hidden' }} items-center justify-between text-secondary">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[14px]">sell</span>
                                <span id="summary-discount-label">
                                    @if ($appliedVoucher?->reward)
                                        Voucher Loyalty ({{ $appliedVoucher->reward->name }})
                                    @else
                                        Diskon Kupon Promo ({{ $appliedPromo?->code }})
                                    @endif
                                </span>
                            </span>
                            <span class="font-semibold" id="summary-discount">-Rp {{ number_format($totals['discount_amount'], 0, ',', '.') }}</span>
                        </div>

                        <div class="flex items-center justify-between pt-1 border-t border-outline-soft/20">
                            <span class="text-on-surface-muted">Subtotal Setelah Diskon</span>
                            <span class="font-medium text-primary-dark" id="summary-net-subtotal">Rp {{ number_format($totals['net_subtotal'], 0, ',', '.') }}</span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-on-surface-muted">PPN (11%)</span>
                            <span class="font-medium text-primary-dark" id="summary-tax">Rp {{ number_format($totals['tax_amount'], 0, ',', '.') }}</span>
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-on-surface-muted">Biaya Pengambilan (Pick-up)</span>
                            <span class="text-xs font-semibold text-secondary uppercase">GRATIS <span class="text-on-surface-muted font-normal lowercase">(Rp 0)</span></span>
                        </div>
                    </div>

                    <!-- Grand Total & CTA -->
                    <div class="pt-4 space-y-5">
                        <div class="flex items-end justify-between gap-4">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider text-on-surface-muted">TOTAL PEMBAYARAN</p>
                                <p class="text-[11px] text-secondary">Sudah termasuk PPN 11% &amp; kemasan oven</p>
                            </div>
                            <div class="text-right">
                                <span class="text-base font-semibold text-secondary">Rp</span>
                                <span class="font-serif text-[26px] font-bold text-primary-dark" id="summary-total">
                                    {{ number_format($totals['total_amount'], 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <button type="submit"
                                @if ($pickupSlots->isEmpty()) disabled @endif
                                class="w-full py-3.5 px-6 rounded-full bg-primary hover:bg-primary-dark disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-bold tracking-wide shadow-md transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">qr_code_2</span>
                            <span>Buat Pesanan &amp; Lanjut ke Pembayaran QRIS</span>
                        </button>
                    </div>
                </div>

                <!-- Safe Transaction Guarantee Note -->
                <div class="bg-secondary-soft rounded-xl p-4 flex items-center gap-3 border border-outline-soft/30">
                    <span class="material-symbols-outlined text-secondary text-[22px] shrink-0">verified_user</span>
                    <p class="text-xs text-on-surface-muted leading-relaxed">
                        Stok produk dan kuota jam pengambilan akan diamankan selama <strong class="text-primary-dark">15 menit</strong> saat QRIS dibuat.
                    </p>
                </div>
            </div>
        </form>
    @endif
</main>

<script>
    (function () {
        const promoInput = document.getElementById('promo-code-input');
        const rewardRedemptionInput = document.getElementById('reward-redemption-input');
        const applyBtn = document.getElementById('apply-promo-btn');
        const clearBtn = document.getElementById('clear-promo-btn');
        const feedbackEl = document.getElementById('promo-feedback');
        const activeBadge = document.getElementById('active-promo-badge');
        const activeCodeText = document.getElementById('active-promo-code-text');
        const activeDescText = document.getElementById('active-promo-desc-text');
        const dropdownWrapper = document.getElementById('discount-dropdown-wrapper');
        const dropdownTrigger = document.getElementById('discount-dropdown-trigger');
        const dropdownMenu = document.getElementById('discount-dropdown-menu');
        const dropdownLabel = document.getElementById('discount-dropdown-label');
        const dropdownChevron = document.getElementById('discount-dropdown-chevron');
        const totalAvailableOptions = {{ (int) $activePromosCount }};

        const setDropdownOpen = (open) => {
            if (!dropdownMenu || !dropdownTrigger) return;
            dropdownMenu.classList.toggle('hidden', !open);
            dropdownTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            dropdownChevron?.classList.toggle('rotate-180', open);
        };

        dropdownTrigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            const isCurrentlyOpen = !dropdownMenu.classList.contains('hidden');
            setDropdownOpen(!isCurrentlyOpen);
        });

        document.addEventListener('click', (e) => {
            if (dropdownWrapper && !dropdownWrapper.contains(e.target)) {
                setDropdownOpen(false);
            }
        });

        const formatIdr = (num) => Math.round(num).toLocaleString('id-ID');

        const updateSummaryUi = (totals, promoCode = null, estimatedPoints = null, discountSource = null, rewardRedemptionId = null) => {
            document.getElementById('summary-subtotal').textContent = 'Rp ' + formatIdr(totals.subtotal);
            document.getElementById('summary-net-subtotal').textContent = 'Rp ' + formatIdr(totals.net_subtotal);
            document.getElementById('summary-tax').textContent = 'Rp ' + formatIdr(totals.tax_amount);
            document.getElementById('summary-total').textContent = formatIdr(totals.total_amount);

            const pointsEl = document.getElementById('summary-estimated-points');
            if (pointsEl && estimatedPoints !== null && estimatedPoints !== undefined) {
                pointsEl.textContent = '+' + formatIdr(estimatedPoints) + ' Poin';
            }

            const discountRow = document.getElementById('summary-discount-row');
            if (totals.discount_amount > 0 && promoCode) {
                discountRow.classList.remove('hidden');
                discountRow.classList.add('flex');
                document.getElementById('summary-discount-label').textContent = discountSource === 'voucher'
                    ? `Voucher Loyalty (${promoCode})`
                    : `Diskon Kupon Promo (${promoCode})`;
                document.getElementById('summary-discount').textContent = '-Rp ' + formatIdr(totals.discount_amount);
                if (dropdownLabel) {
                    dropdownLabel.textContent = `Dipakai: ${promoCode}`;
                }
            } else {
                discountRow.classList.add('hidden');
                discountRow.classList.remove('flex');
                if (dropdownLabel) {
                    dropdownLabel.textContent = `Pilih Promo / Voucher Reward (${totalAvailableOptions} tersedia)`;
                }
            }

            document.querySelectorAll('.discount-option-btn').forEach((btn) => {
                const source = btn.dataset.discountSource;
                const code = btn.dataset.promoCode || '';
                const vId = btn.dataset.rewardRedemptionId || '';
                const minOrder = parseFloat(btn.dataset.minOrder || '0');
                const isSelected = totals.discount_amount > 0 && (
                    (source === 'voucher' && discountSource === 'voucher' && String(rewardRedemptionId || '') === vId) ||
                    (source === 'promo' && discountSource === 'promo' && promoCode === code)
                );
                const isEligible = source === 'voucher' ? true : (totals.subtotal >= minOrder);
                const statusEl = btn.querySelector('.discount-option-status');

                btn.classList.toggle('bg-secondary-soft', !!isSelected);
                btn.classList.toggle('bg-white', !isSelected);

                if (statusEl) {
                    statusEl.classList.remove('bg-primary', 'text-white', 'bg-secondary-pill', 'text-primary-dark', 'bg-stone-100', 'text-on-surface-muted');
                    if (isSelected) {
                        statusEl.textContent = 'Dipakai';
                        statusEl.classList.add('bg-primary', 'text-white');
                    } else if (isEligible) {
                        statusEl.textContent = 'Pilih';
                        statusEl.classList.add('bg-secondary-pill', 'text-primary-dark');
                    } else {
                        statusEl.textContent = 'Min. Rp ' + formatIdr(minOrder);
                        statusEl.classList.add('bg-stone-100', 'text-on-surface-muted');
                    }
                }
            });
        };

        const runDiscountPreview = async ({ promoCode = '', rewardRedemptionId = '' } = {}) => {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
            const mode = @json($mode);
            const productId = @json($directProduct?->id);
            const qtyInput = document.getElementById('direct-qty-input');
            const quantity = qtyInput ? parseInt(qtyInput.value || '1', 10) : 1;

            try {
                const res = await fetch(@json(route('checkout.promo-preview')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({
                        promo_code: promoCode,
                        reward_redemption_id: rewardRedemptionId || null,
                        mode: mode,
                        product_id: productId,
                        quantity: quantity,
                    }),
                });

                const data = await res.json();
                if (data.totals) {
                    updateSummaryUi(
                        data.totals,
                        data.valid && !data.cleared ? data.code : null,
                        data.estimated_points,
                        data.discount_source || null,
                        data.reward_redemption_id || null
                    );
                }

                if (!res.ok || !data.valid) {
                    feedbackEl.textContent = data.message || 'Promo atau voucher tidak valid.';
                    feedbackEl.classList.remove('hidden');
                    activeBadge.classList.add('hidden');
                    activeBadge.classList.remove('flex');
                    if (rewardRedemptionInput && rewardRedemptionId) {
                        rewardRedemptionInput.value = '';
                    }
                    return;
                }

                feedbackEl.classList.add('hidden');
                if (data.cleared) {
                    activeBadge.classList.add('hidden');
                    activeBadge.classList.remove('flex');
                    if (promoInput) promoInput.value = '';
                    if (rewardRedemptionInput) rewardRedemptionInput.value = '';
                } else if (data.discount_source === 'voucher') {
                    if (promoInput) promoInput.value = '';
                    if (rewardRedemptionInput) rewardRedemptionInput.value = String(data.reward_redemption_id || '');
                    activeCodeText.textContent = data.code;
                    activeDescText.textContent = `(${data.discount_label} • Potongan Rp ${formatIdr(data.totals.discount_amount)})`;
                    activeBadge.classList.remove('hidden');
                    activeBadge.classList.add('flex');
                } else {
                    if (rewardRedemptionInput) rewardRedemptionInput.value = '';
                    if (promoInput) promoInput.value = data.code;
                    activeCodeText.textContent = data.code;
                    activeDescText.textContent = `(${data.discount_label} • Potongan Rp ${formatIdr(data.totals.discount_amount)})`;
                    activeBadge.classList.remove('hidden');
                    activeBadge.classList.add('flex');
                }
            } catch (err) {
                feedbackEl.textContent = 'Gagal memverifikasi promo atau voucher.';
                feedbackEl.classList.remove('hidden');
            }
        };

        if (applyBtn) {
            applyBtn.addEventListener('click', () => {
                if (rewardRedemptionInput) rewardRedemptionInput.value = '';
                runDiscountPreview({ promoCode: promoInput.value, rewardRedemptionId: '' });
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', () => runDiscountPreview({ promoCode: '', rewardRedemptionId: '' }));
        }

        document.querySelectorAll('.discount-option-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                const source = btn.dataset.discountSource;
                const code = btn.dataset.promoCode || '';
                const vId = btn.dataset.rewardRedemptionId || '';
                const isSamePromo = source === 'promo' && promoInput && promoInput.value.trim().toUpperCase() === code.toUpperCase() && !(rewardRedemptionInput && rewardRedemptionInput.value);
                const isSameVoucher = source === 'voucher' && rewardRedemptionInput && rewardRedemptionInput.value === vId;

                setDropdownOpen(false);

                if (isSamePromo || isSameVoucher) {
                    runDiscountPreview({ promoCode: '', rewardRedemptionId: '' });
                    return;
                }

                if (source === 'voucher') {
                    runDiscountPreview({ promoCode: '', rewardRedemptionId: vId });
                } else {
                    runDiscountPreview({ promoCode: code, rewardRedemptionId: '' });
                }
            });
        });

        // Direct Buy Quantity Stepper
        const qtyInput = document.getElementById('direct-qty-input');
        const qtyDisplay = document.getElementById('qty-display');
        const qtyDec = document.getElementById('qty-dec');
        const qtyInc = document.getElementById('qty-inc');
        @if ($mode === 'direct' && $directProduct)
            const unitPrice = {{ (float) $directProduct->price }};
            const maxStock = {{ max(1, (int) ($items->first()['available_stock'] ?? 1)) }};
            const productId = {{ $directProduct->id }};

            const syncDirectQty = (newQty) => {
                const clamped = Math.max(1, Math.min(maxStock, newQty));
                qtyInput.value = clamped;
                qtyDisplay.textContent = clamped;
                document.getElementById(`item-qty-label-${productId}`).textContent = `${clamped} × Rp ${formatIdr(unitPrice)}`;
                document.getElementById(`item-subtotal-${productId}`).textContent = `Rp ${formatIdr(unitPrice * clamped)}`;
                document.getElementById('summary-subtotal-label').textContent = `Subtotal Produk (${clamped} item)`;
                runDiscountPreview({
                    promoCode: promoInput ? promoInput.value : '',
                    rewardRedemptionId: rewardRedemptionInput ? rewardRedemptionInput.value : '',
                });
            };

            qtyDec?.addEventListener('click', () => syncDirectQty(parseInt(qtyInput.value, 10) - 1));
            qtyInc?.addEventListener('click', () => syncDirectQty(parseInt(qtyInput.value, 10) + 1));
        @endif

        // Sync active highlight (#FEF1EA background + border) when changing pickup slot
        const slotRadios = document.querySelectorAll('input[name="pickup_slot_id"]');
        const activeClasses = ['border-secondary', 'bg-secondary-soft', 'shadow-xs'];
        const inactiveClasses = ['border-outline-soft/50', 'bg-white', 'hover:border-secondary/60'];

        const syncPickupSlotCards = () => {
            slotRadios.forEach((radio) => {
                const card = radio.closest('.pickup-slot-card');
                if (!card) return;
                if (radio.checked) {
                    card.classList.remove(...inactiveClasses);
                    card.classList.add(...activeClasses);
                } else {
                    card.classList.remove(...activeClasses);
                    card.classList.add(...inactiveClasses);
                }
            });
        };

        slotRadios.forEach((radio) => radio.addEventListener('change', syncPickupSlotCards));
        syncPickupSlotCards();
    })();
</script>
@include('checkout.partials.customer_footer')
</body>
</html>
