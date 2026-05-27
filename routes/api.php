
<?php

use App\Http\Controllers\MusicaController;
use Illuminate\Support\Facades\Route;


Route::get('musicas', [MusicaController::class, 'getmusicas']);
Route::post('musicas', [MusicaController::class, 'postmusica']);
Route::get('musicas/{id}', [MusicaController::class, 'getmusica']);
Route::put('musicas/{id}', [MusicaController::class, 'update']);
Route::delete('musicas/{id}', [MusicaController::class, 'delete']);