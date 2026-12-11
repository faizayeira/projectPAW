@extends('admin.layout')

@section('title', 'Dashboard Admin')

@section('content')
    @php
        $badgeStyle = function (string $status): array {
            return match ($status) {
                'pending_payment' => ['Menunggu Bayar', 'bg-amber-50 text-amber-800 border-amber-200', 'bg-amber-500'],
                'paid' => ['Dibayar', 'bg-secondary-light text-primary border-outline-soft', 'bg-secondary'],
                'processing' => ['Dipanggang', 'bg-[#F5E6D3] text-[#4A2B13] border-[#E6CBAF]', 'bg-amber-600'],
                'ready_for_pickup' => ['Siap Diambil', 'bg-emerald-50 text-emerald-700 border-emerald-200', 'bg-emerald-500'],
                'completed' => ['Selesai', 'bg-secondary-light text-primary border-outline-soft', 'bg-primary'],
                'cancelled' => ['Dibatalkan', 'bg-red-50 text-red-700 border-red-200', 'bg-red-500'],
                'expired' => ['Kedaluwarsa', 'bg-stone-100 text-stone-600 border-stone-200', 'bg-stone-400'],
                default => [ucfirst(str_replace('_', ' ', $status)), 'bg-secondary-light text-primary border-outline-soft', 'bg-secondary'],
            };
        };
    @endphp

    <!-- Page Title -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <p class="text-[11px] uppercase tracking-wider font-semibold text-secondary">Ringkasan Operasional</p>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-primary tracking-tight mt-0.5">Dashboard</h1>
            <p class="text-sm text-on-surface-muted mt-1">
                Selamat datang kembali, {{ auth()->user()->name }}. Pantau aktivitas dan performa toko OVEnoma.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto shrink-0">
            <a href="{{ route('admin.orders.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-semibold shadow-sm transition-colors">
                <span class="material-symbols-outlined text-[17px]">receipt_long</span>
                <span>Kelola Pesanan</span>
            </a>
            <a href="{{ route('catalog') }}"
               target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-outline-soft bg-surface-card hover:bg-secondary-light/60 text-primary text-xs font-semibold shadow-sm transition-colors">
                <span class="material-symbols-outlined text-[17px]">storefront</span>
                <span>Lihat Toko</span>
            </a>
        </div>
    </div>

    <!-- 4 Summary Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-6">
        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-[#F5EDE1] border border-outline-soft flex items-center justify-center text-secondary shrink-0">
                <span class="material-symbols-outlined text-[22px]">payments</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Total Penjualan</p>
                <p class="font-serif text-xl sm:text-2xl font-bold text-primary leading-tight truncate">
                    Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-on-surface-muted truncate">Pembayaran berhasil</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-secondary-light flex items-center justify-center text-primary shrink-0">
                <span class="material-symbols-outlined text-[22px]">receipt_long</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Total Pesanan</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ number_format($totalOrders) }}</p>
                <p class="text-[11px] text-on-surface-muted truncate">Seluruh pesanan tercatat</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-700 shrink-0">
                <span class="material-symbols-outlined text-[22px]">group</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Total Pelanggan</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ number_format($totalCustomers) }}</p>
                <p class="text-[11px] text-on-surface-muted truncate">Akun customer terdaftar</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-700 shrink-0">
                <span class="material-symbols-outlined text-[22px]">bakery_dining</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Produk Aktif</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ number_format($totalProducts) }}</p>
                <p class="text-[11px] text-emerald-700 truncate">Siap dijual di katalog</p>
            </div>
        </div>
    </div>

    <!-- Middle Grid: 7-Day Sales Chart + Top Products -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
        <section class="lg:col-span-7 bg-surface-card rounded-2xl border border-outline-soft p-5 sm:p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-3 mb-1">
                    <h2 class="font-serif text-xl font-bold text-primary">Pendapatan &amp; Volume Penjualan</h2>
                    <span class="px-2.5 py-1 rounded-full bg-secondary-light text-[11px] font-semibold text-primary">
                        7 Hari Terakhir
                    </span>
                </div>
                <p class="text-xs text-on-surface-muted mb-4">
                    Akumulasi pembayaran lunas harian pada periode berjalan.
                </p>

                <div class="grid grid-cols-2 gap-3 p-3.5 rounded-xl bg-background border border-outline-soft mb-4">
                    <div>
                        <p class="text-[11px] text-on-surface-muted">Total Pendapatan 7 Hari</p>
                        <p class="font-serif text-lg font-bold text-primary mt-0.5">
                            Rp{{ number_format($salesChart->sum('revenue'), 0, ',', '.') }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[11px] text-on-surface-muted">Rata-rata Harian</p>
                        <p class="font-serif text-lg font-bold text-secondary mt-0.5">
                            Rp{{ number_format($salesChart->avg('revenue') ?? 0, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            @if ($salesChart->sum('revenue') > 0)
                @php
                    $chartMax = max($salesChart->max('revenue'), 1);
                    $chartPoints = [];

                    foreach ($salesChart as $index => $item) {
                        $x = 20 + ($index * 60);
                        $y = 145 - (($item['revenue'] / $chartMax) * 110);
                        $chartPoints[] = $x . ',' . $y;
                    }

                    $chartPath = implode(' ', $chartPoints);
                    $chartArea = '20,150 ' . $chartPath . ' 380,150';
                @endphp

                <div>
                    <svg viewBox="0 0 400 175" class="w-full h-44 overflow-visible" role="img"
                         aria-label="Grafik pendapatan tujuh hari terakhir">
                        <defs>
                            <linearGradient id="chartFill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#A9784F" stop-opacity=".30"/>
                                <stop offset="100%" stop-color="#A9784F" stop-opacity=".02"/>
                            </linearGradient>
                        </defs>

                        <line x1="20" y1="35" x2="380" y2="35" stroke="#EADBCE" stroke-dasharray="4 4"/>
                        <line x1="20" y1="90" x2="380" y2="90" stroke="#EADBCE" stroke-dasharray="4 4"/>
                        <line x1="20" y1="150" x2="380" y2="150" stroke="#DCCFC1"/>

                        <polygon points="{{ $chartArea }}" fill="url(#chartFill)"/>

                        <polyline points="{{ $chartPath }}"
                                  fill="none"
                                  stroke="#A9784F"
                                  stroke-width="3"
                                  stroke-linecap="round"
                                  stroke-linejoin="round"/>

                        @foreach ($salesChart as $index => $item)
                            @php
                                $cx = 20 + ($index * 60);
                                $cy = 145 - (($item['revenue'] / $chartMax) * 110);
                            @endphp
                            <circle cx="{{ $cx }}" cy="{{ $cy }}" r="4.5" fill="#FFFFFF" stroke="#493022" stroke-width="2">
                                <title>{{ $item['date'] }}: Rp{{ number_format($item['revenue'], 0, ',', '.') }}</title>
                            </circle>
                        @endforeach
                    </svg>

                    <div class="grid grid-cols-7 text-center text-[11px] font-medium text-on-surface-muted mt-1">
                        @foreach ($salesChart as $item)
                            <span>{{ $item['date'] }}</span>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="py-12 px-4 rounded-xl bg-background border border-dashed border-outline-soft text-center text-xs text-on-surface-muted">
                    Belum ada transaksi berhasil dalam 7 hari terakhir.
                </div>
            @endif
        </section>

        <section class="lg:col-span-5 bg-surface-card rounded-2xl border border-outline-soft p-5 sm:p-6 shadow-sm flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-1">
                <h2 class="font-serif text-xl font-bold text-primary">Produk Terlaris</h2>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-secondary hover:text-primary transition-colors">
                    Lihat Produk →
                </a>
            </div>
            <p class="text-xs text-on-surface-muted mb-4">
                Berdasarkan item dari pesanan yang sudah dibayar.
            </p>

            <div class="divide-y divide-outline-soft/70 flex-1">
                @forelse ($topProducts as $index => $product)
                    <div class="py-3.5 first:pt-0 last:pb-0 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-primary truncate">
                                {{ $index + 1 }}. {{ $product->product_name }}
                            </p>
                            <p class="text-xs text-on-surface-muted mt-0.5">Produk OVEnoma</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-secondary-light border border-outline-soft text-xs font-semibold text-primary whitespace-nowrap">
                            {{ number_format($product->total_sold) }} terjual
                        </span>
                    </div>
                @empty
                    <div class="py-12 px-4 rounded-xl bg-background border border-dashed border-outline-soft text-center text-xs text-on-surface-muted">
                        Belum ada data penjualan produk.
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <!-- Recent Orders Table -->
    <section class="bg-surface-card rounded-2xl border border-outline-soft shadow-sm overflow-hidden">
        <div class="p-5 sm:px-6 border-b border-outline-soft flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-serif text-xl font-bold text-primary">Pesanan Terbaru</h2>
                <p class="text-xs text-on-surface-muted mt-0.5">Lima pesanan terakhir yang tercatat di sistem.</p>
            </div>
            <a href="{{ route('admin.orders.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-secondary-light hover:bg-outline-soft text-xs font-semibold text-primary transition-colors">
                <span>Semua Pesanan</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-soft bg-background/60 text-[11px] uppercase tracking-wider text-on-surface-muted font-semibold">
                        <th class="py-3.5 px-5">No. Pesanan</th>
                        <th class="py-3.5 px-5">Pelanggan</th>
                        <th class="py-3.5 px-5">Tanggal</th>
                        <th class="py-3.5 px-5">Total</th>
                        <th class="py-3.5 px-5 text-center">Pembayaran</th>
                        <th class="py-3.5 px-5 text-center">Status Pesanan</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-soft/70 text-sm">
                    @forelse ($recentOrders as $order)
                        @php
                            [$statusLabel, $statusClasses, $statusDot] = $badgeStyle($order->order_status);
                            $payStatus = $order->payment?->status;
                        @endphp
                        <tr class="hover:bg-background/40 transition-colors">
                            <td class="py-4 px-5 whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-primary hover:text-secondary transition-colors">
                                    #{{ $order->order_number }}
                                </a>
                            </td>
                            <td class="py-4 px-5 font-medium text-primary">
                                {{ $order->user->name ?? 'Pelanggan' }}
                            </td>
                            <td class="py-4 px-5 text-xs text-on-surface-muted whitespace-nowrap">
                                {{ $order->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                            </td>
                            <td class="py-4 px-5 font-semibold text-secondary whitespace-nowrap">
                                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-semibold {{ $payStatus === 'paid' ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-secondary-light border-outline-soft text-primary' }}">
                                    {{ $payStatus ? ucfirst($payStatus) : 'Belum tersedia' }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-semibold {{ $statusClasses }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusDot }}"></span>
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-outline-soft bg-surface-card hover:bg-secondary-light/60 text-primary text-xs font-semibold transition-colors">
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 px-5 text-center text-sm text-on-surface-muted">
                                Belum ada pesanan yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
