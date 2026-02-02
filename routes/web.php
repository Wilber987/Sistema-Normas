<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\CompraController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->prefix('dashboard')->group(function () {

    Route::get('catalogo', [DocumentoController::class, 'catalogo'])
        ->name('catalogo');

    Route::get('compras/{id}', [CompraController::class, 'comprar'])
        ->name('dashboard.compras');

    Route::post('compras/{id}', [CompraController::class, 'enviarPago'])
        ->name('enviar-pago');

    Route::get('documento/{id}', [DocumentoController::class, 'ver'])
        ->name('dashboard.documento');

    Route::get('mis-documentos', [DocumentoController::class, 'misDocumentos'])
        ->name('dashboard.mis-documentos');

    Route::get('historial-pagos', [CompraController::class, 'historial'])
        ->name('dashboard.historial-pagos');


    Route::view('perfil', 'dashboard.perfil')
        ->name('dashboard.perfil');

    Route::get('inicio', [DocumentoController::class, 'inicio'])
        ->name('dashboard.inicio');

    Route::post('admin/usuarios/{id}/baja',
    [DocumentoController::class, 'darDeBajaUsuario'])
    ->name('admin.usuarios.baja');

    Route::post('admin/documentos', [DocumentoController::class, 'store'])
        ->name('admin.documentos.store');

    Route::post('admin/pagos/{id}/aprobar', [CompraController::class, 'aprobar'])
        ->name('admin.pagos.aprobar');

    Route::post('admin/pagos/{id}/rechazar', [CompraController::class, 'rechazar'])
        ->name('admin.pagos.rechazar');
});

require __DIR__.'/settings.php';
