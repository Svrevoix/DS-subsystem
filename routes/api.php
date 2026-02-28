<?php


use App\Http\Controllers\API\BIDRequestController;
use App\Http\Controllers\CORRequestController;
use App\Http\Controllers\API\COIRequestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::get('/user', function (Request $request) {

    return $request->user();
})->middleware('auth:sanctum');

Route::post('barangay-id-request', [BIDRequestController::class, 'store']);
Route::post('coi-requests', [COIRequestController::class, 'store']);
Route::post('cor-requests', [CORRequestController::class, 'store']);





