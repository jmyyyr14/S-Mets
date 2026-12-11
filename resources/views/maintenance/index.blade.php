@extends('layouts.app')

@section('title', 'Riwayat Maintenance')

@section('content')
<div class="afc-page-header">
    <div>
        <h1 class="afc-page-title">Riwayat Maintenance</h1>
        <p class="afc-page-subtitle tabular-nums">
            Total {{ number_format($maintenances->total()) }} catatan pemeliharaan
            @if ($activeDivisi !== 'all')
                · Divisi {{ $activeDivisi }}
            @endif
        </p>
    </div>
    <div class="afc-page-actions">
        <a href="{{ route('maintenance.create') }}" class="afc-btn afc-btn-primary">Catat Maintenance</a>
        <a href="{{ route('maintenance.export-pdf', request()->only(['search', 'jenis', 'kondisi'])) }}" class="afc-btn afc-btn-secondary">Export PDF</a>
    </div>
</div>

{{-- Filter Bar (F7) --}}
<form method="GET" action="{{ route('maintenance.index') }}" class="afc-filter-bar afc-filter-grid-maint">
    <div class="afc-field">
        <label for="mSearch" class="afc-label">Cari Alat / Teknisi</label>
        <input id="mSearch" type="search" name="search" value="{{ request('search') }}" class="afc-input" placeholder="Nama alat, kode, teknisi...">
    </div>
    <div class="afc-field">
        <label for="mJenis" class="afc-label">Jenis</label>
        <select id="mJenis" name="jenis" class="afc-select" onchange="this.form.submit()">
            <option value="">Semua Jenis</option>
            @foreach (['preventif', 'perbaikan', 'inspeksi', 'rutin'] as $j)
                <option value="{{ $j }}" {{ request('jenis') === $j ? 'selected' : '' }}>{{ ucfirst($j) }}</option>
            @endforeach
        </select>
    </div>
    <div class="afc-field">
        <label for="mTeknisi" class="afc-label">Teknisi</label>
        <select id="mTeknisi" name="teknisi" class="afc-select" onchange="this.form.submit()">
            <option value="">Semua Teknisi</option>
            @foreach ($teknisiList as $tek)
                <option value="{{ $tek }}" {{ request('teknisi') === $tek ? 'selected' : '' }}>{{ $tek }}</option>
            @endforeach
        </select>
    </div>
    <div class="afc-field">
        <label for="mDari" class="afc-label">Dari Tanggal</label>
        <input id="mDari" type="date" name="dari" value="{{ request('dari') }}" class="afc-input">
    </div>
    <div class="afc-field">
        <label for="mSampai" class="afc-label">Sampai</label>
        <input id="mSampai" type="date" name="sampai" value="{{ request('sampai') }}" class="afc-input">
    </div>
    <button type="submit" class="afc-btn afc-btn-secondary">Terapkan</button>
</form>

@if (request()->anyFilled(['search', 'jenis', 'teknisi', 'dari', 'sampai', 'kondisi']))
    <div class="afc-chips">
        <a href="{{ route('maintenance.index') }}" class="afc-btn afc-btn-ghost afc-btn-sm">Reset semua filter</a>
    </div>
@endif

