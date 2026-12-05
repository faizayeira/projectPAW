<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>OVEnoma Admin - Detail Pesanan #{{ $order->order_number }}</title>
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
    $statusLabel = match ($order->order_status) {
        'pending_payment' => 'Menunggu Pembayaran QRIS',
        'paid' => 'Dibayar (Menunggu Dipanggang)',
        'processing' => 'Sedang Dipanggang (Baking)',
        'ready_for_pickup' => 'Siap Diambil di Toko',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'expired' => 'Kedaluwarsa',
        default => ucfirst($order->order_status),
    };

    $actionLabels = [
        'paid' => ['label' => 'Verifikasi Pembayaran QRIS', 'style' => 'bg-secondary text-white hover:bg-primary'],
        'processing' => ['label' => 'Pindah ke Dipanggang (Baking)', 'style' => 'bg-primary text-white hover:bg-primary-dark'],
        'ready_for_pickup' => ['label' => 'Tandai Siap Diambil', 'style' => 'bg-emerald-700 text-white hover:bg-emerald-800'],
        'completed' => ['label' => 'Selesaikan Pesanan', 'style' => 'bg-primary-dark text-white hover:bg-black'],
        'cancelled' => ['label' => 'Batalkan Pesanan', 'style' => 'bg-white border border-red-300 text-red-700 hover:bg-red-50'],
    ];
@endphp

<header class="bg-white border-b border-outline-soft/30 px-6 sm:px-10 py-4 flex items-center justify-between print:hidden">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-secondary hover:text-primary-dark">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Kembali ke Manajemen Pesanan</span>
        </a>
    </div>
    <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-secondary-pill text-xs font-semibold text-primary-dark hover:bg-accent-peach">
        <span class="material-symbols-outlined text-[16px]">print</span>
        <span>Cetak Slip Dapur</span>
    </button>
</header>

