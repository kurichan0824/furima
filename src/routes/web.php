<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\MypageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [ItemController::class, 'index'])->name('items.index');
Route::get('/item/{item}', [ItemController::class, 'show'])->name('items.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/mypage', [MypageController::class, 'index'])->name('mypage.index');
    Route::get('/mypage/profile', [MypageController::class, 'profile'])->name('mypage.profile');
    Route::post('/mypage/profile', [MypageController::class, 'updateProfile'])->name('mypage.profile.update');
    Route::get('/mypage/selling', [MypageController::class, 'selling'])->name('mypage.selling');
    Route::get('/mypage/purchased', [MypageController::class, 'purchased'])->name('mypage.purchased');
    Route::get('/mypage/liked', [MypageController::class, 'liked'])->name('mypage.liked');

    Route::get('/sell', [ItemController::class, 'create'])->name('items.create');
    Route::get('/items/create', [ItemController::class, 'create']);
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');

    Route::get('/purchase/{item}', [PurchaseController::class, 'create'])->name('purchases.create');
    Route::post('/purchase/{item}', [PurchaseController::class, 'store'])->name('purchases.store');
    Route::get('/purchase/{item}/complete', [PurchaseController::class, 'complete'])->name('purchases.complete');
    Route::get('/purchase/address/{item}', [PurchaseController::class, 'editAddress'])->name('purchases.address.edit');
    Route::post('/purchase/address/{item}', [PurchaseController::class, 'updateAddress'])->name('purchases.address.update');

    Route::post('/items/{item}/like', [LikeController::class, 'store'])->name('likes.store');
    Route::delete('/items/{item}/like', [LikeController::class, 'destroy'])->name('likes.destroy');
    Route::post('/items/{item}/comments', [CommentController::class, 'store'])->name('comments.store');
});
