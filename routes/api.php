<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PentestController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Pentest API Routes - Require Authentication + Web middleware for CSRF
Route::middleware(['web', 'auth'])->prefix('pentest')->group(function () {
    // Main CRUD operations
    Route::get('/', [PentestController::class, 'index'])->name('api.pentest.index');
    Route::post('/', [PentestController::class, 'store'])->name('api.pentest.store');
    Route::get('/{id}', [PentestController::class, 'show'])->name('api.pentest.show');
    Route::put('/{id}', [PentestController::class, 'update'])->name('api.pentest.update');
    Route::patch('/{id}', [PentestController::class, 'update'])->name('api.pentest.patch');
    Route::delete('/{id}', [PentestController::class, 'destroy'])->name('api.pentest.destroy');
    
    // Additional actions
    Route::post('/{id}/cancel', [PentestController::class, 'cancel'])->name('api.pentest.cancel');
});

// Health check endpoint
Route::get('/health', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API is working correctly',
        'timestamp' => now()->toISOString(),
        'endpoints' => [
            'GET /api/pentest' => 'List all pentest requests',
            'POST /api/pentest' => 'Create new pentest request',
            'GET /api/pentest/{id}' => 'Get specific pentest request',
            'PUT/PATCH /api/pentest/{id}' => 'Update pentest request',
            'DELETE /api/pentest/{id}' => 'Delete pentest request',
            'PATCH /api/pentest/{id}/cancel' => 'Cancel pentest request',
        ]
    ]);
})->name('api.health');