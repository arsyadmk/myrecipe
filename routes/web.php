<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function (){
    return view('index');
});
Route::get('/home', function (){
    return view('index');
});

Route::get('/categories', [CategoryController::class, 'index'])->name('category.index');
Route::get('/categories/manage', [CategoryController::class, 'manage'])->name('category.manage');
Route::get('/categories/manage/{category:id}', [CategoryController::class, 'manage'])->name('category.manage');
Route::post('/categories/store', [CategoryController::class, 'store'])->name('category.store');
Route::post('/categories/update', [CategoryController::class, 'update'])->name('category.update');
Route::get('/categories/delete/{category:id}', [CategoryController::class, 'delete'])->name('category.delete');