<?php

use Illuminate\Http\Request;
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




/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::controller(ClienteController::class)->group(function () {
    Route::get('/clientes', 'get');
    Route::delete('/clientes/{id}', 'destroy');
});
Route::controller(MedidaController::class)->group(function () {
    Route::get('/medidas', 'get');
    Route::delete('/medidas/{id}', 'destroy');
});
Route::controller(ImpuestoController::class)->group(function () {
    Route::get('/impuestos', 'get');
    Route::delete('/impuestos/{id}', 'destroy');
});
Route::controller(CategoriaController::class)->group(function () {
    Route::get('/categorias', 'get');
    Route::delete('/categorias/{id}', 'destroy');
});
Route::controller(MarcaController::class)->group(function () {
    Route::get('/marcas', 'get');
    Route::delete('/marcas/{id}', 'destroy');
});

Route::controller(ProveedorController::class)->group(function () {
    Route::get('/proveedors', 'get');
    Route::delete('/proveedors/{id}', 'destroy');
});
Route::controller(CajaController::class)->group(function () {
    Route::get('/cajas', 'get');
    Route::delete('/cajas/{id}', 'destroy');
});
Route::controller(SubCategoriaController::class)->group(function () {
    Route::get('/subcategorias', 'get');
    Route::delete('/subcategorias/{id}', 'destroy');
});
Route::controller(MonedaController::class)->group(function () {
    Route::get('/monedas', 'get');
    Route::delete('/monedas/{id}', 'destroy');
});
Route::controller(ProductoController::class)->group(function () {
    Route::get('/productos', 'get');
    Route::delete('/productos/{id}', 'destroy');
    Route::get('/productos/{id}', 'showApi');
});
Route::controller(VentaController::class)->group(function () {
    Route::get('/ventas', 'get');
    Route::delete('/ventas/{id}', 'destroy');
});
Route::controller(CompraController::class)->group(function () {
    Route::get('/compras', 'get');
    Route::delete('/compras/{id}', 'destroy');
});

Route::controller(AperturaCierreCajaController::class)->group(function () {
    Route::get('/apertura_cierre_cajas', 'get');
    Route::delete('/apertura_cierre_cajas/{id}', 'destroy');
});
