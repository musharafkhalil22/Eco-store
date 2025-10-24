<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BuyProductController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PaymentController;

Route::get('/checkout', [PaymentController::class, 'checkout'])->name('checkout');
Route::post('/charge', [PaymentController::class, 'processPayment'])->name('charge');

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard',[HomeController::class,'redirect'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/redirect', [HomeController::class,'redirect'])->middleware(['auth:sanctum', 'verified']);

Route::get('/view_catagory', [AdminController::class,'view_catagory']);

Route::post('/add_catagory', [AdminController::class,'add_catagory']);

Route::get('/delete_catagory/{id}', [AdminController::class,'delete_catagory']);

Route::get('/view_product', [AdminController::class,'view_product']);

Route::post('/add_product', [AdminController::class,'add_product']);

Route::get('/show_product', [AdminController::class,'show_product']);

Route::get('/delete_product/{id}', [AdminController::class,'delete_product']);

Route::get('/update_product/{id}', [AdminController::class,'update_product']);

Route::get('/product_details/{slug}', [HomeController::class,'product_details']);

Route::post('/add_cart/{id}', [HomeController::class,'add_cart']);

Route::get('/show_cart', [HomeController::class,'show_cart']);

Route::get('/remove_cart/{id}', [HomeController::class,'remove_cart']);

Route::get('/cash_order', [HomeController::class,'cash_order']);

Route::get('/order', [AdminController::class,'order']);

Route::get('/delivered/{id}', [AdminController::class,'delivered']);

Route::get('/print_pdf/{id}', [AdminController::class,'print_pdf']);

Route::get('/search', [AdminController::class,'search_data']);

Route::post('/update_product_confirm/{id}', [AdminController::class,'update_product_confirm']);

Route::get('/show_order', [HomeController::class,'show_order']);

Route::get('/cancel_order/{id}', [HomeController::class,'cancel_order']);

Route::get('/product_search', [HomeController::class,'product_search']);

Route::Post('/add_comment', [HomeController::class,'add_comment']);

Route::Post('/add_reply', [HomeController::class,'add_reply']);

Route::get('/products', [HomeController::class,'products']);

Route::get('/search_product', [HomeController::class,'search_product']);


Route::post('/react-to-comment', [HomeController::class, 'reactToComment'])->middleware('auth');

Route::get('buyProduct/{id}', [BuyProductController::class, 'create']);

Route::Post('buyProduct/{id}', [BuyProductController::class, 'store']);

Route::get('guestOrder', [BuyProductController::class, 'guest']);

Route::get('/print_pdf1/{id}', [BuyProductController::class,'print_pdf']);

Route::get('/receipt_pdf/{id}', [BuyProductController::class,'receipt_pdf']);

Route::get('/blog-post', [HomeController::class, 'blog']);

Route::get('/privacy', [HomeController::class, 'privacy']);

Route::get('/about', [HomeController::class, 'about']);

Route::get('/terms', [HomeController::class, 'terms']);

Route::get('/contact', [HomeController::class, 'contact']);

Route::get('blogcreate', [BlogController::class, 'create']);

Route::post('blogstore', [BlogController::class, 'store']);

Route::get('blogdetail/{slug}', [HomeController::class, 'detail']);

Route::get('update_blog/{id}', [BlogController::class, 'update']);

Route::get('delete_blog/{id}', [BlogController::class, 'delete']);

Route::put('/blog/update/{id}', [BLogController::class, 'update_confirm'])->name('blog.update');

Route::get('show_blog', [BlogController::class, 'index']);

Route::get('delete_blog/{id}', [BlogController::class, 'delete']);


