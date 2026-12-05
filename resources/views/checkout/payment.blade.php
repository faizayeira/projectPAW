<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>OVEnoma - Terminal Pembayaran QRIS ({{ $order->order_number }})</title>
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
<header class="sticky top-0 z-50 bg-[#FAF6EF]/95 backdrop-blur-md border-b border-outline-soft">
    <div class="max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 h-20 flex items-center justify-between">
        <a class="group flex items-center gap-3" href="{{ route('home') }}">
            <div class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-[#FAF6EF] font-serif font-bold text-xl tracking-wider transition-transform duration-300 group-hover:scale-105">O</div>
            <div class="flex flex-col">
                <span class="font-serif font-bold text-2xl text-primary tracking-tight leading-none">OVEnoma</span>
                <span class="text-[10px] uppercase tracking-[0.2em] text-secondary font-semibold mt-0.5">Artisan Bakehouse</span>
            </div>
        </a>

        <div class="flex items-center gap-2 text-xs font-semibold text-secondary">
            <span class="w-5 h-5 rounded-full bg-secondary text-white text-[10px] font-bold flex items-center justify-center">2</span>
            <span class="uppercase tracking-wider">Pembayaran QRIS</span>
        </div>
    </div>
</header>

<main class="flex-1 w-full max-w-[1440px] mx-auto px-5 sm:px-10 lg:px-16 pt-8 pb-16">
    <!-- Breadcrumb -->
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6">
        <nav class="flex items-center gap-2 text-xs font-semibold text-on-surface-muted">
            <a href="{{ route('home') }}" class="hover:text-primary-dark">Home</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span>Checkout</span>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-primary-dark">Pembayaran QRIS #{{ $order->order_number }}</span>
        </nav>
        <span class="text-xs font-semibold text-secondary uppercase tracking-wider">Langkah Terakhir</span>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('status_info'))
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            {{ session('status_info') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if (in_array($order->order_status, ['expired', 'cancelled'], true))
        <div class="max-w-xl mx-auto bg-white rounded-xl border border-outline-soft/30 p-8 text-center shadow-xs space-y-4">
            <div class="w-14 h-14 mx-auto rounded-full bg-red-50 text-[#BA1A1A] flex items-center justify-center">
                <span class="material-symbols-outlined text-[30px]">timer_off</span>
            </div>
            <h1 class="font-serif text-2xl font-bold text-primary-dark">
                {{ $order->order_status === 'expired' ? 'Batas Waktu Pembayaran Berakhir' : 'Pesanan Dibatalkan' }}
            </h1>
            <p class="text-sm text-on-surface-muted">
                Pesanan <strong>#{{ $order->order_number }}</strong> telah melewati batas waktu pembayaran QRIS dan reservasi stok produk sudah dilepaskan kembali.
            </p>
            <div class="pt-2">
                <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-primary text-white text-sm font-semibold hover:bg-primary-dark transition-colors">
                    <span>Belanja Kembali</span>
                    <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                </a>
            </div>
        </div>
    @else
        @php
            $qrSeed = hash('sha256', (string) ($order->payment?->qr_code ?? $order->order_number));
            $gridSize = 21;
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Order & Pickup Summary -->
            <div class="lg:col-span-6 space-y-6">
                <div class="bg-white rounded-xl p-6 shadow-xs border border-outline-soft/20 space-y-5">
                    <div class="flex items-center justify-between pb-4 border-b border-outline-soft/30">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-secondary">NOMOR PESANAN</p>
                            <h1 class="font-serif text-2xl font-bold text-primary-dark">#{{ $order->order_number }}</h1>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-accent-peach text-primary-dark text-xs font-semibold">
                            Menunggu Pembayaran
                        </span>
                    </div>

                    <div class="space-y-2 text-xs bg-secondary-soft rounded-lg p-4">
                        <div class="flex justify-between">
                            <span class="text-on-surface-muted">Pemesan</span>
                            <span class="font-semibold text-primary-dark">{{ $order->user->name }} ({{ $order->user->phone }})</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-on-surface-muted">Lokasi Pick-up</span>
                            <span class="font-semibold text-primary-dark">Bakehouse Senopati</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-on-surface-muted">Jadwal Pick-up</span>
                            <span class="font-semibold text-primary-dark">
                                {{ $order->pickupSlot->pickup_date->translatedFormat('d M Y') }} • {{ $order->pickupSlot->formattedTimeRange() }}
                            </span>
                        </div>
                        @if ($order->notes)
                            <div class="pt-2 border-t border-outline-soft/30">
                                <span class="text-on-surface-muted block">Catatan:</span>
                                <span class="font-medium text-primary-dark">{{ $order->notes }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="space-y-3 border-b border-outline-soft/30 pb-4">
                        <h2 class="text-sm font-semibold text-primary-dark">Rincian Produk</h2>
                        @foreach ($order->items as $item)
                            <div class="flex items-center justify-between text-sm">
                                <div>
                                    <p class="font-medium text-primary-dark">{{ $item->product_name }}</p>
                                    <p class="text-xs text-on-surface-muted">{{ $item->quantity }} × Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                                </div>
                                <span class="font-semibold text-primary-dark">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-2 text-[13px]">
                        <div class="flex justify-between">
                            <span class="text-on-surface-muted">Subtotal Produk</span>
                            <span class="font-medium text-primary-dark">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if ($order->discount_amount > 0)
                            <div class="flex justify-between text-secondary">
                                <span>Diskon Promo {{ $order->promotion ? "({$order->promotion->code})" : '' }}</span>
                                <span class="font-semibold">-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-on-surface-muted">Subtotal Setelah Diskon</span>
                                <span class="font-medium text-primary-dark">Rp {{ number_format($netSubtotal, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-on-surface-muted">PPN (11%)</span>
                            <span class="font-medium text-primary-dark">Rp {{ number_format($taxAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-on-surface-muted">Biaya Pick-up</span>
                            <span class="font-semibold text-secondary">GRATIS (Rp 0)</span>
                        </div>
                        <div class="flex justify-between items-baseline pt-3 border-t border-outline-soft/30">
                            <span class="text-xs font-bold uppercase tracking-wider text-on-surface-muted">TOTAL TAGIHAN</span>
                            <span class="font-serif text-2xl font-bold text-primary-dark">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: QRIS Interactive Payment Terminal Box -->
            <div class="lg:col-span-6 space-y-6">
                <div class="bg-white rounded-xl p-6 shadow-md border border-outline-soft/20 space-y-4">
                    <!-- QRIS Header -->
                    <div class="flex items-center justify-between pb-4 border-b border-outline-soft/30">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[2px] text-secondary">GERBANG PEMBAYARAN NASIONAL</p>
                            <h2 class="font-serif text-lg font-medium text-primary-dark">QRIS Instan &amp; Aman</h2>
                        </div>
                        <div class="px-3 py-1 rounded-full bg-secondary-pill flex items-center gap-1.5 text-[11px] font-bold">
                            <span class="text-primary-dark">QRIS</span>
                            <span class="text-outline-soft font-normal">|</span>
                            <span class="text-secondary">GPN</span>
                        </div>
                    </div>

                    <!-- Countdown Banner -->
                    <div class="bg-secondary-soft rounded-lg px-4 py-3 flex items-center justify-between">
                        <div class="flex items-center gap-2 text-xs font-medium text-on-surface">
                            <span class="material-symbols-outlined text-[18px] text-secondary">schedule</span>
                            <span>Batas Waktu Transaksi:</span>
                        </div>
                        <span id="qris-countdown" data-expires-at="{{ $order->expires_at->toIso8601String() }}"
                              class="text-base font-bold text-[#BA1A1A] tracking-wider">
                            --:--
                        </span>
                    </div>

                    <!-- QR Code Visual Card -->
                    <div class="rounded-xl border border-outline-soft/30 bg-white p-5 space-y-4 shadow-inner">
                        <div class="flex items-center justify-between pb-3 border-b border-outline-soft/20 text-[10px]">
                            <span class="font-medium text-on-surface-muted">NMID: ID1020039281092</span>
                            <span class="font-bold text-primary-dark">OVEnoma Artisan Bakehouse</span>
                        </div>

                        <div class="flex justify-center">
                            <div class="bg-white p-3 rounded-lg border border-outline-soft/30 shadow-xs">
                                <svg id="qris-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 210 210" width="208" height="208" class="block">
                                    <rect width="210" height="210" fill="#FFFFFF"/>
                                    @for ($r = 0; $r < $gridSize; $r++)
                                        @for ($c = 0; $c < $gridSize; $c++)
                                            @php
                                                $inTopLeft = $r < 7 && $c < 7;
                                                $inTopRight = $r < 7 && $c >= $gridSize - 7;
                                                $inBottomLeft = $r >= $gridSize - 7 && $c < 7;
                                                $inCenter = $r >= 8 && $r <= 12 && $c >= 8 && $c <= 12;
                                                $draw = false;
                                                if ($inTopLeft || $inTopRight || $inBottomLeft) {
                                                    $lr = $r >= $gridSize - 7 ? $r - ($gridSize - 7) : $r;
                                                    $lc = $c >= $gridSize - 7 ? $c - ($gridSize - 7) : $c;
                                                    $draw = ($lr === 0 || $lr === 6 || $lc === 0 || $lc === 6 || ($lr >= 2 && $lr <= 4 && $lc >= 2 && $lc <= 4));
                                                } elseif (! $inCenter) {
                                                    $idx = ($r * $gridSize + $c) % strlen($qrSeed);
                                                    $draw = hexdec($qrSeed[$idx]) >= 7;
                                                }
                                            @endphp
                                            @if ($draw)
                                                <rect x="{{ $c * 10 }}" y="{{ $r * 10 }}" width="9.2" height="9.2" rx="1.5" fill="#311B0F"/>
                                            @endif
                                        @endfor
                                    @endfor
                                    <circle cx="105" cy="105" r="18" fill="#A9784F"/>
                                    <text x="105" y="111" text-anchor="middle" font-family="Playfair Display, serif" font-size="16" font-weight="bold" fill="#FAF6EF">O</text>
                                </svg>
                            </div>
                        </div>

                        <div class="flex justify-center">
                            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-secondary-pill">
                                <span class="text-xs text-on-surface-muted">Nominal Tepat:</span>
                                <span class="text-base font-bold text-primary-dark">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Supported Wallets -->
                    <div class="pt-2 border-t border-outline-soft/30 text-center space-y-2">
                        <p class="text-[11px] text-on-surface-muted">Didukung oleh seluruh mobile banking &amp; dompet digital:</p>
                        <div class="flex flex-wrap justify-center gap-1.5 text-[11px] font-semibold text-primary-dark">
                            @foreach (['BCA', 'Mandiri', 'BRI', 'BNI', 'GoPay', 'OVO', 'DANA', 'ShopeePay'] as $wallet)
                                <span class="px-2.5 py-0.5 rounded bg-secondary-pill">{{ $wallet }}</span>
                            @endforeach
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-2.5 pt-2">
                        <form action="{{ route('checkout.payment.confirm', $order) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-3.5 px-6 rounded-full bg-primary hover:bg-primary-dark text-white text-sm font-bold tracking-wide shadow-md transition-all flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-[18px]">check_circle</span>
                                <span>Konfirmasi &amp; Selesaikan Pembayaran</span>
                            </button>
                        </form>

                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('checkout.payment.status', $order) }}"
                               class="py-2.5 px-4 rounded-full bg-secondary-pill hover:bg-accent-peach text-xs font-semibold text-primary-dark transition-colors flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-[15px]">refresh</span>
                                <span>Cek Status QRIS</span>
                            </a>
                            <button type="button" id="download-qr-btn"
                                    class="py-2.5 px-4 rounded-full bg-secondary-pill hover:bg-accent-peach text-xs font-semibold text-primary-dark transition-colors flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-[15px]">download</span>
                                <span>Unduh Kode QR</span>
                            </button>
                        </div>
                    </div>

                    <!-- 4 Langkah Cepat Pembayaran -->
                    <div class="pt-4 border-t border-outline-soft/30 space-y-2.5">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-primary-dark">4 LANGKAH CEPAT PEMBAYARAN:</h3>
                        <ol class="space-y-2 text-xs text-on-surface-muted">
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-secondary-pill text-primary-dark text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                <span>Buka aplikasi m-Banking (BCA, Livin', dll) atau e-Wallet (GoPay, OVO, ShopeePay).</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-secondary-pill text-primary-dark text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                <span>Pilih menu <strong class="text-primary-dark">Bayar / QRIS</strong>, lalu arahkan kamera ke kode QR di atas.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-secondary-pill text-primary-dark text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                <span>Pastikan nama merchant tertera <strong class="text-primary-dark">OVEnoma Artisan Bakehouse</strong> dengan nominal pas <strong class="text-primary-dark">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-4 h-4 rounded-full bg-secondary-pill text-primary-dark text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">4</span>
                                <span>Masukkan PIN Anda. Setelah berhasil, klik tombol konfirmasi di atas untuk memproses pemanggangan.</span>
                            </li>
                        </ol>
                    </div>
                </div>

                <div class="bg-secondary-soft rounded-xl p-4 flex items-center gap-3 border border-outline-soft/30">
                    <span class="material-symbols-outlined text-secondary text-[22px] shrink-0">lock</span>
                    <p class="text-xs text-on-surface-muted leading-relaxed">
                        Data transaksi dienkripsi standar Bank Indonesia. Status pesanan diperbarui otomatis setelah pembayaran diverifikasi.
                    </p>
                </div>
            </div>
        </div>

        <script>
            (function () {
                const countdownEl = document.getElementById('qris-countdown');
                if (countdownEl) {
                    const expiresAt = new Date(countdownEl.dataset.expiresAt).getTime();
                    const tick = () => {
                        const diff = Math.max(0, Math.floor((expiresAt - Date.now()) / 1000));
                        const mins = String(Math.floor(diff / 60)).padStart(2, '0');
                        const secs = String(diff % 60).padStart(2, '0');
                        countdownEl.textContent = `${mins}:${secs}`;
                        if (diff === 0) {
                            clearInterval(timer);
                            window.location.href = @json(route('checkout.payment.status', $order));
                        }
                    };
                    tick();
                    const timer = setInterval(tick, 1000);
                }

                const downloadBtn = document.getElementById('download-qr-btn');
                const qrSvg = document.getElementById('qris-svg');
                if (downloadBtn && qrSvg) {
                    downloadBtn.addEventListener('click', () => {
                        const serializer = new XMLSerializer();
                        const svgBlob = new Blob([serializer.serializeToString(qrSvg)], { type: 'image/svg+xml;charset=utf-8' });
                        const url = URL.createObjectURL(svgBlob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = 'QRIS-{{ $order->order_number }}.svg';
                        document.body.appendChild(a);
                        a.click();
                        a.remove();
                        URL.revokeObjectURL(url);
                    });
                }
            })();
        </script>
    @endif
</main>
@include('checkout.partials.customer_footer')
</body>
</html>
