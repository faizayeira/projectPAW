@extends('admin.layout')

@section('title', 'Manajemen Produk')

@section('content')
    @php
        $resolveAdminProductImage = function (?string $imagePath): ?string {
            if (! $imagePath) {
                return null;
            }
            if (str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://') || str_starts_with($imagePath, '/')) {
                return $imagePath;
            }
            if (str_starts_with($imagePath, 'uploads/')) {
                return asset($imagePath);
            }
            return asset('storage/' . ltrim($imagePath, '/'));
        };
    @endphp

    <!-- Page Title & Primary Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-primary tracking-tight">Manajemen Produk</h1>
            <p class="text-sm text-on-surface-muted mt-1">
                Kelola daftar produk pastry, harga, batas stok, komposisi, dan visibilitas di katalog toko.
            </p>
        </div>

        <button type="button"
                onclick="openCreateProductModal()"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-sm font-semibold shadow-sm transition-all self-start sm:self-auto shrink-0">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Produk</span>
        </button>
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

    @if (session('error'))
        <div class="mb-5 flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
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
                <span class="material-symbols-outlined text-[22px]">bakery_dining</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Total Produk</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ $totalProducts }}</p>
                <p class="text-[11px] text-on-surface-muted truncate">Terdaftar di sistem</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-700 shrink-0">
                <span class="material-symbols-outlined text-[22px]">storefront</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Produk Aktif</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ $activeProducts }}</p>
                <p class="text-[11px] text-emerald-700 truncate">Tampil di katalog</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-700 shrink-0">
                <span class="material-symbols-outlined text-[22px]">warning</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Stok Menipis</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ $lowStockProducts }}</p>
                <p class="text-[11px] text-amber-700 truncate">Stok &le; 5 pcs</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-2xl border border-outline-soft p-4 flex items-center gap-3.5 shadow-sm">
            <div class="w-11 h-11 rounded-xl bg-[#F5EDE1] border border-outline-soft flex items-center justify-center text-secondary shrink-0">
                <span class="material-symbols-outlined text-[22px]">inventory_2</span>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-on-surface-muted truncate">Total Stok</p>
                <p class="font-serif text-2xl font-bold text-primary leading-tight">{{ number_format($totalStock, 0, ',', '.') }}</p>
                <p class="text-[11px] text-on-surface-muted truncate">Unit siap jual</p>
            </div>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-surface-card rounded-2xl border border-outline-soft p-3.5 sm:p-4 mb-5 shadow-sm">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-col sm:flex-row gap-3 flex-1">
                <div class="relative flex-1 max-w-md">
                    <span class="material-symbols-outlined text-[19px] text-on-surface-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">search</span>
                    <input type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Cari nama, deskripsi, atau komposisi..."
                           class="w-full pl-10 pr-4 py-2 rounded-xl border border-outline-soft bg-background/60 text-sm text-on-surface placeholder:text-on-surface-muted/70 focus:border-secondary focus:ring-secondary/30"/>
                </div>

                <select name="category"
                        onchange="this.form.submit()"
                        class="rounded-xl border border-outline-soft bg-background/60 py-2 px-3.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30 sm:w-48">
                    <option value="all" {{ $selectedCategory === 'all' ? 'selected' : '' }}>Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) $selectedCategory === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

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
                        <a href="{{ route('admin.products.index', array_filter(['q' => $search ?: null, 'category' => $selectedCategory !== 'all' ? $selectedCategory : null, 'status' => $tabKey === 'all' ? null : $tabKey])) }}"
                           class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $status === $tabKey ? 'bg-primary text-white shadow-sm' : 'text-on-surface-muted hover:text-primary' }}">
                            {{ $tabLabel }}
                        </a>
                    @endforeach
                </div>

                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-secondary-light hover:bg-outline-soft text-primary text-xs font-semibold transition-colors">
                    Cari
                </button>

                @if ($search !== '' || $selectedCategory !== 'all' || $status !== 'all')
                    <a href="{{ route('admin.products.index') }}"
                       class="px-3 py-2 rounded-xl text-xs font-medium text-on-surface-muted hover:text-primary transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Products Table Card -->
    <div class="bg-surface-card rounded-2xl border border-outline-soft shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-soft bg-background/60 text-[11px] uppercase tracking-wider text-on-surface-muted font-semibold">
                        <th class="py-3.5 px-5 w-14">No</th>
                        <th class="py-3.5 px-5">Produk</th>
                        <th class="py-3.5 px-5">Harga</th>
                        <th class="py-3.5 px-5 text-center">Stok</th>
                        <th class="py-3.5 px-5 text-center">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-soft/70 text-sm">
                    @forelse ($products as $index => $product)
                        @php
                            $rowNumber = ($products->firstItem() ?? 1) + $index;
                            $imgUrl = $resolveAdminProductImage($product->image);
                        @endphp
                        <tr class="hover:bg-background/40 transition-colors">
                            <td class="py-4 px-5 text-xs font-semibold text-on-surface-muted">
                                {{ str_pad((string) $rowNumber, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-3.5 min-w-[220px]">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden bg-secondary-light/60 border border-outline-soft shrink-0 flex items-center justify-center">
                                        @if ($imgUrl)
                                            <img src="{{ $imgUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover"/>
                                        @else
                                            <span class="material-symbols-outlined text-[20px] text-secondary">bakery_dining</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-primary truncate">{{ $product->name }}</p>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-secondary-light text-[11px] font-medium text-primary">
                                                {{ $product->category?->name ?? 'Tanpa Kategori' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-5 whitespace-nowrap font-semibold text-secondary">
                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                @if ($product->stock <= 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-red-50 border border-red-200 text-red-700 text-xs font-semibold">
                                        Habis (0)
                                    </span>
                                @elseif ($product->stock <= 5)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-semibold">
                                        {{ $product->stock }} pcs
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-secondary-light text-primary text-xs font-semibold">
                                        {{ $product->stock }} pcs
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                @if ($product->is_active)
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
                                            onclick="openEditProductModal(this)"
                                            data-id="{{ $product->id }}"
                                            data-category-id="{{ $product->category_id }}"
                                            data-name="{{ $product->name }}"
                                            data-price="{{ (int) $product->price }}"
                                            data-stock="{{ $product->stock }}"
                                            data-description="{{ $product->description ?? '' }}"
                                            data-composition="{{ $product->composition ?? '' }}"
                                            data-image="{{ $product->image ?? '' }}"
                                            data-image-preview="{{ $imgUrl ?? '' }}"
                                            data-active="{{ $product->is_active ? '1' : '0' }}"
                                            data-url="{{ route('admin.products.update', $product) }}"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-outline-soft bg-surface-card hover:bg-secondary-light/60 text-primary text-xs font-semibold transition-colors">
                                        <span class="material-symbols-outlined text-[15px]">edit</span>
                                        <span>Edit</span>
                                    </button>

                                    <button type="button"
                                            onclick="openDeleteProductModal(this)"
                                            data-name="{{ $product->name }}"
                                            data-url="{{ route('admin.products.destroy', $product) }}"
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
                                        <span class="material-symbols-outlined text-[26px]">bakery_dining</span>
                                    </div>
                                    <p class="font-serif text-lg font-bold text-primary">Belum ada produk ditemukan</p>
                                    <p class="text-xs text-on-surface-muted">
                                        @if ($search !== '' || $selectedCategory !== 'all' || $status !== 'all')
                                            Tidak ada produk yang sesuai dengan pencarian atau filter saat ini.
                                        @else
                                            Tambahkan produk pastry pertama untuk mulai ditampilkan di katalog toko.
                                        @endif
                                    </p>
                                    @if ($search !== '' || $selectedCategory !== 'all' || $status !== 'all')
                                        <a href="{{ route('admin.products.index') }}"
                                           class="inline-flex items-center gap-1.5 mt-2 px-4 py-2 rounded-xl bg-secondary-light text-primary text-xs font-semibold hover:bg-outline-soft transition-colors">
                                            Tampilkan Semua
                                        </a>
                                    @else
                                        <button type="button"
                                                onclick="openCreateProductModal()"
                                                class="inline-flex items-center gap-1.5 mt-2 px-4 py-2 rounded-xl bg-primary text-white text-xs font-semibold hover:bg-primary-dark transition-colors">
                                            <span class="material-symbols-outlined text-[16px]">add</span>
                                            Tambah Produk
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
        @if ($products->total() > 0)
            <div class="px-5 py-3.5 border-t border-outline-soft bg-background/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-on-surface-muted">
                <p>
                    Menampilkan <span class="font-semibold text-primary">{{ $products->firstItem() }}–{{ $products->lastItem() }}</span>
                    dari <span class="font-semibold text-primary">{{ $products->total() }}</span> produk
                </p>

                @if ($products->hasPages())
                    <div class="flex items-center gap-1.5">
                        @if ($products->onFirstPage())
                            <span class="px-3 py-1.5 rounded-lg border border-outline-soft text-on-surface-muted/50 cursor-not-allowed">Sebelumnya</span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}"
                               class="px-3 py-1.5 rounded-lg border border-outline-soft bg-surface-card text-primary hover:bg-secondary-light/60 font-medium transition-colors">Sebelumnya</a>
                        @endif

                        @foreach ($products->getUrlRange(max(1, $products->currentPage() - 2), min($products->lastPage(), $products->currentPage() + 2)) as $page => $url)
                            @if ($page === $products->currentPage())
                                <span class="px-3 py-1.5 rounded-lg bg-primary text-white font-semibold">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}"
                                   class="px-3 py-1.5 rounded-lg border border-outline-soft bg-surface-card text-primary hover:bg-secondary-light/60 font-medium transition-colors">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}"
                               class="px-3 py-1.5 rounded-lg border border-outline-soft bg-surface-card text-primary hover:bg-secondary-light/60 font-medium transition-colors">Berikutnya</a>
                        @else
                            <span class="px-3 py-1.5 rounded-lg border border-outline-soft text-on-surface-muted/50 cursor-not-allowed">Berikutnya</span>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>

    <!-- ==================== MODAL: TAMBAH PRODUK (Centered & Responsive) ==================== -->
    <div id="createProductModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="createProductTitle"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-[#29231F]/45 backdrop-blur-[2px]">
        <div class="w-full max-w-[94vw] sm:max-w-lg max-h-[90vh] overflow-y-auto bg-surface-card rounded-2xl border border-outline-soft shadow-2xl">
            <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-outline-soft sticky top-0 bg-surface-card z-10">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.18em] text-secondary font-semibold">Tambah Data</span>
                    <h2 id="createProductTitle" class="font-serif text-xl font-bold text-primary leading-snug">Tambah Produk Baru</h2>
                </div>
                <button type="button"
                        onclick="closeModal('createProductModal')"
                        aria-label="Tutup form"
                        class="p-1.5 rounded-lg text-on-surface-muted hover:text-primary hover:bg-secondary-light/60 transition-colors">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-5 sm:p-6 space-y-4">
                @csrf

                @if ($errors->any() && old('_modal') === 'create')
                    <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="sm:col-span-2">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="create_product_category" class="text-xs font-semibold text-primary">Kategori Produk</label>
                            <span class="text-[11px] text-on-surface-muted">*Wajib</span>
                        </div>
                        <select id="create_product_category"
                                name="category_id"
                                required
                                class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('_modal') === 'create' && (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}{{ $category->is_active ? '' : ' (Non-aktif)' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="create_product_name" class="text-xs font-semibold text-primary">Nama Produk</label>
                            <span class="text-[11px] text-on-surface-muted">*Wajib</span>
                        </div>
                        <input type="text"
                               id="create_product_name"
                               name="name"
                               maxlength="150"
                               required
                               value="{{ old('_modal') === 'create' ? old('name') : '' }}"
                               placeholder="Contoh: Almond Croissant de Paris"
                               class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-muted/70 focus:border-secondary focus:ring-secondary/30"/>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="create_product_price" class="text-xs font-semibold text-primary">Harga (Rp)</label>
                            <span class="text-[11px] text-on-surface-muted">*Wajib</span>
                        </div>
                        <input type="number"
                               id="create_product_price"
                               name="price"
                               min="0"
                               step="500"
                               required
                               value="{{ old('_modal') === 'create' ? old('price') : '' }}"
                               placeholder="38000"
                               class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30"/>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="create_product_stock" class="text-xs font-semibold text-primary">Stok (pcs)</label>
                            <span class="text-[11px] text-on-surface-muted">*Wajib</span>
                        </div>
                        <input type="number"
                               id="create_product_stock"
                               name="stock"
                               min="0"
                               required
                               value="{{ old('_modal') === 'create' ? old('stock', 0) : 0 }}"
                               class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30"/>
                    </div>
                </div>

                <div>
                    <label for="create_product_description" class="block text-xs font-semibold text-primary mb-1.5">Deskripsi Produk</label>
                    <textarea id="create_product_description"
                              name="description"
                              rows="2"
                              maxlength="3000"
                              placeholder="Jelaskan rasa, tekstur, dan keistimewaan produk..."
                              class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-muted/70 focus:border-secondary focus:ring-secondary/30">{{ old('_modal') === 'create' ? old('description') : '' }}</textarea>
                </div>

                <div>
                    <label for="create_product_composition" class="block text-xs font-semibold text-primary mb-1.5">Komposisi Bahan</label>
                    <input type="text"
                           id="create_product_composition"
                           name="composition"
                           maxlength="500"
                           value="{{ old('_modal') === 'create' ? old('composition') : '' }}"
                           placeholder="Contoh: Tepung T55, French AOP Butter, Almond, Gula"
                           class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-muted/70 focus:border-secondary focus:ring-secondary/30"/>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="create_product_image_file" class="block text-xs font-semibold text-primary mb-1.5">Upload Gambar</label>
                        <input type="file"
                               id="create_product_image_file"
                               name="image_file"
                               accept="image/*"
                               class="w-full text-xs text-on-surface-muted file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-secondary-light file:text-primary hover:file:bg-outline-soft"/>
                    </div>

                    <div>
                        <label for="create_product_image_url" class="block text-xs font-semibold text-primary mb-1.5">Atau URL Gambar</label>
                        <input type="text"
                               id="create_product_image_url"
                               name="image_url"
                               maxlength="255"
                               value="{{ old('_modal') === 'create' ? old('image_url') : '' }}"
                               placeholder="https://..."
                               class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2 text-sm text-on-surface placeholder:text-on-surface-muted/70 focus:border-secondary focus:ring-secondary/30"/>
                    </div>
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
                            onclick="closeModal('createProductModal')"
                            class="px-4 py-2.5 rounded-xl bg-secondary-light/70 hover:bg-secondary-light text-primary text-xs font-semibold transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-semibold shadow-sm transition-colors">
                        <span class="material-symbols-outlined text-[16px]">check</span>
                        <span>Simpan Produk</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==================== MODAL: EDIT PRODUK (Centered & Responsive) ==================== -->
    <div id="editProductModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="editProductTitle"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-[#29231F]/45 backdrop-blur-[2px]">
        <div class="w-full max-w-[94vw] sm:max-w-lg max-h-[90vh] overflow-y-auto bg-surface-card rounded-2xl border border-outline-soft shadow-2xl">
            <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-outline-soft sticky top-0 bg-surface-card z-10">
                <div>
                    <span class="text-[10px] uppercase tracking-[0.18em] text-secondary font-semibold">Perbarui Data</span>
                    <h2 id="editProductTitle" class="font-serif text-xl font-bold text-primary leading-snug">Edit Produk</h2>
                </div>
                <button type="button"
                        onclick="closeModal('editProductModal')"
                        aria-label="Tutup form"
                        class="p-1.5 rounded-lg text-on-surface-muted hover:text-primary hover:bg-secondary-light/60 transition-colors">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <form id="editProductForm"
                  action="{{ old('_modal') === 'edit' && old('_edit_id') ? url('/admin/products/' . old('_edit_id')) : '#' }}"
                  method="POST"
                  enctype="multipart/form-data"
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

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="sm:col-span-2">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="edit_product_category" class="text-xs font-semibold text-primary">Kategori Produk</label>
                            <span class="text-[11px] text-on-surface-muted">*Wajib</span>
                        </div>
                        <select id="edit_product_category"
                                name="category_id"
                                required
                                class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('_modal') === 'edit' && (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}{{ $category->is_active ? '' : ' (Non-aktif)' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="edit_product_name" class="text-xs font-semibold text-primary">Nama Produk</label>
                            <span class="text-[11px] text-on-surface-muted">*Wajib</span>
                        </div>
                        <input type="text"
                               id="edit_product_name"
                               name="name"
                               maxlength="150"
                               required
                               value="{{ old('_modal') === 'edit' ? old('name') : '' }}"
                               class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30"/>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="edit_product_price" class="text-xs font-semibold text-primary">Harga (Rp)</label>
                            <span class="text-[11px] text-on-surface-muted">*Wajib</span>
                        </div>
                        <input type="number"
                               id="edit_product_price"
                               name="price"
                               min="0"
                               step="500"
                               required
                               value="{{ old('_modal') === 'edit' ? old('price') : '' }}"
                               class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30"/>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="edit_product_stock" class="text-xs font-semibold text-primary">Stok (pcs)</label>
                            <span class="text-[11px] text-on-surface-muted">*Wajib</span>
                        </div>
                        <input type="number"
                               id="edit_product_stock"
                               name="stock"
                               min="0"
                               required
                               value="{{ old('_modal') === 'edit' ? old('stock') : '' }}"
                               class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30"/>
                    </div>
                </div>

                <div>
                    <label for="edit_product_description" class="block text-xs font-semibold text-primary mb-1.5">Deskripsi Produk</label>
                    <textarea id="edit_product_description"
                              name="description"
                              rows="2"
                              maxlength="3000"
                              class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30">{{ old('_modal') === 'edit' ? old('description') : '' }}</textarea>
                </div>

                <div>
                    <label for="edit_product_composition" class="block text-xs font-semibold text-primary mb-1.5">Komposisi Bahan</label>
                    <input type="text"
                           id="edit_product_composition"
                           name="composition"
                           maxlength="500"
                           value="{{ old('_modal') === 'edit' ? old('composition') : '' }}"
                           class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2.5 text-sm text-on-surface focus:border-secondary focus:ring-secondary/30"/>
                </div>

                <div id="editImagePreviewWrapper" class="hidden items-center justify-between gap-3 p-2.5 rounded-xl bg-background border border-outline-soft">
                    <div class="flex items-center gap-3 min-w-0">
                        <img id="editImagePreview" src="" alt="Preview" class="w-12 h-12 rounded-lg object-cover border border-outline-soft shrink-0"/>
                        <span class="text-xs text-on-surface-muted truncate">Gambar saat ini</span>
                    </div>
                    <label class="inline-flex items-center gap-1.5 text-xs text-red-700 cursor-pointer shrink-0">
                        <input type="checkbox" id="edit_remove_image" name="remove_image" value="1" class="rounded border-outline-soft text-red-600 focus:ring-red-500"/>
                        <span>Hapus gambar</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="edit_product_image_file" class="block text-xs font-semibold text-primary mb-1.5">Ganti Upload Gambar</label>
                        <input type="file"
                               id="edit_product_image_file"
                               name="image_file"
                               accept="image/*"
                               class="w-full text-xs text-on-surface-muted file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-secondary-light file:text-primary hover:file:bg-outline-soft"/>
                    </div>

                    <div>
                        <label for="edit_product_image_url" class="block text-xs font-semibold text-primary mb-1.5">Atau URL Gambar</label>
                        <input type="text"
                               id="edit_product_image_url"
                               name="image_url"
                               maxlength="255"
                               value="{{ old('_modal') === 'edit' ? old('image_url') : '' }}"
                               placeholder="https://..."
                               class="w-full rounded-xl border border-outline-soft bg-background/60 px-3.5 py-2 text-sm text-on-surface placeholder:text-on-surface-muted/70 focus:border-secondary focus:ring-secondary/30"/>
                    </div>
                </div>

                <div>
                    <span class="block text-xs font-semibold text-primary mb-2">Status Visibilitas</span>
                    @php
                        $editActive = old('_modal') === 'edit' ? old('is_active', '1') : '1';
                    @endphp
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="cursor-pointer">
                            <input type="radio" id="edit_product_active_1" name="is_active" value="1" class="peer sr-only" {{ $editActive == '1' ? 'checked' : '' }}/>
                            <div class="p-3 rounded-xl border border-outline-soft bg-background/50 peer-checked:bg-primary peer-checked:text-white peer-checked:border-primary transition-all">
                                <span class="block text-xs font-semibold">Aktif</span>
                                <span class="block text-[11px] opacity-80 mt-0.5">Tampil di katalog</span>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" id="edit_product_active_0" name="is_active" value="0" class="peer sr-only" {{ $editActive == '0' ? 'checked' : '' }}/>
                            <div class="p-3 rounded-xl border border-outline-soft bg-background/50 peer-checked:bg-primary peer-checked:text-white peer-checked:border-primary transition-all">
                                <span class="block text-xs font-semibold">Non-aktif</span>
                                <span class="block text-[11px] opacity-80 mt-0.5">Disembunyikan</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2.5 border-t border-outline-soft">
                    <button type="button"
                            onclick="closeModal('editProductModal')"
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

    <!-- ==================== MODAL: HAPUS PRODUK ==================== -->
    <div id="deleteProductModal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="deleteProductTitle"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#29231F]/45 backdrop-blur-[2px]">
        <div class="w-full max-w-[90vw] sm:max-w-sm bg-surface-card rounded-2xl border border-outline-soft shadow-2xl p-5 sm:p-6 space-y-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-red-50 border border-red-200 flex items-center justify-center text-red-600 shrink-0">
                    <span class="material-symbols-outlined text-[20px]">warning</span>
                </div>
                <div>
                    <h2 id="deleteProductTitle" class="font-serif text-lg font-bold text-primary">Hapus Produk</h2>
                    <p class="text-xs text-on-surface-muted mt-1 leading-relaxed">
                        Yakin ingin menghapus produk <strong id="deleteProductName" class="text-primary"></strong>?
                    </p>
                </div>
            </div>

            <form id="deleteProductForm" action="#" method="POST" class="flex items-center justify-end gap-2.5 pt-2 border-t border-outline-soft">
                @csrf
                @method('DELETE')
                <button type="button"
                        onclick="closeModal('deleteProductModal')"
                        class="px-4 py-2 rounded-xl bg-secondary-light/70 hover:bg-secondary-light text-primary text-xs font-semibold transition-colors">
                    Batal
                </button>
                <button type="submit"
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

    function openCreateProductModal() {
        openModal('createProductModal');
        const input = document.getElementById('create_product_name');
        if (input) setTimeout(() => input.focus(), 50);
    }

    function openEditProductModal(button) {
        const form = document.getElementById('editProductForm');
        form.action = button.dataset.url;

        document.getElementById('edit_product_category').value = button.dataset.categoryId || '';
        document.getElementById('edit_product_name').value = button.dataset.name || '';
        document.getElementById('edit_product_price').value = button.dataset.price || 0;
        document.getElementById('edit_product_stock').value = button.dataset.stock || 0;
        document.getElementById('edit_product_description').value = button.dataset.description || '';
        document.getElementById('edit_product_composition').value = button.dataset.composition || '';
        document.getElementById('edit_product_image_url').value = button.dataset.image || '';
        document.getElementById('edit_remove_image').checked = false;

        const previewWrapper = document.getElementById('editImagePreviewWrapper');
        const previewImg = document.getElementById('editImagePreview');
        if (button.dataset.imagePreview) {
            previewImg.src = button.dataset.imagePreview;
            previewWrapper.classList.remove('hidden');
            previewWrapper.classList.add('flex');
        } else {
            previewImg.src = '';
            previewWrapper.classList.add('hidden');
            previewWrapper.classList.remove('flex');
        }

        const isActive = button.dataset.active === '1';
        document.getElementById('edit_product_active_1').checked = isActive;
        document.getElementById('edit_product_active_0').checked = !isActive;

        openModal('editProductModal');
        setTimeout(() => document.getElementById('edit_product_name').focus(), 50);
    }

    function openDeleteProductModal(button) {
        const form = document.getElementById('deleteProductForm');
        form.action = button.dataset.url;
        document.getElementById('deleteProductName').textContent = button.dataset.name || '';
        openModal('deleteProductModal');
    }

    ['createProductModal', 'editProductModal', 'deleteProductModal'].forEach((id) => {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal(id);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            ['createProductModal', 'editProductModal', 'deleteProductModal'].forEach(closeModal);
        }
    });

    @if ($errors->any() && old('_modal') === 'create')
        openModal('createProductModal');
    @elseif ($errors->any() && old('_modal') === 'edit')
        openModal('editProductModal');
    @endif
</script>
@endpush
