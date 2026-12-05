@extends('admin.layout')

@section('title', 'Manajemen Pesanan')

@section('content')
    @php
        $tabs = [
            'all' => ['label' => 'Semua', 'count' => $counts['all']],
            'pending_payment' => ['label' => 'Menunggu Bayar', 'count' => $counts['pending_payment']],
            'paid' => ['label' => 'Dibayar', 'count' => $counts['paid']],
            'processing' => ['label' => 'Dipanggang', 'count' => $counts['processing']],
            'ready_for_pickup' => ['label' => 'Siap Diambil', 'count' => $counts['ready_for_pickup']],
            'completed' => ['label' => 'Selesai', 'count' => $counts['completed']],
            'cancelled' => ['label' => 'Dibatalkan', 'count' => $counts['cancelled']],
        ];

        $statusBadge = function (string $status): array {
            return match ($status) {
                'pending_payment' => ['Menunggu Konfirmasi', 'bg-amber-50 text-amber-800 border-amber-200', 'bg-amber-500'],
                'paid' => ['Dibayar', 'bg-secondary-light text-primary border-outline-soft', 'bg-secondary'],
                'processing' => ['Dipanggang', 'bg-[#F5E6D3] text-[#4A2B13] border-[#E6CBAF]', 'bg-amber-600'],
                'ready_for_pickup' => ['Siap Diambil', 'bg-emerald-50 text-emerald-700 border-emerald-200', 'bg-emerald-500'],
                'completed' => ['Selesai', 'bg-secondary-light text-primary border-outline-soft', 'bg-primary'],
                'cancelled' => ['Dibatalkan', 'bg-red-50 text-red-700 border-red-200', 'bg-red-500'],
                'expired' => ['Kedaluwarsa', 'bg-stone-100 text-stone-600 border-stone-200', 'bg-stone-400'],
                default => [ucfirst($status), 'bg-secondary-light text-primary border-outline-soft', 'bg-secondary'],
            };
        };

        $actionLabels = [
            'paid' => ['label' => 'Verifikasi Pembayaran QRIS', 'style' => 'bg-secondary text-white hover:bg-primary'],
            'processing' => ['label' => 'Pindah ke Dipanggang', 'style' => 'bg-primary text-white hover:bg-primary-dark'],
            'ready_for_pickup' => ['label' => 'Tandai Siap Diambil', 'style' => 'bg-emerald-700 text-white hover:bg-emerald-800'],
            'completed' => ['label' => 'Selesaikan Pesanan', 'style' => 'bg-primary-dark text-white hover:bg-black'],
            'cancelled' => ['label' => 'Batalkan Pesanan', 'style' => 'border border-red-200 bg-red-50/60 hover:bg-red-100 text-red-700'],
        ];
    @endphp

    <!-- Page Title -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-primary tracking-tight">Manajemen Pesanan</h1>
            <p class="text-sm text-on-surface-muted mt-1">
                Pantau antrean pesanan pick-up toko, verifikasi pembayaran QRIS, dan perbarui tahapan baking oven.
            </p>
        </div>

        <a href="{{ route('catalog') }}"
           target="_blank"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-outline-soft bg-surface-card hover:bg-secondary-light/60 text-primary text-xs font-semibold shadow-sm transition-colors self-start sm:self-auto shrink-0">
            <span class="material-symbols-outlined text-[17px]">storefront</span>
            <span>Lihat Katalog Toko</span>
        </a>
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

    <!-- Compact Summary Info Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-6">
        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-secondary-light flex items-center justify-center text-primary shrink-0">
                <span class="material-symbols-outlined text-[22px]">local_fire_department</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Antrean Oven Hari Ini</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ $metrics['today_oven_queue'] }}</p>
                <p class="text-[11px] text-on-surface-muted truncate">Batch aktif</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-700 shrink-0">
                <span class="material-symbols-outlined text-[22px]">shopping_bag</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Siap Pick-up</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ $metrics['ready_pickup_count'] }}</p>
                <p class="text-[11px] text-emerald-700 truncate">Menunggu diambil</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-700 shrink-0">
                <span class="material-symbols-outlined text-[22px]">qr_code_2</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Pelunasan QRIS</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ $metrics['qris_settlement_rate'] }}%</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-[#F5EDE1] border border-outline-soft flex items-center justify-center text-secondary shrink-0">
                <span class="material-symbols-outlined text-[22px]">payments</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Total Omzet</p>
                <p class="font-serif text-xl sm:text-2xl font-bold text-primary leading-tight truncate">Rp {{ number_format($metrics['total_revenue'], 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Search & Filter Toolbar -->
    <div class="bg-surface-card rounded-2xl border border-outline-soft p-3.5 sm:p-4 mb-5 shadow-sm space-y-3">
        <!-- Status Tabs -->
        <div class="overflow-x-auto pb-0.5">
            <div class="inline-flex items-center p-1 rounded-xl bg-background border border-outline-soft gap-1">
                @foreach ($tabs as $key => $tab)
                    @php $isActive = $activeTab === $key; @endphp
                    <a href="{{ route('admin.orders.index', array_filter(['status' => $key, 'q' => $search, 'pickup_date' => $pickupDate, 'pickup_slot_id' => $pickupSlotId])) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-semibold whitespace-nowrap transition-colors inline-flex items-center gap-1.5 {{ $isActive ? 'bg-primary text-white shadow-sm' : 'text-on-surface-muted hover:text-primary' }}">
                        <span>{{ $tab['label'] }}</span>
                        <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $isActive ? 'bg-white/20 text-white' : 'bg-secondary-light text-primary' }}">{{ $tab['count'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Search & Date/Slot Filters -->
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <input type="hidden" name="status" value="{{ $activeTab }}"/>
            <div class="flex flex-col sm:flex-row gap-3 flex-1">
                <div class="relative flex-1">
                    <span class="material-symbols-outlined text-[19px] text-on-surface-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari nomor invoice (ORD-...), nama pemesan, atau nomor WhatsApp..."
                           class="w-full pl-10 pr-4 py-2 rounded-xl border border-outline-soft bg-background/60 text-sm text-on-surface placeholder:text-on-surface-muted/70 focus:border-secondary focus:ring-secondary/30"/>
                </div>

                <input type="date"
                       name="pickup_date"
                       value="{{ $pickupDate }}"
                       class="rounded-xl border border-outline-soft bg-background/60 py-2 px-3.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30"/>

                <select name="pickup_slot_id"
                        class="rounded-xl border border-outline-soft bg-background/60 py-2 px-3.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30 sm:w-52">
                    <option value="">Semua Sesi Pick-up</option>
                    @foreach ($pickupSlots as $slot)
                        <option value="{{ $slot->id }}" {{ (string) $pickupSlotId === (string) $slot->id ? 'selected' : '' }}>
                            {{ $slot->pickup_date->translatedFormat('d M') }} • {{ $slot->formattedTimeRange() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-secondary-light hover:bg-outline-soft text-primary text-xs font-semibold transition-colors">
                    Cari
                </button>

                @if ($search !== '' || $pickupDate || $pickupSlotId)
                    <a href="{{ route('admin.orders.index', ['status' => $activeTab]) }}"
                       class="px-3 py-2 rounded-xl text-xs font-medium text-on-surface-muted hover:text-primary transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Orders Table + Quick Action Panel -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">
        <div class="{{ $selectedOrder ? 'xl:col-span-8' : 'xl:col-span-12' }} bg-surface-card rounded-2xl border border-outline-soft shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-soft bg-background/60 text-[11px] uppercase tracking-wider text-on-surface-muted font-semibold">
                            <th class="py-3.5 px-5">Pesanan</th>
                            <th class="py-3.5 px-5">Pelanggan</th>
                            <th class="py-3.5 px-5">Jadwal Pick-up</th>
                            <th class="py-3.5 px-5">Total</th>
                            <th class="py-3.5 px-5 text-center">Pembayaran</th>
                            <th class="py-3.5 px-5 text-center">Status</th>
                            <th class="py-3.5 px-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-soft/70 text-sm">
                        @forelse ($orders as $order)
                            @php
                                [$label, $classes, $dotColor] = $statusBadge($order->order_status);
                                $isSelected = $selectedOrder && $selectedOrder->id === $order->id;
                                $payLabel = match ($order->payment?->status) {
                                    'paid' => 'QRIS Lunas',
                                    'refunded' => 'Refunded',
                                    'expired' => 'Kedaluwarsa',
                                    'failed' => 'Gagal',
                                    default => 'Menunggu',
                                };
                            @endphp
                            <tr class="hover:bg-background/40 transition-colors {{ $isSelected ? 'bg-secondary-light/50' : '' }}">
                                <td class="py-4 px-5 align-top whitespace-nowrap">
                                    <p class="font-semibold text-primary">#{{ $order->order_number }}</p>
                                    <p class="text-xs text-on-surface-muted mt-0.5">{{ $order->created_at->translatedFormat('d M, H:i') }}</p>
                                </td>
                                <td class="py-4 px-5 align-top">
                                    <p class="font-semibold text-primary">{{ $order->user->name }}</p>
                                    <p class="text-xs text-on-surface-muted mt-0.5">{{ $order->user->phone }}</p>
                                </td>
                                <td class="py-4 px-5 align-top whitespace-nowrap">
                                    <p class="font-medium text-primary">{{ $order->pickupSlot->pickup_date->translatedFormat('d M Y') }}</p>
                                    <p class="text-xs text-on-surface-muted mt-0.5">{{ $order->pickupSlot->formattedTimeRange() }}</p>
                                </td>
                                <td class="py-4 px-5 align-top whitespace-nowrap">
                                    <p class="font-semibold text-secondary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                    <p class="text-[11px] text-on-surface-muted mt-0.5">Inc. PPN 11%</p>
                                </td>
                                <td class="py-4 px-5 align-top text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-semibold {{ $order->payment?->status === 'paid' ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-secondary-light border-outline-soft text-primary' }}">
                                        {{ $payLabel }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 align-top text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-semibold {{ $classes }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
                                        {{ $label }}
                                    </span>
                                </td>
                                <td class="py-4 px-5 align-top text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.orders.index', array_merge(request()->query(), ['order' => $order->id])) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-outline-soft bg-surface-card hover:bg-secondary-light/60 text-primary text-xs font-semibold transition-colors">
                                            <span class="material-symbols-outlined text-[15px]">visibility</span>
                                            <span>Preview</span>
                                        </a>
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-primary hover:bg-primary-dark text-white text-xs font-semibold transition-colors">
                                            <span>Detail</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 px-5 text-center text-sm text-on-surface-muted">
                                    Tidak ada pesanan yang sesuai dengan filter saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="p-4 border-t border-outline-soft">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>

        @if ($selectedOrder)
            @php
                [$selLabel, $selClasses, $selDot] = $statusBadge($selectedOrder->order_status);
            @endphp
            <div class="xl:col-span-4 bg-surface-card rounded-2xl border border-outline-soft shadow-sm p-5 space-y-5">
                <div class="flex items-start justify-between gap-2 pb-4 border-b border-outline-soft">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-secondary">Preview Pesanan</p>
                        <h2 class="font-serif text-xl font-bold text-primary mt-0.5">#{{ $selectedOrder->order_number }}</h2>
                        <p class="text-xs text-on-surface-muted mt-0.5">{{ $selectedOrder->created_at->translatedFormat('d M Y, H:i') }}</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-semibold {{ $selClasses }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $selDot }}"></span>
                        {{ $selLabel }}
                    </span>
                </div>

                <div class="space-y-1.5 text-xs bg-background rounded-xl border border-outline-soft p-3.5">
                    <p class="font-semibold text-primary text-sm">{{ $selectedOrder->user->name }}</p>
                    <p class="text-on-surface-muted">{{ $selectedOrder->user->phone }} • {{ $selectedOrder->user->email }}</p>
                    <p class="text-secondary font-semibold pt-1">
                        Pick-up: {{ $selectedOrder->pickupSlot->pickup_date->translatedFormat('d M Y') }} ({{ $selectedOrder->pickupSlot->formattedTimeRange() }})
                    </p>
                    @if ($selectedOrder->notes)
                        <p class="pt-1.5 border-t border-outline-soft text-primary italic">“{{ $selectedOrder->notes }}”</p>
                    @endif
                </div>

                <div class="space-y-2 text-xs border-b border-outline-soft pb-4">
                    <p class="font-semibold text-primary">Rincian Item</p>
                    @foreach ($selectedOrder->items as $item)
                        <div class="flex justify-between gap-2">
                            <span class="text-on-surface-muted">{{ $item->quantity }}x {{ $item->product_name }}</span>
                            <span class="font-semibold text-primary">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <div class="pt-2.5 border-t border-outline-soft flex justify-between font-bold text-sm text-primary">
                        <span>Total (inc. PPN 11%)</span>
                        <span>Rp {{ number_format($selectedOrder->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="space-y-2.5">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-secondary">Perbarui Alur Produksi</p>
                    @if (empty($allowedTransitions))
                        <p class="text-xs text-on-surface-muted">Pesanan berada pada status akhir dan tidak memiliki aksi lanjutan.</p>
                    @else
                        @foreach ($allowedTransitions as $nextStatus)
                            @php $meta = $actionLabels[$nextStatus] ?? ['label' => $nextStatus, 'style' => 'bg-primary text-white']; @endphp
                            <form action="{{ route('admin.orders.update-status', $selectedOrder) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="{{ $nextStatus }}"/>
                                <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-semibold transition-colors {{ $meta['style'] }}">
                                    {{ $meta['label'] }}
                                </button>
                            </form>
                        @endforeach
                    @endif

                    <a href="{{ route('admin.orders.show', $selectedOrder) }}"
                       class="block w-full text-center py-2.5 px-4 rounded-xl border border-outline-soft bg-secondary-light/60 hover:bg-secondary-light text-xs font-semibold text-primary transition-colors">
                        Buka Halaman Detail Penuh
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
