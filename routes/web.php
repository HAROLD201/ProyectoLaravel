<?php

use Illuminate\Support\Facades\Route;
use App\Models\Banner;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\DetallePedidoController;
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    $banners = Banner::query()
        ->where('activo', true)
        ->orderBy('orden')
        ->get();

    return view('landing', compact('banners'));
})->name('landing');

Route::middleware(['auth', 'verified', 'role:admin,empleado'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::resource('categorias', CategoriaController::class);
    Route::resource('productos', ProductoController::class);
    Route::resource('banners', BannerController::class);
    Route::resource('usuarios', UsuarioController::class);
});

Route::middleware(['auth', 'verified', 'role:admin,empleado'])->group(function () {
    Route::resource('clientes', ClienteController::class);
    Route::resource('pedidos', PedidoController::class);
    Route::resource('detalle_pedidos', DetallePedidoController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
