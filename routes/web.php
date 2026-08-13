<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductsController;
use App\Http\Middleware\PreventBackHistory;
use Illuminate\Support\Facades\Route;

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

Route::middleware(['auth','role:admin'])->group(function () {
    Route::get('/dashboardShow', [AuthController::class, 'dashboardShow'])->name('dashboardShow');
    Route::get('/logout', [AuthController::class, 'logOut'])->name('auth.logout');
    Route::get('/products', [ProductsController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductsController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductsController::class, 'store'])->name('products.store');
    Route::get('/products/{products}/edit', [ProductsController::class, 'edit'])->name('products.edit');
    Route::put('/products/{products}', [ProductsController::class, 'update'])->name('products.update');
    Route::delete('/products/{products}', [ProductsController::class, 'destroy'])->name('products.destroy');
});

Route::middleware('guest')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::get('/login', [AuthController::class, 'loginShow'])->name('login');
    Route::get('/register', [AuthController::class, 'registerShow'])->name('register');
});
Route::get('/', function () {
    return view('create');
});
