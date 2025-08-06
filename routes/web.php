<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\HomeController::class, 'home'])
    ->name('home');

Route::get('about', [\App\Http\Controllers\HomeController::class, 'about'])
    ->name('about');

Route::get('products/index', [\App\Http\Controllers\ProductsController::class, 'index'])
    ->name('products.index');

Route::get('products/create', [\App\Http\Controllers\ProductsController::class, 'create'])
    ->name('products.create');

Route::get('products/{id}', [\App\Http\Controllers\ProductsController::class, 'view'])
    ->name('products.view')
    ->whereNumber('id');

Route::get('products/admin', [\App\Http\Controllers\ProductsController::class, 'admin'])
    ->name('products.admin')
    ->middleware('admin');

Route::get('products/admin', [\App\Http\Controllers\ProductsController::class, 'adminIndex'])
    ->name('products.admin')
    ->middleware('admin');

Route::get('products/publicar', [\App\Http\Controllers\ProductsController::class, 'create'])
    ->name('products.create')
    ->middleware('admin');

Route::post('products/publicar', [\App\Http\Controllers\ProductsController::class, 'store'])
    ->name('products.store')
    ->middleware('admin');

Route::get('products/{id}/eliminar', [\App\Http\Controllers\ProductsController::class, 'delete'])
    ->name('products.delete')
    ->whereNumber('id')
    ->middleware('admin');

Route::delete('products/{id}/eliminar', [\App\Http\Controllers\ProductsController::class, 'destroy'])
    ->name('products.destroy')
    ->whereNumber('id')
    ->middleware('admin');

Route::get('products/editar/{id}', [\App\Http\Controllers\ProductsController::class, 'edit'])
    ->name('products.edit')
    ->whereNumber('id')
    ->middleware('admin');

Route::put('products/editar/{id}', [\App\Http\Controllers\ProductsController::class, 'update'])
    ->name('products.update')
    ->whereNumber('id');

Route::get('iniciar-sesion', [\App\Http\Controllers\AuthController::class, 'login'])
    ->name('auth.login');

Route::post('iniciar-sesion', [\App\Http\Controllers\AuthController::class, 'authenticate'])
    ->name('auth.authenticate');

Route::get('crear-cuenta', [\App\Http\Controllers\UserController::class, 'signup'])
    ->name('user.signup');

Route::post('crear-cuenta', [\App\Http\Controllers\UserController::class, 'store'])
    ->name('user.store');

Route::get('users/admin', [\App\Http\Controllers\UserController::class, 'admin'])
    ->name('users.admin')
    ->middleware('admin');

Route::get('users/{id}', [\App\Http\Controllers\UserController::class, 'view'])
    ->name('users.view')
    ->whereNumber('id');

Route::get('users/editar/{id}', [\App\Http\Controllers\UserController::class, 'edit'])
    ->name('users.edit')
    ->whereNumber('id')
    ->middleware('admin');

Route::put('users/editar/{id}', [\App\Http\Controllers\UserController::class, 'update'])
    ->name('users.update')
    ->whereNumber('id');

Route::get('users/profile', [\App\Http\Controllers\UserController::class, 'editProfile'])
    ->name('users.profile')
    ->middleware('auth');

Route::put('users/profile/', [\App\Http\Controllers\UserController::class, 'updateProfile'])
    ->name('users.updateProfile');

Route::get('users/{id}/eliminar', [\App\Http\Controllers\UserController::class, 'delete'])
    ->name('users.delete')
    ->whereNumber('id')
    ->middleware('admin');

Route::delete('user/{id}/eliminar', [\App\Http\Controllers\UserController::class, 'destroy'])
    ->name('users.destroy')
    ->whereNumber('id')
    ->middleware('admin');

Route::post('cerrar-sesion', [\App\Http\Controllers\AuthController::class, 'logout'])
    ->name('auth.logout');

Route::get('/cart', [\App\Http\Controllers\CartController::class, 'index'])
    ->name('cart.index')
    ->middleware('auth');

Route::post('/cart/add/{productId}', [\App\Http\Controllers\CartController::class, 'add'])
    ->name('cart.add')
    ->middleware('auth');

Route::delete('/cart/remove/{productId}', [\App\Http\Controllers\CartController::class, 'remove'])
    ->name('cart.remove')
    ->middleware('auth');

Route::put('/cart/update/{productId}', [\App\Http\Controllers\CartController::class, 'update'])
    ->name('cart.update')
    ->middleware('auth');
