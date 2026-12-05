<?php

use App\Http\Controllers\BusinessSettingController;
use App\Http\Controllers\ErrorLogController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'login'])->name('login');
    Route::post('/do-login', [LoginController::class, 'doLogin'])->name('doLogin');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::redirect('/', '/dashboard');
    Route::view('/dashboard', 'dashboard')->name('user.dashboard');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    Route::middleware('checkPermission')->group(function () {
        Route::get('/error-logs', [ErrorLogController::class, 'index'])
            ->defaults('module', 'System')
            ->name('error-logs.index');
        Route::delete('/error-logs', [ErrorLogController::class, 'destroy'])
            ->defaults('module', 'System')
            ->defaults('permission', 'error-logs.index')
            ->name('error-logs.destroy');

        Route::group(['prefix' => 'roles', 'as' => 'user.roles.', 'module' => 'Role'], function () {
            Route::get('/', [RoleController::class, 'index'])->name('list');
            Route::get('/create', [RoleController::class, 'create'])->name('create');
            Route::post('/', [RoleController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [RoleController::class, 'edit'])->name('edit');
            Route::post('/{id}', [RoleController::class, 'update'])->name('update');
            Route::post('/{id}/toggle-status', [RoleController::class, 'toggleStatus'])->name('toggleStatus');
        });

        Route::group(['prefix' => 'users', 'as' => 'users.', 'module' => 'User'], function () {
            Route::get('/', [UserController::class, 'index'])->name('list');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/', [UserController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [UserController::class, 'show'])->name('edit');
            Route::post('/{id}', [UserController::class, 'update'])->name('update');
            Route::post('/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggleStatus');
            Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
        });

        Route::group(['prefix' => 'media', 'as' => 'media.', 'module' => 'Media'], function () {
            Route::get('/', [MediaController::class, 'index'])->name('index');
            Route::post('/upload-chunk', [MediaController::class, 'uploadChunk'])->name('upload-chunk');
            Route::delete('/upload-chunk/{uploadId}', [MediaController::class, 'cancelChunkUpload'])->name('upload-chunk.cancel');
            Route::post('/bulk-destroy', [MediaController::class, 'bulkDestroy'])->name('bulk-destroy');
            Route::post('/{id}/restore', [MediaController::class, 'restore'])->name('restore');
            Route::delete('/{id}/force', [MediaController::class, 'forceDestroy'])->name('force-destroy');
            Route::post('/{media}', [MediaController::class, 'update'])->name('update');
            Route::delete('/{media}', [MediaController::class, 'destroy'])->name('destroy');
        });

        Route::group(['prefix' => 'business-settings', 'as' => 'business-settings.', 'module' => 'Business Settings'], function () {
            Route::get('/edit/{id?}', [BusinessSettingController::class, 'showEditPage'])->name('edit');
            Route::post('/general', [BusinessSettingController::class, 'updateGeneralInfo'])->name('general');
            Route::post('/legal', [BusinessSettingController::class, 'updateLegalInfo'])->name('legal');
            Route::post('/social', [BusinessSettingController::class, 'updateSocialLinks'])->name('social');
            Route::post('/policies', [BusinessSettingController::class, 'updatePolicies'])->name('policies');
        });
    });
});
