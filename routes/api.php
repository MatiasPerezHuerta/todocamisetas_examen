<?php

use App\Http\Controllers\AdministracionController;
use App\Http\Controllers\CamisetaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\TallaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'service' => 'TodoCamisetas API',
        'message' => 'API RESTful disponible. Usa los enlaces para navegar los recursos.',
        'links' => [
            'dashboard' => url('/'),
            'documentation' => url('/api/documentation'),
            'openapi' => url('/swagger.yaml'),
            'health' => url('/api/health'),
            'camisetas' => url('/api/camisetas'),
            'clientes' => url('/api/clientes'),
            'tallas' => url('/api/tallas'),
            'estadisticas' => url('/api/admin/estadisticas'),
        ],
    ]);
})->middleware('throttle:60,1');

Route::get('/health', HealthController::class)->middleware('throttle:60,1');

Route::apiResource('camisetas', CamisetaController::class)->middleware('throttle:60,1');
Route::get('camisetas/{camiseta}/precio-final', [CamisetaController::class, 'precioFinal'])->middleware('throttle:60,1');
Route::get('camisetas/{camiseta}/tallas', [CamisetaController::class, 'listarTallas'])->middleware('throttle:60,1');
Route::patch('camisetas/{camiseta}/tallas', [CamisetaController::class, 'sincronizarTallas'])->middleware('throttle:60,1');

Route::apiResource('clientes', ClienteController::class)->middleware('throttle:60,1');
Route::get('clientes/{cliente}/camisetas', [ClienteController::class, 'camisetas'])->middleware('throttle:60,1');
Route::patch('clientes/{cliente}/camisetas', [ClienteController::class, 'sincronizarCamisetas'])->middleware('throttle:60,1');

Route::apiResource('tallas', TallaController::class)->middleware('throttle:60,1');

Route::prefix('admin')->middleware('throttle:60,1')->group(function () {
    Route::get('estadisticas', [AdministracionController::class, 'estadisticas']);
});
