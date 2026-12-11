<?php

namespace App\Imports;

use App\Models\Alat;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class EquipmentImport implements ToCollection, WithCalculatedFormulas
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {

            // Skip header awal
            if ($index < 8) {
                continue;
            }

            // Skip row kosong
            if (
                empty($row[0]) &&
                empty($row[1])
            ) {
                continue;
            }

            // Skip section title
            if (!is_numeric($row[0])) {
                continue;
            }

            // Nama alat wajib ada
            if (empty($row[1])) {
                continue;
            }

            // Kondisi persen aman
            $kondisi = is_numeric($row[13] ?? null)
                ? (float) $row[13]
                : 0;

            $kondisi = max(0, min(100, round($kondisi)));

            Alat::create([

                'kode_alat' => 'EQ-' . str_pad($index, 4, '0', STR_PAD_LEFT),

                'nama_alat' => substr(trim((string) $row[1]), 0, 255),

                'divisi' => 'Equipment',

                'kategori' => 'Equipment',

                'jumlah' => is_numeric($row[6] ?? null)
                    ? (int) $row[6]
                    : 1,

                'lokasi' => substr((string) ($row[7] ?? '-'), 0, 255),

                'merek' => substr((string) ($row[8] ?? '-'), 0, 255),

                'tipe' => substr((string) ($row[9] ?? '-'), 0, 255),

                'spesifikasi' => substr((string) ($row[10] ?? '-'), 0, 1000),

                'tahun_instalasi' => is_numeric($row[11] ?? null)
                    ? (int) $row[11]
                    : null,

                'kondisi_persen' => $kondisi,

                'keterangan' => substr((string) ($row[14] ?? '-'), 0, 1000),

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

            ]);
        }
    }
}
