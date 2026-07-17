<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Www\HomeController;
use App\Http\Controllers\Www\CollectionController;
use App\Http\Controllers\Www\ProductController;

Route::get('/', [HomeController::class, 'index'])->name('amp.home');

Route::get('/products', [ProductController::class, 'index'])->name('amp.products.index');

Route::get('/products/{slug}', [ProductController::class, 'show'])->name('amp.products.show');

Route::get('/collections', [CollectionController::class, 'index'])->name('amp.collections.index');
Route::get('/collections/{slug}', [CollectionController::class, 'show'])->name('amp.collections.show');

Route::get('/blog', [BlogController::class, 'index'])->name('amp.blogs.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('amp.blogs.show');