<section class="afc-card">
    @if ($maintenances->isEmpty())
        <div class="afc-empty">
            <div class="afc-empty-title">Belum ada riwayat maintenance</div>
            <div class="afc-empty-desc">Catatan maintenance yang Anda buat akan tampil di sini dan memengaruhi jadwal AI.</div>
            <a href="{{ route('maintenance.create') }}" class="afc-btn afc-btn-primary afc-btn-sm">Catat Maintenance</a>
        </div>
    @else
        <div class="afc-table-wrap afc-desktop-table">
            <table class="afc-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Alat</th>
                        <th>Jenis</th>
                        <th>Teknisi</th>
                        <th>Kondisi</th>
                        <th>Durasi & Biaya</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($maintenances as $m)
                        <tr>
                            <td class="tabular-nums">{{ \Carbon\Carbon::parse($m->tanggal_maintenance)->format('d M Y') }}</td>
                            <td>
                                @if ($m->alat)
                                    <a href="{{ route('alat.show', $m->alat->id) }}" style="font-weight: 700; color: var(--text-primary); text-decoration: none; display: block;">{{ $m->alat->nama_alat }}</a>
                                    <span class="tabular-nums" style="font-size: 12px; color: var(--text-muted);">{{ $m->alat->kode_alat }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ ucfirst($m->jenis_maintenance) }}</td>
                            <td>{{ $m->teknisi ?: '-' }}</td>
                            <td>
                                @if ($m->kondisi_setelah === 'baik')
                                    <span class="afc-badge afc-badge-success">Baik</span>
                                @elseif ($m->kondisi_setelah === 'perlu_cek')
                                    <span class="afc-badge afc-badge-warning">Perlu Cek</span>
                                @else
                                    <span class="afc-badge afc-badge-danger">Rusak</span>
                                @endif
                            </td>
                            <td class="tabular-nums">
                                <div>{{ $m->durasi ? $m->durasi . ' menit' : '-' }}</div>
                                @if ($m->biaya)
                                    <div style="font-size: 12px; color: var(--text-muted);">Rp {{ number_format($m->biaya, 0, ',', '.') }}</div>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div class="afc-dropdown">
                                    <button type="button" class="afc-btn afc-btn-ghost afc-btn-icon" data-dropdown-trigger aria-expanded="false" aria-haspopup="true" aria-label="Menu aksi">
                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="5" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="19" r="2"/></svg>
                                    </button>
                                    <div class="afc-dropdown-menu" role="menu">
                                        <a href="{{ route('maintenance.edit', $m->id) }}" class="afc-dropdown-item" role="menuitem">Edit</a>
                                        <div class="afc-dropdown-sep"></div>
                                        <button type="button" class="afc-dropdown-item is-danger" role="menuitem" onclick="confirmDeleteMaint({{ $m->id }}, @js($m->alat->nama_alat ?? 'riwayat ini'))">Hapus</button>
                                    </div>
                                </div>
                                <form id="delete-maint-{{ $m->id }}" action="{{ route('maintenance.destroy', $m->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="afc-mobile-cards">
            @foreach ($maintenances as $m)
                <article class="afc-mobile-card">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px;">
                        <div>
                            <strong style="font-size: 15px;">{{ $m->alat->nama_alat ?? '-' }}</strong>
                            <div class="tabular-nums" style="font-size: 12px; color: var(--text-muted);">{{ \Carbon\Carbon::parse($m->tanggal_maintenance)->format('d M Y') }} · {{ ucfirst($m->jenis_maintenance) }}</div>
                        </div>
                        <span class="afc-badge {{ $m->kondisi_setelah === 'baik' ? 'afc-badge-success' : ($m->kondisi_setelah === 'perlu_cek' ? 'afc-badge-warning' : 'afc-badge-danger') }}">
                            {{ str_replace('_', ' ', ucfirst($m->kondisi_setelah)) }}
                        </span>
                    </div>
                    <div style="font-size: 13px; color: var(--text-secondary);">Teknisi: {{ $m->teknisi ?: '-' }}</div>
                    <div style="display: flex; gap: 8px;">
                        <a href="{{ route('maintenance.edit', $m->id) }}" class="afc-btn afc-btn-secondary afc-btn-sm" style="flex: 1;">Edit</a>
                    </div>
                </article>
            @endforeach
        </div>

        <div style="padding: 16px 20px; border-top: 1px solid var(--border-default);">
            {{ $maintenances->links() }}
        </div>
    @endif
</section>
@endsection

@push('scripts')
<script>
    function confirmDeleteMaint(id, nama) {
        window.afcConfirm({
            title: 'Hapus Catatan Maintenance?',
            message: `Catatan maintenance untuk "${nama}" akan dihapus permanen.`,
            confirmText: 'Ya, Hapus',
            variant: 'danger',
            onConfirm: () => document.getElementById('delete-maint-' + id).submit()
        });
    }
</script>
@endpush
