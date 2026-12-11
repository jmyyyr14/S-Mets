<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaintenanceScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jadwalDefault = [
            'x-ray'        => [
                ['jenis' => 'Kalibrasi',           'interval' => 30],
                ['jenis' => 'Pembersihan filter',   'interval' => 14],
                ['jenis' => 'Cek HV generator',     'interval' => 30],
            ],
            'wtmd'         => [
                ['jenis' => 'Kalibrasi sensitivitas', 'interval' => 30],
                ['jenis' => 'Pembersihan unit',        'interval' => 30],
            ],
            'hhmd'         => [
                ['jenis' => 'Kalibrasi',           'interval' => 30],
                ['jenis' => 'Cek baterai',          'interval' => 30],
            ],
            'cctv'         => [
                ['jenis' => 'Pembersihan lensa',    'interval' => 30],
                ['jenis' => 'Cek koneksi PoE',      'interval' => 90],
                ['jenis' => 'Cek storage NVR/DVR',  'interval' => 30],
            ],
            'fids'         => [
                ['jenis' => 'Pembersihan layar',    'interval' => 30],
                ['jenis' => 'Cek mini PC',          'interval' => 90],
            ],
            'igcs'         => [
                ['jenis' => 'Cek baterai HT',       'interval' => 30],
                ['jenis' => 'Cek antena & RF',       'interval' => 90],
            ],
            'fire alarm'   => [
                ['jenis' => 'Test smoke detector',  'interval' => 30],
                ['jenis' => 'Cek baterai backup',   'interval' => 90],
            ],
            'master clock' => [
                ['jenis' => 'Sinkronisasi NTP/GPS', 'interval' => 30],
                ['jenis' => 'Cek baterai backup',   'interval' => 90],
            ],
            'access control' => [
                ['jenis' => 'Cek face recognition', 'interval' => 30],
                ['jenis' => 'Cek EM lock',           'interval' => 30],
            ],
        ];

        $alats = DB::table('alats')->where('divisi', 'Technology')->get();

        foreach ($alats as $alat) {
            $namaLower = strtolower($alat->nama_alat);

            foreach ($jadwalDefault as $keyword => $jadwalList) {
                if (str_contains($namaLower, $keyword)) {
                    foreach ($jadwalList as $jadwal) {
                        DB::table('maintenance_schedules')->insertOrIgnore([
                            'alat_id'           => $alat->id,
                            'jenis_kegiatan'    => $jadwal['jenis'],
                            'interval_hari'     => $jadwal['interval'],
                            'terakhir_dilakukan' => now()->subDays(rand(1, 20))->toDateString(), // simulasi
                            'dilakukan_oleh'    => null,
                            'catatan'           => null,
                            'created_at'        => now(),
                            'updated_at'        => now(),
                        ]);
                    }
                    break;
                }
            }
        }
    }
}
