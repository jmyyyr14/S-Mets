@extends('layouts.app')

@section('title', 'Manajemen Alat')

@section('content')
<div class="afc-page-header">
    <div>
        <h1 class="afc-page-title">Manajemen Alat</h1>
        <p class="afc-page-subtitle tabular-nums">
            Total {{ number_format($alats->total()) }} alat terdaftar
            @if ($activeDivisi !== 'all')
                · Divisi {{ $activeDivisi }}
            @endif
        </p>
    </div>
    <div class="afc-page-actions">
        <a href="{{ route('alat.create') }}" class="afc-btn afc-btn-primary">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Alat</span>
        </a>
        <button type="button" class="afc-btn afc-btn-secondary" onclick="openImportModal()">Import Excel</button>
    </div>
</div>

{{-- Filter Bar (A4, M-09: divisi ikut pengalih global) --}}
<form method="GET" action="{{ route('alat.index') }}" class="afc-filter-bar afc-filter-grid-alat" id="alatFilterForm">
    <div class="afc-field">
        <label for="searchAlat" class="afc-label">Cari Alat</label>
        <input id="searchAlat" type="search" name="search" value="{{ request('search') }}" class="afc-input" placeholder="Nama alat, kode, lokasi, merek...">
    </div>

    <div class="afc-field">
        <label for="filterLokasi" class="afc-label">Lokasi</label>
        <select id="filterLokasi" name="lokasi" class="afc-select" onchange="this.form.submit()">
            <option value="">Semua Lokasi</option>
            @foreach ($lokasis as $lok)
                <option value="{{ $lok }}" {{ request('lokasi') === $lok ? 'selected' : '' }}>{{ $lok }}</option>
            @endforeach
        </select>
    </div>

    <div class="afc-field">
        <label for="filterStatus" class="afc-label">Status</label>
        <select id="filterStatus" name="status" class="afc-select" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Standby / Maintenance</option>
            <option value="rusak" {{ request('status') === 'rusak' ? 'selected' : '' }}>Rusak</option>
        </select>
    </div>

    <div class="afc-field">
        <label for="perPage" class="afc-label">Baris</label>
        <select id="perPage" name="per_page" class="afc-select" onchange="this.form.submit()">
            @foreach ([10, 25, 50, 100] as $pp)
                <option value="{{ $pp }}" {{ $perPage === $pp ? 'selected' : '' }}>{{ $pp }} baris</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="afc-btn afc-btn-secondary">Terapkan</button>
</form>

{{-- Active Filter Chips (A4) --}}
@if (request()->filled('search') || request()->filled('lokasi') || request()->filled('status'))
    <div class="afc-chips" aria-label="Filter Aktif">
        @if (request()->filled('search'))
            <a href="{{ route('alat.index', request()->except('search', 'page')) }}" class="afc-chip">Pencarian: {{ request('search') }} ×</a>
        @endif
        @if (request()->filled('lokasi'))
            <a href="{{ route('alat.index', request()->except('lokasi', 'page')) }}" class="afc-chip">Lokasi: {{ request('lokasi') }} ×</a>
        @endif
        @if (request()->filled('status'))
            <a href="{{ route('alat.index', request()->except('status', 'page')) }}" class="afc-chip">Status: {{ ucfirst(request('status')) }} ×</a>
        @endif
        <a href="{{ route('alat.index') }}" class="afc-btn afc-btn-ghost afc-btn-sm">Reset semua</a>
    </div>
@endif

