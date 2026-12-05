<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>OVEnoma Admin - Manajemen Pesanan</title>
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
    $tabs = [
        'all' => ['label' => 'Semua Pesanan', 'count' => $counts['all']],
        'pending_payment' => ['label' => 'Menunggu Pembayaran', 'count' => $counts['pending_payment']],
        'paid' => ['label' => 'Dibayar', 'count' => $counts['paid']],
        'processing' => ['label' => 'Dipanggang / Baking', 'count' => $counts['processing']],
        'ready_for_pickup' => ['label' => 'Siap Diambil', 'count' => $counts['ready_for_pickup']],
        'completed' => ['label' => 'Selesai', 'count' => $counts['completed']],
        'cancelled' => ['label' => 'Dibatalkan / Expired', 'count' => $counts['cancelled']],
    ];

    $statusBadge = function (string $status): array {
        return match ($status) {
            'pending_payment' => ['Menunggu Konfirmasi', 'bg-amber-50 text-amber-900 border border-amber-200'],
            'paid' => ['Dibayar', 'bg-[#F2E6DF] text-primary-dark'],
            'processing' => ['Dipanggang', 'bg-accent-peach text-[#2E1500]'],
            'ready_for_pickup' => ['Siap Diambil', 'bg-emerald-50 text-emerald-900 border border-emerald-200'],
            'completed' => ['Selesai', 'bg-secondary-pill text-primary-dark'],
            'cancelled' => ['Dibatalkan', 'bg-red-50 text-red-800 border border-red-200'],
            'expired' => ['Kedaluwarsa', 'bg-stone-100 text-stone-700 border border-stone-200'],
            default => [ucfirst($status), 'bg-secondary-pill text-primary-dark'],
        };
    };
@endphp

