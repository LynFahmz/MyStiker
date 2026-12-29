<?php
use App\Http\Controllers\{AuthController, StickerController, AdminController};
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth', ['daftar' => false])->name('login');
    Route::view('/register', 'auth', ['daftar' => true])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('stickers', StickerController::class)->only('index', 'store', 'update', 'destroy');
    Route::get('/stickers/{sticker}/download', [StickerController::class, 'download'])->name('stickers.download');
    Route::middleware(Admin::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::delete('/stickers/{sticker}', [AdminController::class, 'sticker'])->name('sticker');
        Route::delete('/users/{user}', [AdminController::class, 'user'])->name('user');
    });
});
