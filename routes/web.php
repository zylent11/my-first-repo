<?php

use App\Http\Controllers\Admin\AdminAuthorController;
use App\Http\Controllers\Admin\AdminCategoriesController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminBookController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductsController;
use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('all', ['categories' => Category::all(), 'books' => Book::all()]);
//});

Route::get('/products', [ProductsController::class, 'index'])
    ->name('products.index');

Route::get('/products/{book}', [ProductsController::class, 'show'])
    ->name('products.show');

// this below is when it have javascript for not loading the page when requesting category
Route::get('/products/filter', [ProductsController::class, 'filter'])
    ->name('products.filter');

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    Route::resource('books', AdminBookController::class)->names('books');
    Route::resource('authors', AdminAuthorController::class)->names('authors');
    Route::resource('categories', AdminCategoriesController::class)->names('categories');

});

//Route::middleware(['auth', 'admin'])
//    ->prefix('admin')
//    ->group(function () {
//
//        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
//
//        Route::resource('books', AdminBookController::class);
//    });

