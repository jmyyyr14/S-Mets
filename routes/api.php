<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AIDatasetController;

// =====================
// 🔥 AI CORE API
// =====================
Route::get('/ai/dataset', [AIDatasetController::class, 'index']);
Route::get('/ai/analisa/{id}', [AIDatasetController::class, 'analisa']);

// =====================
// 🔥 CHAT AI
// =====================


// =====================
// 🔥 SCHEDULE (FIX)
// =====================
Route::get('/ai/schedule', [AIDatasetController::class, 'getSchedule']);
Route::post('/ai/schedule', [AIDatasetController::class, 'generateSchedule']);

// =====================
// 🔥 UPLOAD DATASET
// =====================
Route::post('/ai/upload', [AIDatasetController::class, 'upload']);

Route::post('/ai/chat', [AIDatasetController::class, 'chat']);
Route::post('/ai/chat/save', [AIDatasetController::class, 'saveSession']);
Route::get('/ai/chat/sessions', [AIDatasetController::class, 'getSessions']);
Route::get('/ai/chat/session/{sessionId}', [AIDatasetController::class, 'getSessionMessages']);
Route::delete('/ai/chat/session/{sessionId}', [AIDatasetController::class, 'deleteSession']);
Route::post('/ai/catat-maintenance', [AIDatasetController::class, 'catatMaintenance']);
