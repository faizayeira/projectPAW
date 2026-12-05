
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | OVENOMA</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #FAF7F2;
            color: #33251D;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* MAIN CONTENT */
        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            min-height: 66px;
            background: #FFFCF8;
            border-bottom: 1px solid #EADFD4;
            padding: 12px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #907C69;
        }

        .breadcrumb strong {
            color: #493022;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 12px;
            color: #766658;
        }

        .user-chip {
            background: #F5EEE5;
            border-radius: 20px;
            padding: 9px 13px;
            font-weight: 600;
        }

        .content {
            padding: 26px 28px;
            max-width: 1600px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 24px;
        }

        .eyebrow {
            display: inline-block;
            color: #8A6647;
            background: #F1E5D6;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .5px;
            margin-bottom: 10px;
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }

        h1 {
            font-size: 28px;
            margin-bottom: 7px;
            color: #493022;
        }

        .description {
            color: #8A7A6B;
            font-size: 12px;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 21px;
        }

        .stat-card,
        .panel {
            background: #FFFCF8;
            border: 1px solid #EADFD4;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(73,48,34,.035);
        }

        .stat-card {
            padding: 18px;
            min-width: 0;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .stat-title {
            color: #887968;
            font-size: 11px;
            font-weight: 600;
        }

        .stat-icon {
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: #F5EDE3;
            color: #79573D;
            font-size: 17px;
            flex-shrink: 0;
        }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            margin-top: 14px;
            color: #493022;
            overflow-wrap: anywhere;
        }

        .stat-note {
            color: #9A8877;
            font-size: 10px;
            margin-top: 5px;
        }

        /* PANELS */
        .middle-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 17px;
            margin-bottom: 20px;
        }

        .panel {
            padding: 20px;
            min-width: 0;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 7px;
        }

        .panel-heading h2 {
            font-size: 18px;
            color: #493022;
        }

        .panel-subtitle {
            color: #9A8877;
            font-size: 10px;
            margin-bottom: 17px;
        }

        /* CHART */
        .chart-summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #F8F2EA;
            border-radius: 9px;
            padding: 13px;
            margin-bottom: 15px;
            gap: 10px;
        }

        .chart-summary small {
            color: #927D69;
            font-size: 10px;
        }

        .chart-summary strong {
            display: block;
            font-size: 14px;
            margin-top: 4px;
            color: #493022;
        }

        .chart-wrap {
            width: 100%;
            overflow: hidden;
        }

        .chart-wrap svg {
            display: block;
            width: 100%;
            height: auto;
        }

        .chart-labels {
            display: flex;
            justify-content: space-between;
            color: #998878;
            font-size: 9px;
            padding: 8px 5px 0;
        }

        .empty {
            text-align: center;
            color: #9A8877;
            padding: 35px 10px;
            font-size: 12px;
        }

        /* TOP PRODUCTS */
        .product-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 14px 0;
            border-bottom: 1px solid #F0E9E1;
        }

        .product-row:last-child {
            border-bottom: 0;
        }

        .product-name {
            font-size: 12px;
            font-weight: 700;
            color: #493022;
        }

        .product-meta {
            color: #9A8877;
            font-size: 10px;
            margin-top: 4px;
        }

        .sold {
            background: #F3E9DC;
            color: #725037;
            border-radius: 20px;
            padding: 6px 10px;
            white-space: nowrap;
            font-size: 10px;
            font-weight: 600;
        }

        /* ORDERS TABLE */
        .table-panel {
            padding: 20px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
            font-size: 11px;
        }

        th {
            text-align: left;
            background: #F6F0E9;
            color: #897966;
            font-size: 9px;
            letter-spacing: .3px;
            padding: 13px 11px;
            white-space: nowrap;
        }

        td {
            padding: 14px 11px;
            border-bottom: 1px solid #F0E9E1;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #FFFAF4;
        }

        .order-number {
            font-weight: 700;
            color: #493022;
        }

        .muted {
            color: #9A8877;
            font-size: 10px;
            margin-top: 4px;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #F1E9DE;
            color: #76533D;
            font-size: 9px;
            white-space: nowrap;
        }

        .footer {
            text-align: center;
            color: #A18F7E;
            font-size: 10px;
            padding: 20px;
        }

        /* RESPONSIVE */
        @media(max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .middle-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 700px) {
            .content {
                padding: 20px 14px;
            }

            .topbar {
                padding: 13px 15px;
            }

            .page-heading {
                margin-bottom: 19px;
            }

            h1 {
                font-size: 23px;
            }

            .stats {
                gap: 10px;
            }

            .stat-card {
                padding: 13px;
            }

            .stat-value {
                font-size: 20px;
            }

            .panel {
                padding: 15px;
            }
        }

        @media(max-width: 400px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .topbar-right {
                display: none;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    @include('admin.partials.sidebar', ['active' => 'dashboard'])

    <main class="main">

        <header class="topbar">
            <div class="breadcrumb">
                Atelier &nbsp;›&nbsp; Console &nbsp;›&nbsp;
                <strong>Dashboard</strong>
            </div>

            <div class="topbar-right">
                <span class="user-chip">Portal Admin</span>
                <span>{{ auth()->user()->name }}</span>
            </div>
        </header>

        <div class="content">

            <section class="page-heading">
                <span class="eyebrow">RINGKASAN OPERASIONAL</span>
                <h1>Dashboard</h1>
                <p class="description">
                    Selamat datang kembali! Pantau aktivitas dan performa toko OVENoma.
                </p>
            </section>

            <section class="stats">

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-title">Total Penjualan</span>
                        <span class="stat-icon">▣</span>
                    </div>
                    <div class="stat-value">
                        Rp{{ number_format($totalRevenue, 0, ',', '.') }}
                    </div>
                    <div class="stat-note">Akumulasi pembayaran berhasil</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-title">Total Pesanan</span>
                        <span class="stat-icon">▤</span>
                    </div>
                    <div class="stat-value">
                        {{ number_format($totalOrders) }}
                    </div>
                    <div class="stat-note">Seluruh pesanan tercatat</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-title">Total Pelanggan</span>
                        <span class="stat-icon">♙</span>
                    </div>
                    <div class="stat-value">
                        {{ number_format($totalCustomers) }}
                    </div>
                    <div class="stat-note">Akun dengan role customer</div>
                </div>

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-title">Produk Aktif</span>
                        <span class="stat-icon">♧</span>
                    </div>
                    <div class="stat-value">
                        {{ number_format($totalProducts) }}
                    </div>
                    <div class="stat-note">Produk berstatus aktif</div>
                </div>

            </section>

            <section class="middle-grid">

                <div class="panel">
                    <div class="panel-heading">
                        <h2>Pendapatan & Volume Penjualan</h2>
                    </div>

                    <p class="panel-subtitle">
                        Pendapatan pembayaran berhasil · 7 hari terakhir
                    </p>

                    <div class="chart-summary">
                        <div>
                            <small>Total pendapatan 7 hari</small>
                            <strong>
                                Rp{{ number_format($salesChart->sum('revenue'), 0, ',', '.') }}
                            </strong>
                        </div>

                        <div>
                            <small>Periode</small>
                            <strong>7 hari terakhir</strong>
                        </div>
                    </div>

                    @if($salesChart->sum('revenue') > 0)
                        @php
                            $chartMax = max($salesChart->max('revenue'), 1);
                            $chartPoints = [];

                            foreach ($salesChart as $index => $item) {
                                $x = 20 + ($index * 60);
                                $y = 145 - (($item['revenue'] / $chartMax) * 110);
                                $chartPoints[] = $x . ',' . $y;
                            }

                            $chartPath = implode(' ', $chartPoints);
                            $chartArea = '20,150 ' . $chartPath . ' 380,150';
                        @endphp

                        <div class="chart-wrap">
                            <svg viewBox="0 0 400 175" role="img"
                                 aria-label="Grafik pendapatan tujuh hari terakhir">

                                <defs>
                                    <linearGradient id="chartFill" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#B88A62" stop-opacity=".30"/>
                                        <stop offset="100%" stop-color="#B88A62" stop-opacity=".02"/>
                                    </linearGradient>
                                </defs>

                                <line x1="20" y1="35" x2="380" y2="35"
                                      stroke="#EEE5DB" stroke-dasharray="4 4"/>

                                <line x1="20" y1="90" x2="380" y2="90"
                                      stroke="#EEE5DB" stroke-dasharray="4 4"/>

                                <line x1="20" y1="150" x2="380" y2="150"
                                      stroke="#DCCFC1"/>

                                <polygon points="{{ $chartArea }}"
                                         fill="url(#chartFill)"/>

                                <polyline points="{{ $chartPath }}"
                                          fill="none"
                                          stroke="#9B704C"
                                          stroke-width="3"
                                          stroke-linecap="round"
                                          stroke-linejoin="round"/>

                                @foreach($salesChart as $index => $item)
                                    @php
                                        $cx = 20 + ($index * 60);
                                        $cy = 145 - (($item['revenue'] / $chartMax) * 110);
                                    @endphp

                                    <circle cx="{{ $cx }}" cy="{{ $cy }}"
                                            r="4" fill="#fff"
                                            stroke="#795438" stroke-width="2">
                                        <title>
                                            {{ $item['date'] }}:
                                            Rp{{ number_format($item['revenue'], 0, ',', '.') }}
                                        </title>
                                    </circle>
                                @endforeach

                            </svg>
                        </div>

                        <div class="chart-labels">
                            @foreach($salesChart as $item)
                                <span>{{ $item['date'] }}</span>
                            @endforeach
                        </div>
                    @else
                        <div class="empty">
                            Belum ada transaksi berhasil dalam 7 hari terakhir.
                        </div>
                    @endif
                </div>

                <div class="panel">
                    <div class="panel-heading">
                        <h2>Produk Terlaris</h2>
                    </div>

                    <p class="panel-subtitle">
                        Berdasarkan item dari pesanan yang sudah dibayar
                    </p>

                    @forelse($topProducts as $index => $product)
                        <div class="product-row">
                            <div>
                                <div class="product-name">
                                    {{ $index + 1 }}. {{ $product->product_name }}
                                </div>
                                <div class="product-meta">Produk OVENoma</div>
                            </div>

                            <span class="sold">
                                {{ number_format($product->total_sold) }} terjual
                            </span>
                        </div>
                    @empty
                        <div class="empty">
                            Belum ada data penjualan produk.
                        </div>
                    @endforelse
                </div>

            </section>

            <section class="panel table-panel">

                <div class="panel-heading">
                    <h2>Pesanan Terbaru</h2>
                </div>

                <p class="panel-subtitle">
                    Lima pesanan terakhir yang tercatat di sistem
                </p>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>NO. PESANAN</th>
                                <th>PELANGGAN</th>
                                <th>TANGGAL</th>
                                <th>RINGKASAN TOTAL</th>
                                <th>PEMBAYARAN</th>
                                <th>STATUS PESANAN</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td>
                                        <div class="order-number">
                                            {{ $order->order_number }}
                                        </div>
                                        <div class="muted">Pesanan OVENoma</div>
                                    </td>

                                    <td>{{ $order->user->name ?? 'Pelanggan' }}</td>

                                    <td>
                                        {{ $order->created_at?->format('d M Y') ?? '-' }}
                                    </td>

                                    <td>
                                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="status">
                                            {{ ucfirst($order->payment->status ?? 'Belum tersedia') }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status">
                                            {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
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
            © {{ date('Y') }} OVENoma · Bakehouse Atelier
        </footer>

    </main>
</div>
</body>
</html>
