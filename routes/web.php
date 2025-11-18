<?php

use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BangunanController;
use App\Http\Controllers\AsetController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\JalanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AdminManagementController;


Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('assets', AsetController::class)->only(['index', 'create', 'store', 'destroy']);
    Route::post('assets/{asset}/submit-approval', [AsetController::class, 'submitApproval'])->name('assets.submitApproval');
    Route::resource('areas', AreaController::class);
    Route::resource('bangunans', BangunanController::class);
    Route::resource('jalans', JalanController::class);
});


Route::middleware(['auth', 'role:kepala_desa'])
    ->prefix('kepala-desa')->name('kepala.')
    ->group(function () {
        Route::view('/dashboard', 'kepala.dashboard')->name('dashboard');

        Route::resource('admins', AdminManagementController::class)->except(['show']);

        Route::get('/approval', [ApprovalController::class, 'index'])->name('approval.index');
        Route::post('/approval/{approval}/approve', [ApprovalController::class, 'approve'])->name('approval.approve');
        Route::post('/approval/{approval}/reject',  [ApprovalController::class, 'reject'])->name('approval.reject');
    });



require __DIR__ . '/auth.php';
