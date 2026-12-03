<?php

use App\Http\Controllers\Admin\EspacioController;
use App\Http\Controllers\Admin\HorarioController;
use App\Http\Controllers\Admin\ReservaController as AdminReservaController;
use App\Http\Controllers\Admin\TipoEspacioController;
use App\Http\Controllers\Admin\UbicacionController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');
Route::get('catalogo/buscar', [CatalogoController::class, 'buscar'])->name('catalogo.buscar');
Route::get('catalogo/{espacio}', [CatalogoController::class, 'show'])->name('catalogo.show');

require __DIR__.'/settings.php';

Route::middleware(['auth'])->group(function () {
    Route::get('reservas', [ReservaController::class, 'index'])->name('reservas.index');
    Route::get('reservas/crear/{espacio}', [ReservaController::class, 'create'])->name('reservas.create');
    Route::post('reservas/crear/{espacio}', [ReservaController::class, 'store'])->name('reservas.store');
    Route::get('reservas/{reserva}/resumen', [ReservaController::class, 'resumen'])->name('reservas.resumen');
    Route::post('reservas/{reserva}/pagar', [ReservaController::class, 'pagar'])->name('reservas.pagar');
    Route::post('reservas/{reserva}/cancelar', [ReservaController::class, 'cancelar'])->name('reservas.cancelar');
    Route::get('pagos', [PagoController::class, 'index'])->name('pagos.index');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('espacios', EspacioController::class);
    Route::resource('ubicaciones', UbicacionController::class);
    Route::resource('tipos-espacio', TipoEspacioController::class);

    Route::get('horarios', [HorarioController::class, 'index'])->name('horarios.index');
    Route::get('admin/reservas', [AdminReservaController::class, 'index'])->name('admin.reservas.index');
    Route::post('pagos/{pago}/aprobar', [PagoController::class, 'aprobar'])->name('pagos.aprobar');
});
