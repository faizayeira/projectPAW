@extends('admin.layout')

@section('title', 'Detail Pesanan #' . $order->order_number)

@section('content')
    @php
        [$statusLabel, $statusStyle, $statusDot] = match ($order->order_status) {
            'pending_payment' => ['Menunggu Pembayaran QRIS', 'bg-amber-50 text-amber-800 border-amber-200', 'bg-amber-500'],
            'paid' => ['Dibayar (Menunggu Dipanggang)', 'bg-secondary-light text-primary border-outline-soft', 'bg-secondary'],
            'processing' => ['Sedang Dipanggang (Baking)', 'bg-[#F5E6D3] text-[#4A2B13] border-[#E6CBAF]', 'bg-amber-600'],
            'ready_for_pickup' => ['Siap Diambil di Toko', 'bg-emerald-50 text-emerald-700 border-emerald-200', 'bg-emerald-500'],
            'completed' => ['Selesai', 'bg-secondary-light text-primary border-outline-soft', 'bg-primary'],
            'cancelled' => ['Dibatalkan', 'bg-red-50 text-red-700 border-red-200', 'bg-red-500'],
            'expired' => ['Kedaluwarsa', 'bg-stone-100 text-stone-600 border-stone-200', 'bg-stone-400'],
            default => [ucfirst($order->order_status), 'bg-secondary-light text-primary border-outline-soft', 'bg-secondary'],
        };

        $actionLabels = [
            'paid' => ['label' => 'Verifikasi Pembayaran QRIS', 'style' => 'bg-secondary text-white hover:bg-primary'],
            'processing' => ['label' => 'Pindah ke Dipanggang (Baking)', 'style' => 'bg-primary text-white hover:bg-primary-dark'],
            'ready_for_pickup' => ['label' => 'Tandai Siap Diambil', 'style' => 'bg-emerald-700 text-white hover:bg-emerald-800'],
            'completed' => ['label' => 'Selesaikan Pesanan', 'style' => 'bg-primary-dark text-white hover:bg-black'],
            'cancelled' => ['label' => 'Batalkan Pesanan', 'style' => 'border border-red-200 bg-red-50/60 hover:bg-red-100 text-red-700'],
        ];
    @endphp

    <!-- Top Back & Print Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div class="space-y-2">
            <a href="{{ route('admin.orders.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-secondary hover:text-primary transition-colors print:hidden">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Kembali ke Manajemen Pesanan</span>
            </a>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-primary tracking-tight">Pesanan #{{ $order->order_number }}</h1>
            <p class="text-sm text-on-surface-muted">Diterima pada {{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 self-start sm:self-auto">
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border text-xs font-semibold {{ $statusStyle }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $statusDot }}"></span>
                {{ $statusLabel }}
            </span>

            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-outline-soft bg-surface-card hover:bg-secondary-light/60 text-primary text-xs font-semibold shadow-sm transition-colors print:hidden">
                <span class="material-symbols-outlined text-[17px]">print</span>
                <span>Cetak Slip Dapur</span>
            </button>
        </div>
    </div>

    <!-- Flash Alerts -->
    @if (session('success'))
        <div class="mb-5 flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-[19px] text-emerald-600">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 flex items-start justify-between gap-3 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <div class="flex items-start gap-2.5">
                <span class="material-symbols-outlined text-[19px] text-red-600 mt-0.5">error</span>
                <div class="space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 space-y-6">
            <!-- Items & Totals -->
            <div class="bg-surface-card rounded-2xl border border-outline-soft p-6 shadow-sm space-y-4">
                <div class="flex items-center justify-between gap-4 pb-3 border-b border-outline-soft">
                    <h2 class="font-serif text-xl font-semibold text-primary">Rincian Item Pesanan</h2>
                    <span class="text-xs font-semibold uppercase text-on-surface-muted">
                        Metode: {{ $order->payment?->payment_method ?? 'QRIS' }} ({{ strtoupper($order->payment?->status ?? 'pending') }})
                    </span>
                </div>

                <div class="divide-y divide-outline-soft/70">
                    @foreach ($order->items as $item)
                        <div class="py-3 flex items-center justify-between gap-4 text-sm">
                            <div>
                                <p class="font-semibold text-primary">{{ $item->product_name }}</p>
                                <p class="text-xs text-on-surface-muted">Rp {{ number_format($item->unit_price, 0, ',', '.') }} × {{ $item->quantity }}</p>
                            </div>
                            <span class="font-bold text-primary">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                @if ($order->notes)
                    <div class="rounded-xl bg-background border border-outline-soft p-3.5 text-xs">
                        <span class="font-bold text-secondary uppercase">Catatan Khusus Pelanggan:</span>
                        <p class="text-primary mt-1">“{{ $order->notes }}”</p>
                    </div>
                @endif

                <div class="pt-4 border-t border-outline-soft space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-on-surface-muted">Subtotal Produk</span>
                        <span class="font-medium text-primary">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    @if ($order->discount_amount > 0)
                        <div class="flex justify-between text-secondary">
                            <span>Diskon Promo {{ $order->promotion ? "({$order->promotion->code})" : '' }}</span>
                            <span class="font-semibold">-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-on-surface-muted">PPN (11%)</span>
                        <span class="font-medium text-primary">Rp {{ number_format($taxAmount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between pt-3 border-t border-outline-soft text-base font-bold text-primary">
                        <span>Total Pembayaran</span>
                        <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- History & Refunds -->
            <div class="bg-surface-card rounded-2xl border border-outline-soft p-6 shadow-sm space-y-4">
                <h2 class="font-serif text-lg font-semibold text-primary">Riwayat Status Pesanan</h2>
                <div class="space-y-3 text-xs">
                    @foreach ($order->statusHistories as $history)
                        <div class="flex items-start justify-between gap-4 pb-3 border-b border-outline-soft/70 last:border-0 last:pb-0">
                            <div>
                                <p class="font-semibold text-primary">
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
                    <div class="pt-4 border-t border-outline-soft space-y-2">
                        <p class="text-xs font-bold uppercase text-red-700">Catatan Refund</p>
                        @foreach ($order->refunds as $refund)
                            <div class="rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-900">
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
            <div class="bg-surface-card rounded-2xl border border-outline-soft p-6 shadow-sm space-y-4 text-xs">
                <h2 class="font-serif text-lg font-semibold text-primary">Informasi Pelanggan &amp; Pick-up</h2>
                <div class="space-y-2">
                    <p><span class="text-on-surface-muted">Nama:</span> <strong class="text-primary">{{ $order->user->name }}</strong></p>
                    <p><span class="text-on-surface-muted">WhatsApp / HP:</span> <strong class="text-primary">{{ $order->user->phone }}</strong></p>
                    <p><span class="text-on-surface-muted">Email:</span> <strong class="text-primary">{{ $order->user->email }}</strong></p>
                </div>
                <div class="pt-3 border-t border-outline-soft space-y-1">
                    <p class="font-bold text-secondary uppercase text-[10px]">Jadwal Pick-up Toko</p>
                    <p class="font-semibold text-primary text-sm">
                        {{ $order->pickupSlot->pickup_date->translatedFormat('d M Y') }} • {{ $order->pickupSlot->formattedTimeRange() }}
                    </p>
                    <p class="text-on-surface-muted">Outlet: OVEnoma Bakehouse Senopati</p>
                </div>
            </div>

            <!-- Admin Status Controls -->
            <div class="bg-surface-card rounded-2xl border border-outline-soft p-6 shadow-sm space-y-4 print:hidden">
                <h2 class="font-serif text-lg font-semibold text-primary">Perbarui Status Pesanan</h2>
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
                                           class="w-full px-3 py-2 rounded-xl bg-background/60 border border-outline-soft text-xs text-on-surface placeholder:text-on-surface-muted/70 focus:border-secondary focus:ring-secondary/30"/>
                                @endif
                                <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-semibold transition-colors {{ $meta['style'] }}">
                                    {{ $meta['label'] }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
