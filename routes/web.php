<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\MedidaController;
use App\Http\Controllers\ImpuestoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\SubCategoriaController;
use App\Http\Controllers\MonedaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\AperturaCierreCajaController;
use Illuminate\Support\Facades\Auth;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes(['register' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::resources([

    'clientes' => ClienteController::class,
    'medidas' => MedidaController::class,
    'impuestos' => ImpuestoController::class,
    'categorias' => CategoriaController::class,
    'marcas' => MarcaController::class,
    'proveedors' => ProveedorController::class,
    'cajas' => CajaController::class,
    'subcategorias' => SubCategoriaController::class,
    'monedas' => MonedaController::class,
    'productos' => ProductoController::class,
    'ventas' => VentaController::class,
    'compras' => CompraController::class,
    'apertura_cierre_cajas' => AperturaCierreCajaController::class,
]);
