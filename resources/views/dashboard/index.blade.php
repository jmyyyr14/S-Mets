@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $divLabel = $activeDivisi === 'all' ? 'Semua Divisi' : 'Divisi ' . $activeDivisi;
    $safeTotal = max(1, (int) $totalAlat);
    $pctAktif = round(($alatAktif / $safeTotal) * 100);
    $pctStandby = round(($alatStandby / $safeTotal) * 100);
    $pctRusak = round(($alatRusak / $safeTotal) * 100);
@endphp

<div class="afc-page-header">
    <div>
        <h1 class="afc-page-title">Dashboard</h1>
        <p class="afc-page-subtitle">Ringkasan kondisi fasilitas bandara · {{ $divLabel }}</p>
    </div>

    <div class="afc-page-actions">
        <a href="{{ route('maintenance.create') }}" class="afc-btn afc-btn-primary">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Catat Maintenance</span>
        </a>
        <a href="{{ route('kerusakan.create') }}" class="afc-btn afc-btn-secondary">Lapor Kerusakan</a>
        <a href="{{ route('alat.create') }}" class="afc-btn afc-btn-secondary">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Alat</span>
        </a>
    </div>
</div>

{{-- ===================== DASHBOARD UTAMA ===================== --}}
<div id="dashAdminView" style="display: flex; flex-direction: column; gap: 22px;">

    {{-- 4 Clickable Tactile KPI Cards (Reference-style) --}}
    <section aria-label="Ringkasan Metrik Utama" class="afc-kpi-grid">
        <a href="{{ route('alat.index') }}" class="afc-kpi-card">
            <div class="afc-kpi-label">Total Alat</div>
            <div class="afc-kpi-value-row">
                <span class="afc-kpi-value">{{ number_format($totalAlat) }}</span>
                <span class="afc-badge afc-badge-neutral tabular-nums">Tech {{ $alatTechnology }} · Equip {{ $alatEquipment }}</span>
            </div>
            <span class="afc-kpi-action-pill">Lihat Daftar</span>
        </a>

        <a href="{{ route('alat.index', ['status' => 'rusak']) }}" class="afc-kpi-card {{ $alatRusak > 0 ? 'is-alert' : '' }}">
            <div class="afc-kpi-label">Alat Rusak</div>
            <div class="afc-kpi-value-row">
                <span class="afc-kpi-value" style="color: {{ $alatRusak > 0 ? 'var(--danger-text)' : 'var(--text-primary)' }};">{{ number_format($alatRusak) }}</span>
                @if ($alatRusak > 0)
                    <span class="afc-badge afc-badge-danger">Perlu Tindakan</span>
                @else
                    <span class="afc-badge afc-badge-success">Aman</span>
                @endif
            </div>
            <span class="afc-kpi-action-pill">Telusuri Alat Rusak</span>
        </a>

        <a href="{{ route('maintenance.index') }}" class="afc-kpi-card">
            <div class="afc-kpi-label">Maintenance Bulan Ini</div>
            <div class="afc-kpi-value-row">
                <span class="afc-kpi-value">{{ $maintenanceSelesai }}</span>
                <span class="afc-badge afc-badge-success tabular-nums">{{ round($maintenancePercentage) }}% dari {{ $maintenanceTarget }}</span>
            </div>
            <div class="afc-progress">
                <div class="afc-progress-bar" style="width: {{ $maintenancePercentage }}%; background: var(--text-primary);"></div>
            </div>
        </a>

        <a href="{{ route('ai.index') }}" class="afc-kpi-card">
            <div class="afc-kpi-label">Rekomendasi AI</div>
            <div class="afc-kpi-value-row">
                <span class="afc-kpi-value">{{ $totalAIRekomendasi }}</span>
                @if ($aiHigh > 0)
                    <span class="afc-badge afc-badge-warning tabular-nums">{{ $aiHigh }} Prioritas Tinggi</span>
                @else
                    <span class="afc-badge afc-badge-neutral">Terjadwal</span>
                @endif
            </div>
            <span class="afc-kpi-action-pill">Buka Predictive AI</span>
        </a>
    </section>

    {{-- Chart (2fr) + Komposisi Status (1fr) --}}
    <div class="afc-grid-main">
        <section class="afc-card">
            <div class="afc-card-header">
                <div>
                    <h2 class="afc-card-title">Tren Maintenance & Kerusakan</h2>
                    <p class="afc-card-subtitle">Perbandingan kegiatan pemeliharaan dan laporan kerusakan per bulan</p>
                </div>
                <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                    <div class="afc-divisi-switcher" role="group" aria-label="Pilih Divisi Grafik">
                        <button type="button" class="afc-divisi-btn active" data-chart-div="both" onclick="updateTrendChart('both', null, this)">Keduanya</button>
                        <button type="button" class="afc-divisi-btn" data-chart-div="technology" onclick="updateTrendChart('technology', null, this)">Technology</button>
                        <button type="button" class="afc-divisi-btn" data-chart-div="equipment" onclick="updateTrendChart('equipment', null, this)">Equipment</button>
                    </div>
                    <div class="afc-divisi-switcher" role="group" aria-label="Rentang Waktu Grafik">
                        <button type="button" class="afc-divisi-btn" data-chart-range="6" onclick="updateTrendChart(null, 6, this)">6 Bulan</button>
                        <button type="button" class="afc-divisi-btn active" data-chart-range="12" onclick="updateTrendChart(null, 12, this)">12 Bulan</button>
                    </div>
                </div>
            </div>
            <div class="afc-card-body">
                <div id="chartSkeleton" class="afc-skeleton" style="height: 280px;"></div>
                <div id="chartCanvasWrap" style="display: none; position: relative; height: 280px;">
                    <canvas id="trendChart" aria-label="Grafik tren maintenance dan kerusakan"></canvas>
                </div>
                <div id="chartEmptyState" class="afc-empty" style="display: none;">
                    <div class="afc-empty-icon" aria-hidden="true">
                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <div class="afc-empty-title">Belum ada catatan maintenance atau kerusakan pada periode ini</div>
                    <div class="afc-empty-desc">Grafik akan otomatis terisi setelah Anda mencatat kegiatan maintenance atau laporan kerusakan pertama.</div>
                    <a href="{{ route('maintenance.create') }}" class="afc-btn afc-btn-primary afc-btn-sm">Catat Maintenance</a>
                </div>

                <table class="sr-only">
                    <caption>Ringkasan tren maintenance dan kerusakan 12 bulan terakhir</caption>
                    <thead>
                        <tr><th>Bulan</th><th>Tech Maintenance</th><th>Tech Kerusakan</th><th>Equip Maintenance</th><th>Equip Kerusakan</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($chartData['labels'] as $idx => $lbl)
                            <tr>
                                <td>{{ $lbl }}</td>
                                <td>{{ $chartData['technology']['maintenance'][$idx] ?? 0 }}</td>
                                <td>{{ $chartData['technology']['kerusakan'][$idx] ?? 0 }}</td>
                                <td>{{ $chartData['equipment']['maintenance'][$idx] ?? 0 }}</td>
                                <td>{{ $chartData['equipment']['kerusakan'][$idx] ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Komposisi Status Alat dengan Progress Bar Proporsional --}}
        <section class="afc-card">
            <div class="afc-card-header">
                <div>
                    <h2 class="afc-card-title">Komposisi Status Alat</h2>
                    <p class="afc-card-subtitle">Klik status untuk menyaring daftar alat</p>
                </div>
            </div>
            <div class="afc-card-body" style="display: flex; flex-direction: column; gap: 14px;">
                <a href="{{ route('alat.index', ['status' => 'aktif']) }}" style="text-decoration: none; color: inherit; padding: 12px 14px; border-radius: var(--radius-md); border: 1px solid var(--border-default); background: var(--bg-surface-2); display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <span class="afc-badge afc-badge-success">Aktif / Operasional</span>
                        <strong class="tabular-nums" style="font-size: 16px;">{{ number_format($alatAktif) }} <span style="font-size: 12px; font-weight: 500; color: var(--text-muted);">({{ $pctAktif }}%)</span></strong>
                    </div>
                    <div class="afc-progress"><div class="afc-progress-bar" style="width: {{ $pctAktif }}%; background: var(--success-text);"></div></div>
                </a>

                <a href="{{ route('alat.index', ['status' => 'maintenance']) }}" style="text-decoration: none; color: inherit; padding: 12px 14px; border-radius: var(--radius-md); border: 1px solid var(--border-default); background: var(--bg-surface-2); display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <span class="afc-badge afc-badge-neutral">Standby / Maintenance</span>
                        <strong class="tabular-nums" style="font-size: 16px;">{{ number_format($alatStandby) }} <span style="font-size: 12px; font-weight: 500; color: var(--text-muted);">({{ $pctStandby }}%)</span></strong>
                    </div>
                    <div class="afc-progress"><div class="afc-progress-bar" style="width: {{ $pctStandby }}%; background: var(--text-muted);"></div></div>
                </a>

                <a href="{{ route('alat.index', ['status' => 'rusak']) }}" style="text-decoration: none; color: inherit; padding: 12px 14px; border-radius: var(--radius-md); border: 1px solid var(--danger-border); background: var(--bg-surface-2); display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <span class="afc-badge afc-badge-danger">Rusak / Perlu Perbaikan</span>
                        <strong class="tabular-nums" style="font-size: 16px; color: var(--danger-text);">{{ number_format($alatRusak) }} <span style="font-size: 12px; font-weight: 500; color: var(--text-muted);">({{ $pctRusak }}%)</span></strong>
                    </div>
                    <div class="afc-progress"><div class="afc-progress-bar" style="width: {{ $pctRusak }}%; background: var(--danger-solid);"></div></div>
                </a>
            </div>
        </section>
    </div>

    {{-- Panel Aksi Disarankan (AI) & Aktivitas Terkini --}}
    <div class="afc-grid-2">
        <section class="afc-card">
            <div class="afc-card-header">
                <div>
                    <h2 class="afc-card-title">Aksi Disarankan (AI)</h2>
                    <p class="afc-card-subtitle">Alat prioritas yang perlu segera dijadwalkan</p>
                </div>
                <a href="{{ route('ai.index') }}" class="afc-btn afc-btn-ghost afc-btn-sm">Lihat Semua</a>
            </div>
            <div class="afc-card-body" style="padding: 0;">
                @if ($prioritasAlat->isEmpty())
                    <div class="afc-empty">
                        <div class="afc-empty-title">Belum ada rekomendasi prioritas</div>
                        <div class="afc-empty-desc">Jalankan analisis pada halaman Predictive AI untuk menghasilkan daftar alat prioritas.</div>
                        <a href="{{ route('ai.index') }}" class="afc-btn afc-btn-secondary afc-btn-sm">Buka Predictive AI</a>
                    </div>
                @else
                    <div style="display: flex; flex-direction: column;">
                        @foreach ($prioritasAlat as $item)
                            <div style="padding: 14px 20px; border-bottom: 1px solid var(--border-default); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;">
                                <div style="display: flex; align-items: center; gap: 12px; min-width: 200px; flex: 1;">
                                    <span class="afc-avatar-box" aria-hidden="true" style="background: {{ $item->status === 'critical' ? 'var(--danger-bg)' : ($item->status === 'warning' ? 'var(--warning-bg)' : 'var(--success-bg)') }}; color: {{ $item->status === 'critical' ? 'var(--danger-text)' : ($item->status === 'warning' ? 'var(--warning-text)' : 'var(--success-text)') }};">
                                        {{ strtoupper(substr($item->nama_alat, 0, 2)) }}
                                    </span>
                                    <div style="min-width: 0;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <a href="{{ route('alat.show', $item->alat_id) }}" style="font-weight: 700; color: var(--text-primary); text-decoration: none;">{{ $item->nama_alat }}</a>
                                            @if ($item->status === 'critical')
                                                <span class="afc-badge afc-badge-danger">Critical</span>
                                            @elseif ($item->status === 'warning')
                                                <span class="afc-badge afc-badge-warning">Warning</span>
                                            @else
                                                <span class="afc-badge afc-badge-success">Aman</span>
                                            @endif
                                        </div>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">
                                            {{ $item->lokasi }} · Target {{ \Carbon\Carbon::parse($item->tanggal_prediksi)->format('d M Y') }}
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ route('maintenance.create', ['alat_id' => $item->alat_id]) }}" class="afc-btn afc-btn-secondary afc-btn-sm">Jadwalkan</a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section class="afc-card">
            <div class="afc-card-header">
                <div>
                    <h2 class="afc-card-title">Aktivitas Terkini</h2>
                    <p class="afc-card-subtitle">Lima pencatatan maintenance terbaru</p>
                </div>
                <a href="{{ route('maintenance.index') }}" class="afc-btn afc-btn-ghost afc-btn-sm">Riwayat</a>
            </div>
            <div class="afc-card-body" style="padding: 0;">
                @if ($aktivitas->isEmpty())
                    <div class="afc-empty">
                        <div class="afc-empty-title">Belum ada aktivitas maintenance</div>
                        <div class="afc-empty-desc">Catatan maintenance yang baru dibuat akan muncul di sini.</div>
                        <a href="{{ route('maintenance.create') }}" class="afc-btn afc-btn-secondary afc-btn-sm">Catat Maintenance</a>
                    </div>
                @else
                    <div style="display: flex; flex-direction: column;">
                        @foreach ($aktivitas as $act)
                            <div style="padding: 14px 20px; border-bottom: 1px solid var(--border-default); display: flex; align-items: center; justify-content: space-between; gap: 12px;">
                                <div style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                                    <span class="afc-avatar-box" aria-hidden="true" style="background: var(--accent-soft); color: var(--accent-text);">
                                        {{ strtoupper(substr($act->nama_alat, 0, 2)) }}
                                    </span>
                                    <div style="min-width: 0;">
                                        <div style="font-weight: 600; color: var(--text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $act->nama_alat }}</div>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">
                                            {{ ucfirst($act->jenis_maintenance) }} · Teknisi: {{ $act->teknisi ?: '-' }}
                                        </div>
                                    </div>
                                </div>
                                <div style="text-align: right; flex-shrink: 0;">
                                    @if ($act->kondisi_setelah === 'baik')
                                        <span class="afc-badge afc-badge-success">Baik</span>
                                    @elseif ($act->kondisi_setelah === 'perlu_cek')
                                        <span class="afc-badge afc-badge-warning">Perlu Cek</span>
                                    @else
                                        <span class="afc-badge afc-badge-danger">Rusak</span>
                                    @endif
                                    <div class="tabular-nums" style="font-size: 11px; color: var(--text-muted); margin-top: 3px;">
                                        {{ \Carbon\Carbon::parse($act->tanggal_maintenance)->format('d M Y') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js" defer></script>
<script>
    const CHART_DATA = @json($chartData);
    let trendChartInstance = null;
    let chartDivMode = 'both';
    let chartRange = 12;

    function updateTrendChart(divMode, range, btn) {
        if (divMode) {
            chartDivMode = divMode;
            document.querySelectorAll('[data-chart-div]').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');
        }
        if (range) {
            chartRange = range;
            document.querySelectorAll('[data-chart-range]').forEach(b => b.classList.remove('active'));
            if (btn) btn.classList.add('active');
        }
        renderTrendChart();
    }

    function makeGrad(ctx, rgbaTop, rgbaBottom) {
        const g = ctx.createLinearGradient(0, 0, 0, 260);
        g.addColorStop(0, rgbaTop);
        g.addColorStop(1, rgbaBottom);
        return g;
    }

    function renderTrendChart() {
        const skeleton = document.getElementById('chartSkeleton');
        const canvasWrap = document.getElementById('chartCanvasWrap');
        const emptyState = document.getElementById('chartEmptyState');
        if (!canvasWrap || typeof Chart === 'undefined') return;

        const sliceStart = Math.max(0, CHART_DATA.labels.length - chartRange);
        const labels = CHART_DATA.labels.slice(sliceStart);
        const ctx = document.getElementById('trendChart').getContext('2d');

        const datasets = [];
        if (chartDivMode === 'both' || chartDivMode === 'technology') {
            datasets.push({
                label: 'Technology Maintenance',
                data: CHART_DATA.technology.maintenance.slice(sliceStart),
                borderColor: '#0284c7',
                backgroundColor: makeGrad(ctx, 'rgba(2, 132, 199, 0.20)', 'rgba(2, 132, 199, 0.0)'),
                fill: true,
                tension: 0.3,
                borderWidth: 2.2,
                pointRadius: 3
            });
            datasets.push({
                label: 'Technology Kerusakan',
                data: CHART_DATA.technology.kerusakan.slice(sliceStart),
                borderColor: '#dc2626',
                backgroundColor: 'transparent',
                tension: 0.3,
                borderWidth: 2,
                borderDash: [4, 4],
                pointRadius: 3
            });
        }
        if (chartDivMode === 'both' || chartDivMode === 'equipment') {
            datasets.push({
                label: 'Equipment Maintenance',
                data: CHART_DATA.equipment.maintenance.slice(sliceStart),
                borderColor: '#059669',
                backgroundColor: makeGrad(ctx, 'rgba(5, 150, 105, 0.18)', 'rgba(5, 150, 105, 0.0)'),
                fill: true,
                tension: 0.3,
                borderWidth: 2.2,
                pointRadius: 3
            });
            datasets.push({
                label: 'Equipment Kerusakan',
                data: CHART_DATA.equipment.kerusakan.slice(sliceStart),
                borderColor: '#d97706',
                backgroundColor: 'transparent',
                tension: 0.3,
                borderWidth: 2,
                borderDash: [4, 4],
                pointRadius: 3
            });
        }

        const totalPoints = datasets.reduce((sum, ds) => sum + ds.data.reduce((a, b) => a + b, 0), 0);
        if (skeleton) skeleton.style.display = 'none';

        if (totalPoints === 0) {
            canvasWrap.style.display = 'none';
            emptyState.style.display = 'flex';
            return;
        }

        emptyState.style.display = 'none';
        canvasWrap.style.display = 'block';

        if (trendChartInstance) trendChartInstance.destroy();

        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const gridColor = isDark ? 'rgba(148, 163, 184, 0.12)' : 'rgba(15, 23, 42, 0.06)';
        const textColor = isDark ? '#cbd5e1' : '#334155';

        trendChartInstance = new Chart(ctx, {
            type: 'line',
            data: { labels, datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: textColor, boxWidth: 12, padding: 14, usePointStyle: true }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { color: textColor } },
                    y: { beginAtZero: true, ticks: { precision: 0, color: textColor }, grid: { color: gridColor } }
                }
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(renderTrendChart, 60);
    });
</script>
@endpush
