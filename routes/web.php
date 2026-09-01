<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ProductController;


Route::get('/', [PublicController::class, 'homepage'])->name('homepage');

Route::get('/chi-sono', [PublicController::class, 'aboutMe'])->name('aboutMe');

Route::get('/chi-sono/details/{name}', [PublicController::class, 'aboutMeDetails'])
    ->name('aboutMeDetails');

Route::get('/contatti', function () {
    return view('contacts');
})->name('contacts');

Route::get('/products', [ProductController::class, 'productList'])
    ->name('product.list');

Route::get('/product/details/{id}', [ProductController::class, 'productDetails'])
    ->name('product.details');

Route::post('/contact-us', [PublicController::class, 'contactMe'])
    ->name('contactMe');

Route::get('/product/create', [ProductController::class, 'create'])
    ->middleware('auth')
    ->name('product.create');

Route::post('/product/submit', [ProductController::class, 'store'])
    ->middleware('auth')
    ->name('product.submit');

Route::get('/product/index', [ProductController::class, 'index'])->name('product.index');
Route::get('/product/show/{product}', [ProductController::class, 'show'])->name('product.show');
Route::get('/product/edit/{product}', [ProductController::class, 'edit'])->name('product.edit');
Route::put('/product/update/{product}', [ProductController::class, 'update'])->name('product.update');
Route::delete('/product/delete/{product}', [ProductController::class, 'destroy'])->name('product.delete');
Route::get('/user/profile', [PublicController::class, 'profile'])->name('user.profile');
Route::middleware('auth')->group(function () {
    Route::get('/user/profile', [PublicController::class, 'profile'])
        ->name('user.profile');
});