<div class="min-h-screen flex flex-col lg:flex-row">
    <!-- Sidebar Portal Admin -->
    <aside class="w-full lg:w-72 bg-white border-b lg:border-b-0 lg:border-r border-outline-soft/40 p-6 flex flex-col justify-between shrink-0">
        <div class="space-y-8">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-primary-dark flex items-center justify-center text-[#FFF8F5] font-serif font-semibold text-xl">O</div>
                <div>
                    <p class="font-serif text-xl font-bold text-primary-dark leading-none">OVEnoma</p>
                    <p class="text-[10px] uppercase tracking-[0.2em] text-secondary mt-1">PORTAL ADMIN</p>
                </div>
            </div>

            <nav class="space-y-1.5 text-sm font-semibold">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-on-surface-muted hover:bg-secondary-soft hover:text-primary-dark transition-colors">
                    <span class="material-symbols-outlined text-[20px]">dashboard</span>
                    <span>Dashboard Utama</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl bg-primary-dark text-white shadow-xs">
                    <span class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                        <span>Manajemen Pesanan</span>
                    </span>
                    <span class="px-2 py-0.5 rounded-full bg-secondary text-[11px] font-bold">
                        {{ $counts['paid'] + $counts['processing'] }}
                    </span>
                </a>
                <a href="{{ route('catalog') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-on-surface-muted hover:bg-secondary-soft hover:text-primary-dark transition-colors">
                    <span class="material-symbols-outlined text-[20px]">storefront</span>
                    <span>Lihat Website Customer</span>
                </a>
            </nav>
        </div>

        <div class="pt-6 mt-6 border-t border-outline-soft/30 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-xs font-bold text-primary-dark truncate">{{ auth()->user()->name }}</p>
                <p class="text-[11px] text-secondary uppercase tracking-wider">Admin Bakehouse</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-full border border-outline-soft/60 text-xs font-semibold text-primary-dark hover:bg-secondary-pill">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 sm:p-8 lg:p-10 space-y-6 max-w-[1440px]">
        <!-- Top Operational Banner -->
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-secondary-pill text-[10px] font-bold uppercase tracking-wider text-secondary">OVEN DISPATCH &amp; POS</span>
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        Live Synchronized • WIB
                    </span>
                </div>
                <h1 class="font-serif text-3xl font-bold text-primary-dark">Manajemen Pesanan Pelanggan</h1>
                <p class="text-sm text-on-surface-muted">
                    Pantau antrean pesanan pick-up toko, verifikasi pembayaran QRIS, dan perbarui tahapan baking oven secara presisi.
                </p>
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

        <!-- 4 Real-time Metrics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl p-5 border border-outline-soft/30 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-on-surface-muted">ANTREAN OVEN HARI INI</p>
                    <p class="font-serif text-3xl font-bold text-primary-dark mt-1">{{ $metrics['today_oven_queue'] }} <span class="font-sans text-xs font-medium text-on-surface-muted">Batch</span></p>
                </div>
                <div class="w-11 h-11 rounded-full bg-secondary-soft flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined text-[22px]">local_fire_department</span>
                </div>
            </div>

            <div class="bg-white rounded-xl p-5 border border-outline-soft/30 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-on-surface-muted">SIAP PICK-UP</p>
                    <p class="font-serif text-3xl font-bold text-primary-dark mt-1">{{ $metrics['ready_pickup_count'] }} <span class="font-sans text-xs font-medium text-on-surface-muted">Pesanan</span></p>
                </div>
                <div class="w-11 h-11 rounded-full bg-secondary-soft flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined text-[22px]">shopping_bag</span>
                </div>
            </div>

            <div class="bg-white rounded-xl p-5 border border-outline-soft/30 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-on-surface-muted">TINGKAT PELUNASAN QRIS</p>
                    <p class="font-serif text-3xl font-bold text-primary-dark mt-1">{{ $metrics['qris_settlement_rate'] }}%</p>
                </div>
                <div class="w-11 h-11 rounded-full bg-secondary-soft flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined text-[22px]">qr_code_2</span>
                </div>
            </div>

            <div class="bg-white rounded-xl p-5 border border-outline-soft/30 shadow-xs flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-on-surface-muted">TOTAL OMZET PESANAN</p>
                    <p class="font-serif text-2xl font-bold text-primary-dark mt-1">Rp {{ number_format($metrics['total_revenue'], 0, ',', '.') }}</p>
                </div>
                <div class="w-11 h-11 rounded-full bg-secondary-soft flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined text-[22px]">payments</span>
                </div>
            </div>
        </div>

        <!-- Status Tabs Filter -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            @foreach ($tabs as $key => $tab)
                @php $isActive = $activeTab === $key; @endphp
                <a href="{{ route('admin.orders.index', array_filter(['status' => $key, 'q' => $search, 'pickup_date' => $pickupDate, 'pickup_slot_id' => $pickupSlotId])) }}"
                   class="px-4 py-2 rounded-full text-xs font-semibold whitespace-nowrap transition-colors flex items-center gap-2 {{ $isActive ? 'bg-primary-dark text-white' : 'bg-white border border-outline-soft/40 text-on-surface-muted hover:text-primary-dark' }}">
                    <span>{{ $tab['label'] }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $isActive ? 'bg-white/20 text-white' : 'bg-secondary-pill text-primary-dark' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        <!-- Search & Filter Bar -->
        <form action="{{ route('admin.orders.index') }}" method="GET" class="bg-white rounded-xl p-4 border border-outline-soft/30 shadow-xs flex flex-wrap items-center gap-3">
            <input type="hidden" name="status" value="{{ $activeTab }}"/>
            <div class="flex-1 min-w-[240px] relative">
                <span class="material-symbols-outlined text-[18px] text-on-surface-muted absolute left-3 top-1/2 -translate-y-1/2">search</span>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nomor invoice (ORD-...), nama pemesan, atau nomor WhatsApp..."
                       class="w-full pl-10 pr-4 py-2 rounded-lg bg-secondary-soft border border-outline-soft/60 text-xs focus:border-secondary focus:ring-secondary"/>
            </div>

            <input type="date" name="pickup_date" value="{{ $pickupDate }}"
                   class="px-3 py-2 rounded-lg bg-secondary-soft border border-outline-soft/60 text-xs focus:border-secondary focus:ring-secondary"/>

            <select name="pickup_slot_id" class="px-3 py-2 rounded-lg bg-secondary-soft border border-outline-soft/60 text-xs focus:border-secondary focus:ring-secondary">
                <option value="">Semua Sesi Pick-up</option>
                @foreach ($pickupSlots as $slot)
                    <option value="{{ $slot->id }}" {{ (string) $pickupSlotId === (string) $slot->id ? 'selected' : '' }}>
                        {{ $slot->pickup_date->translatedFormat('d M') }} • {{ $slot->formattedTimeRange() }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 rounded-lg bg-primary text-white text-xs font-semibold hover:bg-primary-dark transition-colors">
                Terapkan Filter
            </button>

            @if ($search !== '' || $pickupDate || $pickupSlotId)
                <a href="{{ route('admin.orders.index', ['status' => $activeTab]) }}" class="px-3 py-2 rounded-lg bg-secondary-pill text-xs font-semibold text-primary-dark">
                    Reset
                </a>
            @endif
        </form>

        <!-- Orders Table + Detail Panel Grid -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <!-- Orders Table -->
            <div class="{{ $selectedOrder ? 'xl:col-span-8' : 'xl:col-span-12' }} bg-white rounded-xl border border-outline-soft/30 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-secondary-soft/70 border-b border-outline-soft/30 text-[10px] font-bold uppercase tracking-wider text-on-surface-muted">
                                <th class="py-3.5 px-4">NOMOR PESANAN</th>
                                <th class="py-3.5 px-4">PELANGGAN</th>
                                <th class="py-3.5 px-4">JADWAL PICK-UP</th>
                                <th class="py-3.5 px-4">TOTAL TAGIHAN</th>
                                <th class="py-3.5 px-4">PEMBAYARAN</th>
                                <th class="py-3.5 px-4">STATUS PESANAN</th>
                                <th class="py-3.5 px-4 text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-secondary-pill text-xs">
                            @forelse ($orders as $order)
                                @php
                                    [$label, $classes] = $statusBadge($order->order_status);
                                    $isSelected = $selectedOrder && $selectedOrder->id === $order->id;
                                    $payLabel = match ($order->payment?->status) {
                                        'paid' => 'QRIS Lunas',
                                        'refunded' => 'Refunded',
                                        'expired' => 'Kedaluwarsa',
                                        'failed' => 'Gagal',
                                        default => 'Menunggu',
                                    };
                                @endphp
                                <tr class="hover:bg-secondary-soft/30 transition-colors {{ $isSelected ? 'bg-secondary-soft/60' : '' }}">
                                    <td class="py-3.5 px-4 align-top">
                                        <p class="font-bold text-primary-dark">#{{ $order->order_number }}</p>
                                        <p class="text-[11px] text-on-surface-muted mt-0.5">{{ $order->created_at->translatedFormat('d M, H:i') }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 align-top">
                                        <p class="font-semibold text-primary-dark">{{ $order->user->name }}</p>
                                        <p class="text-[11px] text-on-surface-muted mt-0.5">{{ $order->user->phone }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 align-top">
                                        <p class="font-medium text-primary-dark">{{ $order->pickupSlot->pickup_date->translatedFormat('d M Y') }}</p>
                                        <p class="text-[11px] text-on-surface-muted mt-0.5">{{ $order->pickupSlot->formattedTimeRange() }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 align-top">
                                        <p class="font-bold text-primary-dark">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                        <p class="text-[10px] text-secondary mt-0.5">PPN 11% Inc.</p>
                                    </td>
                                    <td class="py-3.5 px-4 align-top">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $order->payment?->status === 'paid' ? 'bg-emerald-50 text-emerald-800' : 'bg-secondary-pill text-on-surface-muted' }}">
                                            {{ $payLabel }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 align-top">
                                        <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $classes }}">
                                            {{ $label }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 align-top text-right whitespace-nowrap space-x-1">
                                        <a href="{{ route('admin.orders.index', array_merge(request()->query(), ['order' => $order->id])) }}"
                                           class="inline-block px-3 py-1.5 rounded-full bg-secondary-pill hover:bg-accent-peach text-[11px] font-semibold text-primary-dark transition-colors">
                                            Preview
                                        </a>
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                           class="inline-block px-3 py-1.5 rounded-full bg-primary hover:bg-primary-dark text-[11px] font-semibold text-white transition-colors">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-on-surface-muted">
                                        Tidak ada pesanan yang sesuai dengan filter saat ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($orders->hasPages())
                    <div class="p-4 border-t border-outline-soft/20">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>

            <!-- Selected Order Quick Action Panel -->
            @if ($selectedOrder)
                @php
                    [$selLabel, $selClasses] = $statusBadge($selectedOrder->order_status);
                    $actionLabels = [
                        'paid' => ['label' => 'Verifikasi Pembayaran QRIS', 'style' => 'bg-secondary text-white hover:bg-primary'],
                        'processing' => ['label' => 'Pindah ke Dipanggang', 'style' => 'bg-primary text-white hover:bg-primary-dark'],
                        'ready_for_pickup' => ['label' => 'Tandai Siap Diambil', 'style' => 'bg-emerald-700 text-white hover:bg-emerald-800'],
                        'completed' => ['label' => 'Selesaikan Pesanan', 'style' => 'bg-primary-dark text-white hover:bg-black'],
                        'cancelled' => ['label' => 'Batalkan Pesanan', 'style' => 'bg-white border border-red-300 text-red-700 hover:bg-red-50'],
                    ];
                @endphp
                <div class="xl:col-span-4 bg-white rounded-xl border border-outline-soft/30 shadow-xs p-6 space-y-5">
                    <div class="flex items-start justify-between gap-2 pb-4 border-b border-outline-soft/20">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-secondary">DETAIL PESANAN</p>
                            <h2 class="font-serif text-xl font-bold text-primary-dark">#{{ $selectedOrder->order_number }}</h2>
                            <p class="text-[11px] text-on-surface-muted mt-0.5">{{ $selectedOrder->created_at->translatedFormat('d M Y, H:i') }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $selClasses }}">{{ $selLabel }}</span>
                    </div>

                    <div class="space-y-2 text-xs bg-secondary-soft rounded-lg p-3.5">
                        <p class="font-bold text-primary-dark">{{ $selectedOrder->user->name }}</p>
                        <p class="text-on-surface-muted">{{ $selectedOrder->user->phone }} • {{ $selectedOrder->user->email }}</p>
                        <p class="text-secondary font-medium pt-1">
                            Pick-up: {{ $selectedOrder->pickupSlot->pickup_date->translatedFormat('d M Y') }} ({{ $selectedOrder->pickupSlot->formattedTimeRange() }})
                        </p>
                        @if ($selectedOrder->notes)
                            <p class="pt-1 text-primary-dark italic">“{{ $selectedOrder->notes }}”</p>
                        @endif
                    </div>

                    <div class="space-y-2 text-xs border-b border-outline-soft/20 pb-4">
                        <p class="font-bold text-primary-dark">Rincian Item</p>
                        @foreach ($selectedOrder->items as $item)
                            <div class="flex justify-between gap-2">
                                <span class="text-on-surface-muted">{{ $item->quantity }}x {{ $item->product_name }}</span>
                                <span class="font-semibold text-primary-dark">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        <div class="pt-2 border-t border-secondary-pill flex justify-between font-bold text-sm text-primary-dark">
                            <span>Total (inc. PPN 11%)</span>
                            <span>Rp {{ number_format($selectedOrder->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-secondary">PERBARUI ALUR PRODUKSI DAPUR</p>
                        @if (empty($allowedTransitions))
                            <p class="text-xs text-on-surface-muted">Pesanan berada pada status akhir dan tidak memiliki aksi lanjutan.</p>
                        @else
                            @foreach ($allowedTransitions as $nextStatus)
                                @php $meta = $actionLabels[$nextStatus] ?? ['label' => $nextStatus, 'style' => 'bg-primary text-white']; @endphp
                                <form action="{{ route('admin.orders.update-status', $selectedOrder) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $nextStatus }}"/>
                                    <button type="submit" class="w-full py-2.5 px-4 rounded-full text-xs font-semibold transition-colors {{ $meta['style'] }}">
                                        {{ $meta['label'] }}
                                    </button>
                                </form>
                            @endforeach
                        @endif

                        <a href="{{ route('admin.orders.show', $selectedOrder) }}"
                           class="block w-full text-center py-2 px-4 rounded-full bg-secondary-pill text-xs font-semibold text-primary-dark hover:bg-accent-peach transition-colors">
                            Buka Halaman Detail Penuh
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </main>
</div>
</body>
</html>
