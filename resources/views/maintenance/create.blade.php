@extends('layouts.app')

@section('title', 'Catat Maintenance')

@section('breadcrumb')
    <a href="{{ route('maintenance.index') }}">Riwayat Maintenance</a>
    <span aria-hidden="true">/</span>
    <span class="afc-breadcrumb-current">Catat Maintenance</span>
@endsection

@section('content')
@php
    $preAlatId = old('alat_id', $selectedAlatId ?? '');
    $preJenis = old('jenis_maintenance', $selectedJenis ?? 'preventif');
    $preTeknisi = old('teknisi', Auth::user()->name ?? '');
    $preKondisi = old('kondisi_setelah', 'baik');
@endphp

<div class="afc-page-header">
    <div>
        <h1 class="afc-page-title">Catat Maintenance</h1>
        <p class="afc-page-subtitle">Lengkapi 3 langkah pencatatan pemeliharaan alat</p>
    </div>
    <a href="{{ route('maintenance.index') }}" class="afc-btn afc-btn-secondary">Kembali</a>
</div>

{{-- Draft Restore Banner (F6) --}}
<div id="draftBanner" class="afc-card" style="display: none; border-color: var(--accent-border); background: var(--accent-soft); padding: 12px 16px; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
    <span style="font-size: 13px; font-weight: 600; color: var(--accent-text);">Draf pengisian sebelumnya ditemukan. Pulihkan isian?</span>
    <div style="display: flex; gap: 8px;">
        <button type="button" class="afc-btn afc-btn-primary afc-btn-sm" onclick="restoreDraft()">Pulihkan Draf</button>
        <button type="button" class="afc-btn afc-btn-ghost afc-btn-sm" onclick="discardDraft()">Abaikan</button>
    </div>
</div>

{{-- True 3-Step Stepper (F1, M-14) --}}
<div class="afc-stepper" role="tablist" aria-label="Langkah Pengisian Maintenance">
    <div id="stepInd1" class="afc-step is-active">
        <span class="afc-step-num">1</span>
        <div>
            <div style="font-size: 13px; font-weight: 700;">Info Alat</div>
            <div style="font-size: 11px;">Pilih alat & jenis</div>
        </div>
    </div>
    <div id="stepInd2" class="afc-step">
        <span class="afc-step-num">2</span>
        <div>
            <div style="font-size: 13px; font-weight: 700;">Detail Teknis</div>
            <div style="font-size: 11px;">Teknisi, durasi, biaya</div>
        </div>
    </div>
    <div id="stepInd3" class="afc-step">
        <span class="afc-step-num">3</span>
        <div>
            <div style="font-size: 13px; font-weight: 700;">Hasil & Foto</div>
            <div style="font-size: 11px;">Kondisi & ringkasan</div>
        </div>
    </div>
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

