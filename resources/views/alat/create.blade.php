@extends('layouts.app')

@section('title', 'Tambah Alat')

@section('breadcrumb')
    <a href="{{ route('alat.index') }}">Manajemen Alat</a>
    <span aria-hidden="true">/</span>
    <span class="afc-breadcrumb-current">Tambah Alat</span>
@endsection

@section('content')
<div class="afc-page-header">
    <div>
        <h1 class="afc-page-title">Tambah Alat Baru</h1>
        <p class="afc-page-subtitle">Daftarkan peralatan baru ke inventaris bandara</p>
    </div>
    <a href="{{ route('alat.index') }}" class="afc-btn afc-btn-secondary">Kembali</a>
</div>

<form action="{{ route('alat.store') }}" method="POST" class="afc-card afc-form-shell">
    @csrf
    <div class="afc-card-body" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
        <div class="afc-field">
            <label for="kode_alat" class="afc-label">Kode Alat <span class="afc-label-req">*</span></label>
            <input id="kode_alat" type="text" name="kode_alat" value="{{ old('kode_alat') }}" required class="afc-input" placeholder="Contoh: TECH-XRAY-01">
            @error('kode_alat') <span class="afc-error">{{ $message }}</span> @enderror
        </div>

        <div class="afc-field">
            <label for="nama_alat" class="afc-label">Nama Alat <span class="afc-label-req">*</span></label>
            <input id="nama_alat" type="text" name="nama_alat" value="{{ old('nama_alat') }}" required class="afc-input" placeholder="Nama perangkat atau mesin">
            @error('nama_alat') <span class="afc-error">{{ $message }}</span> @enderror
        </div>

        <div class="afc-field">
            <label for="divisi" class="afc-label">Divisi <span class="afc-label-req">*</span></label>
            <select id="divisi" name="divisi" required class="afc-select" onchange="document.getElementById('kategori').value = document.getElementById('kategori').value || this.value;">
                <option value="">Pilih Divisi</option>
                <option value="Technology" {{ old('divisi') === 'Technology' ? 'selected' : '' }}>Technology</option>
                <option value="Equipment" {{ old('divisi') === 'Equipment' ? 'selected' : '' }}>Equipment</option>
            </select>
            @error('divisi') <span class="afc-error">{{ $message }}</span> @enderror
        </div>

        <div class="afc-field">
            <label for="kategori" class="afc-label">Kategori <span class="afc-label-req">*</span></label>
            <input id="kategori" type="text" name="kategori" value="{{ old('kategori') }}" required class="afc-input" placeholder="Contoh: Keamanan, FIDS, HVAC">
            @error('kategori') <span class="afc-error">{{ $message }}</span> @enderror
        </div>

        <div class="afc-field">
            <label for="lokasi" class="afc-label">Lokasi <span class="afc-label-req">*</span></label>
            <input id="lokasi" type="text" name="lokasi" value="{{ old('lokasi') }}" required class="afc-input" placeholder="Contoh: Terminal Keberangkatan">
            @error('lokasi') <span class="afc-error">{{ $message }}</span> @enderror
        </div>

        <div class="afc-field">
            <label for="merek" class="afc-label">Merek</label>
            <input id="merek" type="text" name="merek" value="{{ old('merek') }}" class="afc-input" placeholder="Opsional">
        </div>

        <div class="afc-field">
            <label for="tipe" class="afc-label">Tipe / Model</label>
            <input id="tipe" type="text" name="tipe" value="{{ old('tipe') }}" class="afc-input" placeholder="Opsional">
        </div>

        <div class="afc-field">
            <label for="serial_number" class="afc-label">Serial Number</label>
            <input id="serial_number" type="text" name="serial_number" value="{{ old('serial_number') }}" class="afc-input" placeholder="Opsional">
        </div>

        <div class="afc-field">
            <label for="tahun_pembuatan" class="afc-label">Tahun Pembuatan</label>
            <input id="tahun_pembuatan" type="number" name="tahun_pembuatan" value="{{ old('tahun_pembuatan') }}" class="afc-input" placeholder="Contoh: 2024">
        </div>

        <div class="afc-field">
            <label for="jumlah_unit" class="afc-label">Jumlah Unit</label>
            <input id="jumlah_unit" type="number" min="1" name="jumlah_unit" value="{{ old('jumlah_unit', 1) }}" class="afc-input">
        </div>

        <div class="afc-field">
            <label for="interval_maintenance" class="afc-label">Interval Maintenance (Hari)</label>
            <input id="interval_maintenance" type="number" min="1" name="interval_maintenance" value="{{ old('interval_maintenance', 30) }}" class="afc-input">
        </div>
    </div>

    <div class="afc-modal-footer">
        <a href="{{ route('alat.index') }}" class="afc-btn afc-btn-secondary">Batal</a>
        <button type="submit" class="afc-btn afc-btn-primary">Simpan Alat</button>
    </div>
</form>
@endsection