<main class="max-w-5xl mx-auto p-6 sm:p-8 space-y-6">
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

    <div class="bg-white rounded-xl border border-outline-soft/30 p-6 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-secondary">DETAIL PESANAN ADMIN</p>
            <h1 class="font-serif text-3xl font-bold text-primary-dark">#{{ $order->order_number }}</h1>
            <p class="text-xs text-on-surface-muted mt-1">Diterima pada {{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
        </div>
        <div class="text-right">
            <span class="inline-block px-3.5 py-1.5 rounded-full bg-accent-peach text-primary-dark text-xs font-bold">
                {{ $statusLabel }}
            </span>
            <p class="text-xs text-on-surface-muted mt-1.5 uppercase">
                Metode: {{ $order->payment?->payment_method ?? 'QRIS' }} ({{ strtoupper($order->payment?->status ?? 'pending') }})
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 space-y-6">
            <!-- Items & Totals -->
            <div class="bg-white rounded-xl border border-outline-soft/30 p-6 shadow-xs space-y-4">
                <h2 class="font-serif text-xl font-semibold text-primary-dark">Rincian Item Pesanan</h2>
                <div class="divide-y divide-secondary-pill">
                    @foreach ($order->items as $item)
                        <div class="py-3 flex items-center justify-between gap-4 text-sm">
                            <div>
                                <p class="font-semibold text-primary-dark">{{ $item->product_name }}</p>
                                <p class="text-xs text-on-surface-muted">Rp {{ number_format($item->unit_price, 0, ',', '.') }} × {{ $item->quantity }}</p>
                            </div>
                            <span class="font-bold text-primary-dark">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                @if ($order->notes)
                    <div class="rounded-lg bg-secondary-soft p-3.5 text-xs">
                        <span class="font-bold text-secondary uppercase">Catatan Khusus Pelanggan:</span>
                        <p class="text-primary-dark mt-1">“{{ $order->notes }}”</p>
                    </div>
                @endif

                <div class="pt-4 border-t border-outline-soft/30 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-on-surface-muted">Subtotal Produk</span>
                        <span class="font-medium text-primary-dark">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if ($order->discount_amount > 0)
                        <div class="flex justify-between text-secondary">
                            <span>Diskon Promo {{ $order->promotion ? "({$order->promotion->code})" : '' }}</span>
                            <span class="font-semibold">-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-on-surface-muted">PPN (11%)</span>
                        <span class="font-medium text-primary-dark">Rp {{ number_format($taxAmount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-secondary-pill text-base font-bold text-primary-dark">
                        <span>Total Pembayaran</span>
                        <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- History & Refunds -->
            <div class="bg-white rounded-xl border border-outline-soft/30 p-6 shadow-xs space-y-4">
                <h2 class="font-serif text-lg font-semibold text-primary-dark">Riwayat Status Pesanan</h2>
                <div class="space-y-3 text-xs">
                    @foreach ($order->statusHistories as $history)
                        <div class="flex items-start justify-between gap-4 pb-3 border-b border-secondary-pill last:border-0 last:pb-0">
                            <div>
                                <p class="font-semibold text-primary-dark">
                                    {{ $history->old_status ? "{$history->old_status} → {$history->new_status}" : $history->new_status }}
                                </p>
                                <p class="text-on-surface-muted mt-0.5">{{ $history->note }}</p>
                                @if ($history->changedBy)
                                    <p class="text-[11px] text-secondary mt-0.5">Oleh: {{ $history->changedBy->name }}</p>
                                @endif
                            </div>
                            <span class="text-on-surface-muted shrink-0">{{ $history->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                    @endforeach
                </div>

                @if ($order->refunds->isNotEmpty())
                    <div class="pt-4 border-t border-outline-soft/30 space-y-2">
                        <p class="text-xs font-bold uppercase text-red-700">Catatan Refund</p>
                        @foreach ($order->refunds as $refund)
                            <div class="rounded-lg bg-red-50 p-3 text-xs text-red-900">
                                <p class="font-semibold">Rp {{ number_format($refund->amount, 0, ',', '.') }} ({{ strtoupper($refund->status) }})</p>
                                <p class="mt-0.5">{{ $refund->reason }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="lg:col-span-5 space-y-6">
            <!-- Customer & Pickup Card -->
            <div class="bg-white rounded-xl border border-outline-soft/30 p-6 shadow-xs space-y-4 text-xs">
                <h2 class="font-serif text-lg font-semibold text-primary-dark">Informasi Pelanggan &amp; Pick-up</h2>
                <div class="space-y-2">
                    <p><span class="text-on-surface-muted">Nama:</span> <strong class="text-primary-dark">{{ $order->user->name }}</strong></p>
                    <p><span class="text-on-surface-muted">WhatsApp / HP:</span> <strong class="text-primary-dark">{{ $order->user->phone }}</strong></p>
                    <p><span class="text-on-surface-muted">Email:</span> <strong class="text-primary-dark">{{ $order->user->email }}</strong></p>
                </div>
                <div class="pt-3 border-t border-secondary-pill space-y-1">
                    <p class="font-bold text-secondary uppercase text-[10px]">Jadwal Pick-up Toko</p>
                    <p class="font-semibold text-primary-dark text-sm">
                        {{ $order->pickupSlot->pickup_date->translatedFormat('d M Y') }} • {{ $order->pickupSlot->formattedTimeRange() }}
                    </p>
                    <p class="text-on-surface-muted">Outlet: OVEnoma Bakehouse Senopati</p>
                </div>
            </div>

            <!-- Admin Status Controls -->
            <div class="bg-white rounded-xl border border-outline-soft/30 p-6 shadow-xs space-y-4 print:hidden">
                <h2 class="font-serif text-lg font-semibold text-primary-dark">Perbarui Status Pesanan</h2>
                @if (empty($allowedTransitions))
                    <p class="text-xs text-on-surface-muted">Pesanan sudah berada pada status akhir dan tidak dapat diubah lagi.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($allowedTransitions as $nextStatus)
                            @php $meta = $actionLabels[$nextStatus] ?? ['label' => $nextStatus, 'style' => 'bg-primary text-white']; @endphp
                            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-2">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $nextStatus }}"/>
                                @if ($nextStatus === 'cancelled')
                                    <input type="text" name="note" placeholder="Alasan pembatalan (opsional)"
                                           class="w-full px-3 py-2 rounded-lg bg-secondary-soft border border-outline-soft/60 text-xs"/>
                                @endif
                                <button type="submit" class="w-full py-2.5 px-4 rounded-full text-xs font-semibold transition-colors {{ $meta['style'] }}">
                                    {{ $meta['label'] }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</main>
</body>
</html>
