<?php

use App\Http\Controllers\Frontend\PageController;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/category/{slug}', [PageController::class, 'categoryShow'])->name('categoryShow');
Route::get('/news/{id}', [PageController::class, 'postShow'])->name('postShow');
Route::get('/search', [PageController::class, 'search'])->name('search');
