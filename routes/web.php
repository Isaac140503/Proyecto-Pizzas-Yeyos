<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sitio publico: inicio, menu y busqueda
|--------------------------------------------------------------------------
*/
Route::get('/', [MenuController::class, 'home'])->name('inicio');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{product}', [MenuController::class, 'show'])->name('menu.show');

/*
|--------------------------------------------------------------------------
| Carrito, pedido y pago
|--------------------------------------------------------------------------
*/
Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrito/agregar/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/carrito/{key}', [CartController::class, 'update'])->where('key', '[0-9]+-[a-z]+')->name('cart.update');
Route::delete('/carrito/{key}', [CartController::class, 'destroy'])->where('key', '[0-9]+-[a-z]+')->name('cart.destroy');
Route::delete('/carrito', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/pedir', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/pedir', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');

Route::get('/pedido/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::get('/pedido/{order}/ticket', [OrderController::class, 'ticket'])->name('orders.ticket');
Route::post('/pedido/{order}/pagar', [CheckoutController::class, 'pay'])->middleware('throttle:10,1')->name('checkout.pay');
Route::get('/pedido/{order}/pago-completado', [CheckoutController::class, 'stripeReturn'])->name('checkout.return');

/*
|--------------------------------------------------------------------------
| Cuenta de cliente
|--------------------------------------------------------------------------
*/
Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->middleware('auth')->name('home');
Route::get('/mis-pedidos', [OrderController::class, 'mine'])->middleware('auth')->name('orders.mine');

/*
|--------------------------------------------------------------------------
| Panel de administracion (solo usuarios con is_admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', EnsureUserIsAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/pedidos', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/pedidos/exportar', [AdminOrderController::class, 'export'])->name('orders.export');
        Route::get('/pedidos/{order:id}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/pedidos/{order:id}', [AdminOrderController::class, 'update'])->name('orders.update');

        Route::get('/productos', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/productos/crear', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/productos', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/productos/{product:id}/editar', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::put('/productos/{product:id}', [AdminProductController::class, 'update'])->name('products.update');
        Route::patch('/productos/{product:id}/visible', [AdminProductController::class, 'toggle'])->name('products.toggle');
        Route::delete('/productos/{product:id}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    });
