<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Airport Facility Control</title>

    <script>
        (function () {
            var pref = localStorage.getItem('afc_theme') || 'light';
            var dark = pref === 'dark' || (pref === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/afc-design-system.css') }}">
    @stack('styles')
</head>
<body class="afc-shell">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <div class="afc-desktop-frame">
        {{-- Rounded Silver-Stone Application Window --}}
        <div class="afc-window">
            @include('layouts.sidebar')

            <div class="afc-workspace">
                @include('layouts.navbar')

                <main id="main-content" class="afc-main" tabindex="-1">
                    <div class="afc-container">
                        @if (session('success'))
                            <div class="afc-card" role="status" style="border-color: var(--success-border); background: var(--success-bg); color: var(--success-text); padding: 12px 16px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="afc-card" role="alert" style="border-color: var(--danger-border); background: var(--danger-bg); color: var(--danger-text); padding: 12px 16px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                </main>
            </div>
        </div>
    </div>

    {{-- Mobile Bottom Navigation (PRD §8) --}}
    <nav class="afc-bottom-nav" aria-label="Navigasi Utama Mobile">
        <a href="{{ route('dashboard') }}" class="afc-bottom-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
            <span>Beranda</span>
        </a>
        <a href="{{ route('alat.index') }}" class="afc-bottom-item {{ request()->routeIs('alat.*') ? 'active' : '' }}">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="4" width="20" height="7" rx="2"/><rect x="2" y="13" width="20" height="7" rx="2"/></svg>
            <span>Alat</span>
        </a>
        <button type="button" id="mobileCatatBtn" class="afc-bottom-item primary-fab" aria-haspopup="dialog" aria-controls="mobileCatatSheet">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            <span>Catat</span>
        </button>
        <a href="{{ route('ai.index') }}" class="afc-bottom-item {{ request()->routeIs('ai.*') ? 'active' : '' }}">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>AI</span>
        </a>
        <button type="button" class="afc-bottom-item" onclick="document.getElementById('sidebarToggle').click()" aria-label="Menu Lainnya">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg>
            <span>Lainnya</span>
        </button>
    </nav>

    {{-- Mobile Catat Action Sheet --}}
    <div id="mobileCatatSheet" class="afc-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="mobileCatatTitle">
        <div class="afc-modal" style="max-width: 380px;">
            <div class="afc-modal-header">
                <h2 id="mobileCatatTitle" class="afc-card-title">Pilih Pencatatan</h2>
                <button type="button" id="mobileCatatClose" class="afc-btn afc-btn-ghost afc-btn-icon" aria-label="Tutup">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <div class="afc-modal-body" style="display: flex; flex-direction: column; gap: 10px;">
                <a href="{{ route('maintenance.create') }}" class="afc-btn afc-btn-primary afc-btn-lg" style="width: 100%; justify-content: flex-start;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
                    <span>Catat Maintenance</span>
                </a>
                <a href="{{ route('kerusakan.create') }}" class="afc-btn afc-btn-secondary afc-btn-lg" style="width: 100%; justify-content: flex-start;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    <span>Lapor Kerusakan</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Global Reusable Confirmation Dialog --}}
    <div id="afcConfirmBackdrop" class="afc-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="afcConfirmTitle">
        <div class="afc-modal">
            <div class="afc-modal-header">
                <h2 id="afcConfirmTitle" class="afc-card-title">Konfirmasi</h2>
            </div>
            <div class="afc-modal-body">
                <p id="afcConfirmMessage" style="margin: 0;"></p>
            </div>
            <div class="afc-modal-footer">
                <button type="button" id="afcConfirmCancel" class="afc-btn afc-btn-secondary">Batal</button>
                <button type="button" id="afcConfirmOk" class="afc-btn afc-btn-danger">Hapus</button>
            </div>
        </div>
    </div>

    <div id="afcToastContainer" class="afc-toast-container" aria-live="polite"></div>

    <script src="{{ asset('js/afc-app.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
