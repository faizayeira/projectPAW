<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loyalty Card — OVEnoma</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&amp;family=Plus+Jakarta+Sans:wght@400;500;600&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@300..500,0..1&amp;display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "background": "#FAF6EF",
                        "surface": "#FAF6EF",
                        "surface-card": "#FFFFFF",
                        "surface-subtle": "#FBF7F0",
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
        .tabular { font-variant-numeric: tabular-nums; }
        .unslop-transition {
            transition-property: background-color, border-color, color;
            transition-duration: 160ms;
            transition-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-background text-on-surface font-sans antialiased text-sm">

@include('checkout.partials.customer_header', ['activeNav' => 'loyalty'])

<main class="flex-1 w-full max-w-[1200px] mx-auto px-5 sm:px-6 lg:px-8 pt-6 pb-16 space-y-6">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-on-surface-muted" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-primary unslop-transition">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('profile.index') }}" class="hover:text-primary unslop-transition">Profil Pelanggan</a>
        <span aria-hidden="true">/</span>
        <span class="text-primary font-medium">Loyalty Card</span>
    </nav>

    <!-- Member Header Card -->
    <section class="bg-surface-card border border-outline-soft rounded-2xl p-5 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4 min-w-0">
            <div class="w-12 h-12 rounded-xl bg-secondary-light border border-outline-soft flex items-center justify-center font-serif text-xl font-medium text-primary shrink-0">
                {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0 space-y-1">
                <h1 class="font-serif text-xl font-medium text-primary truncate">{{ auth()->user()->name }}</h1>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-on-surface-muted">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">mail</span>
                        <span class="truncate">{{ auth()->user()->email }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 tabular">
                        <span class="material-symbols-outlined text-[16px]">call</span>
                        <span>{{ auth()->user()->phone ?? '-' }}</span>
                    </span>
                </div>
            </div>
        </div>

        <a href="{{ route('profile.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-surface-subtle border border-outline-soft text-xs font-medium text-primary hover:bg-secondary-light unslop-transition shrink-0">
            <span class="material-symbols-outlined text-[16px] text-on-surface-muted">edit</span>
            <span>Edit Profil</span>
        </a>
    </section>

    <!-- Main Layout: Sidebar + Content -->
    <div class="grid grid-cols-1 lg:grid-cols-[240px_1fr] gap-6 items-start">
        <!-- Account Sidebar -->
        <aside class="bg-surface-card border border-outline-soft rounded-2xl p-3 space-y-1">
            <a href="{{ route('profile.index') }}"
               class="flex items-center gap-2.5 h-10 px-3 rounded-lg text-sm font-medium text-on-surface-muted hover:bg-surface-subtle hover:text-primary unslop-transition">
                <span class="material-symbols-outlined text-[18px] w-5 text-center">person</span>
                <span>Profil</span>
            </a>
            <a href="{{ route('orders.index') }}"
               class="flex items-center gap-2.5 h-10 px-3 rounded-lg text-sm font-medium text-on-surface-muted hover:bg-surface-subtle hover:text-primary unslop-transition">
                <span class="material-symbols-outlined text-[18px] w-5 text-center">receipt_long</span>
                <span>Pesanan Saya</span>
            </a>
            <a href="{{ route('loyalty.index') }}"
               class="flex items-center gap-2.5 h-10 px-3 rounded-lg text-sm font-medium bg-secondary-light text-primary border border-outline-soft">
                <span class="material-symbols-outlined text-[18px] w-5 text-center text-secondary">loyalty</span>
                <span>Loyalty Card</span>
            </a>
            <div class="pt-2 mt-2 border-t border-outline-soft">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-2.5 h-10 px-3 rounded-lg text-sm font-medium text-[#9B2C2C] hover:bg-[#FDF2F2] unslop-transition text-left">
                        <span class="material-symbols-outlined text-[18px] w-5 text-center">logout</span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Loyalty Panel -->
        <div class="bg-surface-card border border-outline-soft rounded-2xl p-5 sm:p-6 space-y-6 min-w-0">
            <!-- Page Heading -->
            <header class="space-y-1 pb-4 border-b border-outline-soft">
                <h2 class="font-serif text-2xl font-medium text-primary tracking-tight">Loyalty Card</h2>
                <p class="text-xs sm:text-sm text-on-surface-muted">
                    Kumpulkan poin dari setiap transaksi selesai dan tukarkan dengan reward OVEnoma
                </p>
            </header>

            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 px-4 py-3 text-xs sm:text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50/70 px-4 py-3 text-xs sm:text-sm text-red-800 space-y-1">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Moment: Physical Loyalty Card + Quiet Point Ledger Summary -->
            <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Member Card Object (Figma Design) -->
                @php
                    $memberSince = \Carbon\Carbon::parse(auth()->user()->created_at ?? $account->created_at ?? now())->translatedFormat('M Y');
                    $memberId = \App\Models\LoyaltyAccount::formatMemberCode((int) $account->id);
                @endphp
                <div class="relative overflow-hidden rounded-2xl bg-[#7B502C] text-[#FAF6EF] p-6 border border-[#613E21] flex flex-col justify-between min-h-[192px]">
                    <!-- Top-right dark accent shape & star -->
                    <div class="pointer-events-none absolute -top-10 -right-10 w-36 h-36 rounded-full bg-[#52392B]" aria-hidden="true"></div>
                    <span class="material-symbols-outlined absolute top-4 right-4 text-[26px] text-[#C8AE96] z-10" aria-hidden="true">star</span>

                    <!-- Bottom-left organic dark accent shape -->
                    <div class="pointer-events-none absolute -bottom-14 -left-10 w-40 h-32 rounded-[44%_56%_48%_52%] bg-[#52392B]" aria-hidden="true"></div>

                    <!-- Top-left Brand -->
                    <div class="relative z-10 space-y-0.5">
                        <p class="text-sm font-semibold tracking-wide text-[#DEC9B5] leading-tight">OVENOMA</p>
                        <p class="text-xs font-medium text-[#DEC9B5]/90">Loyalty Card</p>
                    </div>

                    <!-- Center-left Balance -->
                    <div class="relative z-10 my-4 flex items-baseline gap-2">
                        <span class="font-serif text-4xl font-semibold text-white tabular leading-none">
                            {{ number_format($account->points_balance, 0, ',', '.') }}
                        </span>
                        <span class="text-sm font-medium text-white/95">Poin</span>
                    </div>

                    <!-- Bottom Row: Member Since & ID Member -->
                    <div class="relative z-10 flex items-end justify-between gap-4 pt-2">
                        <div class="space-y-0.5">
                            <p class="text-[11px] text-[#DEC9B5]/80">Member sejak</p>
                            <p class="text-xs font-semibold text-white">{{ $memberSince }}</p>
                        </div>
                        <div class="text-right space-y-0.5">
                            <p class="text-[11px] text-[#DEC9B5]/80">ID Member</p>
                            <p class="text-xs font-semibold text-white tabular">{{ $memberId }}</p>
                        </div>
                    </div>
                </div>

                <!-- Summary Ledger -->
                <div class="rounded-xl bg-surface-subtle border border-outline-soft p-5 flex flex-col justify-between">
                    <h3 class="font-serif text-base font-medium text-primary mb-3">Ringkasan Poin</h3>
                    <div class="divide-y divide-outline-soft text-xs sm:text-sm">
                        <div class="flex items-center justify-between py-2.5">
                            <span class="text-on-surface-muted">Poin saat ini</span>
                            <span class="font-semibold text-primary tabular">{{ number_format($account->points_balance, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2.5">
                            <span class="text-on-surface-muted">Total poin didapat</span>
                            <span class="font-medium text-emerald-700 tabular">+{{ number_format($totalEarned, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between pt-2.5">
                            <span class="text-on-surface-muted">Total poin digunakan</span>
                            <span class="font-medium text-on-surface-muted tabular">-{{ number_format($totalRedeemed, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- How It Works (Dynamic Rules) -->
            <section class="rounded-xl bg-surface-subtle border border-outline-soft p-5 space-y-4">
                <h3 class="font-serif text-base font-medium text-primary">Cara Kerja Loyalty Card</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-surface-card border border-outline-soft rounded-xl p-4 space-y-1.5">
                        <span class="text-xs font-medium text-secondary tabular">01</span>
                        <h4 class="text-sm font-medium text-primary">Peroleh Poin</h4>
                        <p class="text-xs text-on-surface-muted leading-relaxed">
                            @if ($loyaltySettings->is_active ?? true)
                                Dapatkan <strong class="font-medium text-primary">{{ $loyaltySettings->points_earned ?? 1 }} poin setiap kelipatan Rp {{ number_format($loyaltySettings->minimum_purchase ?? 10000, 0, ',', '.') }}</strong> (dihitung dari subtotal setelah diskon, sebelum PPN 11%).
                            @else
                                Program penambahan poin belanja sedang dijeda sementara oleh toko.
                            @endif
                        </p>
                    </div>
                    <div class="bg-surface-card border border-outline-soft rounded-xl p-4 space-y-1.5">
                        <span class="text-xs font-medium text-secondary tabular">02</span>
                        <h4 class="text-sm font-medium text-primary">Kumpulkan Saldo</h4>
                        <p class="text-xs text-on-surface-muted leading-relaxed">
                            Poin otomatis masuk ke akun loyalty kamu saat pesanan berstatus <strong class="font-medium text-primary">Selesai</strong>.
                        </p>
                    </div>
                    <div class="bg-surface-card border border-outline-soft rounded-xl p-4 space-y-1.5">
                        <span class="text-xs font-medium text-secondary tabular">03</span>
                        <h4 class="text-sm font-medium text-primary">Tukarkan Reward</h4>
                        <p class="text-xs text-on-surface-muted leading-relaxed">
                            Gunakan saldo poin yang terkumpul untuk menukar reward pilihan di katalog di bawah ini.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Reward Catalog -->
            <section class="space-y-4">
                <div class="space-y-1">
                    <h3 class="font-serif text-lg font-medium text-primary">Katalog Reward</h3>
                    <p class="text-xs text-on-surface-muted">Pilih reward yang sesuai dengan saldo poin tersedia</p>
                </div>

                @if($rewards->isEmpty())
                    <div class="rounded-xl bg-surface-subtle border border-outline-soft p-6 text-center text-xs text-on-surface-muted">
                        Belum ada reward yang tersedia saat ini
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($rewards as $reward)
                            @php
                                $rewardImageUrl = \App\Services\LoyaltyService::resolveImageUrl($reward->image);
                                $canRedeem = $account->points_balance >= $reward->points_required;
                            @endphp
                            <article class="bg-surface-card border border-outline-soft rounded-xl overflow-hidden flex flex-col hover:border-secondary unslop-transition">
                                <div class="h-36 bg-secondary-light overflow-hidden">
                                    @if($rewardImageUrl)
                                        <img src="{{ $rewardImageUrl }}" alt="{{ $reward->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-secondary">
                                            <span class="material-symbols-outlined text-[28px]">redeem</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="p-4 flex flex-col flex-1 justify-between gap-4">
                                    <div class="space-y-1.5">
                                        <div class="flex items-start justify-between gap-2">
                                            <h4 class="text-sm font-medium text-primary">{{ $reward->name }}</h4>
                                            <span class="text-xs text-on-surface-muted tabular shrink-0">Stok {{ $reward->stock }}</span>
                                        </div>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded bg-surface-subtle border border-outline-soft text-[11px] font-medium text-on-surface-muted">
                                            {{ ($reward->reward_type ?? 'product') === 'voucher' ? 'Voucher Checkout' : 'Produk Gratis (Ambil di Toko)' }}
                                        </span>
                                        <p class="text-xs text-on-surface-muted leading-relaxed">
                                            {{ $reward->description ?? 'Reward spesial dari OVEnoma' }}
                                        </p>
                                    </div>

                                    <div class="flex items-center justify-between gap-3 pt-3 border-t border-outline-soft">
                                        <span class="text-sm font-semibold text-primary tabular">
                                            {{ number_format($reward->points_required, 0, ',', '.') }} Poin
                                        </span>
                                        <form action="{{ route('loyalty.redeem', $reward->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                    {{ $canRedeem ? '' : 'disabled' }}
                                                    onclick="return confirm('Yakin ingin menukar reward ini?')"
                                                    class="px-3.5 py-2 rounded-lg text-xs font-medium unslop-transition {{ $canRedeem ? 'bg-primary text-white hover:bg-primary-dark cursor-pointer' : 'bg-secondary-light text-on-surface-muted cursor-not-allowed' }}">
                                                Tukar Sekarang
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- Redemption Status Table -->
            <section class="rounded-xl border border-outline-soft overflow-hidden">
                <div class="bg-surface-subtle px-5 py-4 border-b border-outline-soft">
                    <h3 class="font-serif text-base font-medium text-primary">Status Penukaran Reward Saya</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-surface-subtle/60 text-xs text-on-surface-muted border-b border-outline-soft">
                            <tr>
                                <th class="px-5 py-3 font-medium">Tanggal</th>
                                <th class="px-5 py-3 font-medium">Reward</th>
                                <th class="px-5 py-3 font-medium text-right">Poin</th>
                                <th class="px-5 py-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-soft">
                            @forelse($redemptions ?? collect() as $redemption)
                                @php
                                    $isVoucherRedemption = ($redemption->reward_type ?? 'product') === 'voucher';
                                    $statusMap = [
                                        'pending' => ['label' => 'Menunggu Persetujuan', 'class' => 'bg-amber-50 text-amber-800 border-amber-200'],
                                        'approved' => [
                                            'label' => $isVoucherRedemption ? 'Aktif — Siap Dipakai di Checkout' : 'Disetujui (Siap Diambil)',
                                            'class' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        ],
                                        'completed' => [
                                            'label' => $isVoucherRedemption ? 'Sudah Dipakai di Checkout' : 'Selesai Diambil',
                                            'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        ],
                                        'cancelled' => ['label' => 'Dibatalkan (Poin Dikembalikan)', 'class' => 'bg-red-50 text-red-700 border-red-200'],
                                    ];
                                    $statusInfo = $statusMap[$redemption->status] ?? ['label' => ucfirst($redemption->status), 'class' => 'bg-surface-subtle text-on-surface-muted border-outline-soft'];
                                @endphp
                                <tr class="hover:bg-surface-subtle/40 unslop-transition">
                                    <td class="px-5 py-3 text-on-surface-muted tabular whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($redemption->created_at)->format('d M Y') }}
                                    </td>
                                    <td class="px-5 py-3 font-medium text-primary">{{ $redemption->reward_name }}</td>
                                    <td class="px-5 py-3 text-right text-on-surface-muted tabular whitespace-nowrap">
                                        -{{ number_format($redemption->points_spent, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md border text-xs font-medium {{ $statusInfo['class'] }}">
                                            {{ $statusInfo['label'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-xs text-on-surface-muted">
                                        Belum ada penukaran reward
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Point History Table -->
            <section class="rounded-xl border border-outline-soft overflow-hidden">
                <div class="bg-surface-subtle px-5 py-4 border-b border-outline-soft">
                    <h3 class="font-serif text-base font-medium text-primary">Riwayat Poin Saya</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-surface-subtle/60 text-xs text-on-surface-muted border-b border-outline-soft">
                            <tr>
                                <th class="px-5 py-3 font-medium">Tanggal</th>
                                <th class="px-5 py-3 font-medium">Keterangan</th>
                                <th class="px-5 py-3 font-medium text-right">Jumlah Poin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-soft">
                            @forelse($transactions as $transaction)
                                <tr class="hover:bg-surface-subtle/40 unslop-transition">
                                    <td class="px-5 py-3 text-on-surface-muted tabular whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($transaction->created_at)->format('d M Y') }}
                                    </td>
                                    <td class="px-5 py-3 text-on-surface">
                                        {{ $transaction->description ?? ucfirst($transaction->type) }}
                                    </td>
                                    <td class="px-5 py-3 text-right font-medium tabular whitespace-nowrap {{ $transaction->points >= 0 ? 'text-emerald-700' : 'text-[#9B2C2C]' }}">
                                        {{ $transaction->points > 0 ? '+' : '' }}{{ number_format($transaction->points, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-5 py-8 text-center text-xs text-on-surface-muted">
                                        Belum ada riwayat poin
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</main>

@include('checkout.partials.customer_footer')

</body>
</html>
