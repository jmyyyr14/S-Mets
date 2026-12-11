<?php

namespace App\Imports;

use App\Models\Alat;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class TechnologyImport implements ToModel, WithHeadingRow, WithCalculatedFormulas
{
    private int $counter = 0;

    public function model(array $row)
    {
        $this->counter++;

        // Ambil ID terakhir
        $lastId = Alat::max('id') ?? 0;

        // Generate kode unik khusus Technology
        $kode = 'TC-' . str_pad($lastId + $this->counter, 4, '0', STR_PAD_LEFT);

        // Kondisi aman
        $kondisi = is_numeric($row['kondisi'] ?? null)
            ? (float) $row['kondisi']
            : 0;

        $kondisi = max(0, min(100, round($kondisi)));

        return new Alat([

            'kode_alat' => $kode,

            'nama_alat' => substr(
                trim((string) ($row['nama_peralatan'] ?? 'Tidak diketahui')),
                0,
                255
            ),

            'divisi' => 'Technology',

            'kategori' => 'Technology',

            'lokasi' => substr(
                (string) ($row['lokasi'] ?? 'Tidak diketahui'),
                0,
                255
            ),

            'merek' => substr(
                (string) ($row['merek'] ?? '-'),
                0,
                255
            ),

            'tipe' => substr(
                (string) ($row['tipe'] ?? '-'),
                0,
                255
            ),

            'serial_number' => substr(
                (string) ($row['data_teknis_sn'] ?? '-'),
                0,
                255
            ),

            'tahun_pembuatan' => is_numeric($row['th_pembuatan'] ?? null)
                ? (int) $row['th_pembuatan']
                : null,

            'jumlah_unit' => 1,

            'kondisi_persen' => $kondisi,

            'status' => $kondisi >= 80
                ? 'aktif'
                : ($kondisi >= 50
                    ? 'maintenance'
                    : 'rusak'),

            'ai_status' => $kondisi >= 80
                ? 'aman'
                : ($kondisi >= 50
                    ? 'waspada'
                    : 'bahaya'),

            'interval_maintenance' => 30,
        ]);
    }
}
