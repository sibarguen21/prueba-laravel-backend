<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\OrderController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});



// Rutas protegidas por el Middleware
Route::middleware(['api.key'])->group(function () {
    Route::post('/clients', [ClientController::class, 'store']);
    Route::post('/orders', [OrderController::class, 'store']);
});



Route::get('/clients', [ClientController::class, 'index']);
Route::post('/clients', [ClientController::class, 'store']);
Route::get('/clients/{id}', [ClientController::class, 'show']);


Route::post('/orders', [OrderController::class, 'store']);
Route::get('/clients/{id}/orders', function ($id) {
    return \App\Models\Client::findOrFail($id)->orders;
}); 