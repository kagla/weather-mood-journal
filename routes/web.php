<?php

use App\Http\Controllers\JournalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [JournalController::class, 'index']);
Route::get('/create', [JournalController::class, 'create']);
Route::post('/store', [JournalController::class, 'store']);
Route::delete('/{id}', [JournalController::class, 'destroy']);
