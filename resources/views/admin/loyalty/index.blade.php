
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

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-3 rounded-xl">
            {{ session('error') }}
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
    @php
        $showCreateReward = $errors->any() && old('_reward_form') === 'create';
        $editErrorRewardId = ($errors->any() && old('_reward_form') === 'edit') ? old('_reward_edit_id') : null;
    @endphp
    <section class="bg-white rounded-2xl border border-[#EDE3D7] p-6 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-[#493022]">Katalog Reward</h2>
                <p class="text-sm text-[#8B7768] mt-1">
                    Kelola hadiah yang dapat ditukarkan pelanggan menggunakan poin.
                </p>
            </div>

            <button type="button"
                onclick="document.getElementById('addRewardForm').classList.toggle('hidden')"
                class="inline-flex items-center gap-1.5 bg-[#493022] hover:bg-[#654632] text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">add</span>
                <span>Tambah Reward</span>
            </button>
        </div>

        {{-- ADD REWARD FORM --}}
        <div id="addRewardForm" class="{{ $showCreateReward ? '' : 'hidden' }} rounded-xl border border-[#EDE3D7] bg-[#FCFAF7] p-5">
            <h3 class="font-bold text-[#493022] mb-4">Tambah Reward Baru</h3>
            <form action="{{ route('admin.loyalty.rewards.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <input type="hidden" name="_reward_form" value="create">

                <div>
                    <label class="block text-sm font-medium text-[#493022] mb-1.5">Nama Reward</label>
                    <input type="text" name="name" value="{{ old('_reward_form') === 'create' ? old('name') : '' }}" required
                        placeholder="Contoh: Gratis 1 Almond Croissant"
                        class="w-full border border-[#EDE3D7] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#A9784F]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#493022] mb-1.5">Jenis Reward</label>
                    <select name="reward_type" onchange="toggleRewardVoucherFields('create', this.value)"
                        class="w-full border border-[#EDE3D7] rounded-xl px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#A9784F]">
                        <option value="product" {{ (old('_reward_form') === 'create' ? old('reward_type', 'product') : 'product') === 'product' ? 'selected' : '' }}>
                            Produk Gratis (Ambil di Toko)
                        </option>
                        <option value="voucher" {{ (old('_reward_form') === 'create' ? old('reward_type') : '') === 'voucher' ? 'selected' : '' }}>
                            Voucher Potongan Checkout
                        </option>
                    </select>
                </div>

                <div id="voucherFieldsCreate" class="{{ (old('_reward_form') === 'create' && old('reward_type') === 'voucher') ? '' : 'hidden' }} md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-3 rounded-xl border border-[#EDE3D7] bg-white p-3.5">
                    <div>
                        <label class="block text-xs font-medium text-[#493022] mb-1">Jenis Potongan Voucher</label>
                        <select name="discount_type" class="w-full border border-[#EDE3D7] rounded-lg px-3 py-2 text-sm bg-white">
                            <option value="fixed" {{ old('discount_type', 'fixed') === 'fixed' ? 'selected' : '' }}>Potongan Tetap (Rp)</option>
                            <option value="percentage" {{ old('discount_type') === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-[#493022] mb-1">Nilai Potongan (Rp / %)</label>
                        <input type="number" name="discount_value" min="1" step="1"
                            value="{{ old('_reward_form') === 'create' ? old('discount_value', 15000) : 15000 }}"
                            class="w-full border border-[#EDE3D7] rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-[#493022] mb-1.5">Poin Dibutuhkan</label>
                        <input type="number" name="points_required" min="1" value="{{ old('_reward_form') === 'create' ? old('points_required') : 20 }}" required
                            class="w-full border border-[#EDE3D7] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#A9784F]">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-[#493022] mb-1.5">Stok</label>
                        <input type="number" name="stock" min="0" value="{{ old('_reward_form') === 'create' ? old('stock') : 10 }}" required
                            class="w-full border border-[#EDE3D7] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#A9784F]">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#493022] mb-1.5">Upload Gambar (Opsional)</label>
                    <input type="file" name="image_file" accept="image/*"
                        class="w-full border border-[#EDE3D7] bg-white rounded-xl px-3 py-2 text-xs text-[#6E6259]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#493022] mb-1.5">Atau URL Gambar (Opsional)</label>
                    <input type="text" name="image_url" value="{{ old('_reward_form') === 'create' ? old('image_url') : '' }}"
                        placeholder="https://... atau uploads/rewards/..."
                        class="w-full border border-[#EDE3D7] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#A9784F]">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-[#493022] mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="2" placeholder="Penjelasan singkat hadiah..."
                        class="w-full border border-[#EDE3D7] rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#A9784F]">{{ old('_reward_form') === 'create' ? old('description') : '' }}</textarea>
                </div>

                <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-3">
                    <label class="inline-flex items-center gap-2 text-sm text-[#493022]">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 accent-[#493022]">
                        <span>Aktifkan reward langsung</span>
                    </label>

                    <div class="flex items-center gap-2">
                        <button type="button"
                            onclick="document.getElementById('addRewardForm').classList.add('hidden')"
                            class="px-4 py-2 rounded-xl border border-[#EDE3D7] text-xs font-semibold text-[#6E6259] hover:bg-white transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="bg-[#493022] hover:bg-[#654632] text-white px-5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer">
                            Simpan Reward
                        </button>
                    </div>
                </div>
            </form>
        </div>

        @if($rewards->isEmpty())
            <div class="text-center py-10 text-[#8B7768]">
                Belum ada reward yang ditambahkan.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach($rewards as $reward)
                    @php
                        $rewardImageUrl = \App\Services\LoyaltyService::resolveImageUrl($reward->image);
                        $isEditOpen = (string) $editErrorRewardId === (string) $reward->id;
                    @endphp
                    <div class="border border-[#EDE3D7] rounded-xl overflow-hidden flex flex-col justify-between bg-white">
                        <div>
                            @if($rewardImageUrl)
                                <img src="{{ $rewardImageUrl }}"
                                     alt="{{ $reward->name }}"
                                     class="w-full h-40 object-cover">
                            @else
                                <div class="w-full h-40 bg-[#F5EDE1] flex items-center justify-center text-[#A9784F]">
                                    <span class="material-symbols-outlined text-[36px]">redeem</span>
                                </div>
                            @endif

                            <div class="p-4">
                                <div class="flex justify-between items-start gap-2">
                                    <h3 class="font-bold text-[#493022]">
                                        {{ $reward->name }}
                                    </h3>
                                    <span class="text-xs px-2 py-1 rounded-full shrink-0
                                        {{ $reward->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $reward->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>

                                <p class="text-sm text-[#8B7768] mt-2">
                                    {{ $reward->description ?? 'Tidak ada deskripsi.' }}
                                </p>

                                <div class="mt-3">
                                    @if (($reward->reward_type ?? 'product') === 'voucher' && (float) ($reward->discount_value ?? 0) > 0)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#F5EDE1] text-[#493022] text-xs font-semibold">
                                            Voucher Checkout: {{ $reward->discount_type === 'percentage' ? rtrim(rtrim(number_format((float) $reward->discount_value, 2, '.', ''), '0'), '.') . '%' : 'Rp ' . number_format((float) $reward->discount_value, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#FAF6EF] text-[#8B7768] text-xs font-medium border border-[#EDE3D7]">
                                            Hadiah Produk (Ambil di Toko)
                                        </span>
                                    @endif
                                </div>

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

                        <div class="px-4 pb-4 space-y-2">
                            <div class="grid grid-cols-2 gap-1.5">
                                <button type="button"
                                    onclick="document.getElementById('editReward{{ $reward->id }}').classList.toggle('hidden')"
                                    class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-lg border border-outline-soft bg-surface-card hover:bg-secondary-light/60 text-primary text-xs font-semibold transition-colors cursor-pointer">
                                    <span class="material-symbols-outlined text-[15px]">edit</span>
                                    <span>Edit</span>
                                </button>

                                <form action="{{ route('admin.loyalty.rewards.destroy', $reward->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus reward ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-lg border border-red-200 bg-red-50/60 hover:bg-red-100 text-red-700 text-xs font-semibold transition-colors cursor-pointer">
                                        <span class="material-symbols-outlined text-[15px]">delete</span>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>

                            <form action="{{ route('admin.loyalty.rewards.toggle', $reward->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-1 px-3 py-1.5 rounded-lg border text-xs font-semibold transition-colors cursor-pointer {{ $reward->is_active ? 'border-amber-200 bg-amber-50/70 hover:bg-amber-100 text-amber-800' : 'border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100 text-emerald-700' }}">
                                    <span class="material-symbols-outlined text-[15px]">{{ $reward->is_active ? 'pause_circle' : 'check_circle' }}</span>
                                    <span>{{ $reward->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                                </button>
                            </form>

                            {{-- INLINE EDIT FORM --}}
                            <div id="editReward{{ $reward->id }}" class="{{ $isEditOpen ? '' : 'hidden' }} mt-3 pt-3 border-t border-[#EDE3D7]">
                                <form action="{{ route('admin.loyalty.rewards.update', $reward->id) }}" method="POST" enctype="multipart/form-data" class="space-y-2.5">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="_reward_form" value="edit">
                                    <input type="hidden" name="_reward_edit_id" value="{{ $reward->id }}">

                                    <div>
                                        <label class="block text-xs font-medium text-[#493022] mb-1">Nama Reward</label>
                                        <input type="text" name="name" value="{{ $isEditOpen ? old('name') : $reward->name }}" required
                                            class="w-full border border-[#EDE3D7] rounded-lg px-3 py-2 text-xs">
                                    </div>

                                    @php $editRewardType = $isEditOpen ? old('reward_type', $reward->reward_type ?? 'product') : ($reward->reward_type ?? 'product'); @endphp
                                    <div>
                                        <label class="block text-xs font-medium text-[#493022] mb-1">Jenis Reward</label>
                                        <select name="reward_type" onchange="toggleRewardVoucherFields('Edit{{ $reward->id }}', this.value)"
                                            class="w-full border border-[#EDE3D7] rounded-lg px-3 py-2 text-xs bg-white">
                                            <option value="product" {{ $editRewardType === 'product' ? 'selected' : '' }}>Produk Gratis (Ambil di Toko)</option>
                                            <option value="voucher" {{ $editRewardType === 'voucher' ? 'selected' : '' }}>Voucher Potongan Checkout</option>
                                        </select>
                                    </div>

                                    <div id="voucherFieldsEdit{{ $reward->id }}" class="{{ $editRewardType === 'voucher' ? '' : 'hidden' }} grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-[11px] font-medium text-[#493022] mb-1">Tipe Potongan</label>
                                            <select name="discount_type" class="w-full border border-[#EDE3D7] rounded-lg px-2 py-1.5 text-xs bg-white">
                                                @php $editDiscType = $isEditOpen ? old('discount_type', $reward->discount_type ?? 'fixed') : ($reward->discount_type ?? 'fixed'); @endphp
                                                <option value="fixed" {{ $editDiscType === 'fixed' ? 'selected' : '' }}>Rp (Tetap)</option>
                                                <option value="percentage" {{ $editDiscType === 'percentage' ? 'selected' : '' }}>% (Persen)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-medium text-[#493022] mb-1">Nilai Potongan</label>
                                            <input type="number" name="discount_value" min="1" step="1"
                                                value="{{ $isEditOpen ? old('discount_value', $reward->discount_value) : ($reward->discount_value ?? 15000) }}"
                                                class="w-full border border-[#EDE3D7] rounded-lg px-2.5 py-1.5 text-xs">
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-xs font-medium text-[#493022] mb-1">Poin</label>
                                            <input type="number" name="points_required" min="1" value="{{ $isEditOpen ? old('points_required') : $reward->points_required }}" required
                                                class="w-full border border-[#EDE3D7] rounded-lg px-3 py-2 text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-[#493022] mb-1">Stok</label>
                                            <input type="number" name="stock" min="0" value="{{ $isEditOpen ? old('stock') : $reward->stock }}" required
                                                class="w-full border border-[#EDE3D7] rounded-lg px-3 py-2 text-xs">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-[#493022] mb-1">Deskripsi</label>
                                        <textarea name="description" rows="2" class="w-full border border-[#EDE3D7] rounded-lg px-3 py-2 text-xs">{{ $isEditOpen ? old('description') : $reward->description }}</textarea>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-[#493022] mb-1">Ganti Foto (Upload / URL)</label>
                                        <input type="file" name="image_file" accept="image/*" class="w-full border border-[#EDE3D7] rounded-lg px-2 py-1.5 text-[11px] mb-1.5">
                                        <input type="text" name="image_url" value="{{ $isEditOpen ? old('image_url') : $reward->image }}" placeholder="Atau URL gambar"
                                            class="w-full border border-[#EDE3D7] rounded-lg px-3 py-1.5 text-xs">
                                    </div>

                                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                        <label class="inline-flex items-center gap-1.5 text-[#493022]">
                                            <input type="checkbox" name="is_active" value="1" {{ ($isEditOpen ? old('is_active') : $reward->is_active) ? 'checked' : '' }} class="accent-[#493022]">
                                            <span>Aktif</span>
                                        </label>
                                        @if($reward->image)
                                            <label class="inline-flex items-center gap-1.5 text-red-700">
                                                <input type="checkbox" name="remove_image" value="1" class="accent-red-700">
                                                <span>Hapus foto</span>
                                            </label>
                                        @endif
                                    </div>

                                    <div class="flex items-center justify-end gap-2 pt-1">
                                        <button type="button"
                                            onclick="document.getElementById('editReward{{ $reward->id }}').classList.add('hidden')"
                                            class="px-3 py-1.5 rounded-lg border border-[#EDE3D7] text-xs text-[#6E6259] hover:bg-[#FAF6EF]">
                                            Batal
                                        </button>
                                        <button type="submit"
                                            class="px-3.5 py-1.5 rounded-lg bg-[#493022] text-white text-xs font-semibold hover:bg-[#654632] cursor-pointer">
                                            Simpan
                                        </button>
                                    </div>
                                </form>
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
                        <th class="px-4 py-3">ID Member</th>
                        <th class="px-4 py-3">Nama Pelanggan</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Saldo Poin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts as $account)
                        <tr class="border-b border-[#F0E8DE]">
                            <td class="px-4 py-4 font-mono text-xs font-semibold text-[#6E6259]">
                                {{ \App\Models\LoyaltyAccount::formatMemberCode((int) $account->id) }}
                            </td>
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
                            <td colspan="4" class="text-center py-8 text-[#8B7768]">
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
<script>
    function toggleRewardVoucherFields(suffix, value) {
        const key = suffix === 'create' ? 'voucherFieldsCreate' : 'voucherFields' + suffix;
        const container = document.getElementById(key);
        if (!container) return;
        container.classList.toggle('hidden', value !== 'voucher');
    }
</script>
@endsection
