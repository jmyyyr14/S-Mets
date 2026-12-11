@extends('layouts.app')

@section('title', 'Detail Alat: ' . $alat->nama_alat)

@section('breadcrumb')
    <a href="{{ route('alat.index') }}">Manajemen Alat</a>
    <span aria-hidden="true">/</span>
    <span class="afc-breadcrumb-current">{{ $alat->kode_alat }}</span>
@endsection

@section('content')
@php
    $divisiName = $alat->divisi ?: $alat->kategori;
@endphp

<div class="afc-page-header">
    <div>
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <h1 class="afc-page-title">{{ $alat->nama_alat }}</h1>
            @if ($alat->status === 'aktif')
                <span class="afc-badge afc-badge-success">Aktif</span>
            @elseif ($alat->status === 'rusak')
                <span class="afc-badge afc-badge-danger">Rusak</span>
            @else
                <span class="afc-badge afc-badge-neutral">Standby / Maintenance</span>
            @endif
        </div>
        <p class="afc-page-subtitle tabular-nums">{{ $alat->kode_alat }} · {{ $divisiName }} · {{ $alat->lokasi }}</p>
    </div>

    <div class="afc-page-actions">
        <a href="{{ route('maintenance.create', ['alat_id' => $alat->id]) }}" class="afc-btn afc-btn-primary">Catat Maintenance</a>
        <a href="{{ route('kerusakan.create', ['alat_id' => $alat->id]) }}" class="afc-btn afc-btn-secondary">Lapor Kerusakan</a>
        <a href="{{ route('alat.edit', $alat->id) }}" class="afc-btn afc-btn-ghost">Edit Alat</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
    {{-- Spesifikasi Alat --}}
    <section class="afc-card">
        <div class="afc-card-header">
            <h2 class="afc-card-title">Informasi & Spesifikasi</h2>
        </div>
        <div class="afc-card-body">
            <dl style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; margin: 0;">
                <div>
                    <dt style="font-size: 12px; color: var(--text-muted);">Kode Alat</dt>
                    <dd class="tabular-nums" style="margin: 2px 0 0; font-weight: 600;">{{ $alat->kode_alat }}</dd>
                </div>
                <div>
                    <dt style="font-size: 12px; color: var(--text-muted);">Divisi</dt>
                    <dd style="margin: 2px 0 0; font-weight: 600;">{{ $divisiName }}</dd>
                </div>
                <div>
                    <dt style="font-size: 12px; color: var(--text-muted);">Lokasi</dt>
                    <dd style="margin: 2px 0 0; font-weight: 600;">{{ $alat->lokasi ?: '-' }}</dd>
                </div>
                <div>
                    <dt style="font-size: 12px; color: var(--text-muted);">Merek / Tipe</dt>
                    <dd style="margin: 2px 0 0; font-weight: 600;">{{ trim(($alat->merek ?? '') . ' ' . ($alat->tipe ?? '')) ?: '-' }}</dd>
                </div>
                <div>
                    <dt style="font-size: 12px; color: var(--text-muted);">Serial Number</dt>
                    <dd class="tabular-nums" style="margin: 2px 0 0; font-weight: 600;">{{ $alat->serial_number ?: '-' }}</dd>
                </div>
                <div>
                    <dt style="font-size: 12px; color: var(--text-muted);">Interval Maintenance</dt>
                    <dd class="tabular-nums" style="margin: 2px 0 0; font-weight: 600;">{{ $alat->interval_maintenance ?? 30 }} hari</dd>
                </div>
            </dl>
        </div>
    </section>

    {{-- Rekomendasi AI --}}
    <section class="afc-card">
        <div class="afc-card-header">
            <h2 class="afc-card-title">Analisis Predictive AI</h2>
            <a href="{{ route('ai.index') }}" class="afc-btn afc-btn-ghost afc-btn-sm">Buka AI</a>
        </div>
        <div class="afc-card-body">
            @if ($alat->aiResult)
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <span class="afc-badge {{ $alat->aiResult->status === 'critical' ? 'afc-badge-danger' : ($alat->aiResult->status === 'warning' ? 'afc-badge-warning' : 'afc-badge-success') }}">
                            Status: {{ ucfirst($alat->aiResult->status) }}
                        </span>
                        <span class="tabular-nums" style="font-size: 13px; color: var(--text-muted);">
                            Prediksi: {{ \Carbon\Carbon::parse($alat->aiResult->tanggal_prediksi)->format('d M Y') }}
                        </span>
                    </div>
                    <div>
                        <strong style="font-size: 13px;">Rekomendasi:</strong>
                        <p style="margin: 4px 0 0; color: var(--text-secondary);">{{ $alat->aiResult->rekomendasi ?: '-' }}</p>
                    </div>
                    @if (!empty($alat->aiResult->penyebab))
                        <div>
                            <strong style="font-size: 13px;">Analisa Kondisi:</strong>
                            <p style="margin: 4px 0 0; color: var(--text-secondary);">{{ $alat->aiResult->penyebab }}</p>
                        </div>
                    @endif
                </div>
            @else
                <div class="afc-empty" style="padding: 18px 8px;">
                    <div class="afc-empty-title">Belum ada analisis AI untuk alat ini</div>
                    <div class="afc-empty-desc">Jalankan analisis di halaman Predictive AI untuk mendapatkan jadwal prediksi.</div>
                </div>
            @endif
        </div>
    </section>
