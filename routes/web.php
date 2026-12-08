<?php

use Illuminate\Support\Facades\Route;
use App\Models\Banner;
use App\Models\Servicio;
use App\Models\Paquete;
use App\Http\Controllers\PaqueteController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\CotizacionController;
use App\Http\Controllers\CotizacionAdminController;

Route::get('/', function () {
    $banners = Banner::query()
        ->where('activo', true)
        ->orderBy('orden')
        ->get();

    $servicios = Servicio::query()
        ->where('estado', 'activo')
        ->orderBy('nombre')
        ->get();

    $paquetes = Paquete::with('servicios')
        ->where('estado', 'activo')
        ->orderBy('precio')
        ->get();

    return view('landing', compact('banners', 'servicios', 'paquetes'));
})->name('landing');

Route::middleware(['auth', 'verified', 'role:admin,empleado'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::resource('categorias', CategoriaController::class);
    Route::resource('banners', BannerController::class);
    Route::resource('usuarios', UsuarioController::class);
    Route::resource('paquetes', PaqueteController::class);
});

Route::middleware(['auth', 'verified', 'role:admin,empleado'])->group(function () {
    Route::resource('clientes', ClienteController::class);
    Route::resource('servicios', ServicioController::class);
    Route::resource('equipos', EquipoController::class);
    Route::get('/admin/cotizaciones', [CotizacionAdminController::class, 'index'])->name('admin.cotizaciones.index');
    Route::get('/admin/cotizaciones/{cotizacion}', [CotizacionAdminController::class, 'show'])->name('admin.cotizaciones.show');
    Route::patch('/admin/cotizaciones/{cotizacion}/aprobar', [CotizacionAdminController::class, 'aprobar'])->name('admin.cotizaciones.aprobar');
    Route::patch('/admin/cotizaciones/{cotizacion}/rechazar', [CotizacionAdminController::class, 'rechazar'])->name('admin.cotizaciones.rechazar');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/cotizaciones', [CotizacionController::class, 'store'])->name('cotizaciones.store');
});

Route::get('/redes-sociales', function () {
    return response()->file(public_path('perfiles-redes-alden-paz.html'));
})->name('redes-sociales');

require __DIR__.'/auth.php';
