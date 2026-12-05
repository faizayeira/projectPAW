
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pelanggan | OVENOMA</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #FAF6EF;
            color: #493022;
        }

        .layout { display: flex; min-height: 100vh; }

        .sidebar {
            width: 245px;
            background: #493022;
            color: white;
            padding: 30px 18px;
            flex-shrink: 0;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            text-align: center;
            margin-bottom: 42px;
        }

        .logo span {
            color: #D9B58D;
        }

        .menu-label {
            color: #C5AA98;
            font-size: 11px;
            letter-spacing: 1.5px;
            margin: 25px 12px 12px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #E8DDD5;
            padding: 12px 14px;
            margin-bottom: 6px;
            border-radius: 8px;
            font-size: 13px;
        }

        .menu a.active {
            background: #A9784F;
            color: white;
        }

        .menu a:hover {
            background: #654634;
        }

        .main { flex: 1; min-width: 0; padding: 32px 38px; }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .topbar small { color: #967B68; }
        .admin { font-size: 13px; font-weight: 700; }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            margin-bottom: 8px;
        }

        .subtitle { color: #947D6B; font-size: 13px; margin-bottom: 28px; }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat, .panel {
            background: white;
            border: 1px solid #EADFD4;
            border-radius: 14px;
            padding: 22px;
        }

        .stat p { color: #947D6B; font-size: 12px; margin-bottom: 12px; }
        .stat h2 { font-size: 27px; }

        .panel { padding: 25px; }

        .panel h2 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            margin-bottom: 20px;
        }

        .toolbar {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }

        input, select {
            border: 1px solid #E3D4C7;
            border-radius: 8px;
            padding: 11px 13px;
            background: #FFFEFC;
            color: #493022;
            font-family: inherit;
            font-size: 13px;
        }

        input { flex: 1; min-width: 100px; }

        button {
            border: 0;
            background: #76533D;
            color: white;
            border-radius: 8px;
            padding: 11px 18px;
            cursor: pointer;
            font-family: inherit;
        }

        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; min-width: 750px; }

        th {
            text-align: left;
            font-size: 11px;
            color: #967B68;
            background: #FAF6EF;
            padding: 14px 12px;
            white-space: nowrap;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #F0E8E0;
            font-size: 12px;
        }

        .customer-name { font-weight: 700; font-size: 13px; }
        .muted { color: #9B897B; margin-top: 4px; }

        .status {
            display: inline-block;
            background: #EAF2E8;
            color: #54734E;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #947D6B;
        }

        .pagination { margin-top: 20px; font-size: 13px; }

        .pagination nav > div:first-child { margin-bottom: 12px; }

        .pagination a, .pagination span {
            color: #76533D;
            padding: 5px 9px;
        }

        @media(max-width: 900px) {
            .sidebar { width: 190px; }
            .main { padding: 25px 20px; }
            .stats { grid-template-columns: 1fr; }
        }

        @media(max-width: 600px) {
            .layout { display: block; }
            .sidebar { width: 100%; padding: 18px; }
            .brand { margin-bottom: 15px; }
            .menu { display: flex; overflow-x: auto; gap: 5px; }
            .menu-title { display: none; }
            .menu a { white-space: nowrap; }
            .main { padding: 22px 15px; }
            .topbar { margin-bottom: 25px; }
            .toolbar { flex-direction: column; }
        }
    </style>
</head>

<body>
<div class="layout">

    
    <aside class="sidebar">
        <div class="logo">OVEN<span>oma</span></div>

        <div class="menu-label">MENU UTAMA</div>
        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}">▦ &nbsp; Dashboard</a>
            <a href="#">▣ &nbsp; Manajemen Produk</a>
            <a href="#">▤ &nbsp; Manajemen Kategori</a>
            <a href="#">▧ &nbsp; Manajemen Pesanan</a>
            <a href="{{ route('admin.customers.index') }}" class="active">♙ &nbsp; Manajemen Pelanggan</a>
        </nav>

        <div class="menu-label">LAINNYA</div>
        <nav class="menu">
            <a href="#">▥ &nbsp; Laporan Penjualan</a>
            <a href="#">◇ &nbsp; Kelola Loyalty Card</a>
            <a href="#">％ &nbsp; Kelola Promo & Diskon</a>
        </nav>
    </aside>


    <main class="main">

        <div class="topbar">
            <small>Admin Panel / Manajemen Pelanggan</small>
            <div class="admin">
                {{ auth()->user()->name }}
            </div>
        </div>

        <h1>Manajemen Pelanggan</h1>
        <p class="subtitle">
            Kelola dan pantau informasi pelanggan OVENOMA.
        </p>

        <section class="stats">
            <div class="stat">
                <p>Total Pelanggan Terdaftar</p>
                <h2>{{ number_format($totalCustomers) }}</h2>
            </div>

            <div class="stat">
                <p>Total Pesanan Pelanggan</p>
                <h2>{{ number_format($totalTransactions) }}</h2>
            </div>

            <div class="stat">
                <p>Loyalty Card Terdaftar</p>
                <h2>{{ number_format($totalLoyaltyCards) }}</h2>
            </div>
        </section>

        <section class="panel">
            <h2>Daftar Pelanggan</h2>

            <form action="{{ route('admin.customers.index') }}" method="GET" class="toolbar">
                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama, email, atau nomor telepon..."
                    value="{{ request('search') }}"
                >

                <select name="sort">
                    <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>
                        Terbaru
                    </option>
                    <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>
                        Terlama
                    </option>
                </select>

                <button type="submit">Cari</button>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>PELANGGAN</th>
                            <th>NOMOR TELEPON</th>
                            <th>JUMLAH PESANAN</th>
                            <th>POIN LOYALTY</th>
                            <th>STATUS AKUN</th>
                            <th>TANGGAL DAFTAR</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($customers as $customer)
                            <tr>
                                <td>
                                    <div class="customer-name">{{ $customer->name }}</div>
                                    <div class="muted">{{ $customer->email }}</div>
                                </td>

                                <td>{{ $customer->phone ?: '-' }}</td>

                                <td>{{ $customer->orders_count }}</td>

                                <td>
                                    {{ number_format($customer->loyaltyAccount?->points_balance ?? 0) }} poin
                                </td>

                                <td>
                                    <span class="status">Terdaftar</span>
                                </td>

                                <td>
                                    {{ $customer->created_at?->format('d M Y') ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Tidak ada data pelanggan yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $customers->links() }}
            </div>
        </section>

    </main>
</div>
</body>
</html>
