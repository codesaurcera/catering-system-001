<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckAuthUser;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GeneralController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [GeneralController::class, 'index'])->name('welcome');
Route::get('/home', [GeneralController::class, 'home'])->name('home');

Route::middleware([CheckAuthUser::class])->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPost']);
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerPost']);
});

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [GeneralController::class, 'index'])->name('dashboard');
    Route::get('/categories', [GeneralController::class, 'categories'])->name('categories');
    Route::get('/products', [GeneralController::class, 'products'])->name('products');
    Route::get('/menu', [GeneralController::class, 'menu'])->name('menu');
    Route::get('/cart', [GeneralController::class, 'cart'])->name('cart');
    Route::get('/orders', [GeneralController::class, 'orders'])->name('orders');
    Route::get('/my-orders', [GeneralController::class, 'myOrders'])->name('my-orders');
    Route::get('/users', [GeneralController::class, 'users'])->name('users');
    Route::get('/checkout', [GeneralController::class, 'checkout'])->name('checkout');
});

Route::prefix('html-function')->group(function(){
  Route::get('{id}', [GeneralController::class, 'htmlFunctions'])->name('html-functions');
});
Route::prefix('crud-function')->group(function(){
  Route::post('{id}', [GeneralController::class, 'crudFunctions'])->name('crud-functions'); 
});
Route::prefix('data-function')->group(function(){
  Route::get('{id}', [GeneralController::class, 'dataFunctions'])->name('data-functions'); 
  Route::post('{id}', [GeneralController::class, 'dataFunctions'])->name('post-data-functions'); 
});
Route::prefix('home-function')->group(function(){
  Route::post('{id}', [GeneralController::class, 'homeFunctions'])->name('home-functions');
});


