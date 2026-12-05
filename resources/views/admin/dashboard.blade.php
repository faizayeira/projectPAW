
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | OVENoma</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #FAF6EF;
            color: #29231F;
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

        .logo span { color: #D9B58D; }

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

        .menu a:hover { background: #654634; }

        .main { flex: 1; min-width: 0; }

        .topbar {
            background: white;
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #EADBCE;
        }

        .topbar h2 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
        }

        .admin-info { font-size: 13px; color: #6E6259; }

        .content { padding: 30px 35px; }

        .welcome { margin-bottom: 25px; }

        .welcome h1 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            margin-bottom: 7px;
        }

        .welcome p { color: #6E6259; font-size: 13px; }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            border: 1px solid #EADBCE;
            border-radius: 12px;
            padding: 21px;
        }

        .stat-title { color: #6E6259; font-size: 12px; }

        .stat-value {
            font-size: 25px;
            font-weight: 700;
            margin-top: 12px;
            color: #493022;
        }

        .stat-note {
            font-size: 11px;
            color: #A9784F;
            margin-top: 7px;
        }

        .section-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
            margin-bottom: 22px;
        }

        .card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #8B7C70;
            font-size: 11px;
            margin-bottom: 22px;
        }

        .chart {
            height: 190px;
            display: flex;
            align-items: end;
            justify-content: space-around;
            border-bottom: 1px solid #EADBCE;
            padding: 10px 5px 0;
            gap: 12px;
        }

        .chart-item {
            flex: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: end;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .bar {
            width: 65%;
            max-width: 38px;
            background: #A9784F;
            border-radius: 5px 5px 0 0;
            min-height: 0;
        }

        .chart-date {
            font-size: 10px;
            color: #8B7C70;
            padding-bottom: 8px;
        }

        .empty {
            text-align: center;
            color: #8B7C70;
            font-size: 13px;
            padding: 35px 10px;
        }

        .product-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 13px 0;
            border-bottom: 1px solid #F0E8DF;
            font-size: 13px;
        }

        .product-row:last-child { border-bottom: none; }

        .sold {
            background: #F4EADB;
            color: #493022;
            border-radius: 20px;
            padding: 5px 10px;
            font-size: 11px;
        }

        .table-card { margin-bottom: 25px; }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            min-width: 650px;
        }

        th {
            text-align: left;
            color: #8B7C70;
            font-weight: 600;
            padding: 13px 10px;
            background: #FAF6EF;
        }

        td {
            padding: 14px 10px;
            border-bottom: 1px solid #F0E8DF;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            background: #F4EADB;
            color: #493022;
        }

        .footer {
            text-align: center;
            color: #8B7C70;
            font-size: 11px;
            padding: 20px;
        }

        @media(max-width: 1050px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
            .section-grid { grid-template-columns: 1fr; }
        }

        @media(max-width: 650px) {
            .sidebar { width: 65px; padding: 20px 8px; }
            .logo { font-size: 17px; }
            .menu-label { display: none; }
            .menu a { font-size: 0; text-align: center; padding: 13px 3px; }
            .menu a::first-letter { font-size: 15px; }
            .topbar { padding: 17px; }
            .content { padding: 20px 14px; }
            .stats { gap: 10px; }
            .stat-value { font-size: 19px; }
            .card { padding: 15px; }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="logo">OVEN<span>oma</span></div>

        <div class="menu-label">MENU UTAMA</div>
        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}" class="active">▦ &nbsp; Dashboard</a>
            <a href="#">▣ &nbsp; Manajemen Produk</a>
            <a href="#">▤ &nbsp; Manajemen Kategori</a>
            <a href="#">▧ &nbsp; Manajemen Pesanan</a>
            <a href="{{ route('admin.customers.index') }}">♙ &nbsp; Manajemen Pelanggan</a>
        </nav>

        <div class="menu-label">LAINNYA</div>
        <nav class="menu">
            <a href="#">▥ &nbsp; Laporan Penjualan</a>
            <a href="#">◇ &nbsp; Kelola Loyalty Card</a>
            <a href="#">％ &nbsp; Kelola Promo & Diskon</a>
        </nav>
    </aside>

    <main class="main">

        <header class="topbar">
            <h2>Dashboard Overview</h2>
            <div class="admin-info">
                Administrator &nbsp; | &nbsp; {{ auth()->user()->name }}
            </div>
        </header>

        <div class="content">

            <section class="welcome">
                <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>
                <p>Berikut ringkasan aktivitas dan performa toko OVENoma.</p>
            </section>

            <section class="stats">
                <div class="card">
                    <div class="stat-title">Total Penjualan</div>
                    <div class="stat-value">
                        Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                    </div>
                    <div class="stat-note">Total pembayaran berhasil</div>
                </div>

                <div class="card">
                    <div class="stat-title">Total Pesanan</div>
                    <div class="stat-value">{{ number_format($totalOrders) }}</div>
                    <div class="stat-note">Seluruh pesanan tercatat</div>
                </div>

                <div class="card">
                    <div class="stat-title">Total Pelanggan</div>
                    <div class="stat-value">{{ number_format($totalCustomers) }}</div>
                    <div class="stat-note">Akun dengan role customer</div>
                </div>

                <div class="card">
                    <div class="stat-title">Produk Aktif</div>
                    <div class="stat-value">{{ number_format($totalProducts) }}</div>
                    <div class="stat-note">Produk berstatus aktif</div>
                </div>
            </section>

            <section class="section-grid">

                <div class="card">
                    <h3>Grafik Penjualan</h3>
                    <p class="subtitle">Pendapatan pembayaran berhasil · 7 hari terakhir</p>

                    @if($salesChart->sum('revenue') > 0)
                        @php
                            $maxRevenue = max($salesChart->max('revenue'), 1);
                        @endphp

                        <div class="chart">
                            @foreach($salesChart as $item)
                                <div class="chart-item">
                                    <div
                                        class="bar"
                                        style="height: {{ ($item['revenue'] / $maxRevenue) * 100 }}%;"
                                        title="Rp{{ number_format($item['revenue'], 0, ',', '.') }}">
                                    </div>
                                    <span class="chart-date">{{ $item['date'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty">
                            Belum ada transaksi berhasil dalam 7 hari terakhir.
                        </div>
                    @endif
                </div>

                <div class="card">
                    <h3>Produk Terlaris</h3>
                    <p class="subtitle">Berdasarkan jumlah item dari pesanan yang dibayar</p>

                    @forelse($topProducts as $product)
                        <div class="product-row">
                            <span>{{ $product->product_name }}</span>
                            <span class="sold">{{ $product->total_sold }} terjual</span>
                        </div>
                    @empty
                        <div class="empty">
                            Belum ada data penjualan produk.
                        </div>
                    @endforelse
                </div>

            </section>

            <section class="card table-card">
                <h3>Pesanan Terbaru</h3>
                <p class="subtitle">Lima pesanan terakhir yang tercatat di sistem</p>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Pembayaran</th>
                                <th>Status Pesanan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->user->name ?? 'Pelanggan' }}</td>
                                    <td>{{ $order->created_at?->format('d/m/Y') ?? '-' }}</td>
                                    <td>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="status">
                                            {{ $order->payment->status ?? 'Belum tersedia' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status">
                                            {{ str_replace('_', ' ', $order->order_status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty">
                                        Belum ada pesanan yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        </div>

        <footer class="footer">
            © {{ date('Y') }} OVENoma. All rights reserved.
        </footer>

    </main>
</div>
</body>
</html>
