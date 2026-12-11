<?php

namespace App\Providers;

use App\Models\Alat;
use App\Models\Kerusakan;
use App\Models\Maintenance;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.afc');

        View::composer(['layouts.navbar', 'layouts.sidebar'], function ($view) {
            $activeDivisi = session('active_divisi', 'all');
            $notifItems = collect();
            $sidebarCounts = [
                'totalAlat' => 0,
                'alatRusak' => 0,
                'maintCount' => 0,
                'kerusakanOpen' => 0,
                'aiPriority' => 0,
            ];

            try {
                if (Schema::hasTable('alats')) {
                    $alatBase = Alat::query();
                    if ($activeDivisi !== 'all') {
                        $alatBase->where(function ($q) use ($activeDivisi) {
                            $q->where('divisi', $activeDivisi)->orWhere('kategori', $activeDivisi);
                        });
                    }
                    $sidebarCounts['totalAlat'] = (clone $alatBase)->count();
                    $sidebarCounts['alatRusak'] = (clone $alatBase)->where('status', 'rusak')->count();

                    $rusakAlats = (clone $alatBase)->where('status', 'rusak')->latest('updated_at')->limit(4)->get();
                    foreach ($rusakAlats as $alat) {
                        $notifItems->push([
                            'id' => 'rusak-' . $alat->id,
                            'type' => 'danger',
                            'title' => $alat->nama_alat . ' berstatus rusak',
                            'meta' => ($alat->divisi ?: $alat->kategori) . ' · ' . $alat->lokasi,
                            'url' => route('alat.show', $alat->id),
                        ]);
                    }
                }

                if (Schema::hasTable('maintenances')) {
                    $sidebarCounts['maintCount'] = Maintenance::count();
                }

                if (Schema::hasTable('kerusakans')) {
                    $sidebarCounts['kerusakanOpen'] = Kerusakan::where('status', '!=', 'selesai')->count();
                }

                if (Schema::hasTable('ai_results') && Schema::hasTable('alats')) {
                    $aiQuery = DB::table('ai_results')
                        ->join('alats', 'alats.id', '=', 'ai_results.alat_id')
                        ->select('alats.id as alat_id', 'alats.nama_alat', 'ai_results.status', 'ai_results.tanggal_prediksi')
                        ->whereIn('ai_results.status', ['critical', 'warning']);

                    if ($activeDivisi !== 'all') {
                        $aiQuery->where(function ($q) use ($activeDivisi) {
                            $q->where('alats.divisi', $activeDivisi)->orWhere('alats.kategori', $activeDivisi);
                        });
                    }

                    $sidebarCounts['aiPriority'] = (clone $aiQuery)->count();
                    $aiRows = $aiQuery->orderBy('ai_results.tanggal_prediksi', 'asc')->limit(4)->get();
                    foreach ($aiRows as $row) {
                        $notifItems->push([
                            'id' => 'ai-' . $row->alat_id,
                            'type' => $row->status === 'critical' ? 'danger' : 'warning',
                            'title' => 'Jadwal AI: ' . $row->nama_alat,
                            'meta' => 'Prediksi ' . \Carbon\Carbon::parse($row->tanggal_prediksi)->format('d M Y'),
                            'url' => route('maintenance.create', ['alat_id' => $row->alat_id]),
                        ]);
                    }
                }
            } catch (\Throwable $e) {
                $notifItems = collect();
            }

            $view->with([
                'activeDivisi' => $activeDivisi,
                'notifItems' => $notifItems,
                'notifCount' => $notifItems->count(),
                'sidebarCounts' => $sidebarCounts,
            ]);
        });
    }
}
