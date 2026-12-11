@php
    $counts = $sidebarCounts ?? ['totalAlat' => 0, 'alatRusak' => 0, 'maintCount' => 0, 'kerusakanOpen' => 0, 'aiPriority' => 0];
@endphp

<div id="sidebarOverlay" class="afc-sidebar-overlay" aria-hidden="true"></div>

<aside id="sidebar-wrapper" class="afc-sidebar" aria-label="Navigasi Sidebar">
    <div class="afc-sidebar-brand">
        <a href="{{ route('dashboard') }}" class="afc-brand-link">
            <span class="afc-brand-mark" aria-hidden="true">
                <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 16v-2l-8-5V3.5a1.5 1.5 0 00-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                </svg>
            </span>
            <span>
                <span class="afc-brand-title" style="display: block;">S-mets</span>
                <span class="afc-brand-sub" style="display: block;">Airport Facility Control</span>
            </span>
        </a>
        <button type="button" id="sidebarMobileClose" class="afc-btn afc-btn-ghost afc-btn-icon" aria-label="Tutup Menu" style="display: inline-flex;">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>

    <nav class="afc-nav" aria-label="Menu Utama">
        <div>
            <div class="afc-nav-group-title">Utama</div>
            <div class="afc-nav-list">
                <a href="{{ route('dashboard') }}" class="afc-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" {{ request()->routeIs('dashboard') ? 'aria-current=page' : '' }}>
                    <span class="afc-nav-link-inner">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
                        <span>Dashboard</span>
                    </span>
                </a>
                <a href="{{ route('alat.index') }}" class="afc-nav-link {{ request()->routeIs('alat.*') ? 'active' : '' }}" {{ request()->routeIs('alat.*') ? 'aria-current=page' : '' }}>
                    <span class="afc-nav-link-inner">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="4" width="20" height="7" rx="2"/><rect x="2" y="13" width="20" height="7" rx="2"/></svg>
                        <span>Manajemen Alat</span>
                    </span>
                    <span class="afc-nav-count">{{ $counts['totalAlat'] }}</span>
                </a>
            </div>
        </div>

        <div>
            <div class="afc-nav-group-title">Operasional</div>
            <div class="afc-nav-list">
                <a href="{{ route('maintenance.index') }}" class="afc-nav-link {{ request()->routeIs('maintenance.*') ? 'active' : '' }}" {{ request()->routeIs('maintenance.*') ? 'aria-current=page' : '' }}>
                    <span class="afc-nav-link-inner">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
                        <span>Riwayat Maintenance</span>
                    </span>
                    <span class="afc-nav-count">{{ $counts['maintCount'] }}</span>
                </a>
                <a href="{{ route('kerusakan.index') }}" class="afc-nav-link {{ request()->routeIs('kerusakan.*') ? 'active' : '' }}" {{ request()->routeIs('kerusakan.*') ? 'aria-current=page' : '' }}>
                    <span class="afc-nav-link-inner">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                        <span>Riwayat Kerusakan</span>
                    </span>
                    <span class="afc-nav-count {{ $counts['alatRusak'] > 0 ? 'is-danger' : '' }}">{{ $counts['alatRusak'] }}</span>
                </a>
            </div>
        </div>

        <div>
            <div class="afc-nav-group-title">AI</div>
            <div class="afc-nav-list">
                <a href="{{ route('ai.index') }}" class="afc-nav-link {{ request()->routeIs('ai.index') ? 'active' : '' }}" {{ request()->routeIs('ai.index') ? 'aria-current=page' : '' }}>
                    <span class="afc-nav-link-inner">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Predictive AI</span>
                    </span>
                    @if ($counts['aiPriority'] > 0)
                        <span class="afc-nav-count">{{ $counts['aiPriority'] }}</span>
                    @endif
                </a>
                <a href="{{ route('ai.chat') }}" class="afc-nav-link {{ request()->routeIs('ai.chat') ? 'active' : '' }}" {{ request()->routeIs('ai.chat') ? 'aria-current=page' : '' }}>
                    <span class="afc-nav-link-inner">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        <span>Chat Assistant</span>
                    </span>
                </a>
            </div>
        </div>

        <div>
            <div class="afc-nav-group-title">Akun</div>
            <div class="afc-nav-list">
                <a href="{{ route('profile.index') }}" class="afc-nav-link {{ request()->routeIs('profile.index') ? 'active' : '' }}" {{ request()->routeIs('profile.index') ? 'aria-current=page' : '' }}>
                    <span class="afc-nav-link-inner">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>Profil Saya</span>
                    </span>
                </a>
                <a href="{{ route('profile.password') }}" class="afc-nav-link {{ request()->routeIs('profile.password') ? 'active' : '' }}" {{ request()->routeIs('profile.password') ? 'aria-current=page' : '' }}>
                    <span class="afc-nav-link-inner">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        <span>Pengaturan</span>
                    </span>
                </a>
            </div>
        </div>
    </nav>
</aside>

<style>
    @media (min-width: 1024px) {
        #sidebarMobileClose { display: none !important; }
    }
</style>
