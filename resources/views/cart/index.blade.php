
@extends('layouts.app')

@section('title', 'Keranjang Belanja | OVENOMA')

@section('content')

<style>
    .ovenoma-cart {
        background: #faf8f1;
        min-height: 80vh;
        padding: 45px 6%;
        color: #49362d;
        font-family: inherit;
    }

    .cart-heading {
        margin-bottom: 35px;
    }

    .cart-heading h1 {
        font-family: Georgia, serif;
        font-size: 30px;
        margin-bottom: 8px;
    }

    .cart-heading p {
        color: #82766c;
        font-size: 14px;
    }

    .cart-layout {
        display: grid;
        grid-template-columns: 1.8fr 1fr;
        gap: 35px;
        align-items: start;
    }

    .cart-products,
    .cart-summary {
        background: #fffdf8;
        border: 1px solid #eee7dc;
        border-radius: 12px;
        padding: 25px;
    }

    .cart-product {
        display: grid;
        grid-template-columns: 95px 1fr auto;
        gap: 20px;
        align-items: center;
        padding: 22px 0;
        border-bottom: 1px solid #eee7dc;
    }

    .cart-product img {
        width: 95px;
        height: 95px;
        object-fit: cover;
        border-radius: 9px;
    }

    .product-info h3 {
        font-family: Georgia, serif;
        font-size: 17px;
        margin: 5px 0;
    }

    .product-info p {
        font-size: 13px;
        color: #a18468;
    }

    .product-price {
        font-weight: 600;
        font-size: 14px;
    }

    .quantity-control {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 12px;
    }

    .quantity-control button {
        border: none;
        background: #f1ebe1;
        color: #49362d;
        width: 27px;
        height: 27px;
        border-radius: 50%;
        cursor: pointer;
    }

    .quantity-control button:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    .quantity-control span {
        font-size: 14px;
    }

    .product-subtotal {
        text-align: right;
        font-weight: 600;
        white-space: nowrap;
    }

    .delete-button {
        border: none;
        background: transparent;
        color: #a45e4b;
        cursor: pointer;
        margin-top: 10px;
        font-size: 13px;
    }

    .cart-summary h2 {
        font-family: Georgia, serif;
        font-size: 22px;
        margin-bottom: 25px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        margin: 18px 0;
        font-size: 14px;
    }

    .summary-total {
        border-top: 1px solid #eee7dc;
        padding-top: 20px;
        font-weight: bold;
        font-size: 18px;
    }

    .checkout-button {
        display: block;
        width: 100%;
        text-align: center;
        padding: 16px;
        background: #543c31;
        color: white;
        border-radius: 30px;
        text-decoration: none;
        margin-top: 25px;
        transition: .3s;
    }

    .checkout-button:hover {
        background: #765746;
        color: white;
    }

    .continue-shopping {
        display: inline-block;
        margin-top: 25px;
        color: #765746;
        text-decoration: none;
        font-size: 14px;
    }

    .empty-cart {
        text-align: center;
        padding: 65px 20px;
    }

    .empty-cart h2 {
        font-family: Georgia, serif;
        margin-bottom: 12px;
    }

    .empty-cart p {
        color: #82766c;
        margin-bottom: 25px;
    }

    .alert-message {
        padding: 13px 18px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .alert-success {
        background: #e8f2e6;
        color: #35633a;
    }

    .alert-error {
        background: #f8e7e3;
        color: #923f32;
    }

    @media (max-width: 850px) {
        .cart-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 550px) {
        .ovenoma-cart {
            padding: 30px 4%;
        }

        .cart-product {
            grid-template-columns: 75px 1fr;
            gap: 12px;
        }

        .cart-product img {
            width: 75px;
            height: 75px;
        }

        .product-subtotal {
            grid-column: 2;
            text-align: left;
        }
    }
</style>

<div class="ovenoma-cart">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert-message alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-message alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-message alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <div id="cart-ajax-alert" class="alert-message" style="display: none;"></div>

    {{-- Judul halaman --}}
    <div class="cart-heading">
        <h1>Keranjang Belanja</h1>
        <p>
            Anda memiliki <span id="cart-heading-count">{{ $cartCount }}</span> produk
            dalam keranjang belanja.
        </p>
    </div>

    {{-- Tampilan keranjang kosong --}}
    <div id="cart-empty-state" class="cart-products empty-cart" style="{{ $cart->items->isEmpty() ? '' : 'display: none;' }}">
        <h2>Keranjang Anda Masih Kosong</h2>
        <p>
            Sepertinya Anda belum memilih produk
            favorit dari OVENOMA.
        </p>

        <a href="{{ route('catalog') }}"
           class="checkout-button">
            Mulai Belanja
        </a>
    </div>

    @if($cart->items->isNotEmpty())

        <div id="cart-filled-wrapper" class="cart-layout">

            {{-- Daftar produk --}}
            <div class="cart-products">

                <h2>Produk Anda</h2>

                @foreach($cart->items as $item)

                    @if($item->product)

                        @php
                            $product = $item->product;

                            $itemSubtotal =
                                $product->price * $item->quantity;
                        @endphp

                        <div class="cart-product" id="cart-item-row-{{ $item->id }}">

                            {{-- Foto produk --}}
                            <div>
                                @if($product->imageUrl())
                                    <img
                                        src="{{ $product->imageUrl() }}"
                                        alt="{{ $product->name }}"
                                    >
                                @else
                                    <img
                                        src="https://placehold.co/200x200/f1e9dc/543c31?text=OVENOMA"
                                        alt="Foto produk"
                                    >
                                @endif
                            </div>

                            {{-- Informasi produk --}}
                            <div class="product-info">

                                <h3>{{ $product->name }}</h3>

                                <p>
                                    Rp {{ number_format(
                                        $product->price,
                                        0, ',', '.'
                                    ) }}
                                </p>

                                <small>
                                    Sisa stok: {{ $product->stock }} pcs
                                </small>

                                {{-- Tombol jumlah --}}
                                <div class="quantity-control">

                                    {{-- Kurangi jumlah --}}
                                    <form
                                        action="{{ route('cart.update', $item->id) }}"
                                        method="POST"
                                        class="cart-qty-form"
                                        data-item-id="{{ $item->id }}"
                                        data-delta="-1"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="quantity"
                                            value="{{ max(1, $item->quantity - 1) }}"
                                        >

                                        <button
                                            type="submit"
                                            id="cart-dec-btn-{{ $item->id }}"
                                            {{ $item->quantity <= 1 ? 'disabled' : '' }}
                                        >
                                            −
                                        </button>
                                    </form>

                                    <span id="cart-item-qty-{{ $item->id }}" data-qty="{{ $item->quantity }}">{{ $item->quantity }}</span>

                                    {{-- Tambah jumlah --}}
                                    <form
                                        action="{{ route('cart.update', $item->id) }}"
                                        method="POST"
                                        class="cart-qty-form"
                                        data-item-id="{{ $item->id }}"
                                        data-delta="1"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="quantity"
                                            value="{{ $item->quantity + 1 }}"
                                        >

                                        <button
                                            type="submit"
                                            id="cart-inc-btn-{{ $item->id }}"
                                            {{ $item->quantity >= $product->stock ? 'disabled' : '' }}
                                        >
                                            +
                                        </button>
                                    </form>

                                </div>

                                {{-- Hapus produk --}}
                                <form
                                    action="{{ route('cart.destroy', $item->id) }}"
                                    method="POST"
                                    class="cart-delete-form"
                                    data-item-id="{{ $item->id }}"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="delete-button"
                                    >
                                        Hapus Produk
                                    </button>
                                </form>

                            </div>

                            {{-- Subtotal produk --}}
                            <div class="product-subtotal" id="cart-item-subtotal-{{ $item->id }}">
                                Rp {{ number_format(
                                    $itemSubtotal,
                                    0, ',', '.'
                                ) }}
                            </div>

                        </div>

                    @endif

                @endforeach

                <a href="{{ route('catalog') }}"
                   class="continue-shopping">
                    ← Lanjut Belanja
                </a>

            </div>

            {{-- Ringkasan pesanan --}}
            <div class="cart-summary">

                <h2>Ringkasan Pesanan</h2>

                <div class="summary-row">
                    <span>Total Produk</span>
                    <span id="summary-total-pcs">{{ $cartCount }} pcs</span>
                </div>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="summary-subtotal">
                        Rp {{ number_format(
                            $subtotal,
                            0, ',', '.'
                        ) }}
                    </span>
                </div>

                <div class="summary-row summary-total">
                    <span>Total Pembayaran</span>
                    <span id="summary-total">
                        Rp {{ number_format(
                            $subtotal,
                            0, ',', '.'
                        ) }}
                    </span>
                </div>

                <a href="{{ route('checkout.index') }}"
                   class="checkout-button">
                    Lanjut ke Checkout →
                </a>

                <p style="font-size: 12px; color: #82766c; margin-top: 18px;">
                    Pembayaran dilakukan menggunakan QRIS.
                    Pesanan menggunakan sistem pickup OVENOMA.
                </p>

            </div>

        </div>

    @endif

</div>

<script>
    (function () {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const alertBox = document.getElementById('cart-ajax-alert');
        const headingCount = document.getElementById('cart-heading-count');
        const summaryPcs = document.getElementById('summary-total-pcs');
        const summarySubtotal = document.getElementById('summary-subtotal');
        const summaryTotal = document.getElementById('summary-total');
        const headerBadge = document.getElementById('header-cart-badge');
        const filledWrapper = document.getElementById('cart-filled-wrapper');
        const emptyState = document.getElementById('cart-empty-state');

        const formatIdr = (num) => 'Rp ' + Math.round(num).toLocaleString('id-ID');

        const showAlert = (message, isError = false) => {
            if (!alertBox) return;
            alertBox.textContent = message;
            alertBox.className = 'alert-message ' + (isError ? 'alert-error' : 'alert-success');
            alertBox.style.display = 'block';
        };

        const hideAlert = () => {
            if (!alertBox) return;
            alertBox.style.display = 'none';
        };

        const syncGlobalTotals = (cartCount, subtotal) => {
            if (headingCount) headingCount.textContent = cartCount;
            if (summaryPcs) summaryPcs.textContent = `${cartCount} pcs`;
            if (summarySubtotal) summarySubtotal.textContent = formatIdr(subtotal);
            if (summaryTotal) summaryTotal.textContent = formatIdr(subtotal);

            if (headerBadge) {
                headerBadge.textContent = cartCount;
                headerBadge.classList.toggle('bg-secondary', cartCount > 0);
                headerBadge.classList.toggle('text-white', cartCount > 0);
                headerBadge.classList.toggle('bg-outline-soft', cartCount === 0);
                headerBadge.classList.toggle('text-primary', cartCount === 0);
            }
        };

        document.querySelectorAll('.cart-qty-form').forEach((form) => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                hideAlert();

                const itemId = form.dataset.itemId;
                const delta = parseInt(form.dataset.delta || '0', 10);
                const qtyEl = document.getElementById(`cart-item-qty-${itemId}`);
                const decBtn = document.getElementById(`cart-dec-btn-${itemId}`);
                const incBtn = document.getElementById(`cart-inc-btn-${itemId}`);
                const currentQty = parseInt(qtyEl?.dataset.qty || qtyEl?.textContent || '1', 10);
                const targetQty = Math.max(1, currentQty + delta);

                if (decBtn) decBtn.disabled = true;
                if (incBtn) incBtn.disabled = true;

                try {
                    const res = await fetch(form.action, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ quantity: targetQty }),
                    });

                    const data = await res.json();

                    if (!res.ok) {
                        showAlert(data.message || 'Gagal memperbarui jumlah produk.', true);
                        if (decBtn) decBtn.disabled = currentQty <= 1;
                        if (incBtn) incBtn.disabled = data.max_stock ? currentQty >= data.max_stock : false;
                        return;
                    }

                    if (qtyEl) {
                        qtyEl.textContent = data.quantity;
                        qtyEl.dataset.qty = data.quantity;
                    }

                    const subtotalEl = document.getElementById(`cart-item-subtotal-${itemId}`);
                    if (subtotalEl) {
                        subtotalEl.textContent = formatIdr(data.item_subtotal);
                    }

                    if (decBtn) decBtn.disabled = data.quantity <= 1;
                    if (incBtn) incBtn.disabled = data.quantity >= data.stock;

                    syncGlobalTotals(data.cart_count, data.subtotal);
                } catch (err) {
                    showAlert('Terjadi kesalahan jaringan saat memperbarui keranjang.', true);
                    if (decBtn) decBtn.disabled = currentQty <= 1;
                    if (incBtn) incBtn.disabled = false;
                }
            });
        });

        document.querySelectorAll('.cart-delete-form').forEach((form) => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                if (!confirm('Hapus produk ini dari keranjang?')) {
                    return;
                }

                hideAlert();
                const itemId = form.dataset.itemId;
                const rowEl = document.getElementById(`cart-item-row-${itemId}`);
                const btn = form.querySelector('button[type="submit"]');
                if (btn) btn.disabled = true;

                try {
                    const res = await fetch(form.action, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                    });

                    const data = await res.json();
                    if (!res.ok) {
                        showAlert(data.message || 'Gagal menghapus produk dari keranjang.', true);
                        if (btn) btn.disabled = false;
                        return;
                    }

                    rowEl?.remove();
                    syncGlobalTotals(data.cart_count, data.subtotal);
                    showAlert(data.message || 'Produk berhasil dihapus dari keranjang.', false);

                    if (data.is_empty) {
                        if (filledWrapper) filledWrapper.style.display = 'none';
                        if (emptyState) emptyState.style.display = 'block';
                    }
                } catch (err) {
                    showAlert('Terjadi kesalahan jaringan saat menghapus produk.', true);
                    if (btn) btn.disabled = false;
                }
            });
        });
    })();
</script>

@endsection
