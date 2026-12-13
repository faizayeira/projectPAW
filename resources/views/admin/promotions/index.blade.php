
@extends('admin.layout')

@section('title', 'Kelola Promo & Diskon')

@section('content')
<div class="space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-[#493022]" style="font-family: 'Playfair Display', serif;">
                Kelola Promo & Diskon
            </h1>
            <p class="mt-1 text-sm text-[#8B7765]">
                Atur kode promo dan diskon untuk pelanggan OVENOMA.
            </p>
        </div>

        <button type="button" onclick="document.getElementById('promoForm').classList.toggle('hidden')"
            class="rounded-lg bg-[#493022] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#65432F]">
            + Tambah Promo
        </button>
    </div>

    @if(session('success'))
        <div class="rounded-lg bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-[#8B7765]">Total Promo</p>
            <h2 class="mt-2 text-2xl font-bold text-[#493022]">{{ $totalPromotions }}</h2>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-[#8B7765]">Promo Aktif</p>
            <h2 class="mt-2 text-2xl font-bold text-green-700">{{ $activePromotions }}</h2>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-[#8B7765]">Promo Nonaktif</p>
            <h2 class="mt-2 text-2xl font-bold text-[#8B7765]">{{ $inactivePromotions }}</h2>
        </div>
    </div>

    {{-- Form Tambah Promo --}}
    <div id="promoForm" class="hidden rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-4 font-semibold text-[#493022]">Tambah Promo Baru</h2>

        <form action="{{ route('admin.promotions.store') }}" method="POST" class="grid grid-cols-1 gap-4 md:grid-cols-2">
            @csrf

            <div>
                <label class="mb-1 block text-sm font-medium">Kode Promo</label>
                <input type="text" name="code" value="{{ old('code') }}" required
                    placeholder="CONTOH: HEMAT20"
                    class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm uppercase">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Nama Promo</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    placeholder="Promo Akhir Tahun"
                    class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
            </div>

            <div class="md:col-span-2">
                <label class="mb-1 block text-sm font-medium">Deskripsi</label>
                <textarea name="description" rows="2"
                    class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Jenis Diskon</label>
                <select name="discount_type" required
                    class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
                    <option value="percentage">Persentase (%)</option>
                    <option value="fixed">Potongan Nominal (Rp)</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Nilai Diskon</label>
                <input type="number" name="discount_value" min="0.01" step="0.01" required
                    class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Minimum Pembelian (Rp)</label>
                <input type="number" name="minimum_order" min="0" step="0.01" value="0" required
                    class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Status</label>
                <select name="is_active"
                    class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Tanggal Mulai</label>
                <input type="datetime-local" name="start_at" required
                    class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium">Tanggal Berakhir</label>
                <input type="datetime-local" name="end_at" required
                    class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
            </div>

            <div class="flex items-end gap-2 md:col-span-2">
                <button type="submit"
                    class="rounded-lg bg-[#493022] px-5 py-2.5 text-sm text-white hover:bg-[#65432F]">
                    Simpan Promo
                </button>
                <button type="button" onclick="document.getElementById('promoForm').classList.add('hidden')"
                    class="rounded-lg border border-[#E5D8C8] px-5 py-2.5 text-sm text-[#493022]">
                    Batal
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Promo --}}
    <div class="overflow-hidden rounded-xl bg-white shadow-sm">
        <div class="border-b border-[#F0E7DC] p-5">
            <h2 class="font-semibold text-[#493022]">Daftar Promo</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF6EF] text-[#493022]">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Nama Promo</th>
                        <th class="px-5 py-3">Diskon</th>
                        <th class="px-5 py-3">Minimum Pembelian</th>
                        <th class="px-5 py-3">Periode</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#F0E7DC]">
                    @forelse($promotions as $promotion)
                        <tr class="text-[#654F3D]">
                            <td class="px-5 py-4 font-semibold">{{ $promotion->code }}</td>
                            <td class="px-5 py-4">
                                <div class="font-medium">{{ $promotion->name }}</div>
                                <div class="text-xs text-[#A18D7B]">{{ $promotion->description }}</div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap font-medium">
                                @if($promotion->discount_type === 'percentage')
                                    {{ number_format((float) $promotion->discount_value, 0, ',', '.') }}%
                                @else
                                    Rp {{ number_format((float) $promotion->discount_value, 0, ',', '.') }}
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                Rp {{ number_format((float) $promotion->minimum_order, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                {{ $promotion->start_at->format('d/m/Y H:i') }}
                                <div class="text-xs text-[#A18D7B]">
                                    s/d {{ $promotion->end_at->format('d/m/Y H:i') }}
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                @if($promotion->is_active)
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">Aktif</span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex flex-col items-stretch gap-1.5 min-w-[152px]">
                                    <div class="grid grid-cols-2 gap-1.5">
                                        <button type="button"
                                            onclick="document.getElementById('editPromo{{ $promotion->id }}').classList.toggle('hidden')"
                                            class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-lg border border-outline-soft bg-surface-card hover:bg-secondary-light/60 text-primary text-xs font-semibold transition-colors">
                                            <span class="material-symbols-outlined text-[15px]">edit</span>
                                            <span>Edit</span>
                                        </button>

                                        <form action="{{ route('admin.promotions.destroy', $promotion->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus promo ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-full inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-lg border border-red-200 bg-red-50/60 hover:bg-red-100 text-red-700 text-xs font-semibold transition-colors">
                                                <span class="material-symbols-outlined text-[15px]">delete</span>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>

                                    <form action="{{ route('admin.promotions.toggle', $promotion->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="w-full inline-flex items-center justify-center gap-1 px-3 py-1.5 rounded-lg border text-xs font-semibold transition-colors {{ $promotion->is_active ? 'border-amber-200 bg-amber-50/70 hover:bg-amber-100 text-amber-800' : 'border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100 text-emerald-700' }}">
                                            <span class="material-symbols-outlined text-[15px]">{{ $promotion->is_active ? 'pause_circle' : 'check_circle' }}</span>
                                            <span>{{ $promotion->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        {{-- Form Edit --}}
                        <tr id="editPromo{{ $promotion->id }}" class="hidden bg-[#FCFAF7]">
                            <td colspan="7" class="p-5">
                                <h3 class="mb-4 font-semibold text-[#493022]">Edit: {{ $promotion->code }}</h3>

                                <form action="{{ route('admin.promotions.update', $promotion->id) }}" method="POST"
                                    class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                    @csrf
                                    @method('PUT')

                                    <div>
                                        <label class="mb-1 block text-sm font-medium">Kode Promo</label>
                                        <input type="text" name="code" value="{{ $promotion->code }}" required
                                            class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-sm font-medium">Nama Promo</label>
                                        <input type="text" name="name" value="{{ $promotion->name }}" required
                                            class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="mb-1 block text-sm font-medium">Deskripsi</label>
                                        <textarea name="description" rows="2"
                                            class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">{{ $promotion->description }}</textarea>
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-sm font-medium">Jenis Diskon</label>
                                        <select name="discount_type" required
                                            class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
                                            <option value="percentage" @selected($promotion->discount_type === 'percentage')>Persentase (%)</option>
                                            <option value="fixed" @selected($promotion->discount_type === 'fixed')>Potongan Nominal (Rp)</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-sm font-medium">Nilai Diskon</label>
                                        <input type="number" name="discount_value" min="0.01" step="0.01"
                                            value="{{ $promotion->discount_value }}" required
                                            class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-sm font-medium">Minimum Pembelian (Rp)</label>
                                        <input type="number" name="minimum_order" min="0" step="0.01"
                                            value="{{ $promotion->minimum_order }}" required
                                            class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-sm font-medium">Status</label>
                                        <select name="is_active"
                                            class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
                                            <option value="1" @selected($promotion->is_active)>Aktif</option>
                                            <option value="0" @selected(!$promotion->is_active)>Nonaktif</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-sm font-medium">Tanggal Mulai</label>
                                        <input type="datetime-local" name="start_at"
                                            value="{{ $promotion->start_at->format('Y-m-d\TH:i') }}" required
                                            class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-sm font-medium">Tanggal Berakhir</label>
                                        <input type="datetime-local" name="end_at"
                                            value="{{ $promotion->end_at->format('Y-m-d\TH:i') }}" required
                                            class="w-full rounded-lg border border-[#E5D8C8] px-3 py-2 text-sm">
                                    </div>

                                    <div class="flex items-end gap-2 md:col-span-2">
                                        <button type="submit"
                                            class="rounded-lg bg-[#493022] px-5 py-2 text-sm text-white">
                                            Simpan Perubahan
                                        </button>
                                        <button type="button"
                                            onclick="document.getElementById('editPromo{{ $promotion->id }}').classList.add('hidden')"
                                            class="rounded-lg border border-[#E5D8C8] px-5 py-2 text-sm">
                                            Batal
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-[#A18D7B]">
                                Belum ada promo. Klik Tambah Promo untuk membuat promo pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
