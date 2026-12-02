@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
    <!-- Page Title & Primary Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-primary tracking-tight">Kelola Kategori</h1>
            <p class="text-sm text-on-surface-muted mt-1">
                Atur pengelompokan produk pastry untuk tampilan katalog toko dan input produk.
            </p>
        </div>

        <button type="button"
                onclick="openCreateModal()"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-sm font-semibold shadow-sm transition-all self-start sm:self-auto shrink-0">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Kategori</span>
        </button>
    </div>

    <!-- Flash Alerts -->
    @if (session('success'))
        <div id="flashSuccess" class="mb-5 flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-[19px] text-emerald-600">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div id="flashError" class="mb-5 flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
            <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-[19px] text-red-600">error</span>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
    @endif

    <!-- Compact Summary Info Cards ("informasi tipis-tipis") -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-6">
        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-secondary-light flex items-center justify-center text-primary shrink-0">
                <span class="material-symbols-outlined text-[22px]">category</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Total Kategori</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ $totalCategories }}</p>
                <p class="text-[11px] text-on-surface-muted truncate">Terdaftar di sistem</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-700 shrink-0">
                <span class="material-symbols-outlined text-[22px]">visibility</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Kategori Aktif</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ $activeCategories }}</p>
                <p class="text-[11px] text-emerald-700 truncate">Tampil di katalog</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-700 shrink-0">
                <span class="material-symbols-outlined text-[22px]">visibility_off</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Non-aktif</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ $inactiveCategories }}</p>
                <p class="text-[11px] text-on-surface-muted truncate">Disembunyikan</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-[#F5EDE1] border border-outline-soft flex items-center justify-center text-secondary shrink-0">
                <span class="material-symbols-outlined text-[22px]">bakery_dining</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Total Produk</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ $totalProducts }}</p>
                <p class="text-[11px] text-on-surface-muted truncate">Relasi kategori aktif</p>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-surface-card rounded-2xl border border-outline-soft p-3.5 sm:p-4 mb-5 shadow-sm">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="relative flex-1 max-w-md">
                <span class="material-symbols-outlined text-[19px] text-on-surface-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari nama atau deskripsi kategori..."
                       class="w-full pl-10 pr-4 py-2 rounded-xl border border-outline-soft bg-background/60 text-sm text-on-surface placeholder:text-on-surface-muted/70 focus:border-secondary focus:ring-secondary/30"/>
                @if ($status !== 'all')
                    <input type="hidden" name="status" value="{{ $status }}"/>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @php
                    $filterTabs = [
                        'all' => 'Semua',
                        'active' => 'Aktif',
                        'inactive' => 'Non-aktif',
                    ];
                @endphp
                <div class="inline-flex items-center p-1 rounded-xl bg-background border border-outline-soft">
                    @foreach ($filterTabs as $tabKey => $tabLabel)
                        <a href="{{ route('admin.categories.index', array_filter(['q' => $search ?: null, 'status' => $tabKey === 'all' ? null : $tabKey])) }}"
                           class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $status === $tabKey ? 'bg-primary text-white shadow-sm' : 'text-on-surface-muted hover:text-primary' }}">
                            {{ $tabLabel }}
                        </a>
                    @endforeach
                </div>

                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-secondary-light hover:bg-outline-soft text-primary text-xs font-semibold transition-colors">
                    Cari
                </button>

                @if ($search !== '' || $status !== 'all')
                    <a href="{{ route('admin.categories.index') }}"
                       class="px-3 py-2 rounded-xl text-xs font-medium text-on-surface-muted hover:text-primary transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Categories Table Card -->
    <div class="bg-surface-card rounded-2xl border border-outline-soft shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-soft bg-background/60 text-[11px] uppercase tracking-wider text-on-surface-muted font-semibold">
                        <th class="py-3.5 px-5 w-16">No</th>
                        <th class="py-3.5 px-5">Nama Kategori</th>
                        <th class="py-3.5 px-5">Deskripsi</th>
                        <th class="py-3.5 px-5 text-center">Jumlah Produk</th>
                        <th class="py-3.5 px-5 text-center">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-soft/70 text-sm">
                    @forelse ($categories as $index => $category)
                        @php
                            $rowNumber = ($categories->firstItem() ?? 1) + $index;
                        @endphp
                        <tr class="hover:bg-background/40 transition-colors">
                            <td class="py-4 px-5 text-xs font-semibold text-on-surface-muted">
                                {{ str_pad((string) $rowNumber, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="py-4 px-5">
                                <span class="font-semibold text-primary block">{{ $category->name }}</span>
                            </td>
                            <td class="py-4 px-5 text-on-surface-muted max-w-xs">
                                <p class="line-clamp-2 text-xs sm:text-sm leading-relaxed">
                                    {{ $category->description ?: 'Belum ada deskripsi.' }}
                                </p>
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-light text-primary text-xs font-semibold">
                                    {{ $category->products_count }} Produk
                                </span>
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                @if ($category->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-stone-100 border border-stone-200 text-stone-600 text-xs font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-stone-400"></span>
                                        Non-aktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <button type="button"
                                            onclick="openEditModal(this)"
                                            data-id="{{ $category->id }}"
                                            data-name="{{ $category->name }}"
                                            data-description="{{ $category->description ?? '' }}"
                                            data-active="{{ $category->is_active ? '1' : '0' }}"
                                            data-url="{{ route('admin.categories.update', $category) }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-outline-soft bg-surface-card hover:bg-secondary-light/60 text-primary text-xs font-semibold transition-colors">
                                        <span class="material-symbols-outlined text-[15px]">edit</span>
                                        <span>Edit</span>
                                    </button>

                                    <button type="button"
                                            onclick="openDeleteModal(this)"
                                            data-name="{{ $category->name }}"
                                            data-products-count="{{ $category->products_count }}"
                                            data-url="{{ route('admin.categories.destroy', $category) }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-red-200 bg-red-50/60 hover:bg-red-100 text-red-700 text-xs font-semibold transition-colors">
                                        <span class="material-symbols-outlined text-[15px]">delete</span>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-6 text-center">
                                <div class="max-w-sm mx-auto space-y-2.5">
                                    <div class="w-12 h-12 mx-auto rounded-2xl bg-secondary-light flex items-center justify-center text-secondary">
                                        <span class="material-symbols-outlined text-[26px]">inventory_2</span>
                                    </div>
                                    <p class="font-serif text-lg font-bold text-primary">Belum ada kategori ditemukan</p>
                                    <p class="text-xs text-on-surface-muted">
                                        @if ($search !== '' || $status !== 'all')
                                            Tidak ada kategori yang sesuai dengan pencarian atau filter saat ini.
                                        @else
                                            Tambahkan kategori produk pertama untuk mulai mengelompokkan menu pastry.
                                        @endif
                                    </p>
                                    @if ($search !== '' || $status !== 'all')
                                        <a href="{{ route('admin.categories.index') }}"
                                           class="inline-flex items-center gap-1.5 mt-2 px-4 py-2 rounded-xl bg-secondary-light text-primary text-xs font-semibold hover:bg-outline-soft transition-colors">
                                            Tampilkan Semua
                                        </a>
                                    @else
                                        <button type="button"
                                                onclick="openCreateModal()"
                                                class="inline-flex items-center gap-1.5 mt-2 px-4 py-2 rounded-xl bg-primary text-white text-xs font-semibold hover:bg-primary-dark transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">add</span>
                                            Tambah Kategori
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        @if ($categories->total() > 0)
            <div class="px-5 py-3.5 border-t border-outline-soft bg-background/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-on-surface-muted">
                <p>
                    Menampilkan <span class="font-semibold text-primary">{{ $categories->firstItem() }}–{{ $categories->lastItem() }}</span>
                    dari <span class="font-semibold text-primary">{{ $categories->total() }}</span> kategori
                </p>

                @if ($categories->hasPages())
                    <div class="flex items-center gap-1.5">
                        @if ($categories->onFirstPage())
                            <span class="px-3 py-1.5 rounded-lg border border-outline-soft text-on-surface-muted/50 cursor-not-allowed">Sebelumnya</span>
                        @else
                            <a href="{{ $categories->previousPageUrl() }}"
                               class="px-3 py-1.5 rounded-lg border border-outline-soft bg-surface-card text-primary hover:bg-secondary-light/60 font-medium transition-colors">Sebelumnya</a>
                        @endif

                        @foreach ($categories->getUrlRange(max(1, $categories->currentPage() - 2), min($categories->lastPage(), $categories->currentPage() + 2)) as $page => $url)
                            @if ($page === $categories->currentPage())
                                <span class="px-3 py-1.5 rounded-lg bg-primary text-white font-semibold">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}"
                                   class="px-3 py-1.5 rounded-lg border border-outline-soft bg-surface-card text-primary hover:bg-secondary-light/60 font-medium transition-colors">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($categories->hasMorePages())
                            <a href="{{ $categories->nextPageUrl() }}"
                               class="px-3 py-1.5 rounded-lg border border-outline-soft bg-surface-card text-primary hover:bg-secondary-light/60 font-medium transition-colors">Berikutnya</a>
                        @else
                            <span class="px-3 py-1.5 rounded-lg border border-outline-soft text-on-surface-muted/50 cursor-not-allowed">Berikutnya</span>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- ==================== MODAL: TAMBAH KATEGORI (Centered & Responsive) ==================== -->
    <div id="createCategoryModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="createModalTitle"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-[#29231F]/45 backdrop-blur-[2px]">
        <div class="w-full max-w-[92vw] sm:max-w-md max-h-[90vh] overflow-y-auto bg-surface-card rounded-2xl border border-outline-soft shadow-2xl">
            <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-outline-soft">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.18em] text-secondary font-semibold">Tambah Data</span>
                    <h2 id="createModalTitle" class="font-serif text-xl font-bold text-primary leading-snug">Tambah Kategori Baru</h2>
                </div>
                <button type="button"
                        onclick="closeModal('createCategoryModal')"
                        aria-label="Tutup form"
                        class="p-1.5 rounded-lg text-on-surface-muted hover:text-primary hover:bg-secondary-light/60 transition-colors">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <form action="{{ route('admin.categories.store') }}" method="POST" class="p-5 sm:p-6 space-y-4">
                @csrf

                @if ($errors->any() && old('_modal') === 'create')
                    <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="create_name" class="text-xs font-semibold text-primary">Nama Kategori</label>
                        <span class="text-[11px] text-on-surface-muted">*Wajib</span>
                    </div>
                    <input type="text"
                           id="create_name"
                           name="name"
                           maxlength="100"
                           required
                           value="{{ old('_modal') === 'create' ? old('name') : '' }}"
                           placeholder="Contoh: Artisan Pastry"
                           class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-muted/70 focus:border-secondary focus:ring-secondary/30"/>
                </div>

                <div>
                    <label for="create_description" class="block text-xs font-semibold text-primary mb-1.5">Deskripsi Singkat</label>
                    <textarea id="create_description"
                              name="description"
                              rows="3"
                              maxlength="1000"
                              placeholder="Jelaskan karakteristik kategori pastry ini..."
                              class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-muted/70 focus:border-secondary focus:ring-secondary/30">{{ old('_modal') === 'create' ? old('description') : '' }}</textarea>
                </div>

                <div>
                    <span class="block text-xs font-semibold text-primary mb-2">Status Visibilitas</span>
                    @php
                        $createActive = old('_modal') === 'create' ? old('is_active', '1') : '1';
                    @endphp
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="cursor-pointer">
                            <input type="radio" name="is_active" value="1" class="peer sr-only" {{ $createActive == '1' ? 'checked' : '' }}/>
                            <div class="p-3 rounded-xl border border-outline-soft bg-background/50 peer-checked:bg-primary peer-checked:text-white peer-checked:border-primary transition-all">
                                <span class="block text-xs font-semibold">Aktif</span>
                                <span class="block text-[11px] opacity-80 mt-0.5">Tampil di katalog</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="is_active" value="0" class="peer sr-only" {{ $createActive == '0' ? 'checked' : '' }}/>
                            <div class="p-3 rounded-xl border border-outline-soft bg-background/50 peer-checked:bg-primary peer-checked:text-white peer-checked:border-primary transition-all">
                                <span class="block text-xs font-semibold">Non-aktif</span>
                                <span class="block text-[11px] opacity-80 mt-0.5">Disembunyikan</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2.5 border-t border-outline-soft">
                    <button type="button"
                            onclick="closeModal('createCategoryModal')"
                            class="px-4 py-2.5 rounded-xl bg-secondary-light/70 hover:bg-secondary-light text-primary text-xs font-semibold transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-semibold shadow-sm transition-colors">
                        <span class="material-symbols-outlined text-[16px]">check</span>
                        <span>Simpan Kategori</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL: EDIT KATEGORI (Centered & Responsive) ==================== -->
    <div id="editCategoryModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="editModalTitle"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-[#29231F]/45 backdrop-blur-[2px]">
        <div class="w-full max-w-[92vw] sm:max-w-md max-h-[90vh] overflow-y-auto bg-surface-card rounded-2xl border border-outline-soft shadow-2xl">
            <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-outline-soft">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.18em] text-secondary font-semibold">Perbarui Data</span>
                    <h2 id="editModalTitle" class="font-serif text-xl font-bold text-primary leading-snug">Edit Kategori</h2>
                </div>
                <button type="button"
                        onclick="closeModal('editCategoryModal')"
                        aria-label="Tutup form"
                        class="p-1.5 rounded-lg text-on-surface-muted hover:text-primary hover:bg-secondary-light/60 transition-colors">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <form id="editCategoryForm"
                  action="{{ old('_modal') === 'edit' && old('_edit_id') ? url('/admin/categories/' . old('_edit_id')) : '#' }}"
                  method="POST"
                  class="p-5 sm:p-6 space-y-4">
                @csrf
                @method('PUT')

                @if ($errors->any() && old('_modal') === 'edit')
                    <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="edit_name" class="text-xs font-semibold text-primary">Nama Kategori</label>
                        <span class="text-[11px] text-on-surface-muted">*Wajib</span>
                    </div>
                    <input type="text"
                           id="edit_name"
                           name="name"
                           maxlength="100"
                           required
                           value="{{ old('_modal') === 'edit' ? old('name') : '' }}"
                           class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30"/>
                </div>

                <div>
                    <label for="edit_description" class="block text-xs font-semibold text-primary mb-1.5">Deskripsi Singkat</label>
                    <textarea id="edit_description"
                              name="description"
                              rows="3"
                              maxlength="1000"
                              class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30">{{ old('_modal') === 'edit' ? old('description') : '' }}</textarea>
                </div>

                <div>
                    <span class="block text-xs font-semibold text-primary mb-2">Status Visibilitas</span>
                    @php
                        $editActive = old('_modal') === 'edit' ? old('is_active', '1') : '1';
                    @endphp
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="cursor-pointer">
                            <input type="radio" id="edit_active_1" name="is_active" value="1" class="peer sr-only" {{ $editActive == '1' ? 'checked' : '' }}/>
                            <div class="p-3 rounded-xl border border-outline-soft bg-background/50 peer-checked:bg-primary peer-checked:text-white peer-checked:border-primary transition-all">
                                <span class="block text-xs font-semibold">Aktif</span>
                                <span class="block text-[11px] opacity-80 mt-0.5">Tampil di katalog</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" id="edit_active_0" name="is_active" value="0" class="peer sr-only" {{ $editActive == '0' ? 'checked' : '' }}/>
                            <div class="p-3 rounded-xl border border-outline-soft bg-background/50 peer-checked:bg-primary peer-checked:text-white peer-checked:border-primary transition-all">
                                <span class="block text-xs font-semibold">Non-aktif</span>
                                <span class="block text-[11px] opacity-80 mt-0.5">Disembunyikan</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2.5 border-t border-outline-soft">
                    <button type="button"
                            onclick="closeModal('editCategoryModal')"
                            class="px-4 py-2.5 rounded-xl bg-secondary-light/70 hover:bg-secondary-light text-primary text-xs font-semibold transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-semibold shadow-sm transition-colors">
                        <span class="material-symbols-outlined text-[16px]">check</span>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL: HAPUS KATEGORI ==================== -->
    <div id="deleteCategoryModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="deleteModalTitle"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#29231F]/45 backdrop-blur-[2px]">
        <div class="w-full max-w-[90vw] sm:max-w-sm bg-surface-card rounded-2xl border border-outline-soft shadow-2xl p-5 sm:p-6 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-red-50 border border-red-200 flex items-center justify-center text-red-600 shrink-0">
                    <span class="material-symbols-outlined text-[20px]">warning</span>
                </div>
                <div>
                    <h2 id="deleteModalTitle" class="font-serif text-lg font-bold text-primary">Hapus Kategori</h2>
                    <p class="text-xs text-on-surface-muted mt-1 leading-relaxed">
                        Yakin ingin menghapus kategori <strong id="deleteCategoryName" class="text-primary"></strong>?
                    </p>
                </div>
            </div>

            <div id="deleteProductWarning" class="hidden p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs leading-relaxed">
                Kategori ini masih terhubung dengan <strong id="deleteProductsCount">0</strong> produk, sehingga tidak dapat dihapus demi menjaga integritas data.
            </div>

            <form id="deleteCategoryForm" action="#" method="POST" class="flex items-center justify-end gap-2.5 pt-2 border-t border-outline-soft">
                @csrf
                @method('DELETE')
                <button type="button"
                        onclick="closeModal('deleteCategoryModal')"
                        class="px-4 py-2 rounded-xl bg-secondary-light/70 hover:bg-secondary-light text-primary text-xs font-semibold transition-colors">
                    Batal
                </button>
                <button type="submit"
                        id="confirmDeleteBtn"
                        class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition-colors">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    function openCreateModal() {
        openModal('createCategoryModal');
        const input = document.getElementById('create_name');
        if (input) setTimeout(() => input.focus(), 50);
    }

    function openEditModal(button) {
        const form = document.getElementById('editCategoryForm');
        form.action = button.dataset.url;
        document.getElementById('edit_name').value = button.dataset.name || '';
        document.getElementById('edit_description').value = button.dataset.description || '';

        const isActive = button.dataset.active === '1';
        document.getElementById('edit_active_1').checked = isActive;
        document.getElementById('edit_active_0').checked = !isActive;

        openModal('editCategoryModal');
        setTimeout(() => document.getElementById('edit_name').focus(), 50);
    }

    function openDeleteModal(button) {
        const form = document.getElementById('deleteCategoryForm');
        const warning = document.getElementById('deleteProductWarning');
        const confirmBtn = document.getElementById('confirmDeleteBtn');
        const count = parseInt(button.dataset.productsCount || '0', 10);

        form.action = button.dataset.url;
        document.getElementById('deleteCategoryName').textContent = button.dataset.name || '';
        document.getElementById('deleteProductsCount').textContent = count;

        if (count > 0) {
            warning.classList.remove('hidden');
            confirmBtn.classList.add('hidden');
        } else {
            warning.classList.add('hidden');
            confirmBtn.classList.remove('hidden');
        }

        openModal('deleteCategoryModal');
    }

    // Close modal when clicking backdrop or pressing Escape
    ['createCategoryModal', 'editCategoryModal', 'deleteCategoryModal'].forEach((id) => {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal(id);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            ['createCategoryModal', 'editCategoryModal', 'deleteCategoryModal'].forEach(closeModal);
        }
    });

    // Reopen relevant modal automatically if validation errors occurred
    @if ($errors->any() && old('_modal') === 'create')
        openModal('createCategoryModal');
    @elseif ($errors->any() && old('_modal') === 'edit')
        openModal('editCategoryModal');
    @endif
</script>
@endpush
