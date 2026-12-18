<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('items/export', [ItemController::class, 'export'])->name('items.export');
Route::post('items/{item}/own', [ItemController::class, 'own'])->name('items.own');
Route::resource('items', ItemController::class)->except(['show']);

Route::post('albums/{album}/checklist', [AlbumController::class, 'checklist'])->name('albums.checklist');
Route::resource('albums', AlbumController::class);
