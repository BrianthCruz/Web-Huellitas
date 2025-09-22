<?php

use Illuminate\Support\Facades\Route;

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
    return view('sitio.pages.inicio');
});
Route::group(['prefix'=>'sitio'],function (){
    Route::get('/inicio',[App\Http\Controllers\SitioController::class, 'inicio'])->name('sitio.inicio');
    Route::get('/acerca',[App\Http\Controllers\SitioController::class, 'acerca'])->name('sitio.acerca');
    Route::get('/producto',[App\Http\Controllers\SitioController::class, 'productos'])->name('sitio.producto');
    Route::get('/servicios',[App\Http\Controllers\SitioController::class, 'servicios'])->name('sitio.servicios');
    Route::get('/promociones',[App\Http\Controllers\SitioController::class, 'promociones'])->name('sitio.promociones');
    Route::get('/contacto',[App\Http\Controllers\SitioController::class, 'contacto'])->name('sitio.contacto');
    Route::post('/sendmessages',[App\Http\Controllers\SitioController::class, 'sendmessages'])->name('sendmessages');
});
Route::group(['middleware'=>['auth']], function(){
    Route::group(['prefix'=>'usuarios'], function (){
        Route::get('/index',[App\Http\Controllers\UsuariosController::class, 'index'])->name('user.index');
        Route::get('/show/{id}',[App\Http\Controllers\UsuariosController::class, 'show'])->name('user.show');
        Route::get('/create',[App\Http\Controllers\UsuariosController::class, 'create'])->name('user.create');
        Route::post('/store', [App\Http\Controllers\UsuariosController::class, 'store'])->name('user.store');
        Route::get('/edit/{id}',[App\Http\Controllers\UsuariosController::class, 'edit'])->name('user.edit');
        Route::put('/{id}',[App\Http\Controllers\UsuariosController::class, 'update'])->name('user.update');
        Route::get('/delete/{id}',[App\Http\Controllers\UsuariosController::class, 'delete'])->name('user.delete');
        Route::delete('/destroy/{id}',[App\Http\Controllers\UsuariosController::class, 'destroy'])->name('user.destroy');
    });

Route::group(['prefix'=>'clientes'], function (){
    Route::get('/index',[App\Http\Controllers\ClienteController::class, 'index'])->name('cliente.index');
    Route::get('/show/{id}',[App\Http\Controllers\ClienteController::class, 'show'])->name('cliente.show');
    Route::get('/create',[App\Http\Controllers\ClienteController::class, 'create'])->name('cliente.create');
    Route::get('/configuracion',[App\Http\Controllers\ClienteController::class, 'configuracion'])->name('cliente.configuracion');
    Route::post('/store', [App\Http\Controllers\ClienteController::class, 'store'])->name('cliente.store');
    Route::get('/edit/{id}',[App\Http\Controllers\ClienteController::class, 'edit'])->name('cliente.edit');
    Route::put('/{id}',[App\Http\Controllers\ClienteController::class, 'update'])->name('cliente.update');
    Route::get('/delete/{id}',[App\Http\Controllers\ClienteController::class, 'delete'])->name('cliente.delete');
    Route::delete('/destroy/{id}',[App\Http\Controllers\ClienteController::class, 'destroy'])->name('cliente.destroy');
});

    Route::group(['prefix'=>'proveedor'], function (){
        Route::get('/index',[App\Http\Controllers\ProveedorController::class, 'index'])->name('proveedor.index');
        Route::get('/show/{id}',[App\Http\Controllers\ProveedorController::class, 'show'])->name('proveedor.show');
        Route::get('/create',[App\Http\Controllers\ProveedorController::class, 'create'])->name('proveedor.create');
        Route::post('/store', [App\Http\Controllers\ProveedorController::class, 'store'])->name('proveedor.store');
        Route::get('/edit/{id}',[App\Http\Controllers\ProveedorController::class, 'edit'])->name('proveedor.edit');
        Route::put('/{id}',[App\Http\Controllers\ProveedorController::class, 'update'])->name('proveedor.update');
        Route::get('/delete/{id}',[App\Http\Controllers\ProveedorController::class, 'delete'])->name('proveedor.delete');
        Route::delete('/destroy/{id}',[App\Http\Controllers\ProveedorController::class, 'destroy'])->name('proveedor.destroy');
    });

    Route::group(['prefix'=>'categoria'], function (){
        Route::get('/index',[App\Http\Controllers\CategoriaController::class, 'index'])->name('categoria.index');
        Route::get('/show/{id}',[App\Http\Controllers\CategoriaController::class, 'show'])->name('categoria.show');
        Route::get('/create',[App\Http\Controllers\CategoriaController::class, 'create'])->name('categoria.create');
        Route::post('/store', [App\Http\Controllers\CategoriaController::class, 'store'])->name('categoria.store');
        Route::get('/edit/{id}',[App\Http\Controllers\CategoriaController::class, 'edit'])->name('categoria.edit');
        Route::put('/{id}',[App\Http\Controllers\CategoriaController::class, 'update'])->name('categoria.update');
        Route::get('/delete/{id}',[App\Http\Controllers\CategoriaController::class, 'delete'])->name('categoria.delete');
        Route::delete('/destroy/{id}',[App\Http\Controllers\CategoriaController::class, 'destroy'])->name('categoria.destroy');
    });


    Route::group(['prefix'=>'estatus'], function (){
        Route::get('/index',[App\Http\Controllers\EstatusController::class, 'index'])->name('estatus.index');
        Route::get('/show/{id}',[App\Http\Controllers\EstatusController::class, 'show'])->name('estatus.show');
        Route::get('/create',[App\Http\Controllers\EstatusController::class, 'create'])->name('estatus.create');
        Route::post('/store', [App\Http\Controllers\EstatusController::class, 'store'])->name('estatus.store');
        Route::get('/edit/{id}',[App\Http\Controllers\EstatusController::class, 'edit'])->name('estatus.edit');
        Route::put('/{id}',[App\Http\Controllers\EstatusController::class, 'update'])->name('estatus.update');
        Route::get('/delete/{id}',[App\Http\Controllers\EstatusController::class, 'delete'])->name('estatus.delete');
        Route::delete('/destroy/{id}',[App\Http\Controllers\EstatusController::class, 'destroy'])->name('estatus.destroy');
    });

    Route::group(['prefix'=>'producto'], function (){
        Route::get('/index',[App\Http\Controllers\ProductoController::class, 'index'])->name('producto.index');
        Route::get('/show/{id}',[App\Http\Controllers\ProductoController::class, 'show'])->name('producto.show');
        Route::get('/create',[App\Http\Controllers\ProductoController::class, 'create'])->name('producto.create');
        Route::post('/store', [App\Http\Controllers\ProductoController::class, 'store'])->name('producto.store');
        Route::get('/edit/{id}',[App\Http\Controllers\ProductoController::class, 'edit'])->name('producto.edit');
        Route::put('/{id}',[App\Http\Controllers\ProductoController::class, 'update'])->name('producto.update');
        Route::get('/delete/{id}',[App\Http\Controllers\ProductoController::class, 'delete'])->name('producto.delete');
        Route::delete('/destroy/{id}',[App\Http\Controllers\ProductoController::class, 'destroy'])->name('producto.destroy');
    });

    Route::group(['prefix'=>'mensajes'], function() {
        Route::get('/index', [App\Http\Controllers\MensajeController::class, 'index'])->name('mns.index');
        Route::get('/show/{id}', [App\Http\Controllers\MensajeController::class, 'show'])->name('mns.show');
    });
    Route::group(['prefix' => 'marca'], function (){
        Route::get('/index',[App\Http\Controllers\MarcaController::class, 'index'])->name('marca.index');
        Route::get('/show/{id}',[App\Http\Controllers\MarcaController::class, 'show'])->name('marca.show');
        Route::get('/create', [App\Http\Controllers\MarcaController::class, 'create'])->name('marca.create');
        Route::get('/edit/{id}', [App\Http\Controllers\MarcaController::class, 'edit'])->name('marca.edit');
        Route::put('/{id}',[App\Http\Controllers\MarcaController::class, 'update'])->name('marca.update');
        Route::post('/store',[App\Http\Controllers\MarcaController::class, 'store'])->name('marca.store');
        Route::get('/delete/{id}',[App\Http\Controllers\MarcaController::class, 'delete'])->name('marca.delete');
        Route::delete('/destroy/{id}',[App\Http\Controllers\MarcaController::class, 'destroy'])->name('marca.destroy');
    });

    Route::group(['prefix'=>'carrito'], function (){
        Route::get('/index', [App\Http\Controllers\CarritoController::class, 'index'])->name('carrito.index');
        Route::get('/show/{id}', [App\Http\Controllers\CarritoController::class, 'show'])->name('carrito.show');
        Route::post('/add',[App\Http\Controllers\CarritoController::class, 'add'])->name('carrito.add');
        Route::get('/showdata',[App\Http\Controllers\CarritoController::class, 'showdata'])->name('carrito.showdata');
        Route::get('/historial',[App\Http\Controllers\CarritoController::class, 'historial'])->name('carrito.historial');
        Route::post('/buy',[App\Http\Controllers\CarritoController::class, 'buy'])->name('carrito.buy');
    });

});
Route::group(['middleware' => 'prevent-back-history'],function(){

    Auth::routes();

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

});


