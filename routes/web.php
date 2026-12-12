<?php
use App\Http\Controllers\{SiteController, AdminController};
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'index']);
Route::get('/p/{slug}', [SiteController::class, 'show']);
Route::get('/p/{slug}/download', [SiteController::class, 'download']);

Route::get('/admin/login', [AdminController::class, 'loginForm']);
Route::post('/admin/login', [AdminController::class, 'login']);

Route::middleware(AdminAuth::class)->prefix('admin')->group(function () {
    Route::get('/', fn() => redirect('/admin/projects'));
    Route::post('/logout', [AdminController::class, 'logout']);
    Route::resource('projects', AdminController::class)->except('show');
});
