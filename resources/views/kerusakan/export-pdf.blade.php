<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Riwayat Kerusakan</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 9.5px;
            color: #1e293b;
            background: #fff;
        }

        /* ── HEADER ── */
        .header-bar {
            background-color: #1e3a5f;
            width: 100%;
        }

        .header-inner {
            padding: 18px 28px;
            width: 100%;
        }

        .header-top {
            width: 100%;
            border-collapse: collapse;
        }

        .header-top td {
            padding: 0;
            vertical-align: middle;
        }

        .org-label {
            font-size: 7px;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: #93c5fd;
            margin-bottom: 4px;
        }

        .doc-title {
            font-size: 20px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.5px;
            margin-bottom: 3px;
        }

        .doc-subtitle {
            font-size: 8.5px;
            color: #93c5fd;
        }

        .header-right {
            text-align: right;
        }

        .meta-label {
            font-size: 7px;
            color: #93c5fd;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1px;
        }

        .meta-val {
            font-size: 9px;
            color: #ffffff;
            font-weight: 600;
            margin-bottom: 6px;
        }

        /* ── ACCENT LINE ── */
        .accent-line {
            width: 100%;
            border-collapse: collapse;
        }

        .accent-line td {
            height: 4px;
            padding: 0;
        }

        .al-1 {
            background-color: #1d4ed8;
            width: 30%;
        }

        .al-2 {
            background-color: #2563eb;
            width: 25%;
        }

        .al-3 {
            background-color: #f59e0b;
            width: 25%;
        }

        .al-4 {
            background-color: #fbbf24;
            width: 20%;
        }

        /* ── DOC INFO BOX ── */
        .info-box {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px 14px;
            background-color: #f8fafc;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 2px 12px 2px 0;
            font-size: 8.5px;
            color: #475569;
            vertical-align: top;
        }

        .info-label {
            color: #94a3b8;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            font-size: 7.5px;
            white-space: nowrap;
            width: 120px;
        }

        .info-sep {
            color: #cbd5e1;
            width: 10px;
        }

        .info-val {
            color: #1e293b;
            font-weight: 600;
        }

        /* ── SECTION TITLE ── */
        .section-title {
            font-size: 7.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #94a3b8;
            margin-bottom: 8px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e2e8f0;
        }

        /* ── SUMMARY CARDS ── */
        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
        }

        .sum-card {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px 10px;
            text-align: center;
            vertical-align: middle;
        }

        .sum-card-blue {
            background-color: #eff6ff;
            border-color: #bfdbfe;
        }

        .sum-card-slate {
            background-color: #f8fafc;
            border-color: #e2e8f0;
        }

        .sum-card-indigo {
            background-color: #eef2ff;
            border-color: #c7d2fe;
        }

        .sum-card-green {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
        }

        .sum-card-rose {
            background-color: #fff1f2;
            border-color: #fecdd3;
        }

        .sum-number {
            font-size: 22px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 4px;
        }

        .sum-number-blue {
            color: #1d4ed8;
        }

        .sum-number-slate {
            color: #475569;
        }

        .sum-number-indigo {
            color: #4338ca;
        }

        .sum-number-green {
            color: #15803d;
        }

        .sum-number-rose {
            color: #be123c;
        }

        .sum-desc {
            font-size: 7.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
        }

        /* ── DATA TABLE ── */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #e2e8f0;
        }

        .data-table thead tr {
            background-color: #1e293b;
        }

        .data-table thead th {
            padding: 9px 10px;
            font-size: 7.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            text-align: left;
            border-right: 1px solid #334155;
            white-space: nowrap;
        }

        .data-table thead th:last-child {
            border-right: none;
        }

        .data-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
        }

        .data-table tbody tr:last-child {
            border-bottom: none;
        }

        .data-table tbody tr.odd {
            background-color: #ffffff;
        }

        .data-table tbody tr.even {
            background-color: #f8fafc;
        }

        .data-table tbody td {
            padding: 9px 10px;
            font-size: 8.5px;
            color: #475569;
            vertical-align: middle;
            border-right: 1px solid #f1f5f9;
        }

        .data-table tbody td:last-child {
            border-right: none;
        }

        .td-no {
            text-align: center;
            color: #94a3b8;
            font-size: 8px;
            font-weight: 700;
            width: 28px;
        }

        .td-alat-name {
            font-weight: 700;
            color: #0f172a;
            font-size: 9px;
        }

        .td-alat-code {
            font-size: 7px;
            color: #94a3b8;
            margin-top: 2px;
        }

        .td-date {
            color: #475569;
            white-space: nowrap;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 7.5px;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .badge-ringan {
            background: #dcfce7;
            color: #15803d;
            border-color: #86efac;
        }

        .badge-sedang {
            background: #fef9c3;
            color: #92400e;
            border-color: #fde047;
        }

        .badge-berat {
            background: #ffe4e6;
            color: #be123c;
            border-color: #fda4af;
        }

        .badge-kritis {
            background: #fce7f3;
            color: #9d174d;
            border-color: #f9a8d4;
        }

        .badge-baru {
            background: #f8fafc;
            color: #475569;
            border-color: #e2e8f0;
        }

        .badge-diproses {
            background: #eef2ff;
            color: #4338ca;
            border-color: #c7d2fe;
        }

        .badge-selesai {
            background: #dcfce7;
            color: #15803d;
            border-color: #86efac;
        }

        .badge-belum-ditangani {
            background: #fff7ed;
            color: #c2410c;
            border-color: #fed7aa;
        }

        .gejala-text {
            font-size: 8px;
            color: #64748b;
            line-height: 1.5;
        }

        /* ── SIGNATURE ── */
        .sign-section {
            margin: 18px 28px 0;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background-color: #f8fafc;
        }

        .sign-title {
            font-size: 7.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            margin-bottom: 14px;
        }

        .sign-table {
            width: 100%;
            border-collapse: collapse;
        }

        .sign-table td {
            text-align: center;
            padding: 0 10px;
            vertical-align: bottom;
            border-right: 1px dashed #e2e8f0;
        }

        .sign-table td:last-child {
            border-right: none;
        }

        .sign-line {
            border-top: 1px solid #334155;
            padding-top: 5px;
            margin-top: 36px;
        }

        .sign-name {
            font-size: 8px;
            font-weight: 700;
            color: #1e293b;
        }

        .sign-role {
            font-size: 7.5px;
            color: #94a3b8;
            margin-top: 1px;
        }

        /* ── FOOTER ── */
        .footer-wrap {
            margin: 18px 28px 0;
            padding-top: 10px;
            border-top: 1.5px solid #1e3a5f;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer-table td {
            padding: 0;
            vertical-align: middle;
        }

        .footer-brand {
            font-size: 9px;
            font-weight: 800;
            color: #1e3a5f;
        }

        .footer-org {
            font-size: 7.5px;
            color: #94a3b8;
            margin-top: 2px;
        }

        .footer-right {
            text-align: right;
            font-size: 7.5px;
            color: #94a3b8;
            line-height: 1.7;
        }

        .footer-docnum {
            font-size: 7.5px;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 2px;
        }

        .confidential {
            text-align: center;
            font-size: 7px;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 4px;
            margin-top: 8px;
            padding-top: 6px;
            border-top: 1px dashed #e2e8f0;
        }
    </style>
</head>

<body>

    {{-- ══════════════════════════════════════
         HEADER
    ══════════════════════════════════════ --}}
    <div class="header-bar">
        <div class="header-inner">
            <table class="header-top">
                <tr>
                    <td>
                        <div class="org-label">Airport Facility Control &nbsp;·&nbsp; Sistem Manajemen Pemeliharaan</div>
                        <div class="doc-title">Laporan Riwayat Kerusakan</div>
                        <div class="doc-subtitle">Catatan seluruh laporan kerusakan peralatan bandara</div>
                    </td>
                    <td class="header-right" style="width:200px;">
                        <div class="meta-label">Nomor Dokumen</div>
                        <div class="meta-val">
                            KRS-{{ now()->format('Ymd') }}-{{ str_pad($kerusakans->count(), 4, '0', STR_PAD_LEFT) }}
                        </div>
                        <div class="meta-label" style="margin-top:6px;">Tanggal Cetak</div>
                        <div class="meta-val">{{ $exportedAt }}</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    {{-- Accent line --}}
    <table class="accent-line">
        <tr>
            <td class="al-1"></td>
            <td class="al-2"></td>
            <td class="al-3"></td>
            <td class="al-4"></td>
        </tr>
    </table>

    {{-- ══════════════════════════════════════
         DOCUMENT INFO
    ══════════════════════════════════════ --}}
    <div style="padding: 14px 28px 0;">
        <div class="info-box">
            <table class="info-table">
                <tr>
                    <td class="info-label">Instansi</td>
                    <td class="info-sep">:</td>
                    <td class="info-val">Airport Facility Control — Bandara Internasional</td>
                    <td style="width:30px;"></td>
                    <td class="info-label">Periode Laporan</td>
                    <td class="info-sep">:</td>
                    <td class="info-val">{{ now()->format('Y') }}</td>
                </tr>
                <tr>
                    <td class="info-label">Jenis Dokumen</td>
                    <td class="info-sep">:</td>
                    <td class="info-val">Riwayat Kerusakan Peralatan</td>
                    <td></td>
                    <td class="info-label">Total Data</td>
                    <td class="info-sep">:</td>
                    <td class="info-val">{{ $kerusakans->count() }} Laporan Kerusakan</td>
                </tr>
                <tr>
                    <td class="info-label">Status Dokumen</td>
                    <td class="info-sep">:</td>
                    <td class="info-val">Resmi / Official</td>
                    <td></td>
                    <td class="info-label">Digenerate oleh</td>
                    <td class="info-sep">:</td>
                    <td class="info-val">Sistem AI Predictive Maintenance</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- ══════════════════════════════════════
         SUMMARY
    ══════════════════════════════════════ --}}
    @php
        $total = $kerusakans->count();
        $baru = $kerusakans->where('status', 'baru')->count();
        $diproses = $kerusakans->where('status', 'diproses')->count();
        $selesai = $kerusakans->where('status', 'selesai')->count();
        $berat = $kerusakans->where('tingkat', 'berat')->count();
    @endphp

    <div style="padding: 14px 28px 0;">
        <div class="section-title">Ringkasan Statistik</div>
        <table class="summary-table">
            <tr>
                <td class="sum-card sum-card-blue">
                    <div class="sum-number sum-number-blue">{{ $total }}</div>
                    <div class="sum-desc">Total Laporan</div>
                </td>
                <td class="sum-card sum-card-slate">
                    <div class="sum-number sum-number-slate">{{ $baru }}</div>
                    <div class="sum-desc">Baru</div>
                </td>
                <td class="sum-card sum-card-indigo">
                    <div class="sum-number sum-number-indigo">{{ $diproses }}</div>
                    <div class="sum-desc">Diproses</div>
                </td>
                <td class="sum-card sum-card-green">
                    <div class="sum-number sum-number-green">{{ $selesai }}</div>
                    <div class="sum-desc">Selesai</div>
                </td>
                <td class="sum-card sum-card-rose">
                    <div class="sum-number sum-number-rose">{{ $berat }}</div>
                    <div class="sum-desc">Kerusakan Berat</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- ══════════════════════════════════════
         DATA TABLE
    ══════════════════════════════════════ --}}
    <div style="padding: 14px 28px 0;">
        <div class="section-title">Detail Laporan Kerusakan</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="text-align:center;width:28px;">No</th>
                    <th>Nama Alat</th>
                    <th>Tanggal</th>
                    <th>Pelapor</th>
                    <th>Severity</th>
                    <th>Status</th>
                    <th>Downtime</th>
                    <th>Gejala / Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kerusakans as $i => $k)
                    <tr class="{{ $i % 2 === 0 ? 'odd' : 'even' }}">
                        <td class="td-no">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>

                        <td>
                            <div class="td-alat-name">{{ $k->alat->nama_alat ?? '-' }}</div>
                            @if ($k->alat->kode_alat ?? false)
                                <div class="td-alat-code">{{ $k->alat->kode_alat }}</div>
                            @endif
                        </td>

                        <td class="td-date">
                            {{ \Carbon\Carbon::parse($k->tanggal_kerusakan)->format('d M Y') }}
                        </td>

                        <td>{{ $k->pelapor ?? '-' }}</td>

                        <td>
                            @php $t = strtolower($k->tingkat); @endphp
                            <span class="badge badge-{{ $t }}">{{ ucfirst($k->tingkat) }}</span>
                        </td>

                        <td>
                            @php $s = strtolower(str_replace(' ', '-', $k->status)); @endphp
                            <span class="badge badge-{{ $s }}">{{ ucfirst($k->status) }}</span>
                        </td>

                        <td>{{ $k->downtime_jam ? $k->downtime_jam . ' jam' : '-' }}</td>

                        <td>
                            <div class="gejala-text">
                                {{ $k->gejala ? \Illuminate\Support\Str::limit($k->gejala, 80) : '-' }}
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:28px;color:#94a3b8;font-size:9px;">
                            Tidak ada data kerusakan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- ══════════════════════════════════════
         SIGNATURE
    ══════════════════════════════════════ --}}
    <div class="sign-section">
        <div class="sign-title">Lembar Pengesahan</div>
        <table class="sign-table">
            <tr>
                <td>
                    <div class="sign-line">
                        <div class="sign-name">( _________________________ )</div>
                        <div class="sign-role">Pelapor / Teknisi</div>
                    </div>
                </td>
                <td>
                    <div class="sign-line">
                        <div class="sign-name">( _________________________ )</div>
                        <div class="sign-role">Supervisor Maintenance</div>
                    </div>
                </td>
                <td>
                    <div class="sign-line">
                        <div class="sign-name">( _________________________ )</div>
                        <div class="sign-role">Kepala Divisi Fasilitas</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- ══════════════════════════════════════
         FOOTER
    ══════════════════════════════════════ --}}
    <div class="footer-wrap">
        <table class="footer-table">
            <tr>
                <td>
                    <div class="footer-brand">AIRPORT FACILITY CONTROL</div>
                    <div class="footer-org">Sistem Manajemen Pemeliharaan Peralatan Bandara</div>
                </td>
                <td class="footer-right">
                    <div class="footer-docnum">
                        KRS-{{ now()->format('Ymd') }}-{{ str_pad($kerusakans->count(), 4, '0', STR_PAD_LEFT) }}</div>
                    <div>Dicetak: {{ $exportedAt }} &nbsp;|&nbsp; Halaman 1</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="confidential">Dokumen Resmi &nbsp;·&nbsp; Confidential &nbsp;·&nbsp; Internal Use Only &nbsp;·&nbsp;
        Airport Facility Control</div>

</body>

</html>
