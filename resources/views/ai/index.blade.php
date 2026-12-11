@extends('layouts.app')

@section('title', 'Predictive AI')

@section('content')
<div class="afc-page-header">
    <div>
        <h1 class="afc-page-title">Predictive AI Maintenance</h1>
        <p class="afc-page-subtitle">
            Analisis prioritas pemeliharaan berbasis interval dan riwayat alat
            @if ($activeDivisi !== 'all')
                · Divisi {{ $activeDivisi }}
            @endif
        </p>
    </div>
    <div class="afc-page-actions">
        <button type="button" id="btnRefresh" class="afc-btn afc-btn-secondary" onclick="refreshAI()">
            <svg id="refreshIcon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/></svg>
            <span>Muat Ulang</span>
        </button>
        <button type="button" id="btnGenerate" class="afc-btn afc-btn-primary" onclick="generateSchedule()">
            <svg id="generateIcon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><polygon points="5 3 19 12 5 21 5 3"/></svg>
            <span>Jalankan Analisis</span>
        </button>
    </div>
</div>

{{-- 4 KPI Cards (P1: Total Alat selalu tampil benar dari server) --}}
<section class="afc-kpi-grid" aria-label="Ringkasan Hasil Predictive AI">
    <div class="afc-kpi-card">
        <div class="afc-kpi-label">Total Alat Terdaftar</div>
        <div class="afc-kpi-value-row">
            <span class="afc-kpi-value" id="kpiTotal">{{ number_format($totalAlat) }}</span>
            <span class="afc-badge afc-badge-neutral">Inventaris</span>
        </div>
        <div class="afc-kpi-meta">Terakhir dimuat: <span id="lastRefresh" class="tabular-nums">-</span></div>
    </div>

    <div class="afc-kpi-card">
        <div class="afc-kpi-label">Critical</div>
        <div class="afc-kpi-value-row">
            <span class="afc-kpi-value" id="kpiCritical" style="color: var(--danger-text);">0</span>
            <span class="afc-badge afc-badge-danger">Segera</span>
        </div>
        <div class="afc-kpi-meta">Melewati batas interval</div>
    </div>

    <div class="afc-kpi-card">
        <div class="afc-kpi-label">Warning</div>
        <div class="afc-kpi-value-row">
            <span class="afc-kpi-value" id="kpiWarning" style="color: var(--warning-text);">0</span>
            <span class="afc-badge afc-badge-warning">Perhatian</span>
        </div>
        <div class="afc-kpi-meta">Mendekati jadwal maintenance</div>
    </div>

    <div class="afc-kpi-card">
        <div class="afc-kpi-label">Aman</div>
        <div class="afc-kpi-value-row">
            <span class="afc-kpi-value" id="kpiAman" style="color: var(--success-text);">0</span>
            <span class="afc-badge afc-badge-success">Normal</span>
        </div>
        <div class="afc-kpi-meta">Sesuai jadwal pemeliharaan</div>
    </div>
</section>

{{-- Loading / Progress Banner (P3: spinner + info, bukan ikon peringatan) --}}
<div id="aiProgressBanner" class="afc-card" style="display: none; border-color: var(--accent-border); background: var(--accent-soft); color: var(--accent-text); padding: 14px 18px; align-items: center; gap: 12px;">
    <svg class="afc-spin" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
    <span id="aiProgressText" style="font-weight: 600;">Sedang memproses analisis AI...</span>
</div>

{{-- Filter Tabs & Results Table --}}
<section class="afc-card">
    <div class="afc-card-header" style="padding-bottom: 0; border-bottom: 0;">
        <div class="afc-tabs" role="tablist" aria-label="Filter Status AI" style="width: 100%;">
            <button type="button" class="afc-tab active" role="tab" aria-selected="true" onclick="filterTable('all', this)">Semua</button>
            <button type="button" class="afc-tab" role="tab" aria-selected="false" onclick="filterTable('critical', this)">Critical</button>
            <button type="button" class="afc-tab" role="tab" aria-selected="false" onclick="filterTable('warning', this)">Warning</button>
            <button type="button" class="afc-tab" role="tab" aria-selected="false" onclick="filterTable('aman', this)">Aman</button>
        </div>
    </div>

    <div id="aiTableWrap" class="afc-table-wrap afc-desktop-table">
        <table class="afc-table">
            <thead>
                <tr>
                    <th>Alat</th>
                    <th>Status</th>
                    <th>Prioritas</th>
                    <th>Tanggal Maintenance</th>
                    <th>Rekomendasi AI</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody id="ai-table">
                <tr>
                    <td colspan="6" style="padding: 28px; text-align: center; color: var(--text-muted);">Memuat data analisis...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div id="ai-mobile-cards" class="afc-mobile-cards"></div>
