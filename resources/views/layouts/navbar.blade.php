@php
    $currentDivisi = $activeDivisi ?? session('active_divisi', 'all');
    $notifs = $notifItems ?? collect();
    $nCount = $notifCount ?? $notifs->count();
@endphp

<header id="topNav" class="afc-topbar">
    <div class="afc-topbar-left">
        <button type="button" id="sidebarToggle" class="afc-btn afc-btn-ghost afc-btn-icon" aria-label="Buka atau tutup menu navigasi" aria-expanded="true" aria-controls="sidebar-wrapper">
            <svg width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="15" y2="18"/></svg>
        </button>

        @hasSection('breadcrumb')
            <nav class="afc-breadcrumb" aria-label="Breadcrumb">
                @yield('breadcrumb')
            </nav>
        @else
            <form action="{{ route('alat.index') }}" method="GET" class="afc-topbar-search" role="search">
                <label for="globalSearchInput" class="sr-only">Cari alat berdasarkan nama atau kode</label>
                <div style="position: relative; display: flex; align-items: center;">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true" style="position: absolute; left: 10px; color: var(--text-muted); pointer-events: none;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input id="globalSearchInput" type="search" name="search" value="{{ request('search') }}" class="afc-input" placeholder="Cari alat (Ctrl+K)..." style="padding-left: 32px; min-height: 34px; width: 230px; background: var(--bg-surface);">
                </div>
            </form>
        @endif
    </div>

    <div class="afc-topbar-right">
        {{-- Global Division Switcher --}}
        <form action="{{ route('session.divisi') }}" method="POST" class="afc-divisi-switcher" role="group" aria-label="Filter Divisi Global">
            @csrf
            <button type="submit" name="divisi" value="all" class="afc-divisi-btn {{ $currentDivisi === 'all' ? 'active' : '' }}" aria-pressed="{{ $currentDivisi === 'all' ? 'true' : 'false' }}">Semua</button>
            <button type="submit" name="divisi" value="Technology" class="afc-divisi-btn {{ $currentDivisi === 'Technology' ? 'active' : '' }}" aria-pressed="{{ $currentDivisi === 'Technology' ? 'true' : 'false' }}">Technology</button>
            <button type="submit" name="divisi" value="Equipment" class="afc-divisi-btn {{ $currentDivisi === 'Equipment' ? 'active' : '' }}" aria-pressed="{{ $currentDivisi === 'Equipment' ? 'true' : 'false' }}">Equipment</button>
        </form>

        <span class="afc-topbar-divider afc-hide-mobile" aria-hidden="true"></span>

        {{-- Single System Status --}}
        <span class="afc-hide-mobile" title="Semua layanan berjalan normal" style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: var(--success-text); padding: 0 4px;">
            <span aria-hidden="true" style="width: 7px; height: 7px; border-radius: 50%; background: currentColor;"></span>
            <span>Online</span>
        </span>

        {{-- Compact Theme Switcher --}}
        <div class="afc-dropdown">
            <button type="button" class="afc-btn afc-btn-ghost afc-btn-icon" data-dropdown-trigger aria-expanded="false" aria-haspopup="true" aria-label="Pilih tema tampilan" title="Ubah Tema">
                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
            </button>
            <div class="afc-dropdown-menu" role="menu" style="min-width: 170px;">
                <button type="button" class="afc-dropdown-item" data-theme-option="light" onclick="window.afcSetTheme('light')" role="menuitem">Tema Terang</button>
                <button type="button" class="afc-dropdown-item" data-theme-option="dark" onclick="window.afcSetTheme('dark')" role="menuitem">Tema Gelap</button>
                <button type="button" class="afc-dropdown-item" data-theme-option="system" onclick="window.afcSetTheme('system')" role="menuitem">Ikuti Sistem</button>
            </div>
        </div>

        {{-- Notification Dropdown --}}
        <div class="afc-dropdown">
            <button type="button" class="afc-btn afc-btn-ghost afc-btn-icon" data-dropdown-trigger aria-expanded="false" aria-haspopup="true" aria-label="Notifikasi ({{ $nCount }} item)" title="Notifikasi">
                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                @if ($nCount > 0)
                    <span id="notifBadgeCount" class="tabular-nums" style="position: absolute; top: 4px; right: 4px; min-width: 16px; height: 16px; padding: 0 4px; border-radius: 999px; background: var(--danger-solid); color: #fff; font-size: 10px; font-weight: 700; display: flex; align-items: center; justify-content: center;">{{ $nCount }}</span>
                @endif
            </button>
            <div class="afc-dropdown-menu" role="menu" style="width: 310px; max-width: calc(100vw - 32px);">
                <div style="padding: 10px 12px; border-bottom: 1px solid var(--border-default); display: flex; align-items: center; justify-content: space-between;">
                    <strong style="font-size: 13px;">Notifikasi</strong>
                    @if ($nCount > 0)
                        <button type="button" id="markNotifReadBtn" class="afc-btn afc-btn-ghost afc-btn-sm" style="min-height: 28px; padding: 0 8px; font-size: 12px;">Tandai dibaca</button>
                    @endif
                </div>
                <div id="notifListWrap" style="max-height: 300px; overflow-y: auto; padding: 4px;">
                    @forelse ($notifs as $item)
                        <a href="{{ $item['url'] }}" class="afc-dropdown-item" role="menuitem" style="flex-direction: column; align-items: flex-start; gap: 3px;">
                            <span style="font-size: 13px; font-weight: 600; color: {{ $item['type'] === 'danger' ? 'var(--danger-text)' : 'var(--warning-text)' }};">{{ $item['title'] }}</span>
                            <span style="font-size: 12px; color: var(--text-muted);">{{ $item['meta'] }}</span>
                        </a>
                    @empty
                        <div style="padding: 18px 12px; text-align: center; font-size: 13px; color: var(--text-muted);">
                            Tidak ada peringatan alat atau jadwal mendesak saat ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Compact Profile Dropdown --}}
        <div class="afc-dropdown">
            <button type="button" class="afc-btn afc-btn-ghost afc-btn-sm" data-dropdown-trigger aria-expanded="false" aria-haspopup="true" aria-label="Menu Akun {{ Auth::user()->name ?? 'Pengguna' }}" style="padding: 3px 6px; gap: 6px;">
                <span aria-hidden="true" style="width: 30px; height: 30px; border-radius: 50%; background: var(--rail-bg); color: #ffffff; font-size: 11px; font-weight: 700; display: flex; align-items: center; justify-content: center;">
                    {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
                </span>
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
            </button>
            <div class="afc-dropdown-menu" role="menu">
                <div style="padding: 10px 12px; border-bottom: 1px solid var(--border-default);">
                    <div style="font-size: 13px; font-weight: 700; color: var(--text-primary);">{{ Auth::user()->name ?? 'Pengguna' }}</div>
                    <div style="font-size: 12px; color: var(--text-muted);">{{ Auth::user()->email ?? '' }}</div>
                </div>
                <a href="{{ route('profile.index') }}" class="afc-dropdown-item" role="menuitem">Profil Saya</a>
                <a href="{{ route('profile.password') }}" class="afc-dropdown-item" role="menuitem">Pengaturan Kata Sandi</a>
                <div class="afc-dropdown-sep"></div>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="afc-dropdown-item is-danger" role="menuitem">Keluar Sistem</button>
                </form>
            </div>
        </div>
    </div>
</header>

<style>
    .afc-topbar-search { display: none; }
    .afc-hide-mobile { display: none; }
    @media (min-width: 768px) {
        .afc-topbar-search { display: block; }
        .afc-hide-mobile { display: inline-flex; }
    }
    @media (max-width: 639px) {
        .afc-divisi-switcher { display: none; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const markBtn = document.getElementById('markNotifReadBtn');
        const badge = document.getElementById('notifBadgeCount');
        if (localStorage.getItem('afc_notif_read') === '{{ $nCount }}' && badge) {
            badge.style.display = 'none';
        }
        if (markBtn) {
            markBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                localStorage.setItem('afc_notif_read', '{{ $nCount }}');
                if (badge) badge.style.display = 'none';
                window.afcToast('Semua notifikasi ditandai sudah dibaca', 'success');
            });
        }
    });
</script>
