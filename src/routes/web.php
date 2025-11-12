<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CsvDownloadController;

Route::get('/', [ContactController::class, 'index']);
Route::post('/confirm', [ContactController::class, 'confirm']);
Route::post('/thanks', [ContactController::class, 'thanks']);

Route::middleware('auth')->group(function(){
    Route::get('/admin', [AuthController::class, 'admin']);
});

Route::get('/admin', [AdminController::class, 'index']);
Route::get('/search', [AdminController::class, 'search']);
Route::get('/reset', [AdminController::class, 'reset']);

Route::get('/admin/{id}', [AdminController::class, 'show']);
Route::delete('/delete/{id}', [AdminController::class, 'destroy']);

Route::get('/export', [CsvDownloadController::class, 'downloadCsv']);


