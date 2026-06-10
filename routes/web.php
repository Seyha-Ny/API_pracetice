<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// Route::get('/user', function () {
//     return view('user');
// });
// Route::get('/customers', function () {
//     return ;
// });

Route::get('/users', [UserController::class, 'index'])
    ->name('users.index');
Route::get('/customers', [CustomerController::class, 'index'])
    ->name('customers.index');
Route::get('/users/{id}', [UserController::class, 'show'])
    ->name('users.show')
    ->where('id', '[0-9]+');
Route::get('/users/{name}/{email}', [UserController::class, 'getUsernameEmail'])
    ->name('users.email');


    //categories
Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])
    ->name('categories.index');
//Create
Route::get('/categories/create', [App\Http\Controllers\CategoryController::class, 'create'])
    ->name('categories.create');
Route::post('/categories', [App\Http\Controllers\CategoryController::class, 'store'])
    ->name('categories.store');
//Edit and Update
Route::get('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'edit'])
    ->name('categories.edit');
Route::put('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'update'])
    ->name('categories.update');
// Delete
Route::delete('/categories/{id}', [App\Http\Controllers\CategoryController::class, 'destroy'])
    ->name('categories.destroy');

    
Route::get('/movies', [App\Http\Controllers\MovieController::class, 'index'])->name('movies.index');
Route::get('/movies/create', [App\Http\Controllers\MovieController::class, 'create'])->name('movies.create');
Route::post('/movies', [App\Http\Controllers\MovieController::class, 'store'])->name('movies.store');
Route::get('/movies/{id}', [App\Http\Controllers\MovieController::class, 'edit'])->name('movies.edit');
Route::put('/movies/{id}', [App\Http\Controllers\MovieController::class, 'update'])->name('movies.update');
Route::delete('/movies/{id}', [App\Http\Controllers\MovieController::class, 'destroy'])->name('movies.destroy');

Route::get('/products/create', [App\Http\Controllers\ProductController::class, 'create'])->name('products.create');
Route::post('/products', [App\Http\Controllers\ProductController::class, 'store'])->name('products.store');
