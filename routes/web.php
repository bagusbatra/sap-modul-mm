<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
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
