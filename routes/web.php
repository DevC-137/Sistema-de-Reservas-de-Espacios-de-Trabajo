<?php

use App\Http\Controllers\Admin\EspacioController;
use App\Http\Controllers\Admin\HorarioController;
use App\Http\Controllers\Admin\ReservaController as AdminReservaController;
use App\Http\Controllers\Admin\TipoEspacioController;
use App\Http\Controllers\Admin\UbicacionController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\ReservaController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

Route::resource('espacios', EspacioController::class);
Route::resource('ubicaciones', UbicacionController::class);
Route::resource('tipos-espacio', TipoEspacioController::class);

Route::get('catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');
Route::get('reservas', [ReservaController::class, 'index'])->name('reservas.index');
Route::get('pagos', [PagoController::class, 'index'])->name('pagos.index');
Route::get('horarios', [HorarioController::class, 'index'])->name('horarios.index');
Route::get('admin/reservas', [AdminReservaController::class, 'index'])->name('admin.reservas.index');
