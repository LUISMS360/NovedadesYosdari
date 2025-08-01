<?php

use App\Http\Controllers\AdminsController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\DetallePedidoController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {return view('index');})->name('/');

//Rutas inicio sesion
Route::middleware(['guest.cliente'])->group(function(){
    Route::get('/form/login',[UserController::class,'loginForm'])->name('user.login.form');
    Route::post('/login',[UserController::class,'login'])->name('user.login');
    Route::get('form/register',[UserController::class,'registerForm'])->name('user.register.form');
    Route::post('/register',[UserController::class,'register'])->name('user.register');    
});
Route::post('/logout', [UserController::class, 'logout'])
    ->middleware('auth:clientes')
    ->name('logout');


//Ruta de categoria
Route::get('/categorias',[CategoriaController::class,'index'])->name('categorias.index');
Route::get('/categorias/{categoria?}',[ProductoController::class,'index'])->name('productos.index');
Route::get('/categorias/producto/{id}',[ProductoController::class,'show'])->name('producto.show');

//Ruta de Carrito
Route::post('/carrito/agregar',[CarritoController::class,'agregar'])->name('carrito.agregar');
Route::get('/carrito',[CarritoController::class,'obtenerCarrito'])->name('carrito.obtener');


//Ruta para porductos
Route::get('/buscar', [ProductoController::class, 'buscar'])->name('buscar');



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
