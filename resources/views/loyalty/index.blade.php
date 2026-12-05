
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loyalty Card - OVENOMA</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,600&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "background": "#FAF6EF",
                        "surface": "#FAF6EF",
                        "surface-card": "#FFFFFF",
                        "primary": "#493022",
                        "primary-dark": "#311B0F",
                        "secondary": "#A9784F",
                        "secondary-light": "#F4EADB",
                        "on-surface": "#29231F",
                        "on-surface-muted": "#6E6259",
                        "outline-soft": "#EADBCE",
                    },
                    fontFamily: {
                        serif: ["Playfair Display", "serif"],
                        sans: ["Plus Jakarta Sans", "sans-serif"],
                    }
                }
            }
        }
    </script>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #FAF6EF;
            color: #33251D;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
        }
        a { text-decoration: none; }
        .loyalty-container { max-width: 1200px; width: 100%; margin: 25px auto 60px; padding: 0 20px; }
        .breadcrumb { color: #927b69; font-size: 11px; margin-bottom: 18px; }
        .profile-banner {
            background: #fff;
            border: 1px solid #eee2d7;
            border-radius: 15px;
            padding: 18px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .profile-name { font: 20px 'Playfair Display', serif; }
        .profile-info { color: #88796e; font-size: 11px; line-height: 2; }
        .layout { display: grid; grid-template-columns: 240px 1fr; gap: 25px; align-items: start; }
        .sidebar, .main-card {
            background: white;
            border: 1px solid #eee4dc;
            border-radius: 14px;
        }
        .sidebar { padding: 14px; }
        .side-link {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 6px;
            font-weight: 500;
            color: #51463E;
            border: 1px solid transparent;
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease, transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease;
        }
        .side-link:not(.active):hover {
            background: #FAF2E6;
            color: #311B0F;
            border-color: #EADBCE;
            transform: translateX(4px);
        }
        .side-link.active {
            background: #f5e8dc;
            color: #311B0F;
            font-weight: 700;
        }
        .side-logout {
            width: 100%;
            background: transparent;
            color: #A52D2D;
            text-align: left;
            font-size: 13px;
            font-weight: 500;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid transparent;
            border-top-color: #eee4dc;
            margin-top: 8px;
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease, transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .side-logout:hover {
            background: #FDF2F2;
            color: #841E1E;
            border-color: #F3C5C5;
            transform: translateX(4px);
        }
        .main-card { padding: 22px; }
        h2, h3 { font-family: 'Playfair Display', serif; margin: 0; }
        h2 { font-size: 22px; }
        h3 { font-size: 16px; margin-bottom: 13px; }
        .muted { color: #927f70; font-size: 11px; }
        .top-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin: 18px 0; }
        .loyalty-card {
            min-height: 150px;
            padding: 20px;
            border-radius: 13px;
            color: #fff8ed;
            background: linear-gradient(125deg, #6b452e, #a47a52);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .loyalty-card .points { font: 34px 'Playfair Display', serif; }
        .loyalty-card small { font-size: 10px; opacity: .85; }
        .summary {
            background: #fff1e8;
            border-radius: 13px;
            padding: 18px;
        }
        .summary-row { display: flex; justify-content: space-between; padding: 9px 0; border-bottom: 1px solid #efdfd3; font-size: 11px; }
        .summary-row:last-child { border: 0; }
        .section-box {
            background: #fff7f1;
            border-radius: 12px;
            padding: 18px;
            margin-top: 16px;
        }
        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .step { font-size: 11px; color: #786456; line-height: 1.7; }
        .step strong { display: block; color: #4c382b; margin-bottom: 4px; }
        .reward-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
        .reward {
            background: #fff;
            border: 1px solid #eadbce;
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease;
        }
        .reward:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(49, 27, 15, 0.08);
            border-color: #A9784F;
        }
        .reward img { width: 100%; height: 125px; object-fit: cover; display: block; }
        .reward-placeholder {
            height: 125px;
            background: linear-gradient(135deg, #e6c9a9, #9d7656);
        }
        .reward-body { padding: 12px; }
        .reward-body p { color: #88796e; font-size: 10px; min-height: 28px; }
        .reward-bottom { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
        .points-cost { font-weight: 700; color: #815b3c; }
        .main-card button:not(.side-logout) {
            border: 0;
            border-radius: 20px;
            background: #795438;
            color: white;
            padding: 8px 12px;
            cursor: pointer;
            font: 600 10px 'Plus Jakarta Sans';
        }
        .main-card button:not(.side-logout):hover { background: #513721; }
        .main-card button:not(.side-logout):disabled { background: #c8b9ac; cursor: not-allowed; }
        .history { width: 100%; border-collapse: collapse; font-size: 11px; }
        .history th, .history td { text-align: left; padding: 12px 8px; border-bottom: 1px solid #eadfd5; }
        .history th { color: #8a7564; font-weight: 600; }
        .positive { color: #37936b; font-weight: 700; }
        .negative { color: #bd6656; font-weight: 700; }
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 15px; background: #edf7ed; color: #34734a; }
        .error { background: #fff0ed; color: #a4493e; }
        @media(max-width: 750px) {
            .layout { grid-template-columns: 1fr; }
            .top-grid, .steps, .reward-grid { grid-template-columns: 1fr; }
            .profile-banner { align-items: flex-start; gap: 10px; flex-direction: column; }
            .main-card { padding: 15px; overflow-x: auto; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-background text-on-surface font-sans antialiased">

@include('checkout.partials.customer_header', ['activeNav' => 'loyalty'])

<div class="loyalty-container flex-1">
    <div class="breadcrumb">⌂ Beranda / Profil Pelanggan / Loyalty Card</div>

    <div class="profile-banner">
        <div>
            <div class="profile-name">{{ auth()->user()->name }}</div>
            <div class="profile-info">
                ✉ {{ auth()->user()->email }}<br>
                ☎ {{ auth()->user()->phone ?? '-' }}
            </div>
        </div>
        <a href="{{ route('profile.index') }}">Edit Profil →</a>
    </div>

    <div class="layout">
        <aside class="sidebar">
            <a class="side-link" href="{{ route('profile.index') }}">♙ &nbsp; Profil</a>
            <a class="side-link" href="{{ route('orders.index') }}">▤ &nbsp; Pesanan Saya</a>
            <a class="side-link active" href="{{ route('loyalty.index') }}">☆ &nbsp; Loyalty Card</a>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="side-link side-logout">↪ &nbsp; Logout</button>
            </form>
        </aside>

        <main class="main-card">
            <h2>☆ Loyalty Card</h2>
            <p class="muted">Kumpulkan poin dari setiap pembelian dan tukarkan dengan berbagai reward menarik.</p>

            @if(session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="top-grid">
                <div class="loyalty-card">
                    <div>
                        <small>OVENOMA · Loyalty Card</small>
                        <div class="points">{{ number_format($account->points_balance) }}</div>
                        <small>Poin tersedia</small>
                    </div>
                    <small>{{ auth()->user()->name }}<br>Member OVENOMA</small>
                </div>

                <div class="summary">
                    <h3>Ringkasan Poin</h3>
                    <div class="summary-row"><span>Poin Saat Ini</span><strong>{{ number_format($account->points_balance) }}</strong></div>
                    <div class="summary-row"><span>Total Poin Didapat</span><strong class="positive">+{{ number_format($totalEarned) }}</strong></div>
                    <div class="summary-row"><span>Total Poin Digunakan</span><strong class="negative">-{{ number_format($totalRedeemed) }}</strong></div>
                </div>
            </div>

            <section class="section-box">
                <h3>Cara Kerja Loyalty Card</h3>
                <div class="steps">
                    <div class="step"><strong>① Peroleh Poin</strong>Dapatkan poin dari transaksi pembelian di OVENOMA.</div>
                    <div class="step"><strong>② Kumpulkan Poin</strong>Poin akan tersimpan di akun loyalty kamu.</div>
                    <div class="step"><strong>③ Tukarkan Reward</strong>Gunakan poin untuk mendapatkan reward menarik.</div>
                </div>
            </section>

            <section class="section-box">
                <h3>🎁 Tukar Poin dengan Reward Menarik</h3>
                <p class="muted">Pilih reward yang kamu inginkan dan tukarkan dengan poin yang tersedia.</p>

                <div class="reward-grid">
                    @forelse($rewards as $reward)
                        <div class="reward">
                            @if($reward->image)
                                <img src="{{ asset('storage/' . $reward->image) }}" alt="{{ $reward->name }}">
                            @else
                                <div class="reward-placeholder"></div>
                            @endif
                            <div class="reward-body">
                                <strong>{{ $reward->name }}</strong>
                                <p>{{ $reward->description ?? 'Reward spesial dari OVENOMA.' }}</p>
                                <div class="reward-bottom">
                                    <span class="points-cost">{{ number_format($reward->points_required) }} Poin</span>
                                    <form action="{{ route('loyalty.redeem', $reward->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            {{ $account->points_balance < $reward->points_required ? 'disabled' : '' }}
                                            onclick="return confirm('Yakin ingin menukar reward ini?')">
                                            Tukar Sekarang
                                        </button>
                                    </form>
                                </div>
                                <p>Stok tersedia: {{ $reward->stock }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="muted">Belum ada reward yang tersedia.</p>
                    @endforelse
                </div>
            </section>

            <section class="section-box">
                <h3>◷ Riwayat Poin Saya</h3>
                <div style="overflow-x:auto">
                    <table class="history">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th>Jumlah Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($transaction->created_at)->format('d M Y') }}</td>
                                    <td>{{ $transaction->description ?? ucfirst($transaction->type) }}</td>
                                    <td class="{{ $transaction->points >= 0 ? 'positive' : 'negative' }}">
                                        {{ $transaction->points > 0 ? '+' : '' }}{{ number_format($transaction->points) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="text-align:center;color:#927f70">
                                        Belum ada riwayat poin.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</div>

@include('checkout.partials.customer_footer')

</body>
</html>
