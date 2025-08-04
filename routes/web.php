<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
 use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ComentController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



// Routes untuk admin login (tidak perlu auth)
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login']);

// Routes untuk admin yang sudah login
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

   

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('posts/{id}', [PostController::class, 'show'])->name('posts.show');
    Route::post('posts/{id}/ban', [PostController::class, 'ban'])->name('posts.ban');
    Route::post('posts/{id}/unban', [PostController::class, 'unban'])->name('posts.unban');

    Route::post('comments/{id}/ban', [ComentController::class, 'ban'])->name('comments.ban');
    Route::post('comments/{id}/unban', [ComentController::class, 'unban'])->name('comments.unban');
    Route::delete('comments/{id}', [ComentController::class, 'destroy'])->name('comments.destroy');

    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/{id}', [UserController::class, 'show'])->name('users.show');
});

});
