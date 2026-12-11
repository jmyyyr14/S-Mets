@extends('layouts.app')

@section('title', 'Edit Laporan Kerusakan')

@section('breadcrumb')
    <a href="{{ route('kerusakan.index') }}">Riwayat Kerusakan</a>
    <span aria-hidden="true">/</span>
    <span class="afc-breadcrumb-current">Edit</span>
@endsection

@section('content')
<div class="afc-page-header">
    <div>
        <h1 class="afc-page-title">Edit Laporan Kerusakan</h1>
        <p class="afc-page-subtitle">{{ $kerusakan->alat->nama_alat ?? 'Alat' }}</p>
    </div>
    <a href="{{ route('kerusakan.index') }}" class="afc-btn afc-btn-secondary">Kembali</a>
</div>

<form action="{{ route('kerusakan.update', $kerusakan->id) }}" method="POST" enctype="multipart/form-data" class="afc-card">
    @csrf
    @method('PUT')

    <div class="afc-card-body" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
        <div class="afc-field">
            <label for="alat_id" class="afc-label">Alat <span class="afc-label-req">*</span></label>
            <select id="alat_id" name="alat_id" required class="afc-select">
                @foreach ($alats as $a)
                    <option value="{{ $a->id }}" {{ old('alat_id', $kerusakan->alat_id) == $a->id ? 'selected' : '' }}>
                        {{ $a->kode_alat }} - {{ $a->nama_alat }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="afc-field">
            <label for="tanggal_kerusakan" class="afc-label">Tanggal Kejadian <span class="afc-label-req">*</span></label>
            <input id="tanggal_kerusakan" type="date" name="tanggal_kerusakan" value="{{ old('tanggal_kerusakan', $kerusakan->tanggal_kerusakan) }}" required class="afc-input">
        </div>

        <div class="afc-field">
            <label for="pelapor" class="afc-label">Pelapor <span class="afc-label-req">*</span></label>
            <input id="pelapor" type="text" name="pelapor" value="{{ old('pelapor', $kerusakan->pelapor) }}" required class="afc-input">
        </div>

        <div class="afc-field">
            <label for="tingkat" class="afc-label">Tingkat Keparahan <span class="afc-label-req">*</span></label>
            <select id="tingkat" name="tingkat" required class="afc-select">
                @foreach (['ringan' => 'Ringan', 'sedang' => 'Sedang', 'berat' => 'Berat', 'kritis' => 'Kritis'] as $v => $l)
                    <option value="{{ $v }}" {{ old('tingkat', $kerusakan->tingkat) === $v ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
            </select>
        </div>

        <div class="afc-field">
            <label for="status" class="afc-label">Status Penanganan <span class="afc-label-req">*</span></label>
            <select id="status" name="status" required class="afc-select">
                @foreach (['belum ditangani' => 'Belum Ditangani', 'diproses' => 'Sedang Diproses', 'selesai' => 'Selesai'] as $v => $l)
                    <option value="{{ $v }}" {{ old('status', $kerusakan->status) === $v ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
            </select>
        </div>

        <div class="afc-field">
            <label for="downtime_jam" class="afc-label">Downtime (Jam)</label>
            <input id="downtime_jam" type="number" min="0" name="downtime_jam" value="{{ old('downtime_jam', $kerusakan->downtime_jam) }}" class="afc-input tabular-nums">
        </div>

        <div class="afc-field">
            <label for="estimasi_biaya" class="afc-label">Estimasi Biaya (Rp)</label>
            <input id="estimasi_biaya" type="number" min="0" name="estimasi_biaya" value="{{ old('estimasi_biaya', $kerusakan->estimasi_biaya) }}" class="afc-input tabular-nums">
        </div>

        <div class="afc-field">
            <label for="foto" class="afc-label">Foto Bukti</label>
            <input id="foto" type="file" name="foto" accept="image/*" class="afc-input">
        </div>

        <div class="afc-field" style="grid-column: 1 / -1;">
            <label for="gejala" class="afc-label">Gejala Kerusakan <span class="afc-label-req">*</span></label>
            <textarea id="gejala" name="gejala" required class="afc-textarea">{{ old('gejala', $kerusakan->gejala) }}</textarea>
        </div>

        <div class="afc-field" style="grid-column: 1 / -1;">
            <label for="catatan" class="afc-label">Catatan Tambahan</label>
            <textarea id="catatan" name="catatan" class="afc-textarea">{{ old('catatan', $kerusakan->catatan) }}</textarea>
        </div>
    </div>

    <div class="afc-modal-footer">
        <a href="{{ route('kerusakan.index') }}" class="afc-btn afc-btn-secondary">Batal</a>
        <button type="submit" class="afc-btn afc-btn-primary">Simpan Perubahan</button>
    </div>
</form>
@endsection
