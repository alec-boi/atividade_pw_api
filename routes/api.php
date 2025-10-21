<?php
// routes/api.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotasController;

Route::get('/notas', [NotasController::class, 'index']);
Route::post('/notas', [NotasController::class, 'store']);
