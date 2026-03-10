<?php

use App\Http\Controllers\Api\AgentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/*
|--------------------------------------------------------------------------
| NewDeal Agent – Endpoint d'inférence
|--------------------------------------------------------------------------
|
| POST /api/agent/infer
|
| Body JSON : { "input_as_text": "Votre question ici" }
|
*/
Route::prefix('agent')->group(function () {
    Route::post('/infer', [AgentController::class, 'infer'])
        ->name('agent.infer');
});
