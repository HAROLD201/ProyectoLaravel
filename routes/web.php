<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\DetallePedidoController;
use App\Models\Banner;

Route::resource('categorias', CategoriaController::class);
Route::resource('productos', ProductoController::class);
Route::resource('banners', BannerController::class);
Route::resource('clientes', ClienteController::class);
Route::resource('pedidos', PedidoController::class);
Route::resource('detalle_pedidos', DetallePedidoController::class);
Route::get('/', function () {
    $banners = Banner::query()
        ->where('activo', true)
        ->orderBy('orden')
        ->get();

    return view('landing', compact('banners'));
})->name('landing');
