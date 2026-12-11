<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kerusakan;
use App\Models\Maintenance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $activeDivisi = $request->query('divisi', session('active_divisi', 'all'));
        if (!in_array($activeDivisi, ['all', 'Technology', 'Equipment'], true)) {
            $activeDivisi = 'all';
        }

        $applyDivisi = function ($query, string $table = '') use ($activeDivisi) {
            if ($activeDivisi === 'all') {
                return $query;
            }
            $prefix = $table ? $table . '.' : '';
            return $query->where(function ($q) use ($activeDivisi, $prefix) {
                $q->where($prefix . 'divisi', $activeDivisi)
                    ->orWhere($prefix . 'kategori', $activeDivisi);
            });
        };

        $totalAlat = $applyDivisi(Alat::query())->count();
        $alatTechnology = Alat::where(fn ($q) => $q->where('divisi', 'Technology')->orWhere('kategori', 'Technology'))->count();
        $alatEquipment = Alat::where(fn ($q) => $q->where('divisi', 'Equipment')->orWhere('kategori', 'Equipment'))->count();

        $alatAktif = $applyDivisi(Alat::where('status', 'aktif'))->count();
        $alatMaintenance = $applyDivisi(Alat::where('status', 'maintenance'))->count();
        $alatRusak = $applyDivisi(Alat::where('status', 'rusak'))->count();
        $alatStandby = $alatMaintenance;

        $maintenanceBase = Maintenance::whereMonth('tanggal_maintenance', Carbon::now()->month)
            ->whereYear('tanggal_maintenance', Carbon::now()->year)
            ->whereIn('kondisi_setelah', ['baik']);
        if ($activeDivisi !== 'all') {
            $maintenanceBase->whereHas('alat', fn ($q) => $applyDivisi($q));
        }
        $maintenanceSelesai = $maintenanceBase->count();

        $maintenanceTarget = 25;
        $maintenancePercentage = $maintenanceTarget > 0
            ? min(($maintenanceSelesai / $maintenanceTarget) * 100, 100)
            : 0;

        $prevMonthBase = Maintenance::whereMonth('tanggal_maintenance', Carbon::now()->subMonth()->month)
            ->whereYear('tanggal_maintenance', Carbon::now()->subMonth()->year)
            ->whereIn('kondisi_setelah', ['baik']);
        if ($activeDivisi !== 'all') {
            $prevMonthBase->whereHas('alat', fn ($q) => $applyDivisi($q));
        }
        $maintenanceBulanLalu = $prevMonthBase->count();

        $maintenancePerubahan = 0;
        if ($maintenanceBulanLalu > 0) {
            $maintenancePerubahan = round((($maintenanceSelesai - $maintenanceBulanLalu) / $maintenanceBulanLalu) * 100);
        } elseif ($maintenanceSelesai > 0) {
            $maintenancePerubahan = 100;
        }

        // AI Rekomendasi
        $aiQuery = DB::table('ai_results')
            ->join('alats', 'alats.id', '=', 'ai_results.alat_id')
            ->select(
                'alats.id as alat_id',
                'alats.kode_alat',
                'alats.nama_alat',
                'alats.lokasi',
                'alats.divisi',
                'alats.kategori',
                'ai_results.status',
                'ai_results.prioritas',
                'ai_results.tanggal_prediksi',
                'ai_results.rekomendasi',
                'ai_results.updated_at'
            )
            ->where('ai_results.prioritas', '!=', 'low');

        if ($activeDivisi !== 'all') {
            $aiQuery->where(function ($q) use ($activeDivisi) {
                $q->where('alats.divisi', $activeDivisi)->orWhere('alats.kategori', $activeDivisi);
            });
        }

        $aiRekomendasi = (clone $aiQuery)
            ->where('ai_results.tanggal_prediksi', '>=', now()->startOfDay())
            ->orderBy('ai_results.tanggal_prediksi', 'asc')
            ->limit(6)
            ->get();

        $totalAIRekomendasi = $aiRekomendasi->count();
        $aiRekomendasiMingguIni = $aiRekomendasi
            ->where('tanggal_prediksi', '<=', now()->addWeek()->toDateString())
            ->count();
        $aiHigh = $aiRekomendasi->where('prioritas', 'high')->count();
        $aiMedium = $aiRekomendasi->where('prioritas', 'medium')->count();
        $aiPercentage = $totalAIRekomendasi > 0
            ? min((($aiHigh * 2 + $aiMedium) / ($totalAIRekomendasi * 2)) * 100, 100)
            : 0;

        // Aktivitas Terkini (5 item)
        $aktivitasQuery = DB::table('maintenances')
            ->join('alats', 'alats.id', '=', 'maintenances.alat_id')
            ->select(
                'alats.id as alat_id',
                'alats.kode_alat',
                'alats.nama_alat',
                'alats.divisi',
                'alats.kategori',
                'maintenances.tanggal_maintenance',
                'maintenances.jenis_maintenance',
                'maintenances.teknisi',
                'maintenances.catatan',
                'maintenances.kondisi_setelah',
                'maintenances.created_at'
            );
        if ($activeDivisi !== 'all') {
            $aktivitasQuery->where(function ($q) use ($activeDivisi) {
                $q->where('alats.divisi', $activeDivisi)->orWhere('alats.kategori', $activeDivisi);
            });
        }
        $aktivitas = $aktivitasQuery->orderBy('maintenances.created_at', 'desc')->limit(5)->get();

        // Panel Aksi Disarankan (AI Priority)
        $prioritasQuery = DB::table('ai_results')
            ->join('alats', 'alats.id', '=', 'ai_results.alat_id')
            ->select(
                'alats.id as alat_id',
                'alats.kode_alat',
                'alats.nama_alat',
                'alats.lokasi',
                'alats.divisi',
                'alats.kategori',
                'ai_results.status',
                'ai_results.prioritas',
                'ai_results.tanggal_prediksi',
                'ai_results.rekomendasi',
                'ai_results.updated_at'
            );
        if ($activeDivisi !== 'all') {
            $prioritasQuery->where(function ($q) use ($activeDivisi) {
                $q->where('alats.divisi', $activeDivisi)->orWhere('alats.kategori', $activeDivisi);
            });
        }
        $prioritasAlat = $prioritasQuery
            ->orderByRaw("FIELD(ai_results.status, 'critical', 'warning', 'aman')")
            ->orderBy('ai_results.tanggal_prediksi', 'asc')
            ->limit(5)
            ->get();

        // Tugas Hari Ini untuk Mode Teknisi (alat rusak + jadwal AI terdekat)
        $tugasRusak = $applyDivisi(Alat::where('status', 'rusak'))
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($a) {
                return (object) [
                    'alat_id' => $a->id,
                    'kode_alat' => $a->kode_alat,
                    'nama_alat' => $a->nama_alat,
                    'lokasi' => $a->lokasi,
                    'divisi' => $a->divisi ?: $a->kategori,
                    'sumber' => 'Alat Rusak',
                    'prioritas' => 'high',
                    'catatan' => 'Segera lakukan inspeksi dan perbaikan',
                    'tanggal' => optional($a->updated_at)->format('d M Y'),
                ];
            });

        $tugasAi = $prioritasAlat->whereIn('status', ['critical', 'warning'])->map(function ($p) {
            return (object) [
                'alat_id' => $p->alat_id,
                'kode_alat' => $p->kode_alat,
                'nama_alat' => $p->nama_alat,
                'lokasi' => $p->lokasi,
                'divisi' => $p->divisi ?: $p->kategori,
                'sumber' => $p->status === 'critical' ? 'Jadwal AI Critical' : 'Jadwal AI Warning',
                'prioritas' => $p->prioritas,
                'catatan' => $p->rekomendasi ?: 'Jadwal pemeliharaan mendekati batas interval',
                'tanggal' => Carbon::parse($p->tanggal_prediksi)->format('d M Y'),
            ];
        });

        $tugasHariIni = $tugasRusak->concat($tugasAi)->unique('alat_id')->take(8)->values();

        $statusCounts = $applyDivisi(Alat::selectRaw('status, COUNT(*) as count')->groupBy('status'))
            ->pluck('count', 'status')
            ->toArray();

        $chartData = $this->getChartData();

        return view('dashboard.index', compact(
            'activeDivisi',
            'totalAlat',
            'alatTechnology',
            'alatEquipment',
            'alatAktif',
            'alatStandby',
            'alatMaintenance',
            'alatRusak',
            'statusCounts',
            'maintenanceSelesai',
            'maintenanceTarget',
            'maintenancePercentage',
            'maintenancePerubahan',
            'totalAIRekomendasi',
            'aiRekomendasiMingguIni',
            'aiPercentage',
            'aiHigh',
            'aiMedium',
            'chartData',
            'aktivitas',
            'prioritasAlat',
            'tugasHariIni'
        ));
    }

    private function getChartData(): array
    {
        $months = [];
        $labels = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = [
                'year' => $date->year,
                'month' => $date->month,
            ];
            $labels[] = $date->locale('id')->isoFormat('MMM');
        }

        $techMaintenance = [];
        $techKerusakan = [];
        $equipMaintenance = [];
        $equipKerusakan = [];

        foreach ($months as $m) {
            $techMaintenance[] = Maintenance::whereHas('alat', fn ($q) => $q->where('divisi', 'Technology')->orWhere('kategori', 'Technology'))
                ->whereYear('tanggal_maintenance', $m['year'])
                ->whereMonth('tanggal_maintenance', $m['month'])
                ->count();

            $techKerusakan[] = Kerusakan::whereHas('alat', fn ($q) => $q->where('divisi', 'Technology')->orWhere('kategori', 'Technology'))
                ->whereYear('tanggal_kerusakan', $m['year'])
                ->whereMonth('tanggal_kerusakan', $m['month'])
                ->count();

            $equipMaintenance[] = Maintenance::whereHas('alat', fn ($q) => $q->where('divisi', 'Equipment')->orWhere('kategori', 'Equipment'))
                ->whereYear('tanggal_maintenance', $m['year'])
                ->whereMonth('tanggal_maintenance', $m['month'])
                ->count();

            $equipKerusakan[] = Kerusakan::whereHas('alat', fn ($q) => $q->where('divisi', 'Equipment')->orWhere('kategori', 'Equipment'))
                ->whereYear('tanggal_kerusakan', $m['year'])
                ->whereMonth('tanggal_kerusakan', $m['month'])
                ->count();
        }

        return [
            'labels' => $labels,
            'technology' => [
                'maintenance' => $techMaintenance,
                'kerusakan' => $techKerusakan,
            ],
            'equipment' => [
                'maintenance' => $equipMaintenance,
                'kerusakan' => $equipKerusakan,
            ],
        ];
    }

    public function getStats()
    {
        $totalAlat = Alat::count();
        $alatAktif = Alat::where('status', 'aktif')->count();
        $alatMaintenance = Alat::where('status', 'maintenance')->count();
        $alatRusak = Alat::where('status', 'rusak')->count();

        $maintenanceSelesai = Maintenance::whereMonth('tanggal_maintenance', Carbon::now()->month)
            ->whereYear('tanggal_maintenance', Carbon::now()->year)
            ->whereIn('kondisi_setelah', ['baik'])
            ->count();

        $maintenanceTarget = 25;
        $maintenancePercentage = $maintenanceTarget > 0
            ? min(($maintenanceSelesai / $maintenanceTarget) * 100, 100)
            : 0;

        $technology = DB::table('ai_results')
            ->join('alats', 'alats.id', '=', 'ai_results.alat_id')
            ->where(fn ($q) => $q->where('alats.divisi', 'Technology')->orWhere('alats.kategori', 'Technology'))
            ->where('ai_results.prioritas', '!=', 'low')
            ->where('ai_results.tanggal_prediksi', '>=', now())
            ->orderBy('ai_results.tanggal_prediksi', 'asc')
            ->limit(3)
            ->get();

        $equipment = DB::table('ai_results')
            ->join('alats', 'alats.id', '=', 'ai_results.alat_id')
            ->where(fn ($q) => $q->where('alats.divisi', 'Equipment')->orWhere('alats.kategori', 'Equipment'))
            ->where('ai_results.prioritas', '!=', 'low')
            ->where('ai_results.tanggal_prediksi', '>=', now())
            ->orderBy('ai_results.tanggal_prediksi', 'asc')
            ->limit(3)
            ->get();

        $aiRekomendasi = $technology->concat($equipment);
        $totalAIRekomendasi = $aiRekomendasi->count();
        $aiRekomendasiMingguIni = $aiRekomendasi->where('tanggal_prediksi', '<=', now()->addWeek())->count();
        $aiHigh = $aiRekomendasi->where('prioritas', 'high')->count();
        $aiMedium = $aiRekomendasi->where('prioritas', 'medium')->count();
        $aiPercentage = $totalAIRekomendasi > 0
            ? min((($aiHigh * 2 + $aiMedium) / ($totalAIRekomendasi * 2)) * 100, 100)
            : 0;

        return response()->json([
            'totalAlat' => $totalAlat,
            'alatTechnology' => Alat::where('divisi', 'Technology')->orWhere('kategori', 'Technology')->count(),
            'alatEquipment' => Alat::where('divisi', 'Equipment')->orWhere('kategori', 'Equipment')->count(),
            'alatAktif' => $alatAktif,
            'alatStandby' => $alatMaintenance,
            'alatMaintenance' => $alatMaintenance,
            'alatRusak' => $alatRusak,
            'maintenanceSelesai' => $maintenanceSelesai,
            'maintenanceTarget' => $maintenanceTarget,
            'maintenancePercentage' => round($maintenancePercentage, 1),
            'totalAIRekomendasi' => $totalAIRekomendasi,
            'aiRekomendasiMingguIni' => $aiRekomendasiMingguIni,
            'aiPercentage' => round($aiPercentage, 1),
            'aiHigh' => $aiHigh,
            'aiMedium' => $aiMedium,
        ]);
    }
}