<section class="afc-card">
    @if ($alats->isEmpty())
        <div class="afc-empty">
            <div class="afc-empty-icon" aria-hidden="true">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="7" rx="2"/><rect x="2" y="13" width="20" height="7" rx="2"/></svg>
            </div>
            <div class="afc-empty-title">Tidak ada alat yang sesuai</div>
            <div class="afc-empty-desc">Ubah kata kunci pencarian atau reset filter untuk melihat seluruh data alat.</div>
            <a href="{{ route('alat.index') }}" class="afc-btn afc-btn-secondary afc-btn-sm">Reset Filter</a>
        </div>
    @else
        {{-- Desktop Table (A1, A2, A3) --}}
        <div class="afc-table-wrap afc-desktop-table">
            <table class="afc-table">
                <thead>
                    <tr>
                        <th>Alat</th>
                        <th>Divisi</th>
                        @if ($hasDistinctKategori)
                            <th>Kategori</th>
                        @endif
                        <th>Lokasi</th>
                        <th>Merek / Tipe</th>
                        <th>Status</th>
                        <th>Maintenance Terakhir</th>
                        <th>Jadwal Berikutnya</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alats as $alat)
                        @php
                            $lastMaint = $alat->maintenances->first();
                            $divisiName = $alat->divisi ?: $alat->kategori;
                            $nextDate = $alat->aiResult?->tanggal_prediksi
                                ? \Carbon\Carbon::parse($alat->aiResult->tanggal_prediksi)->format('d M Y')
                                : ($lastMaint && $alat->interval_maintenance
                                    ? \Carbon\Carbon::parse($lastMaint->tanggal_maintenance)->addDays((int) $alat->interval_maintenance)->format('d M Y')
                                    : '-');
                        @endphp
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 11px;">
                                    <span class="afc-avatar-box" aria-hidden="true" style="background: {{ $divisiName === 'Technology' ? 'var(--tech-bg)' : 'var(--equip-bg)' }}; color: {{ $divisiName === 'Technology' ? 'var(--tech-text)' : 'var(--equip-text)' }};">
                                        {{ strtoupper(substr($alat->nama_alat, 0, 2)) }}
                                    </span>
                                    <div>
                                        <a href="{{ route('alat.show', $alat->id) }}" style="font-weight: 700; color: var(--text-primary); text-decoration: none; display: block;">{{ $alat->nama_alat }}</a>
                                        <span class="tabular-nums" style="font-size: 12px; color: var(--text-muted);">{{ $alat->kode_alat }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="afc-badge {{ $divisiName === 'Technology' ? 'afc-badge-tech' : 'afc-badge-equip' }}">{{ $divisiName }}</span>
                            </td>
                            @if ($hasDistinctKategori)
                                <td>{{ $alat->kategori ?: '-' }}</td>
                            @endif
                            <td>{{ $alat->lokasi ?: '-' }}</td>
                            <td>
                                <div>{{ $alat->merek ?: '-' }}</div>
                                @if ($alat->tipe)
                                    <div style="font-size: 12px; color: var(--text-muted);">{{ $alat->tipe }}</div>
                                @endif
                            </td>
                            <td>
                                @if ($alat->status === 'aktif')
                                    <span class="afc-badge afc-badge-success">Aktif</span>
                                @elseif ($alat->status === 'rusak')
                                    <span class="afc-badge afc-badge-danger">Rusak</span>
                                @else
                                    <span class="afc-badge afc-badge-neutral">Standby</span>
                                @endif
                            </td>
                            <td class="tabular-nums">
                                {{ $lastMaint ? \Carbon\Carbon::parse($lastMaint->tanggal_maintenance)->format('d M Y') : 'Belum ada' }}
                            </td>
                            <td class="tabular-nums">{{ $nextDate }}</td>
                            <td style="text-align: right;">
                                <div class="afc-dropdown">
                                    <button type="button" class="afc-btn afc-btn-ghost afc-btn-icon" data-dropdown-trigger aria-expanded="false" aria-haspopup="true" aria-label="Menu aksi untuk {{ $alat->nama_alat }}">
                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="5" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="19" r="2"/></svg>
                                    </button>
                                    <div class="afc-dropdown-menu" role="menu">
                                        <a href="{{ route('alat.show', $alat->id) }}" class="afc-dropdown-item" role="menuitem">Lihat Detail</a>
                                        <a href="{{ route('maintenance.create', ['alat_id' => $alat->id]) }}" class="afc-dropdown-item" role="menuitem">Catat Maintenance</a>
                                        <a href="{{ route('alat.edit', $alat->id) }}" class="afc-dropdown-item" role="menuitem">Edit Alat</a>
                                        <div class="afc-dropdown-sep"></div>
                                        <button type="button" class="afc-dropdown-item is-danger" role="menuitem" onclick="confirmDeleteAlat({{ $alat->id }}, @js($alat->nama_alat))">Hapus Alat</button>
                                    </div>
                                </div>
                                <form id="delete-alat-{{ $alat->id }}" action="{{ route('alat.destroy', $alat->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Card List (A8, R-03) --}}
        <div class="afc-mobile-cards">
            @foreach ($alats as $alat)
                @php
                    $lastMaint = $alat->maintenances->first();
                    $divisiName = $alat->divisi ?: $alat->kategori;
                @endphp
                <article class="afc-mobile-card">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px;">
                        <div>
                            <a href="{{ route('alat.show', $alat->id) }}" style="font-weight: 700; font-size: 15px; color: var(--text-primary); text-decoration: none;">{{ $alat->nama_alat }}</a>
                            <div class="tabular-nums" style="font-size: 12px; color: var(--text-muted);">{{ $alat->kode_alat }} · {{ $alat->lokasi }}</div>
                        </div>
                        @if ($alat->status === 'aktif')
                            <span class="afc-badge afc-badge-success">Aktif</span>
                        @elseif ($alat->status === 'rusak')
                            <span class="afc-badge afc-badge-danger">Rusak</span>
                        @else
                            <span class="afc-badge afc-badge-neutral">Standby</span>
                        @endif
                    </div>

                    <div style="display: flex; flex-wrap: wrap; gap: 8px; font-size: 12px; color: var(--text-secondary);">
                        <span class="afc-badge {{ $divisiName === 'Technology' ? 'afc-badge-tech' : 'afc-badge-equip' }}">{{ $divisiName }}</span>
                        <span>Maintenance terakhir: {{ $lastMaint ? \Carbon\Carbon::parse($lastMaint->tanggal_maintenance)->format('d M Y') : 'Belum ada' }}</span>
                    </div>

                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <a href="{{ route('alat.show', $alat->id) }}" class="afc-btn afc-btn-secondary afc-btn-sm" style="flex: 1;">Detail</a>
                        <a href="{{ route('maintenance.create', ['alat_id' => $alat->id]) }}" class="afc-btn afc-btn-primary afc-btn-sm" style="flex: 1;">Maintenance</a>
                    </div>
                </article>
            @endforeach
        </div>

        <div style="padding: 16px 20px; border-top: 1px solid var(--border-default);">
            {{ $alats->links() }}
        </div>
    @endif
</section>

{{-- Import Excel Modal (A7) --}}
<div id="importModalBackdrop" class="afc-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="importModalTitle">
    <div class="afc-modal">
        <div class="afc-modal-header">
            <h2 id="importModalTitle" class="afc-card-title">Import Data Alat (Excel)</h2>
            <button type="button" class="afc-btn afc-btn-ghost afc-btn-icon" onclick="closeImportModal()" aria-label="Tutup modal">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <form action="{{ route('alat.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="afc-modal-body" style="display: flex; flex-direction: column; gap: 14px;">
                <div class="afc-field">
                    <label for="importDivisi" class="afc-label">Divisi Target <span class="afc-label-req">*</span></label>
                    <select id="importDivisi" name="divisi" class="afc-select" required>
                        <option value="Technology">Technology</option>
                        <option value="Equipment">Equipment</option>
                    </select>
                </div>
                <div class="afc-field">
                    <label for="importFile" class="afc-label">File Excel (.xlsx / .xls) <span class="afc-label-req">*</span></label>
                    <input id="importFile" type="file" name="file" accept=".xlsx,.xls" class="afc-input" required onchange="previewImportFile(this)">
                    <span id="importFilePreview" class="afc-hint">Pilih berkas spreadsheet sesuai format divisi.</span>
                </div>
            </div>
            <div class="afc-modal-footer">
                <button type="button" class="afc-btn afc-btn-secondary" onclick="closeImportModal()">Batal</button>
                <button type="submit" class="afc-btn afc-btn-primary">Import Sekarang</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function confirmDeleteAlat(id, nama) {
        window.afcConfirm({
            title: 'Hapus Alat?',
            message: `Alat "${nama}" beserta seluruh riwayat terkait akan dihapus permanen. Lanjutkan?`,
            confirmText: 'Ya, Hapus Alat',
            variant: 'danger',
            onConfirm: () => document.getElementById('delete-alat-' + id).submit()
        });
    }

    function openImportModal() {
        document.getElementById('importModalBackdrop').classList.add('open');
    }

    function closeImportModal() {
        document.getElementById('importModalBackdrop').classList.remove('open');
    }

    function previewImportFile(input) {
        const label = document.getElementById('importFilePreview');
        if (input.files && input.files[0]) {
            const f = input.files[0];
            label.textContent = `Siap diimport: ${f.name} (${(f.size / 1024).toFixed(1)} KB)`;
        }
    }
</script>
@endpush
