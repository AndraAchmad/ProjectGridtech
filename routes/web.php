<?php

use Illuminate\Support\Facades\Route;

// Import semua controller yang dibutuhkan
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\WorkflowController as AdminWorkflowController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;

/*
|--------------------------------------------------------------------------
| Rute Halaman Publik (Untuk Semua Pengunjung)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/services', [PublicController::class, 'services'])->name('services');


/*
|--------------------------------------------------------------------------
| Rute Untuk User yang Sudah Login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Arahkan /dashboard ke halaman tracking untuk user biasa
    Route::get('/dashboard', function() {
        return redirect()->route('tracking');
    })->name('dashboard');

    // Rute untuk halaman profil user
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute untuk halaman pelacakan proyek
    Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking');
    Route::get('/tracking/{project}', [TrackingController::class, 'show'])->name('tracking.show');
});


/*
|--------------------------------------------------------------------------
| Rute Panel Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Arahkan /admin ke /admin/dashboard
    Route::get('/', function() {
        return redirect()->route('admin.dashboard');
    });

    // Dashboard Admin
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // CRUD Proyek
    Route::resource('projects', AdminProjectController::class);

    // Rute untuk mengelola alur kerja (workflow)
    Route::post('projects/{project}/workflows', [AdminWorkflowController::class, 'store'])->name('workflows.store');
    Route::delete('workflows/{workflow}', [AdminWorkflowController::class, 'destroy'])->name('workflows.destroy');

    // Rute untuk mengelola dokumen
    Route::post('projects/{project}/documents', [AdminDocumentController::class, 'store'])->name('documents.store');
    Route::delete('documents/{document}', [AdminDocumentController::class, 'destroy'])->name('documents.destroy');
});


/*
|--------------------------------------------------------------------------
| Rute Autentikasi Bawaan
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';