</section>
@endsection

@push('scripts')
<script>
    const TOTAL_ALAT_SERVER = {{ (int) $totalAlat }};
    const ACTIVE_DIVISI = @json($activeDivisi ?? 'all');
    let allData = [];
    let currentFilter = 'all';

    function escapeHtmlAI(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function formatTanggal(raw) {
        if (!raw) return '-';
        return new Date(raw).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
    }

    function updateKPI(data) {
        document.getElementById('kpiTotal').textContent = TOTAL_ALAT_SERVER.toLocaleString('id-ID');
        document.getElementById('kpiCritical').textContent = data.filter(d => d.status === 'critical').length;
        document.getElementById('kpiWarning').textContent = data.filter(d => d.status === 'warning').length;
        document.getElementById('kpiAman').textContent = data.filter(d => d.status === 'aman').length;
    }

    function filterTable(status, btn) {
        currentFilter = status;
        btn.parentElement.querySelectorAll('.afc-tab').forEach(b => {
            b.classList.remove('active');
            b.setAttribute('aria-selected', 'false');
        });
        btn.classList.add('active');
        btn.setAttribute('aria-selected', 'true');
        renderTable(allData);
    }

    function renderTable(data) {
        const tbody = document.getElementById('ai-table');
        const mobileWrap = document.getElementById('ai-mobile-cards');

        if (!data || data.length === 0) {
            const emptyHtml = `
                <div class="afc-empty">
                    <div class="afc-empty-title">Belum ada hasil analisis AI</div>
                    <div class="afc-empty-desc">Klik tombol Jalankan Analisis untuk menghitung prioritas dan jadwal maintenance berdasarkan data alat saat ini.</div>
                    <button type="button" class="afc-btn afc-btn-primary afc-btn-sm" onclick="generateSchedule()">Jalankan Analisis</button>
                </div>`;
            tbody.innerHTML = `<tr><td colspan="6">${emptyHtml}</td></tr>`;
            mobileWrap.innerHTML = emptyHtml;
            return;
        }

        const filtered = currentFilter === 'all' ? data : data.filter(d => d.status === currentFilter);
        if (filtered.length === 0) {
            const emptyFilter = `
                <div class="afc-empty">
                    <div class="afc-empty-title">Tidak ada alat berstatus ${escapeHtmlAI(currentFilter)}</div>
                    <div class="afc-empty-desc">Pilih tab status lain untuk melihat hasil analisis yang tersedia.</div>
                </div>`;
            tbody.innerHTML = `<tr><td colspan="6">${emptyFilter}</td></tr>`;
            mobileWrap.innerHTML = emptyFilter;
            return;
        }

        const order = { critical: 0, warning: 1, aman: 2 };
        const sorted = [...filtered].sort((a, b) => (order[a.status] ?? 9) - (order[b.status] ?? 9));

        tbody.innerHTML = sorted.map(item => {
            const badgeCls = item.status === 'critical' ? 'afc-badge-danger' : (item.status === 'warning' ? 'afc-badge-warning' : 'afc-badge-success');
            const statusLbl = item.status === 'critical' ? 'Critical' : (item.status === 'warning' ? 'Warning' : 'Aman');
            const prioLbl = item.prioritas === 'high' ? 'Tinggi' : (item.prioritas === 'medium' ? 'Sedang' : 'Rendah');
            const rekom = item.ai_analysis?.rekomendasi ?? item.rekomendasi ?? '-';
            const maintUrl = `/maintenance/create?alat_id=${item.alat_id || ''}`;
            const detailUrl = item.alat_id ? `/alat/${item.alat_id}` : '#';

            return `
                <tr>
                    <td>
                        <div style="font-weight: 700;">${escapeHtmlAI(item.nama_alat)}</div>
                        <div class="tabular-nums" style="font-size: 12px; color: var(--text-muted);">${escapeHtmlAI(item.kode_alat || '')} · ${escapeHtmlAI(item.divisi || '')}</div>
                    </td>
                    <td><span class="afc-badge ${badgeCls}">${statusLbl}</span></td>
                    <td>${prioLbl}</td>
                    <td class="tabular-nums">${formatTanggal(item.tanggal_prediksi)}</td>
                    <td style="max-width: 340px;">${escapeHtmlAI(rekom)}</td>
                    <td style="text-align: right;">
                        <div style="display: inline-flex; gap: 6px;">
                            <a href="${maintUrl}" class="afc-btn afc-btn-primary afc-btn-sm">Jadwalkan</a>
                            ${item.alat_id ? `<a href="${detailUrl}" class="afc-btn afc-btn-secondary afc-btn-sm">Lihat Alat</a>` : ''}
                        </div>
                    </td>
                </tr>`;
        }).join('');

        mobileWrap.innerHTML = sorted.map(item => {
            const badgeCls = item.status === 'critical' ? 'afc-badge-danger' : (item.status === 'warning' ? 'afc-badge-warning' : 'afc-badge-success');
            const statusLbl = item.status === 'critical' ? 'Critical' : (item.status === 'warning' ? 'Warning' : 'Aman');
            const rekom = item.ai_analysis?.rekomendasi ?? item.rekomendasi ?? '-';
            const maintUrl = `/maintenance/create?alat_id=${item.alat_id || ''}`;
            return `
                <article class="afc-mobile-card">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px;">
                        <div>
                            <strong>${escapeHtmlAI(item.nama_alat)}</strong>
                            <div class="tabular-nums" style="font-size: 12px; color: var(--text-muted);">Prediksi: ${formatTanggal(item.tanggal_prediksi)}</div>
                        </div>
                        <span class="afc-badge ${badgeCls}">${statusLbl}</span>
                    </div>
                    <p style="margin: 0; font-size: 13px; color: var(--text-secondary);">${escapeHtmlAI(rekom)}</p>
                    <div style="display: flex; gap: 8px;">
                        <a href="${maintUrl}" class="afc-btn afc-btn-primary afc-btn-sm" style="flex: 1;">Jadwalkan</a>
                        ${item.alat_id ? `<a href="/alat/${item.alat_id}" class="afc-btn afc-btn-secondary afc-btn-sm">Lihat Alat</a>` : ''}
                    </div>
                </article>`;
        }).join('');
    }

    function showErrorState(msg) {
        const html = `
            <div class="afc-empty">
                <div class="afc-empty-title" style="color: var(--danger-text);">Gagal memuat analisis AI</div>
                <div class="afc-empty-desc">${escapeHtmlAI(msg)}</div>
                <button type="button" class="afc-btn afc-btn-secondary afc-btn-sm" onclick="refreshAI()">Coba Lagi</button>
            </div>`;
        document.getElementById('ai-table').innerHTML = `<tr><td colspan="6">${html}</td></tr>`;
        document.getElementById('ai-mobile-cards').innerHTML = html;
    }

    function refreshAI() {
        const btn = document.getElementById('btnRefresh');
        const icon = document.getElementById('refreshIcon');
        btn.disabled = true;
        icon.classList.add('afc-spin');

        fetch('/api/ai/schedule?divisi=' + encodeURIComponent(ACTIVE_DIVISI))
            .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
            .then(data => {
                allData = Array.isArray(data) ? data : [];
                renderTable(allData);
                updateKPI(allData);
                document.getElementById('lastRefresh').textContent = new Date().toLocaleTimeString('id-ID');
            })
            .catch(err => {
                showErrorState(err.message || 'Tidak dapat terhubung ke server.');
                window.afcToast('Gagal memuat data AI', 'error');
            })
            .finally(() => {
                btn.disabled = false;
                icon.classList.remove('afc-spin');
            });
    }

    function generateSchedule() {
        const btn = document.getElementById('btnGenerate');
        const banner = document.getElementById('aiProgressBanner');
        btn.disabled = true;
        banner.style.display = 'flex';
        window.afcToast('Memulai analisis predictive maintenance...', 'loading');

        fetch('/api/ai/schedule', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
            .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
            .then(() => {
                window.afcToast('Analisis AI selesai dijalankan', 'success');
                refreshAI();
            })
            .catch(() => {
                window.afcToast('Gagal menjalankan analisis AI', 'error');
            })
            .finally(() => {
                btn.disabled = false;
                banner.style.display = 'none';
            });
    }

    document.addEventListener('DOMContentLoaded', refreshAI);
</script>
@endpush