</div>

{{-- Riwayat Maintenance --}}
<section class="afc-card">
    <div class="afc-card-header">
        <h2 class="afc-card-title">Riwayat Maintenance ({{ $alat->maintenances->count() }})</h2>
        <a href="{{ route('maintenance.create', ['alat_id' => $alat->id]) }}" class="afc-btn afc-btn-secondary afc-btn-sm">Catat Baru</a>
    </div>
    @if ($alat->maintenances->isEmpty())
        <div class="afc-empty">
            <div class="afc-empty-title">Belum ada riwayat maintenance</div>
            <div class="afc-empty-desc">Catat maintenance pertama untuk alat ini agar jadwal berikutnya dapat dihitung.</div>
        </div>
    @else
        <div class="afc-table-wrap">
            <table class="afc-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Teknisi</th>
                        <th>Kondisi Setelah</th>
                        <th>Durasi</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alat->maintenances as $m)
                        <tr>
                            <td class="tabular-nums">{{ \Carbon\Carbon::parse($m->tanggal_maintenance)->format('d M Y') }}</td>
                            <td>{{ ucfirst($m->jenis_maintenance) }}</td>
                            <td>{{ $m->teknisi ?: '-' }}</td>
                            <td>
                                <span class="afc-badge {{ $m->kondisi_setelah === 'baik' ? 'afc-badge-success' : ($m->kondisi_setelah === 'perlu_cek' ? 'afc-badge-warning' : 'afc-badge-danger') }}">
                                    {{ str_replace('_', ' ', ucfirst($m->kondisi_setelah)) }}
                                </span>
                            </td>
                            <td class="tabular-nums">{{ $m->durasi ? $m->durasi . ' mnt' : '-' }}</td>
                            <td>{{ $m->catatan ?: '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

{{-- Riwayat Kerusakan --}}
<section class="afc-card">
    <div class="afc-card-header">
        <h2 class="afc-card-title">Riwayat Kerusakan ({{ $alat->kerusakans->count() }})</h2>
        <a href="{{ route('kerusakan.create', ['alat_id' => $alat->id]) }}" class="afc-btn afc-btn-secondary afc-btn-sm">Lapor Kerusakan</a>
    </div>
    @if ($alat->kerusakans->isEmpty())
        <div class="afc-empty">
            <div class="afc-empty-title">Tidak ada catatan kerusakan</div>
            <div class="afc-empty-desc">Alat ini belum memiliki laporan kerusakan.</div>
        </div>
    @else
        <div class="afc-table-wrap">
            <table class="afc-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pelapor</th>
                        <th>Tingkat</th>
                        <th>Status</th>
                        <th>Gejala</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alat->kerusakans as $k)
                        <tr>
                            <td class="tabular-nums">{{ \Carbon\Carbon::parse($k->tanggal_kerusakan)->format('d M Y') }}</td>
                            <td>{{ $k->pelapor ?: '-' }}</td>
                            <td><span class="afc-badge {{ in_array($k->tingkat, ['berat', 'kritis']) ? 'afc-badge-danger' : 'afc-badge-warning' }}">{{ ucfirst($k->tingkat) }}</span></td>
                            <td><span class="afc-badge {{ $k->status === 'selesai' ? 'afc-badge-success' : 'afc-badge-neutral' }}">{{ ucfirst($k->status) }}</span></td>
                            <td>{{ $k->gejala }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
