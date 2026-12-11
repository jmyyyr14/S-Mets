@extends('layouts.app')

@section('title', 'Riwayat Kerusakan')

@section('content')
<div class="afc-page-header">
    <div>
        <h1 class="afc-page-title">Riwayat Kerusakan</h1>
        <p class="afc-page-subtitle tabular-nums">
            Total {{ number_format($kerusakans->total()) }} laporan kerusakan
            @if ($activeDivisi !== 'all')
                · Divisi {{ $activeDivisi }}
            @endif
        </p>
    </div>
    <div class="afc-page-actions">
        <a href="{{ route('kerusakan.create') }}" class="afc-btn afc-btn-danger">Lapor Kerusakan</a>
        <a href="{{ route('kerusakan.export-pdf', request()->only(['search', 'tingkat', 'status'])) }}" class="afc-btn afc-btn-secondary">Export PDF</a>
    </div>
</div>

{{-- Filter Bar (K2) --}}
<form method="GET" action="{{ route('kerusakan.index') }}" class="afc-filter-bar afc-filter-grid-kerusakan">
    <div class="afc-field">
        <label for="kSearch" class="afc-label">Cari Alat / Pelapor / Gejala</label>
        <input id="kSearch" type="search" name="search" value="{{ request('search') }}" class="afc-input" placeholder="Ketik kata kunci...">
    </div>
    <div class="afc-field">
        <label for="kTingkat" class="afc-label">Tingkat</label>
        <select id="kTingkat" name="tingkat" class="afc-select" onchange="this.form.submit()">
            <option value="">Semua Tingkat</option>
            @foreach (['ringan', 'sedang', 'berat', 'kritis'] as $t)
                <option value="{{ $t }}" {{ request('tingkat') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
            @endforeach
        </select>
    </div>
    <div class="afc-field">
        <label for="kStatus" class="afc-label">Status Penanganan</label>
        <select id="kStatus" name="status" class="afc-select" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="belum ditangani" {{ request('status') === 'belum ditangani' ? 'selected' : '' }}>Belum Ditangani</option>
            <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
            <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
    </div>
    <button type="submit" class="afc-btn afc-btn-secondary">Terapkan</button>
</form>

@if (request()->anyFilled(['search', 'tingkat', 'status']))
    <div class="afc-chips">
        <a href="{{ route('kerusakan.index') }}" class="afc-btn afc-btn-ghost afc-btn-sm">Reset semua filter</a>
    </div>
@endif

<section class="afc-card">
    @if ($kerusakans->isEmpty())
        <div class="afc-empty">
            <div class="afc-empty-title">Tidak ada laporan kerusakan</div>
            <div class="afc-empty-desc">Belum ada laporan kerusakan yang tercatat atau sesuai filter.</div>
            <a href="{{ route('kerusakan.create') }}" class="afc-btn afc-btn-danger afc-btn-sm">Lapor Kerusakan</a>
        </div>
    @else
        <div class="afc-table-wrap afc-desktop-table">
            <table class="afc-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Alat</th>
                        <th>Tingkat</th>
                        <th>Status</th>
                        <th>Gejala</th>
                        <th>Pelapor</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kerusakans as $k)
                        <tr>
                            <td class="tabular-nums">{{ \Carbon\Carbon::parse($k->tanggal_kerusakan)->format('d M Y') }}</td>
                            <td>
                                @if ($k->alat)
                                    <a href="{{ route('alat.show', $k->alat->id) }}" style="font-weight: 700; color: var(--text-primary); text-decoration: none; display: block;">{{ $k->alat->nama_alat }}</a>
                                    <span class="tabular-nums" style="font-size: 12px; color: var(--text-muted);">{{ $k->alat->kode_alat }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <span class="afc-badge {{ in_array($k->tingkat, ['berat', 'kritis']) ? 'afc-badge-danger' : ($k->tingkat === 'sedang' ? 'afc-badge-warning' : 'afc-badge-neutral') }}">
                                    {{ ucfirst($k->tingkat) }}
                                </span>
                            </td>
                            <td>
                                <span class="afc-badge {{ $k->status === 'selesai' ? 'afc-badge-success' : ($k->status === 'diproses' ? 'afc-badge-warning' : 'afc-badge-danger') }}">
                                    {{ ucfirst(str_replace('_', ' ', $k->status)) }}
                                </span>
                            </td>
                            <td style="max-width: 280px;">{{ \Illuminate\Support\Str::limit($k->gejala, 80) }}</td>
                            <td>{{ $k->pelapor ?: '-' }}</td>
                            <td style="text-align: right;">
                                <div class="afc-dropdown">
                                    <button type="button" class="afc-btn afc-btn-ghost afc-btn-icon" data-dropdown-trigger aria-expanded="false" aria-haspopup="true" aria-label="Menu aksi">
                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="5" r="2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="19" r="2"/></svg>
                                    </button>
                                    <div class="afc-dropdown-menu" role="menu">
                                        @if ($k->alat_id)
                                            <a href="{{ route('maintenance.create', ['alat_id' => $k->alat_id, 'jenis' => 'perbaikan']) }}" class="afc-dropdown-item" role="menuitem">Buat Maintenance Perbaikan</a>
                                        @endif
                                        <a href="{{ route('kerusakan.edit', $k->id) }}" class="afc-dropdown-item" role="menuitem">Edit Laporan</a>
                                        <div class="afc-dropdown-sep"></div>
                                        <button type="button" class="afc-dropdown-item is-danger" role="menuitem" onclick="confirmDeleteKerusakan({{ $k->id }}, @js($k->alat->nama_alat ?? 'laporan ini'))">Hapus</button>
                                    </div>
                                </div>
                                <form id="delete-kerusakan-{{ $k->id }}" action="{{ route('kerusakan.destroy', $k->id) }}" method="POST" style="display: none;">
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
            @foreach ($kerusakans as $k)
                <article class="afc-mobile-card">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px;">
                        <div>
                            <strong style="font-size: 15px;">{{ $k->alat->nama_alat ?? '-' }}</strong>
                            <div class="tabular-nums" style="font-size: 12px; color: var(--text-muted);">{{ \Carbon\Carbon::parse($k->tanggal_kerusakan)->format('d M Y') }} · Pelapor: {{ $k->pelapor ?: '-' }}</div>
                        </div>
                        <span class="afc-badge {{ $k->status === 'selesai' ? 'afc-badge-success' : ($k->status === 'diproses' ? 'afc-badge-warning' : 'afc-badge-danger') }}">
                            {{ ucfirst(str_replace('_', ' ', $k->status)) }}
                        </span>
                    </div>
                    <p style="margin: 0; font-size: 13px; color: var(--text-secondary);">{{ $k->gejala }}</p>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        @if ($k->alat_id)
                            <a href="{{ route('maintenance.create', ['alat_id' => $k->alat_id, 'jenis' => 'perbaikan']) }}" class="afc-btn afc-btn-primary afc-btn-sm" style="flex: 1;">Buat Perbaikan</a>
                        @endif
                        <a href="{{ route('kerusakan.edit', $k->id) }}" class="afc-btn afc-btn-secondary afc-btn-sm">Edit</a>
                    </div>
                </article>
            @endforeach
        </div>

        <div style="padding: 16px 20px; border-top: 1px solid var(--border-default);">
            {{ $kerusakans->links() }}
        </div>
    @endif
</section>
@endsection

@push('scripts')
<script>
    function confirmDeleteKerusakan(id, nama) {
        window.afcConfirm({
            title: 'Hapus Laporan Kerusakan?',
            message: `Laporan kerusakan untuk "${nama}" akan dihapus permanen.`,
            confirmText: 'Ya, Hapus',
            variant: 'danger',
            onConfirm: () => document.getElementById('delete-kerusakan-' + id).submit()
        });
    }
</script>
@endpush
