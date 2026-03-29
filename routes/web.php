<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
   return view('dashboard');
})->name('dashboard');

Route::resource('products', ProductController::class);
