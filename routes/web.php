<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotasController;


Route::get('/api/notas', [NotasController::class, 'index']);
Route::post('/api/notas', [NotasController::class, 'store']);



Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
