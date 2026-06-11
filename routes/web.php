<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ErdController;
use App\Http\Controllers\FlowController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IntegrationController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\SapTableController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TCodeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/learning', [LearningController::class, 'index'])->name('learning.index');
Route::get('/learning/{slug}', [LearningController::class, 'show'])->name('learning.show');

Route::get('/tcodes', [TCodeController::class, 'index'])->name('tcodes.index');
Route::get('/tcodes/{code}', [TCodeController::class, 'show'])->name('tcodes.show');

Route::get('/tables', [SapTableController::class, 'index'])->name('tables.index');
Route::get('/tables/{tableName}', [SapTableController::class, 'show'])->name('tables.show');

Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/flow', [FlowController::class, 'index'])->name('flow.index');
Route::get('/integration', [IntegrationController::class, 'index'])->name('integration.index');
Route::get('/erd', [ErdController::class, 'index'])->name('erd.index');

// ─── Admin Auth ────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('admin.auth');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        // TCode CRUD
        Route::get('/tcodes', [AdminController::class, 'tcodeIndex'])->name('tcodes.index');
        Route::get('/tcodes/create', [AdminController::class, 'tcodeCreate'])->name('tcodes.create');
        Route::post('/tcodes', [AdminController::class, 'tcodeStore'])->name('tcodes.store');
        Route::get('/tcodes/{tcode}/edit', [AdminController::class, 'tcodeEdit'])->name('tcodes.edit');
        Route::put('/tcodes/{tcode}', [AdminController::class, 'tcodeUpdate'])->name('tcodes.update');
        Route::delete('/tcodes/{tcode}', [AdminController::class, 'tcodeDestroy'])->name('tcodes.destroy');

        // SapTable CRUD
        Route::get('/tables', [AdminController::class, 'tableIndex'])->name('tables.index');
        Route::get('/tables/create', [AdminController::class, 'tableCreate'])->name('tables.create');
        Route::post('/tables', [AdminController::class, 'tableStore'])->name('tables.store');
        Route::get('/tables/{table}/edit', [AdminController::class, 'tableEdit'])->name('tables.edit');
        Route::put('/tables/{table}', [AdminController::class, 'tableUpdate'])->name('tables.update');
        Route::delete('/tables/{table}', [AdminController::class, 'tableDestroy'])->name('tables.destroy');

        // LearningTopic CRUD
        Route::get('/learning', [AdminController::class, 'topicIndex'])->name('learning.index');
        Route::get('/learning/create', [AdminController::class, 'topicCreate'])->name('learning.create');
        Route::post('/learning', [AdminController::class, 'topicStore'])->name('learning.store');
        Route::get('/learning/{topic}/edit', [AdminController::class, 'topicEdit'])->name('learning.edit');
        Route::put('/learning/{topic}', [AdminController::class, 'topicUpdate'])->name('learning.update');
        Route::delete('/learning/{topic}', [AdminController::class, 'topicDestroy'])->name('learning.destroy');
    });
});
