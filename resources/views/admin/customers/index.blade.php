@extends('admin.layout')

@section('title', 'Manajemen Pelanggan')

@section('content')
    <!-- Page Title -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <p class="text-[11px] uppercase tracking-wider font-semibold text-secondary">Data Pelanggan</p>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-primary tracking-tight mt-0.5">Manajemen Pelanggan</h1>
            <p class="text-sm text-on-surface-muted mt-1">
                Kelola dan pantau informasi pelanggan OVEnoma beserta riwayat transaksi dan poin loyalty.
            </p>
        </div>
    </div>

    <!-- Compact Summary Info Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4 mb-6">
        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-secondary-light flex items-center justify-center text-primary shrink-0">
                <span class="material-symbols-outlined text-[22px]">group</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Total Pelanggan Terdaftar</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ number_format($totalCustomers) }}</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-700 shrink-0">
                <span class="material-symbols-outlined text-[22px]">receipt_long</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Total Pesanan Pelanggan</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ number_format($totalTransactions) }}</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-700 shrink-0">
                <span class="material-symbols-outlined text-[22px]">loyalty</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Loyalty Card Terdaftar</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ number_format($totalLoyaltyCards) }}</p>
            </div>
        </div>
    </div>

    <!-- Search & Sort Toolbar -->
    <div class="bg-surface-card rounded-2xl border border-outline-soft p-3.5 sm:p-4 mb-5 shadow-sm">
        <form action="{{ route('admin.customers.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-col sm:flex-row gap-3 flex-1">
                <div class="relative flex-1 max-w-md">
                    <span class="material-symbols-outlined text-[19px] text-on-surface-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama, email, atau nomor telepon..."
                           class="w-full pl-10 pr-4 py-2 rounded-xl border border-outline-soft bg-background/60 text-sm text-on-surface placeholder:text-on-surface-muted/70 focus:border-secondary focus:ring-secondary/30"/>
                </div>

                <select name="sort"
                        onchange="this.form.submit()"
                        class="rounded-xl border border-outline-soft bg-background/60 py-2 px-3.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30 sm:w-44">
                    <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Terlama</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-secondary-light hover:bg-outline-soft text-primary text-xs font-semibold transition-colors">
                    Cari
                </button>

                @if (request('search') || request('sort') === 'oldest')
                    <a href="{{ route('admin.customers.index') }}"
                       class="px-3 py-2 rounded-xl text-xs font-medium text-on-surface-muted hover:text-primary transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Customers Table Card -->
    <div class="bg-surface-card rounded-2xl border border-outline-soft shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-soft bg-background/60 text-[11px] uppercase tracking-wider text-on-surface-muted font-semibold">
                        <th class="py-3.5 px-5">Pelanggan</th>
                        <th class="py-3.5 px-5">Nomor Telepon</th>
                        <th class="py-3.5 px-5 text-center">Jumlah Pesanan</th>
                        <th class="py-3.5 px-5 text-center">Poin Loyalty</th>
                        <th class="py-3.5 px-5 text-center">Status Akun</th>
                        <th class="py-3.5 px-5 text-right">Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-soft/70 text-sm">
                    @forelse ($customers as $customer)
                        <tr class="hover:bg-background/40 transition-colors">
                            <td class="py-4 px-5">
                                <p class="font-semibold text-primary">{{ $customer->name }}</p>
                                <p class="text-xs text-on-surface-muted mt-0.5">{{ $customer->email }}</p>
                                @if ($customer->loyaltyAccount)
                                    <p class="text-[11px] font-mono font-semibold text-secondary mt-0.5">
                                        {{ $customer->loyaltyAccount->memberCode() }}
                                    </p>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-xs font-medium text-on-surface-muted whitespace-nowrap">
                                {{ $customer->phone ?: '-' }}
                            </td>
                            <td class="py-4 px-5 text-center font-semibold text-primary whitespace-nowrap">
                                {{ $customer->orders_count }}
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-light border border-outline-soft text-xs font-semibold text-primary">
                                    {{ number_format($customer->loyaltyAccount?->points_balance ?? 0) }} poin
                                </span>
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Terdaftar
                                </span>
                            </td>
                            <td class="py-4 px-5 text-right text-xs text-on-surface-muted whitespace-nowrap">
                                {{ $customer->created_at?->translatedFormat('d M Y') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-5 text-center text-sm text-on-surface-muted">
                                Tidak ada data pelanggan yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($customers->hasPages())
            <div class="p-4 border-t border-outline-soft">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
@endsection
