
@extends('admin.layout')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-[#493022]" style="font-family: 'Playfair Display', serif;">
            Laporan Penjualan
        </h1>
        <p class="mt-1 text-sm text-[#8B7765]">
            Ringkasan dan riwayat transaksi penjualan OVENOMA.
        </p>
    </div>

    {{-- Filter tanggal --}}
    <div class="rounded-xl bg-white p-5 shadow-sm">
        <form action="{{ route('admin.reports.sales') }}" method="GET"
              class="flex flex-wrap items-end gap-4">

            <div>
                <label class="mb-1 block text-sm font-medium text-[#493022]">
                    Dari Tanggal
                </label>
                <input type="date" name="start_date"
                       value="{{ $startDate }}"
                       class="rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-[#493022]">
                    Sampai Tanggal
                </label>
                <input type="date" name="end_date"
                       value="{{ $endDate }}"
                       class="rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
            </div>

            <button type="submit"
                    class="rounded-lg bg-[#493022] px-5 py-2 text-sm font-medium text-white hover:bg-[#65432F]">
                Filter
            </button>

            <a href="{{ route('admin.reports.sales') }}"
               class="rounded-lg border border-[#E5D8C8] px-5 py-2 text-sm text-[#493022] hover:bg-[#FAF6EF]">
                Reset
            </a>
        </form>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-[#8B7765]">Total Pendapatan</p>
            <h2 class="mt-2 text-2xl font-bold text-[#493022]">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </h2>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-[#8B7765]">Total Transaksi</p>
            <h2 class="mt-2 text-2xl font-bold text-[#493022]">
                {{ number_format($totalTransactions, 0, ',', '.') }}
            </h2>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-[#8B7765]">Produk Terjual</p>
            <h2 class="mt-2 text-2xl font-bold text-[#493022]">
                {{ number_format($totalProductsSold, 0, ',', '.') }}
            </h2>
        </div>

    </div>

    {{-- Tabel transaksi --}}
    <div class="overflow-hidden rounded-xl bg-white shadow-sm">
        <div class="border-b border-[#F0E7DC] p-5">
            <h2 class="font-semibold text-[#493022]">Riwayat Transaksi</h2>
            <p class="mt-1 text-xs text-[#8B7765]">
                Menampilkan transaksi dengan pembayaran berhasil.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF6EF] text-[#493022]">
                    <tr>
                        <th class="px-5 py-3">No.</th>
                        <th class="px-5 py-3">No. Pesanan</th>
                        <th class="px-5 py-3">Pelanggan</th>
                        <th class="px-5 py-3">Tanggal Pembayaran</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3">Status Pesanan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#F0E7DC]">
                    @forelse ($transactions as $index => $transaction)
                        <tr class="text-[#654F3D]">
                            <td class="px-5 py-4">{{ $index + 1 }}</td>
                            <td class="px-5 py-4 font-medium">
                                {{ $transaction->order_number }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $transaction->customer_name }}
                            </td>
                            <td class="px-5 py-4">
                                {{ $transaction->paid_at
                                    ? \Carbon\Carbon::parse($transaction->paid_at)->format('d M Y, H:i')
                                    : '-' }}
                            </td>
                            <td class="px-5 py-4 font-medium">
                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="rounded-full bg-[#F5EDE1] px-3 py-1 text-xs font-medium text-[#65432F]">
                                    {{ ucwords(str_replace('_', ' ', $transaction->order_status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-[#A18D7B]">
                                Belum ada transaksi pembayaran yang berhasil.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
