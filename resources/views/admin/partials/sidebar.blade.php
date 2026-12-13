
@php
    $active = $active ?? 'dashboard';
@endphp

<style>
    .sidebar {
        width: 290px;
        min-height: 100vh;
        flex-shrink: 0;
        background: #F5EFE6;
        border-right: 1px solid #EADFD4;
        padding: 22px 14px;
        display: flex;
        flex-direction: column;
        transition: width .25s ease;
    }

    .sidebar .brand {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 0 4px;
        margin-bottom: 32px;
    }

    .sidebar .brand-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .sidebar .brand-name {
        font-family: 'Playfair Display', serif;
        font-size: 23px;
        font-weight: 700;
        color: #493022;
        line-height: 1.1;
    }

    .sidebar .brand-name span {
        color: #D9B58D;
    }

    .sidebar .brand-sub {
        font-family: 'DM Sans', sans-serif;
        font-size: 10px;
        font-weight: 600;
        color: #947D6B;
        letter-spacing: .3px;
    }

    .sidebar .menu-toggle {
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 8px;
    background: transparent;
    color: #493022;
    cursor: pointer;
    padding: 0;
}

    .sidebar .menu-toggle svg {
        display: block;
        width: 22px;
        height: 22px;
        stroke: #493022;
        stroke-width: 2;
    }

    .sidebar .menu {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .sidebar .menu a {
        display: flex;
        align-items: center;
        gap: 13px;
        width: 100%;
        height: 40px;
        padding: 0 12px;
        border-radius: 8px;
        color: #50443F;
        font-family: 'DM Sans', sans-serif;
        font-size: 12.5px;
        font-weight: 500;
        text-decoration: none;
        transition: background .2s;
    }

    .sidebar .menu a svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        color: inherit;
    }

    .sidebar .menu a.active {
        background: #493022;
        color: #fff;
    }

    .sidebar .menu a:hover:not(.active) {
        background: #EDE3D7;
    }

    .sidebar.collapsed {
        width: 76px;
    }

    .sidebar.collapsed .brand-info,
    .sidebar.collapsed .menu a span {
        display: none;
    }

    .sidebar.collapsed .brand {
        justify-content: center;
        padding: 0;
    }

    .sidebar.collapsed .menu a {
        justify-content: center;
        padding: 0;
    }

    @media(max-width: 600px) {
        .sidebar {
            width: 100%;
            min-height: auto;
            padding: 18px;
        }

        .sidebar .menu {
            flex-direction: row;
            overflow-x: auto;
        }

        .sidebar .menu a {
            width: auto;
            flex-shrink: 0;
            white-space: nowrap;
        }

        .sidebar.collapsed {
            width: 100%;
        }

        .sidebar.collapsed .brand-info,
        .sidebar.collapsed .menu a span {
            display: flex;
        }
    }
</style>

<aside class="sidebar" id="adminSidebar">
    <div class="brand">
        <div class="brand-info">
            <div class="brand-name">OVEN<span>oma</span></div>
            <div class="brand-sub">Workspace Portal Admin</div>
        </div>

        <button type="button" class="menu-toggle"
                aria-label="Toggle sidebar"
                onclick="document.getElementById('adminSidebar').classList.toggle('collapsed')">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2"
                 stroke-linecap="round">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>

    <nav class="menu">
        <a href="{{ route('admin.dashboard') }}" class="{{ $active === 'dashboard' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <rect x="3" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="14" width="7" height="7" rx="1"/>
                <rect x="3" y="14" width="7" height="7" rx="1"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.products.index') }}" class="{{ $active === 'produk' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M3 8h18l-2 12H5L3 8Z"/>
                <path d="M7 8V6a5 5 0 0 1 10 0v2"/>
            </svg>
            <span>Manajemen Produk</span>
        </a>

        <a href="{{ route('admin.categories.index') }}" class="{{ $active === 'kategori' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M4 4h7v7H4zM14 4h6v7h-6zM4 14h7v6H4zM14 14h6v6h-6z"/>
            </svg>
            <span>Manajemen Kategori</span>
        </a>

        <a href="{{ route('admin.orders.index') }}" class="{{ $active === 'pesanan' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M6 3h12v18H6z"/>
                <path d="M9 8h6M9 12h6M9 16h4"/>
            </svg>
            <span>Manajemen Pesanan</span>
        </a>

        <a href="{{ route('admin.customers.index') }}" class="{{ $active === 'pelanggan' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="9" cy="8" r="4"/>
                <path d="M2 21v-2a7 7 0 0 1 14 0v2M17 5a4 4 0 0 1 0 7M19 14a5 5 0 0 1 3 5v2"/>
            </svg>
            <span>Manajemen Pelanggan</span>
        </a>

        <a href="{{ route('admin.reports.sales') }}" class="{{ $active === 'laporan' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M4 20V10h4v10M10 20V4h4v16M16 20v-7h4v7"/>
            </svg>
            <span>Laporan Penjualan</span>
        </a>

        <a href="{{ route('admin.loyalty.index') }}" class="{{ $active === 'loyalty' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M20 12.5 12.5 20 3 10.5V3h7.5L20 12.5Z"/>
                <circle cx="7.5" cy="7.5" r="1"/>
            </svg>
            <span>Kelola Loyalty Card</span>
        </a>

        <a href="{{ route('admin.promotions.index') }}" class="{{ $active === 'promo' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M20 12.5 12.5 20 3 10.5V3h7.5L20 12.5Z"/>
                <path d="m8 8 8 8"/>
            </svg>
            <span>Kelola Promo &amp; Diskon</span>
        </a>
    </nav>
</aside>
