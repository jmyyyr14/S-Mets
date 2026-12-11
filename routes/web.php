<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\KerusakanController;
use App\Http\Controllers\API\AIDatasetController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// =====================
// 🔥 REDIRECT AWAL
// =====================
Route::get('/', function () {
    return redirect()->route('login');
});

// =====================
// 🔥 AI ROUTES (LOKAL OLLAMA)
// =====================
Route::middleware('auth')->group(function () {

    // AI MAIN PAGE (langsung generate schedule)
    Route::get('/ai-maintenance', function () {
        $activeDivisi = session('active_divisi', 'all');
        $alatQuery = \App\Models\Alat::query();
        if ($activeDivisi !== 'all') {
            $alatQuery->where(function ($q) use ($activeDivisi) {
                $q->where('divisi', $activeDivisi)->orWhere('kategori', $activeDivisi);
            });
        }
        $totalAlat = $alatQuery->count();
        return view('ai.index', compact('totalAlat', 'activeDivisi'));
    })->name('ai.index');

    // Global Division Switcher
    Route::post('/session/divisi', function (\Illuminate\Http\Request $request) {
        $divisi = $request->input('divisi', 'all');
        if (!in_array($divisi, ['all', 'Technology', 'Equipment'], true)) {
            $divisi = 'all';
        }
        session(['active_divisi' => $divisi]);
        return back();
    })->name('session.divisi');

    Route::get('/maintenance/export-pdf', [MaintenanceController::class, 'exportPdf'])->name('maintenance.export-pdf');
    Route::get('/kerusakan/export-pdf', [KerusakanController::class, 'exportPdf'])->name('kerusakan.export-pdf');
    // Upload dataset excel
    Route::post('/ai/upload', [AIDatasetController::class, 'upload'])->name('ai.upload');

    // Generate jadwal maintenance
    Route::get('/ai/schedule', [AIDatasetController::class, 'generateSchedule'])->name('ai.schedule');

    // Chat AI page (blade)
    Route::get('/ai/chat', function () {
        return view('ai.chat');
    })->name('ai.chat');

    // Chat API
    Route::post('/api/ai/chat', [AIDatasetController::class, 'chat'])->name('api.ai.chat');
});

// =====================
// 🔥 DASHBOARD - PAKAI CONTROLLER!
// =====================
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// Route untuk auto-refresh stats
Route::get('/dashboard/stats', [DashboardController::class, 'getStats'])
    ->middleware(['auth'])
    ->name('dashboard.stats');

// =====================
// 🔥 AUTH PROTECTED
// =====================
Route::middleware('auth')->group(function () {

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::put('/profile/password', [ProfileController::class, 'passwordUpdate'])->name('profile.password.update');

    // =====================
    // 🔥 MASTER DATA
    // =====================

    // ALAT
    Route::resource('alat', AlatController::class);

    // 🔥 TAMBAHAN IMPORT EXCEL
    Route::post('/alat/import', [AlatController::class, 'import'])->name('alat.import');

    // MAINTENANCE
    Route::resource('maintenance', MaintenanceController::class);

    // KERUSAKAN
    Route::resource('kerusakan', KerusakanController::class);
});

// =====================
// 🔥 AUTH ROUTES (BREEZE)
// =====================
require __DIR__ . '/auth.php';
