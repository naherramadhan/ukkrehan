<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminCollectionController;
use App\Http\Controllers\AdminPhotoController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\PublicGalleryController;
use App\Models\Collection;

Route::get('/', function () {
    $featured = Collection::where('is_published', true)
        ->where('is_featured', true)
        ->withCount('photos')
        ->orderBy('sort_order')
        ->orderByDesc('id')
        ->take(6)
        ->get();
    return view('welcome', compact('featured'));
});

Route::get('/gallery', [PublicGalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{collection:slug}', [PublicGalleryController::class, 'show'])->name('gallery.show');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin login
Route::get('/login/admin', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/login/admin', [AdminAuthController::class, 'login'])->name('admin.login.post');

// Admin dashboard (protected)
Route::get('/admin', function () {
    return view('admin.dashboard');
})->middleware('admin')->name('admin.dashboard');

// Admin group
Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    // Collections CRUD
    Route::get('/collections', [AdminCollectionController::class, 'index'])->name('collections.index');
    Route::get('/collections/create', [AdminCollectionController::class, 'create'])->name('collections.create');
    Route::post('/collections', [AdminCollectionController::class, 'store'])->name('collections.store');
    Route::get('/collections/{collection}/edit', [AdminCollectionController::class, 'edit'])->name('collections.edit');
    Route::put('/collections/{collection}', [AdminCollectionController::class, 'update'])->name('collections.update');
    Route::delete('/collections/{collection}', [AdminCollectionController::class, 'destroy'])->name('collections.destroy');

    // Photos manage per collection
    Route::get('/collections/{collection}/photos', [AdminPhotoController::class, 'manage'])->name('collections.photos.manage');
    Route::post('/collections/{collection}/photos', [AdminPhotoController::class, 'store'])->name('collections.photos.store');
    Route::delete('/photos/{photo}', [AdminPhotoController::class, 'destroy'])->name('photos.destroy');

    // User settings (change password)
    Route::get('/settings/password', [AdminUserController::class, 'showChangePassword'])->name('settings.password');
    Route::post('/settings/password', [AdminUserController::class, 'changePassword'])->name('settings.password.update');
});
