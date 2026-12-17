<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\FrontController;
use App\Http\Controllers\Admin\AjustesController;
use App\Http\Controllers\Admin\PaginasController;
use App\Http\Controllers\Admin\ServiciosController;
use App\Http\Controllers\Admin\PromocionesController;
use App\Http\Controllers\Admin\GaleriaController;
use App\Http\Controllers\Admin\ZonasController;
use App\Http\Controllers\Admin\PaquetesController;

//auth
Auth::routes();
Route::group(['prefix' => 'admin','middleware' => 'auth'], function () {
    Route::resource('/ajustes', AjustesController::class);
    Route::resource('/paginas', PaginasController::class);
    Route::resource('/servicios', ServiciosController::class);
    Route::resource('/promociones', PromocionesController::class);
    Route::resource('/galeria', GaleriaController::class);
    Route::resource('/zonas', ZonasController::class)->except('show');
    Route::resource('/paquetes', PaquetesController::class)->except('show');
});
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/admin/ajustes', [AjustesController::class, 'index'])->name('admin.ajustes');
Route::get('/admin/servicios', [ServiciosController::class, 'index'])->name('admin.servicios');
Route::get('/admin/galeria', [GaleriaController::class, 'index'])->name('admin.galeria');

//public 
//Route::get('/', function () { return view('welcome');});
Route::get('/', [FrontController::class, 'index'])->name('inicio');
Route::get('/nosotros', [FrontController::class, 'nosotros'])->name('nosotros');
Route::get('/servicios', [FrontController::class, 'servicios'])->name('servicios');
Route::get('/planes', [FrontController::class, 'planes'])->name('planes');
Route::get('/planes/{slug}', [FrontController::class, 'zonaPlanes'])->name('planes.zona');
Route::get('/contratar', [FrontController::class, 'contratar'])->name('contratar');
Route::get('/servicios/{servicio:slug}', [FrontController::class, 'servicio']);

Route::get('/promociones', [FrontController::class, 'promociones']);
Route::get('/promociones/{promocion:slug}', [FrontController::class, 'promocion']);

Route::get('/contacto', [FrontController::class, 'contacto'])->name('contacto');

Route::get('/galeria', [FrontController::class, 'galeria'])->name('galeria');
