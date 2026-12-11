<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Support\Facades\Http;

class AIMaintenanceController extends Controller
{
    // HALAMAN AI
    public function index()
    {
        $alats = Alat::orderByDesc('ai_skor')->get();
        return view('ai.index', compact('alats'));
    }

    // GENERATE SARAN AI
    public function generate()
    {
        $alats = Alat::all();

        foreach ($alats as $alat) {

            // umur alat dari tahun pembuatan
            if ($alat->tahun_pembuatan) {
                $umur = now()->year - $alat->tahun_pembuatan;
                $umurHari = $umur * 365;
            } else {
                $umurHari = now()->diffInDays($alat->created_at);
            }

            // jumlah kerusakan
            $jumlahRusak = $alat->kerusakans()->count();

            // jumlah maintenance
            $jumlahMaintenance = $alat->maintenances()->count();

            // maintenance terakhir
            $lastMaintenance = $alat->maintenances()
                ->orderByDesc('tanggal_maintenance')
                ->first();

            if ($lastMaintenance) {
                $hariSejakMaintenance = now()->diffInDays($lastMaintenance->tanggal_maintenance);
            } else {
                $hariSejakMaintenance = $umurHari;
            }

            // estimasi frekuensi pemakaian
            $frekuensi = max(1, floor($jumlahMaintenance / 2));

            // kondisi alat
            $kondisi = $alat->kondisi_persen ?? 100;

            try {

                $response = Http::post('http://127.0.0.1:8001/predict', [

                    "umur_hari" => (int) $umurHari,
                    "frekuensi_pakai" => (int) $frekuensi,
                    "jumlah_rusak" => (int) $jumlahRusak,

                    // tambahan data
                    "hari_sejak_maintenance" => (int) $hariSejakMaintenance,
                    "kondisi_persen" => (int) $kondisi

                ]);

                if ($response->successful()) {

                    $ai = $response->json();

                    if ($ai['interval_hari'] <= 7) {
                        $status = 'bahaya';
                    } elseif ($ai['interval_hari'] <= 14) {
                        $status = 'waspada';
                    } else {
                        $status = 'aman';
                    }

                    $alat->update([
                        'ai_tanggal_prediksi' => $ai['tanggal_saran'],
                        'ai_interval' => $ai['interval_hari'],
                        'ai_skor' => $ai['skor_ai'],
                        'ai_status' => $status
                    ]);
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        return redirect()->route('ai.index')
            ->with('success', 'AI maintenance berhasil diperbarui');
    }
}
