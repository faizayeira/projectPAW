
@extends('admin.layout')

@section('title', 'Kelola Loyalty Card')

@section('content')
<div class="space-y-8">

    {{-- PAGE HEADER --}}
    <div>
        <p class="text-sm text-[#A9784F] font-semibold tracking-widest uppercase">
            Manajemen Pelanggan
        </p>
        <h1 class="text-3xl font-bold text-[#493022]"
            style="font-family: 'Playfair Display', serif;">
            Kelola Loyalty Card
        </h1>
        <p class="text-sm text-[#8B7768] mt-2">
            Pantau poin pelanggan dan kelola penukaran reward OVENOMA.
        </p>
    </div>

    {{-- NOTIFICATION --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-3 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-xl">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- STATISTICS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="bg-white rounded-2xl p-6 border border-[#EDE3D7]">
            <p class="text-sm text-[#8B7768]">Total Poin Beredar</p>
            <h2 class="text-3xl font-bold text-[#493022] mt-3">
                {{ number_format($totalPoints, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-[#A9784F] mt-2">Poin seluruh pelanggan</p>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-[#EDE3D7]">
            <p class="text-sm text-[#8B7768]">Total Member</p>
            <h2 class="text-3xl font-bold text-[#493022] mt-3">
                {{ number_format($memberCount, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-[#A9784F] mt-2">Pelanggan terdaftar</p>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-[#EDE3D7]">
            <p class="text-sm text-[#8B7768]">Penukaran Bulan Ini</p>
            <h2 class="text-3xl font-bold text-[#493022] mt-3">
                {{ number_format($monthlyRedemptions, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-[#A9784F] mt-2">Permintaan penukaran reward</p>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-[#EDE3D7]">
            <p class="text-sm text-[#8B7768]">Reward Aktif</p>
            <h2 class="text-3xl font-bold text-[#493022] mt-3">
                {{ number_format($activeRewards, 0, ',', '.') }}
            </h2>
            <p class="text-xs text-[#A9784F] mt-2">Reward tersedia</p>
        </div>

    </div>
    
    {{-- LOYALTY SCHEME --}}
    
    <section class="bg-white rounded-2xl border border-[#EDE3D7] p-6">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
            <div>
                <h2 class="text-xl font-bold text-[#493022]">
                    Pengaturan Skema Poin
                </h2>
                <p class="text-sm text-[#8B7768] mt-1">
                    Atur ketentuan perolehan poin pelanggan.
                </p>
            </div>

            <span class="px-4 py-2 rounded-full text-xs font-semibold
                {{ ($settings->is_active ?? true) ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                {{ ($settings->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>

        <form action="{{ route('admin.loyalty.update-settings') }}"
            method="POST"
            class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-[#493022] mb-2">
                        Minimum Pembelian (Rp)
                    </label>
                    <input
                        type="number"
                        name="minimum_purchase"
                        min="1"
                        required
                        value="{{ old('minimum_purchase', $settings->minimum_purchase ?? 10000) }}"
                        class="w-full border border-[#EDE3D7] rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#A9784F]"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#493022] mb-2">
                        Poin yang Diperoleh
                    </label>
                    <input
                        type="number"
                        name="points_earned"
                        min="1"
                        required
                        value="{{ old('points_earned', $settings->points_earned ?? 1) }}"
                        class="w-full border border-[#EDE3D7] rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#A9784F]"
                    >
                </div>
            </div>

            <label class="flex items-center gap-3 text-sm text-[#493022]">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    {{ ($settings->is_active ?? true) ? 'checked' : '' }}
                    class="w-4 h-4 accent-[#493022]"
                >
                Aktifkan skema loyalty
            </label>

            <button
                type="submit"
                class="bg-[#493022] hover:bg-[#654632] text-white px-6 py-3 rounded-xl text-sm font-semibold transition">
                Simpan Pengaturan
            </button>
        </form>
    </section>


    {{-- REWARD CATALOG --}}
    <section class="bg-white rounded-2xl border border-[#EDE3D7] p-6">
        <div class="mb-5">
            <h2 class="text-xl font-bold text-[#493022]">Katalog Reward</h2>
            <p class="text-sm text-[#8B7768] mt-1">
                Daftar hadiah yang dapat ditukarkan menggunakan poin.
            </p>
        </div>

        @if($rewards->isEmpty())
            <div class="text-center py-10 text-[#8B7768]">
                Belum ada reward yang ditambahkan.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach($rewards as $reward)
                    <div class="border border-[#EDE3D7] rounded-xl overflow-hidden">
                        @if($reward->image)
                            <img src="{{ asset('storage/' . $reward->image) }}"
                                 alt="{{ $reward->name }}"
                                 class="w-full h-40 object-cover">
                        @else
                            <div class="w-full h-40 bg-[#F5EDE1] flex items-center justify-center">
                                <span class="text-4xl">🎁</span>
                            </div>
                        @endif

                        <div class="p-4">
                            <div class="flex justify-between items-start gap-2">
                                <h3 class="font-bold text-[#493022]">
                                    {{ $reward->name }}
                                </h3>
                                <span class="text-xs px-2 py-1 rounded-full
                                    {{ $reward->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $reward->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>

                            <p class="text-sm text-[#8B7768] mt-2">
                                {{ $reward->description ?? 'Tidak ada deskripsi.' }}
                            </p>

                            <div class="flex justify-between items-center mt-4">
                                <span class="font-bold text-[#A9784F]">
                                    {{ number_format($reward->points_required, 0, ',', '.') }} poin
                                </span>
                                <span class="text-xs text-[#8B7768]">
                                    Stok: {{ $reward->stock }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- CUSTOMER POINTS --}}
    <section class="bg-white rounded-2xl border border-[#EDE3D7] p-6">
        <div class="mb-5">
            <h2 class="text-xl font-bold text-[#493022]">Data Poin Pelanggan</h2>
            <p class="text-sm text-[#8B7768] mt-1">
                Informasi saldo poin setiap member OVENOMA.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#FAF6EF] text-[#493022]">
                    <tr>
                        <th class="px-4 py-3">Nama Pelanggan</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Saldo Poin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts as $account)
                        <tr class="border-b border-[#F0E8DE]">
                            <td class="px-4 py-4 font-medium text-[#493022]">
                                {{ $account->name }}
                            </td>
                            <td class="px-4 py-4 text-[#8B7768]">
                                {{ $account->email }}
                            </td>
                            <td class="px-4 py-4 font-semibold text-[#A9784F]">
                                {{ number_format($account->points_balance, 0, ',', '.') }} poin
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-8 text-[#8B7768]">
                                Belum ada data member loyalty.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- REWARD REDEMPTIONS --}}
    <section class="bg-white rounded-2xl border border-[#EDE3D7] p-6">
        <div class="mb-5">
            <h2 class="text-xl font-bold text-[#493022]">Permintaan Penukaran Reward</h2>
            <p class="text-sm text-[#8B7768] mt-1">
                Periksa dan perbarui status penukaran reward pelanggan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#FAF6EF] text-[#493022]">
                    <tr>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Reward</th>
                        <th class="px-4 py-3">Poin</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($redemptions as $redemption)
                        <tr class="border-b border-[#F0E8DE]">
                            <td class="px-4 py-4 font-medium text-[#493022]">
                                {{ $redemption->name }}
                            </td>
                            <td class="px-4 py-4">{{ $redemption->reward_name }}</td>
                            <td class="px-4 py-4">
                                {{ number_format($redemption->points_spent, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4">
                                {{ \Carbon\Carbon::parse($redemption->created_at)->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    @if($redemption->status === 'approved') bg-blue-50 text-blue-700
                                    @elseif($redemption->status === 'completed') bg-green-50 text-green-700
                                    @elseif($redemption->status === 'cancelled') bg-red-50 text-red-700
                                    @else bg-yellow-50 text-yellow-700
                                    @endif">
                                    {{ ucfirst($redemption->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                @if($redemption->status === 'pending' || $redemption->status === 'approved')
                                    <form action="{{ route('admin.loyalty.update-status', $redemption->id) }}"
                                          method="POST"
                                          class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')

                                        <select name="status"
                                                class="border border-[#EDE3D7] rounded-lg px-2 py-2 text-xs">
                                            @if($redemption->status === 'pending')
                                                <option value="approved">Setujui</option>
                                                <option value="cancelled">Batalkan</option>
                                            @else
                                                <option value="completed">Selesai</option>
                                                <option value="cancelled">Batalkan</option>
                                            @endif
                                        </select>

                                        <button type="submit"
                                                class="bg-[#493022] text-white px-3 py-2 rounded-lg text-xs">
                                            Simpan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-[#8B7768]">Tidak ada aksi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-[#8B7768]">
                                Belum ada permintaan penukaran reward.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- POINT ACTIVITY --}}
    <section class="bg-white rounded-2xl border border-[#EDE3D7] p-6">
        <div class="mb-5">
            <h2 class="text-xl font-bold text-[#493022]">Riwayat Aktivitas Poin</h2>
            <p class="text-sm text-[#8B7768] mt-1">
                Sepuluh aktivitas poin pelanggan terbaru.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#FAF6EF] text-[#493022]">
                    <tr>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Aktivitas</th>
                        <th class="px-4 py-3">Keterangan</th>
                        <th class="px-4 py-3">Perubahan Poin</th>
                        <th class="px-4 py-3">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                        <tr class="border-b border-[#F0E8DE]">
                            <td class="px-4 py-4 font-medium text-[#493022]">
                                {{ $transaction->name }}
                            </td>
                            <td class="px-4 py-4">
                                {{ ucfirst($transaction->type) }}
                            </td>
                            <td class="px-4 py-4 text-[#8B7768]">
                                {{ $transaction->description ?? '-' }}
                            </td>
                            <td class="px-4 py-4 font-semibold
                                {{ $transaction->points >= 0 ? 'text-green-700' : 'text-red-600' }}">
                                {{ $transaction->points > 0 ? '+' : '' }}{{ number_format($transaction->points, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4">
                                {{ \Carbon\Carbon::parse($transaction->created_at)->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-[#8B7768]">
                                Belum ada riwayat aktivitas poin.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
