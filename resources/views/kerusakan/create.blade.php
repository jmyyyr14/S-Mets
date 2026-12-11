@extends('layouts.app')

@section('title', 'Lapor Kerusakan')

@section('breadcrumb')
    <a href="{{ route('kerusakan.index') }}">Riwayat Kerusakan</a>
    <span aria-hidden="true">/</span>
    <span class="afc-breadcrumb-current">Lapor Kerusakan</span>
@endsection

@section('content')
@php
    $preAlatId = old('alat_id', $selectedAlatId ?? '');
@endphp

<div class="afc-page-header">
    <div>
        <h1 class="afc-page-title">Lapor Kerusakan Alat</h1>
        <p class="afc-page-subtitle">Catat gejala kerusakan di lapangan agar segera ditindaklanjuti</p>
    </div>
    <a href="{{ route('kerusakan.index') }}" class="afc-btn afc-btn-secondary">Kembali</a>
</div>

@if ($errors->any())
    <div class="afc-card" role="alert" style="border-color: var(--danger-border); background: var(--danger-bg); color: var(--danger-text); padding: 14px 16px;">
        <strong>Periksa kembali isian berikut:</strong>
        <ul style="margin: 6px 0 0 18px; font-size: 13px;">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('kerusakan.store') }}" method="POST" enctype="multipart/form-data" class="afc-card afc-form-shell">
    @csrf

    <div class="afc-card-body" style="display: flex; flex-direction: column; gap: 18px;">
        <div class="afc-field">
            <label for="kerusakanAlatSearch" class="afc-label">Pilih Alat <span class="afc-label-req">*</span></label>
            <input type="hidden" id="alat_id" name="alat_id" value="{{ $preAlatId }}" required>
            <div class="afc-combobox" id="kerusakanAlatCombobox">
                <input id="kerusakanAlatSearch" type="text" class="afc-input" autocomplete="off" placeholder="Ketik kode atau nama alat...">
                <div id="kerusakanAlatList" class="afc-combobox-list" role="listbox"></div>
            </div>
            <span id="kerusakanAlatHint" class="afc-hint">Cari nama atau kode alat yang mengalami kendala.</span>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
            <div class="afc-field">
                <label for="tanggal_kerusakan" class="afc-label">Tanggal Kejadian <span class="afc-label-req">*</span></label>
                <input id="tanggal_kerusakan" type="date" name="tanggal_kerusakan" value="{{ old('tanggal_kerusakan', date('Y-m-d')) }}" required class="afc-input">
            </div>

            <div class="afc-field">
                <label for="pelapor" class="afc-label">Nama Pelapor <span class="afc-label-req">*</span></label>
                <input id="pelapor" type="text" name="pelapor" value="{{ old('pelapor', Auth::user()->name ?? '') }}" required class="afc-input" placeholder="Nama pelapor">
            </div>
        </div>

        <div class="afc-field">
            <label for="gejala" class="afc-label">Deskripsi Gejala Kerusakan <span class="afc-label-req">*</span></label>
            <textarea id="gejala" name="gejala" required class="afc-textarea" placeholder="Jelaskan kendala yang terlihat, kode error, atau dampaknya terhadap operasional...">{{ old('gejala') }}</textarea>
        </div>

        <div class="afc-field">
            <span class="afc-label">Tingkat Keparahan <span class="afc-label-req">*</span></span>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 10px;">
                @foreach (['ringan' => 'Ringan', 'sedang' => 'Sedang', 'berat' => 'Berat', 'kritis' => 'Kritis'] as $val => $lbl)
                    <label for="tingkat_{{ $val }}" class="afc-radio-card">
                        <input id="tingkat_{{ $val }}" type="radio" name="tingkat" value="{{ $val }}" {{ old('tingkat', 'sedang') === $val ? 'checked' : '' }} required>
                        <span style="font-weight: 600;">{{ $lbl }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="afc-field">
            <span class="afc-label">Status Penanganan <span class="afc-label-req">*</span></span>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 10px;">
                @foreach (['belum ditangani' => 'Belum Ditangani', 'diproses' => 'Sedang Diproses', 'selesai' => 'Selesai'] as $val => $lbl)
                    <label for="status_{{ \Illuminate\Support\Str::slug($val) }}" class="afc-radio-card">
                        <input id="status_{{ \Illuminate\Support\Str::slug($val) }}" type="radio" name="status" value="{{ $val }}" {{ old('status', 'belum ditangani') === $val ? 'checked' : '' }} required>
                        <span style="font-weight: 600;">{{ $lbl }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
            <div class="afc-field">
                <label for="downtime_jam" class="afc-label">Perkiraan Downtime (Jam)</label>
                <input id="downtime_jam" type="number" min="0" name="downtime_jam" value="{{ old('downtime_jam') }}" class="afc-input tabular-nums" placeholder="Opsional">
            </div>
            <div class="afc-field">
                <label for="estimasi_biaya" class="afc-label">Estimasi Biaya (Rp)</label>
                <input id="estimasi_biaya" type="number" min="0" step="1000" name="estimasi_biaya" value="{{ old('estimasi_biaya') }}" class="afc-input tabular-nums" placeholder="Opsional">
            </div>
        </div>

        <div class="afc-field">
            <label for="foto" class="afc-label">Foto Kondisi Alat (Kamera / Galeri)</label>
            <label for="foto" class="afc-upload-zone">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true" style="color: var(--danger-text);"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><circle cx="12" cy="13" r="3"/></svg>
                <span style="font-weight: 600; color: var(--text-primary);">Ambil atau unggah foto kerusakan</span>
                <input id="foto" type="file" name="foto" accept="image/*" capture="environment" style="font-size: 13px;" onchange="previewKerusakanFoto(this)">
            </label>
            <img id="kerusakanFotoPreview" alt="Pratinjau foto kerusakan" style="display: none; max-width: 240px; max-height: 180px; object-fit: cover; border-radius: var(--radius-md); border: 1px solid var(--border-default); margin-top: 8px;">
        </div>

        <div class="afc-field">
            <label for="catatan" class="afc-label">Catatan Tambahan</label>
            <textarea id="catatan" name="catatan" class="afc-textarea" placeholder="Tindakan sementara atau informasi tambahan...">{{ old('catatan') }}</textarea>
        </div>
    </div>

    <div class="afc-modal-footer">
        <a href="{{ route('kerusakan.index') }}" class="afc-btn afc-btn-secondary">Batal</a>
        <button type="submit" class="afc-btn afc-btn-danger">Kirim Laporan Kerusakan</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const K_ALATS = @json($alats);

    function escapeHtmlK(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function renderKerusakanAlat(query) {
        const list = document.getElementById('kerusakanAlatList');
        const q = (query || '').trim().toLowerCase();
        const matches = K_ALATS.filter(a => !q || (a.nama_alat || '').toLowerCase().includes(q) || (a.kode_alat || '').toLowerCase().includes(q)).slice(0, 40);

        if (matches.length === 0) {
            list.innerHTML = '<div style="padding: 12px; font-size: 13px; color: var(--text-muted);">Tidak ada alat yang cocok.</div>';
        } else {
            list.innerHTML = matches.map(a => `
                <button type="button" class="afc-combobox-option" role="option" onclick="selectKerusakanAlat(${a.id})">
                    <strong>${escapeHtmlK(a.nama_alat)}</strong>
                    <span style="font-size: 12px; color: var(--text-muted);">${escapeHtmlK(a.kode_alat)} · ${escapeHtmlK(a.lokasi || '-')}</span>
                </button>
            `).join('');
        }
        list.classList.add('open');
    }

    function selectKerusakanAlat(id) {
        const found = K_ALATS.find(a => String(a.id) === String(id));
        if (!found) return;
        document.getElementById('alat_id').value = found.id;
        document.getElementById('kerusakanAlatSearch').value = `${found.kode_alat} - ${found.nama_alat}`;
        document.getElementById('kerusakanAlatHint').textContent = `Dipilih: ${found.divisi || found.kategori || '-'} · ${found.lokasi || '-'}`;
        document.getElementById('kerusakanAlatList').classList.remove('open');
    }

    function previewKerusakanFoto(input) {
        const img = document.getElementById('kerusakanFotoPreview');
        if (input.files && input.files[0]) {
            img.src = URL.createObjectURL(input.files[0]);
            img.style.display = 'block';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const inp = document.getElementById('kerusakanAlatSearch');
        inp.addEventListener('focus', () => renderKerusakanAlat(inp.value));
        inp.addEventListener('input', () => {
            document.getElementById('alat_id').value = '';
            renderKerusakanAlat(inp.value);
        });
        document.addEventListener('click', (e) => {
            if (!document.getElementById('kerusakanAlatCombobox').contains(e.target)) {
                document.getElementById('kerusakanAlatList').classList.remove('open');
            }
        });
        const preId = @json($preAlatId);
        if (preId) selectKerusakanAlat(preId);
    });
</script>
@endpush
