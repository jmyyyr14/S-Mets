(function () {
    'use strict';

    /* ── Theme Management (light | dark | system) ── */
    const THEME_KEY = 'afc_theme';
    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');

    function resolveTheme(pref) {
        if (pref === 'dark' || pref === 'light') return pref;
        return mediaQuery.matches ? 'dark' : 'light';
    }

    function applyTheme(pref) {
        const resolved = resolveTheme(pref);
        document.documentElement.setAttribute('data-theme', resolved);
        document.querySelectorAll('[data-theme-option]').forEach((el) => {
            const active = el.getAttribute('data-theme-option') === pref;
            el.setAttribute('aria-pressed', active ? 'true' : 'false');
            el.classList.toggle('active', active);
        });
        const label = document.getElementById('themeCurrentLabel');
        if (label) {
            label.textContent = pref === 'dark' ? 'Gelap' : (pref === 'system' ? 'Sistem' : 'Terang');
        }
    }

    window.afcSetTheme = function (pref) {
        localStorage.setItem(THEME_KEY, pref);
        applyTheme(pref);
    };

    applyTheme(localStorage.getItem(THEME_KEY) || 'light');
    mediaQuery.addEventListener('change', () => {
        if ((localStorage.getItem(THEME_KEY) || 'light') === 'system') {
            applyTheme('system');
        }
    });

    /* ── Sidebar Toggle (Desktop Collapse + Mobile Sheet) ── */
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar-wrapper');
        const overlay = document.getElementById('sidebarOverlay');
        const closeMobileBtn = document.getElementById('sidebarMobileClose');

        if (localStorage.getItem('afc_sidebar_collapsed') === '1' && window.innerWidth >= 1024) {
            document.body.classList.add('sidebar-collapsed');
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
        }

        function openMobileSidebar() {
            if (!sidebar || !overlay) return;
            sidebar.classList.add('mobile-open');
            overlay.classList.add('open');
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
            const firstLink = sidebar.querySelector('a, button');
            if (firstLink) firstLink.focus();
        }

        function closeMobileSidebar(restoreFocus) {
            if (!sidebar || !overlay) return;
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('open');
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-expanded', 'false');
                if (restoreFocus) toggleBtn.focus();
            }
        }

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function () {
                if (window.innerWidth < 1024) {
                    const isOpen = sidebar && sidebar.classList.contains('mobile-open');
                    isOpen ? closeMobileSidebar(true) : openMobileSidebar();
                } else {
                    const collapsed = document.body.classList.toggle('sidebar-collapsed');
                    localStorage.setItem('afc_sidebar_collapsed', collapsed ? '1' : '0');
                    toggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                }
            });
        }

        if (overlay) overlay.addEventListener('click', () => closeMobileSidebar(true));
        if (closeMobileBtn) closeMobileBtn.addEventListener('click', () => closeMobileSidebar(true));

        /* ── Global Dropdowns ── */
        function closeAllDropdowns(except) {
            document.querySelectorAll('.afc-dropdown-menu.open').forEach((menu) => {
                if (menu !== except) {
                    menu.classList.remove('open');
                    const trigger = menu.closest('.afc-dropdown')?.querySelector('[data-dropdown-trigger]');
                    if (trigger) trigger.setAttribute('aria-expanded', 'false');
                }
            });
        }

        document.addEventListener('click', function (e) {
            const trigger = e.target.closest('[data-dropdown-trigger]');
            if (trigger) {
                e.stopPropagation();
                const wrap = trigger.closest('.afc-dropdown');
                const menu = wrap?.querySelector('.afc-dropdown-menu');
                if (!menu) return;
                const willOpen = !menu.classList.contains('open');
                closeAllDropdowns(menu);
                menu.classList.toggle('open', willOpen);
                trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                return;
            }
            if (!e.target.closest('.afc-dropdown-menu')) {
                closeAllDropdowns(null);
            }
        });

        /* ── Global Keyboard Shortcuts (Escape & Ctrl/Cmd+K) ── */
        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                const searchInput = document.getElementById('globalSearchInput');
                if (searchInput) {
                    e.preventDefault();
                    searchInput.focus();
                    searchInput.select();
                }
            }
            if (e.key === 'Escape') {
                closeAllDropdowns(null);
                if (sidebar && sidebar.classList.contains('mobile-open')) {
                    closeMobileSidebar(true);
                }
                closeConfirmDialog();
                closeCatatSheet();
            }
        });

        /* ── Mobile Catat Sheet ── */
        const catatBtn = document.getElementById('mobileCatatBtn');
        const catatSheet = document.getElementById('mobileCatatSheet');
        const catatClose = document.getElementById('mobileCatatClose');

        function closeCatatSheet() {
            if (catatSheet) catatSheet.classList.remove('open');
        }

        if (catatBtn && catatSheet) {
            catatBtn.addEventListener('click', () => catatSheet.classList.add('open'));
            catatSheet.addEventListener('click', (e) => {
                if (e.target === catatSheet) closeCatatSheet();
            });
        }
        if (catatClose) catatClose.addEventListener('click', closeCatatSheet);
    });

    /* ── Reusable Confirmation Modal ── */
    let confirmAction = null;
    let lastFocusedBeforeConfirm = null;

    function closeConfirmDialog() {
        const backdrop = document.getElementById('afcConfirmBackdrop');
        if (!backdrop || !backdrop.classList.contains('open')) return;
        backdrop.classList.remove('open');
        confirmAction = null;
        if (lastFocusedBeforeConfirm) lastFocusedBeforeConfirm.focus();
    }

    window.afcConfirm = function ({ title, message, confirmText = 'Hapus', variant = 'danger', onConfirm }) {
        const backdrop = document.getElementById('afcConfirmBackdrop');
        const titleEl = document.getElementById('afcConfirmTitle');
        const msgEl = document.getElementById('afcConfirmMessage');
        const okBtn = document.getElementById('afcConfirmOk');
        const cancelBtn = document.getElementById('afcConfirmCancel');
        if (!backdrop || !okBtn) return;

        lastFocusedBeforeConfirm = document.activeElement;
        titleEl.textContent = title || 'Konfirmasi Tindakan';
        msgEl.textContent = message || 'Apakah Anda yakin ingin melanjutkan?';
        okBtn.textContent = confirmText;
        okBtn.className = 'afc-btn ' + (variant === 'danger' ? 'afc-btn-danger' : 'afc-btn-primary');
        confirmAction = onConfirm;

        backdrop.classList.add('open');
        cancelBtn.focus();

        okBtn.onclick = function () {
            const cb = confirmAction;
            closeConfirmDialog();
            if (typeof cb === 'function') cb();
        };
        cancelBtn.onclick = closeConfirmDialog;
        backdrop.onclick = function (e) {
            if (e.target === backdrop) closeConfirmDialog();
        };
    };

    /* ── Toast Helper ── */
    window.afcToast = function (message, type = 'info') {
        const container = document.getElementById('afcToastContainer');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `afc-toast is-${type}`;
        toast.setAttribute('role', 'status');

        let icon = '';
        if (type === 'loading' || type === 'info') {
            const spinClass = type === 'loading' ? 'afc-spin' : '';
            icon = `<svg class="${spinClass}" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>`;
        } else if (type === 'success') {
            icon = `<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>`;
        } else if (type === 'error') {
            icon = `<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`;
        }

        toast.innerHTML = `${icon}<span></span>`;
        toast.querySelector('span').textContent = message;
        container.appendChild(toast);

        setTimeout(() => {
            toast.remove();
        }, 3800);
    };
})();