<form id="maintWizardForm" action="{{ route('maintenance.store') }}" method="POST" enctype="multipart/form-data" class="afc-card afc-form-shell">
    @csrf

    {{-- STEP 1: INFO ALAT --}}
    <div id="wizardStep1" class="afc-card-body" style="display: flex; flex-direction: column; gap: 18px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px;">
            <div class="afc-field">
                <label for="alatDivFilter" class="afc-label">Saring Divisi Alat</label>
                <select id="alatDivFilter" class="afc-select" onchange="filterAlatOptions()">
                    <option value="">Semua Divisi</option>
                    <option value="Technology">Technology</option>
                    <option value="Equipment">Equipment</option>
                </select>
            </div>
            <div class="afc-field">
                <label for="alatLokFilter" class="afc-label">Saring Lokasi</label>
                <select id="alatLokFilter" class="afc-select" onchange="filterAlatOptions()">
                    <option value="">Semua Lokasi</option>
                    @foreach ($alats->pluck('lokasi')->filter()->unique()->sort() as $lok)
                        <option value="{{ $lok }}">{{ $lok }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="afc-field">
            <label for="alatSearchInput" class="afc-label">Pilih Alat <span class="afc-label-req">*</span></label>
            <input type="hidden" id="alat_id" name="alat_id" value="{{ $preAlatId }}" required>
            <div class="afc-combobox" id="alatCombobox">
                <input id="alatSearchInput" type="text" class="afc-input" autocomplete="off" placeholder="Ketik kode atau nama alat (contoh: X-Ray, FIDS)..." aria-autocomplete="list" aria-controls="alatComboboxList">
                <div id="alatComboboxList" class="afc-combobox-list" role="listbox"></div>
            </div>
            <span id="alatSelectedHint" class="afc-hint">Pilih satu alat dari daftar pencarian.</span>
            <span id="step1AlatError" class="afc-error" style="display: none;">Silakan pilih alat terlebih dahulu.</span>
        </div>

        <div class="afc-field" style="max-width: 280px;">
            <label for="tanggal_maintenance" class="afc-label">Tanggal Maintenance <span class="afc-label-req">*</span></label>
            <input id="tanggal_maintenance" type="date" name="tanggal_maintenance" value="{{ old('tanggal_maintenance', date('Y-m-d')) }}" required class="afc-input">
        </div>

        <div class="afc-field">
            <span class="afc-label">Jenis Maintenance <span class="afc-label-req">*</span></span>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 10px;">
                @foreach ([
                    'preventif' => ['Preventif', 'Pencegahan berkala'],
                    'perbaikan' => ['Perbaikan', 'Penanganan kerusakan'],
                    'inspeksi' => ['Inspeksi', 'Pengecekan kondisi'],
                    'rutin' => ['Rutin', 'Perawatan harian']
                ] as $val => [$lbl, $desc])
                    <label for="jenis_{{ $val }}" class="afc-radio-card">
                        <input id="jenis_{{ $val }}" type="radio" name="jenis_maintenance" value="{{ $val }}" {{ $preJenis === $val ? 'checked' : '' }} required>
                        <div>
                            <div style="font-weight: 700; font-size: 14px;">{{ $lbl }}</div>
                            <div style="font-size: 12px; color: var(--text-muted);">{{ $desc }}</div>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    {{-- STEP 2: DETAIL TEKNIS --}}
    <div id="wizardStep2" class="afc-card-body" style="display: none; flex-direction: column; gap: 18px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
            <div class="afc-field">
                <label for="teknisi" class="afc-label">Teknisi Pelaksana <span class="afc-label-req">*</span></label>
                <select id="teknisi" name="teknisi" required class="afc-select">
                    <option value="">Pilih Teknisi</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->name }}" {{ $preTeknisi === $u->name ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                    @if ($preTeknisi && !$users->pluck('name')->contains($preTeknisi))
                        <option value="{{ $preTeknisi }}" selected>{{ $preTeknisi }}</option>
                    @endif
                </select>
                <span id="step2TeknisiError" class="afc-error" style="display: none;">Nama teknisi wajib dipilih.</span>
            </div>

            <div class="afc-field">
                <label for="durasi" class="afc-label">Durasi Pengerjaan (Menit)</label>
                <input id="durasi" type="number" min="1" name="durasi" value="{{ old('durasi') }}" class="afc-input tabular-nums" placeholder="Contoh: 45">
            </div>

            <div class="afc-field">
                <label for="biaya" class="afc-label">Biaya (Rupiah)</label>
                <input id="biaya" type="number" min="0" step="1000" name="biaya" value="{{ old('biaya') }}" class="afc-input tabular-nums" placeholder="Contoh: 150000" oninput="updateBiayaHint(this.value)">
                <span id="biayaPreview" class="afc-hint tabular-nums">Opsional. Masukkan angka tanpa titik.</span>
            </div>
        </div>

        <div class="afc-field">
            <label for="catatan" class="afc-label">Catatan Pekerjaan</label>
            <textarea id="catatan" name="catatan" class="afc-textarea" placeholder="Tindakan yang dilakukan, komponen yang diganti atau dibersihkan...">{{ old('catatan') }}</textarea>
        </div>
    </div>

    {{-- STEP 3: HASIL, FOTO & RINGKASAN --}}
    <div id="wizardStep3" class="afc-card-body" style="display: none; flex-direction: column; gap: 18px;">
        <div class="afc-field">
            <span class="afc-label">Kondisi Alat Setelah Maintenance <span class="afc-label-req">*</span></span>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 10px;">
                <label for="kondisi_baik" class="afc-radio-card">
                    <input id="kondisi_baik" type="radio" name="kondisi_setelah" value="baik" {{ $preKondisi === 'baik' ? 'checked' : '' }} required>
                    <span class="afc-badge afc-badge-success">Baik / Normal</span>
                </label>
                <label for="kondisi_perlu_cek" class="afc-radio-card">
                    <input id="kondisi_perlu_cek" type="radio" name="kondisi_setelah" value="perlu_cek" {{ $preKondisi === 'perlu_cek' ? 'checked' : '' }}>
                    <span class="afc-badge afc-badge-warning">Perlu Cek Lanjut</span>
                </label>
                <label for="kondisi_rusak" class="afc-radio-card">
                    <input id="kondisi_rusak" type="radio" name="kondisi_setelah" value="rusak" {{ $preKondisi === 'rusak' ? 'checked' : '' }}>
                    <span class="afc-badge afc-badge-danger">Rusak</span>
                </label>
            </div>
        </div>

        <div class="afc-field">
            <label for="foto" class="afc-label">Foto Dokumentasi (Kamera / Galeri)</label>
            <label for="foto" class="afc-upload-zone">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true" style="color: var(--accent-text);"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><circle cx="12" cy="13" r="3"/></svg>
                <span style="font-weight: 600; color: var(--text-primary);">Pilih atau ambil foto lapangan</span>
                <span class="afc-hint">Maksimal 2 MB (JPG/PNG). Di HP dapat langsung membuka kamera.</span>
                <input id="foto" type="file" name="foto" accept="image/*" capture="environment" style="font-size: 13px;" onchange="previewMaintPhoto(this)">
            </label>
            <img id="fotoPreview" alt="Pratinjau foto maintenance" style="display: none; max-width: 240px; max-height: 180px; object-fit: cover; border-radius: var(--radius-md); border: 1px solid var(--border-default); margin-top: 8px;">
        </div>

        {{-- Ringkasan Sebelum Simpan (F1) --}}
        <div class="afc-card" style="background: var(--bg-surface-2); padding: 16px;">
            <h2 style="margin: 0 0 10px; font-size: 14px; font-weight: 700;">Ringkasan Sebelum Simpan</h2>
            <dl id="wizardSummary" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; margin: 0; font-size: 13px;"></dl>
        </div>
    </div>

    <div class="afc-modal-footer" style="justify-content: space-between;">
        <button type="button" id="wizardPrevBtn" class="afc-btn afc-btn-secondary" style="display: none;" onclick="goStep(currentStep - 1)">Sebelumnya</button>
        <div style="margin-left: auto; display: flex; gap: 10px;">
            <button type="button" id="wizardNextBtn" class="afc-btn afc-btn-primary" onclick="nextWizardStep()">Lanjut</button>
            <button type="submit" id="wizardSubmitBtn" class="afc-btn afc-btn-primary" style="display: none;">Simpan Maintenance</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const ALATS_DATA = @json($alats);
    const DRAFT_KEY = 'afc_maint_draft_v1';
    let currentStep = 1;

    function renderAlatOptions(query) {
        const list = document.getElementById('alatComboboxList');
        const divFilter = document.getElementById('alatDivFilter').value;
        const lokFilter = document.getElementById('alatLokFilter').value;
        const q = (query || '').trim().toLowerCase();

        const matches = ALATS_DATA.filter(a => {
            const div = a.divisi || a.kategori || '';
            if (divFilter && div !== divFilter) return false;
            if (lokFilter && a.lokasi !== lokFilter) return false;
            if (!q) return true;
            return (a.nama_alat || '').toLowerCase().includes(q) || (a.kode_alat || '').toLowerCase().includes(q);
        }).slice(0, 40);

        if (matches.length === 0) {
            list.innerHTML = '<div style="padding: 12px; font-size: 13px; color: var(--text-muted);">Tidak ada alat yang cocok.</div>';
        } else {
            list.innerHTML = matches.map(a => `
                <button type="button" class="afc-combobox-option" role="option" onclick="selectAlat(${a.id})">
                    <strong>${escapeHtml(a.nama_alat)}</strong>
                    <span style="font-size: 12px; color: var(--text-muted);">${escapeHtml(a.kode_alat)} · ${escapeHtml(a.divisi || a.kategori || '-')} · ${escapeHtml(a.lokasi || '-')}</span>
                </button>
            `).join('');
        }
        list.classList.add('open');
    }

    function selectAlat(id) {
        const found = ALATS_DATA.find(a => String(a.id) === String(id));
        if (!found) return;
        document.getElementById('alat_id').value = found.id;
        document.getElementById('alatSearchInput').value = `${found.kode_alat} - ${found.nama_alat}`;
        document.getElementById('alatSelectedHint').textContent = `Dipilih: ${found.divisi || found.kategori || '-'} · ${found.lokasi || '-'}`;
        document.getElementById('step1AlatError').style.display = 'none';
        document.getElementById('alatComboboxList').classList.remove('open');
        saveDraft();
    }

    function filterAlatOptions() {
        renderAlatOptions(document.getElementById('alatSearchInput').value);
    }

    function escapeHtml(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function goStep(step) {
        currentStep = Math.max(1, Math.min(3, step));
        [1, 2, 3].forEach(s => {
            document.getElementById('wizardStep' + s).style.display = s === currentStep ? 'flex' : 'none';
            const ind = document.getElementById('stepInd' + s);
            ind.classList.remove('is-active', 'is-done');
            if (s < currentStep) ind.classList.add('is-done');
            if (s === currentStep) ind.classList.add('is-active');
        });

        document.getElementById('wizardPrevBtn').style.display = currentStep > 1 ? 'inline-flex' : 'none';
        document.getElementById('wizardNextBtn').style.display = currentStep < 3 ? 'inline-flex' : 'none';
        document.getElementById('wizardSubmitBtn').style.display = currentStep === 3 ? 'inline-flex' : 'none';

        if (currentStep === 3) buildSummary();
    }

    function nextWizardStep() {
        if (currentStep === 1) {
            if (!document.getElementById('alat_id').value) {
                document.getElementById('step1AlatError').style.display = 'block';
                document.getElementById('alatSearchInput').focus();
                return;
            }
            if (!document.getElementById('tanggal_maintenance').value) {
                document.getElementById('tanggal_maintenance').focus();
                return;
            }
        }
        if (currentStep === 2) {
            if (!document.getElementById('teknisi').value) {
                document.getElementById('step2TeknisiError').style.display = 'block';
                document.getElementById('teknisi').focus();
                return;
            }
            document.getElementById('step2TeknisiError').style.display = 'none';
        }
        saveDraft();
        goStep(currentStep + 1);
    }

    function buildSummary() {
        const alatText = document.getElementById('alatSearchInput').value || '-';
        const tgl = document.getElementById('tanggal_maintenance').value || '-';
        const jenis = document.querySelector('input[name="jenis_maintenance"]:checked')?.value || '-';
        const tek = document.getElementById('teknisi').value || '-';
        const dur = document.getElementById('durasi').value ? document.getElementById('durasi').value + ' menit' : '-';
        const biayaVal = document.getElementById('biaya').value;
        const biaya = biayaVal ? 'Rp ' + Number(biayaVal).toLocaleString('id-ID') : '-';

        document.getElementById('wizardSummary').innerHTML = `
            <div><dt style="color:var(--text-muted)">Alat</dt><dd style="margin:2px 0 0;font-weight:600">${escapeHtml(alatText)}</dd></div>
            <div><dt style="color:var(--text-muted)">Tanggal & Jenis</dt><dd style="margin:2px 0 0;font-weight:600">${escapeHtml(tgl)} (${escapeHtml(jenis)})</dd></div>
            <div><dt style="color:var(--text-muted)">Teknisi</dt><dd style="margin:2px 0 0;font-weight:600">${escapeHtml(tek)}</dd></div>
            <div><dt style="color:var(--text-muted)">Durasi & Biaya</dt><dd style="margin:2px 0 0;font-weight:600">${escapeHtml(dur)} · ${escapeHtml(biaya)}</dd></div>
        `;
    }

    function updateBiayaHint(val) {
        const el = document.getElementById('biayaPreview');
        if (!val) {
            el.textContent = 'Opsional. Masukkan angka tanpa titik.';
            return;
        }
        el.textContent = 'Format: Rp ' + Number(val).toLocaleString('id-ID');
    }

    function previewMaintPhoto(input) {
        const img = document.getElementById('fotoPreview');
        if (input.files && input.files[0]) {
            img.src = URL.createObjectURL(input.files[0]);
            img.style.display = 'block';
        }
    }

    function saveDraft() {
        const data = {
            alat_id: document.getElementById('alat_id').value,
            tanggal_maintenance: document.getElementById('tanggal_maintenance').value,
            jenis_maintenance: document.querySelector('input[name="jenis_maintenance"]:checked')?.value || 'preventif',
            teknisi: document.getElementById('teknisi').value,
            durasi: document.getElementById('durasi').value,
            biaya: document.getElementById('biaya').value,
            catatan: document.getElementById('catatan').value,
        };
        localStorage.setItem(DRAFT_KEY, JSON.stringify(data));
    }

    function restoreDraft() {
        const raw = localStorage.getItem(DRAFT_KEY);
        if (!raw) return;
        const d = JSON.parse(raw);
        if (d.alat_id) selectAlat(d.alat_id);
        if (d.tanggal_maintenance) document.getElementById('tanggal_maintenance').value = d.tanggal_maintenance;
        if (d.jenis_maintenance) {
            const r = document.getElementById('jenis_' + d.jenis_maintenance);
            if (r) r.checked = true;
        }
        if (d.teknisi) document.getElementById('teknisi').value = d.teknisi;
        if (d.durasi) document.getElementById('durasi').value = d.durasi;
        if (d.biaya) { document.getElementById('biaya').value = d.biaya; updateBiayaHint(d.biaya); }
        if (d.catatan) document.getElementById('catatan').value = d.catatan;
        document.getElementById('draftBanner').style.display = 'none';
        window.afcToast('Draf dipulihkan', 'success');
    }

    function discardDraft() {
        localStorage.removeItem(DRAFT_KEY);
        document.getElementById('draftBanner').style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('alatSearchInput');
        searchInput.addEventListener('focus', () => renderAlatOptions(searchInput.value));
        searchInput.addEventListener('input', () => {
            document.getElementById('alat_id').value = '';
            renderAlatOptions(searchInput.value);
        });
        document.addEventListener('click', (e) => {
            if (!document.getElementById('alatCombobox').contains(e.target)) {
                document.getElementById('alatComboboxList').classList.remove('open');
            }
        });

        const preId = @json($preAlatId);
        if (preId) {
            selectAlat(preId);
        } else if (localStorage.getItem(DRAFT_KEY)) {
            document.getElementById('draftBanner').style.display = 'flex';
        }

        document.getElementById('maintWizardForm').addEventListener('submit', function () {
            localStorage.removeItem(DRAFT_KEY);
        });
    });
</script>
@endpush
