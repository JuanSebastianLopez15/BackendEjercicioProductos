<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoBaseController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|

*/

//Route::resource('productos', ProductoController::class); //Con este elemento ya accedo a get, put, delete, patch ...

Route::post('/login', [AuthController::class, 'login']);

//se requiere token, rutas protegidas
Route::middleware(['jwt'])->group(function () {
    Route::get('/productos', [ProductoBaseController::class, 'index']);
    Route::post('/productos', [ProductoBaseController::class, 'store']);
    Route::get('/productos/{id}', [ProductoBaseController::class, 'show']);
    Route::put('/productos/{id}', [ProductoBaseController::class, 'update']);
    Route::delete('/productos/{id}', [ProductoBaseController::class, 'destroy']);

});


