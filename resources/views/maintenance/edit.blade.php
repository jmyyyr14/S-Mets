@extends('layouts.app')

@section('title', 'Edit Maintenance')

@section('breadcrumb')
    <a href="{{ route('maintenance.index') }}">Riwayat Maintenance</a>
    <span aria-hidden="true">/</span>
    <span class="afc-breadcrumb-current">Edit</span>
@endsection

@section('content')
<div class="afc-page-header">
    <div>
        <h1 class="afc-page-title">Edit Data Maintenance</h1>
        <p class="afc-page-subtitle">{{ $maintenance->alat->nama_alat ?? 'Alat' }}</p>
    </div>
    <a href="{{ route('maintenance.index') }}" class="afc-btn afc-btn-secondary">Kembali</a>
</div>

<form action="{{ route('maintenance.update', $maintenance->id) }}" method="POST" enctype="multipart/form-data" class="afc-card">
    @csrf
    @method('PUT')

    <div class="afc-card-body" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
        <div class="afc-field">
            <label for="alat_id" class="afc-label">Alat <span class="afc-label-req">*</span></label>
            <select id="alat_id" name="alat_id" required class="afc-select">
                @foreach ($alats as $a)
                    <option value="{{ $a->id }}" {{ old('alat_id', $maintenance->alat_id) == $a->id ? 'selected' : '' }}>
                        {{ $a->kode_alat }} - {{ $a->nama_alat }} ({{ $a->lokasi }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="afc-field">
            <label for="tanggal_maintenance" class="afc-label">Tanggal Maintenance <span class="afc-label-req">*</span></label>
            <input id="tanggal_maintenance" type="date" name="tanggal_maintenance" value="{{ old('tanggal_maintenance', $maintenance->tanggal_maintenance) }}" required class="afc-input">
        </div>

        <div class="afc-field">
            <label for="jenis_maintenance" class="afc-label">Jenis Maintenance <span class="afc-label-req">*</span></label>
            <select id="jenis_maintenance" name="jenis_maintenance" required class="afc-select">
                @foreach (['preventif' => 'Preventif', 'perbaikan' => 'Perbaikan', 'inspeksi' => 'Inspeksi', 'rutin' => 'Rutin'] as $v => $l)
                    <option value="{{ $v }}" {{ old('jenis_maintenance', $maintenance->jenis_maintenance) === $v ? 'selected' : '' }}>{{ $l }}</option>
                @endforeach
            </select>
        </div>

        <div class="afc-field">
            <label for="teknisi" class="afc-label">Teknisi <span class="afc-label-req">*</span></label>
            <select id="teknisi" name="teknisi" required class="afc-select">
                @foreach ($users as $u)
                    <option value="{{ $u->name }}" {{ old('teknisi', $maintenance->teknisi) === $u->name ? 'selected' : '' }}>{{ $u->name }}</option>
                @endforeach
                @if ($maintenance->teknisi && !$users->pluck('name')->contains($maintenance->teknisi))
                    <option value="{{ $maintenance->teknisi }}" selected>{{ $maintenance->teknisi }}</option>
                @endif
            </select>
        </div>

        <div class="afc-field">
            <label for="kondisi_setelah" class="afc-label">Kondisi Setelah <span class="afc-label-req">*</span></label>
            <select id="kondisi_setelah" name="kondisi_setelah" required class="afc-select">
                <option value="baik" {{ old('kondisi_setelah', $maintenance->kondisi_setelah) === 'baik' ? 'selected' : '' }}>Baik</option>
                <option value="perlu_cek" {{ old('kondisi_setelah', $maintenance->kondisi_setelah) === 'perlu_cek' ? 'selected' : '' }}>Perlu Cek</option>
                <option value="rusak" {{ old('kondisi_setelah', $maintenance->kondisi_setelah) === 'rusak' ? 'selected' : '' }}>Rusak</option>
            </select>
        </div>

        <div class="afc-field">
            <label for="durasi" class="afc-label">Durasi (Menit)</label>
            <input id="durasi" type="number" min="1" name="durasi" value="{{ old('durasi', $maintenance->durasi) }}" class="afc-input tabular-nums">
        </div>

        <div class="afc-field">
            <label for="biaya" class="afc-label">Biaya (Rp)</label>
            <input id="biaya" type="number" min="0" name="biaya" value="{{ old('biaya', $maintenance->biaya) }}" class="afc-input tabular-nums">
        </div>

        <div class="afc-field">
            <label for="foto" class="afc-label">Foto Dokumentasi</label>
            <input id="foto" type="file" name="foto" accept="image/*" class="afc-input">
        </div>

        <div class="afc-field" style="grid-column: 1 / -1;">
            <label for="catatan" class="afc-label">Catatan</label>
            <textarea id="catatan" name="catatan" class="afc-textarea">{{ old('catatan', $maintenance->catatan) }}</textarea>
        </div>
    </div>

    <div class="afc-modal-footer">
        <a href="{{ route('maintenance.index') }}" class="afc-btn afc-btn-secondary">Batal</a>
        <button type="submit" class="afc-btn afc-btn-primary">Simpan Perubahan</button>
    </div>
</form>
@endsection
