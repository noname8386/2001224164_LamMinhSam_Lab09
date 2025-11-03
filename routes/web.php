<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;

// 🟡 Authenticated: chỉ người đăng nhập mới được tạo / chỉnh sửa / xoá
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/articles/create', [App\Http\Controllers\ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [App\Http\Controllers\ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}/edit', [App\Http\Controllers\ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article}', [App\Http\Controllers\ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article}', [App\Http\Controllers\ArticleController::class, 'destroy'])->name('articles.destroy');
});

// 🟢 Public: ai cũng xem được danh sách và chi tiết bài viết
Route::resource('articles', ArticleController::class)->only(['index', 'show']);

// 🏠 Trang chủ
Route::get('/', fn() => redirect()->route('articles.index'));

// 🧭 Dashboard (sau khi đăng nhập)
Route::get('/dashboard', fn() => redirect()->route('articles.index'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// 👤 Hồ sơ người dùng
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// routes/web.php
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::post('/webhook/payment', function (Request $request) {
    return response()->json([
        'status' => 'ok',
        'message' => 'Webhook nhận thành công!',
        'data' => $request->all(),
    ]);
});

Route::post('/articles', function () {
    return 'Test CSRF route';
});

//=========== ADMIN ===========

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard')->middleware(['auth', 'can:admin']);


// 🔑 Auth routes
require __DIR__ . '/auth.php';
