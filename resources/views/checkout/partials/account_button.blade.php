@php
    $navUser = auth()->user();
    $fullName = trim($navUser?->name ?? 'Pelanggan');
    $firstName = explode(' ', $fullName)[0] ?: 'Akun';
    $initial = mb_strtoupper(mb_substr($fullName, 0, 1)) ?: 'O';
@endphp

@if ($navUser)
    @if ($navUser->role === 'admin')
        <a href="{{ route('admin.dashboard') }}"
           class="h-10 px-3.5 inline-flex items-center rounded-full bg-secondary-light border border-outline-soft text-xs font-semibold text-primary hover:bg-outline-soft transition-colors">
            Admin Panel
        </a>
    @endif

    @unless ($hideOnCurrent ?? false)
        <a href="{{ route('profile.index') }}"
           title="Profil &amp; Pesanan ({{ $fullName }})"
           class="group h-11 pl-1.5 pr-3.5 inline-flex items-center gap-2.5 rounded-full bg-surface-card border border-outline-soft text-primary hover:border-secondary hover:bg-secondary-light/40 shadow-sm transition-all">
            <span class="w-8 h-8 rounded-full bg-primary text-[#FAF6EF] font-serif font-bold text-sm flex items-center justify-center shrink-0 group-hover:bg-primary-dark transition-colors">
                {{ $initial }}
            </span>
            <span class="hidden lg:inline text-xs font-semibold text-primary max-w-[110px] truncate">{{ $firstName }}</span>
        </a>
    @endunless
@endif
