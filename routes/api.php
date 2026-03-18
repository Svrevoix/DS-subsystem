<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\BIDRequestController;
use App\Http\Controllers\API\COIRequestController;
use App\Http\Controllers\CORRequestController;
use App\Http\Controllers\TrackCoiRequestController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\API\DocumentStatusController;
use App\Http\Controllers\RequestCountController;
use App\Http\Controllers\PaymentTransactionsController;


Route::get('/user', function (Request $request) {

    return $request->user();
})->middleware('auth:sanctum');
Route::get('/documents', [DocumentStatusController::class, 'getDocuments']);
Route::get('/document-status/counts', [DocumentStatusController::class, 'getStatusCounts']);
Route::post('/documents/{referenceNumber}/{action}', [DocumentStatusController::class, 'updateStatus']);
Route::get('/track-coi/{refNumber}', [TrackCoiRequestController::class, 'show']);
Route::get('/track-cor/{refNumber}', [App\Http\Controllers\TrackCorRequestController::class, 'show']);
Route::post('/barangay-id-request', [BIDRequestController::class, 'store']);
Route::post('/coi-requests', [COIRequestController::class, 'store']); 
Route::post('/cor-requests', [CORRequestController::class, 'store']);
Route::get('/track-request/{refNumber}', [App\Http\Controllers\TrackRequestController::class, 'show']);
Route::get('/request-counts', [RequestCountController::class, 'index']);
Route::get('/gender-counts', [RequestCountController::class, 'genderCounts']);
Route::get('/age-counts', [RequestCountController::class, 'ageCounts']);
Route::get('/transactions', [PaymentTransactionsController::class, 'index']);
Route::post('/transactions/{paymentId}/mark-paid', [PaymentTransactionsController::class, 'markPaid']);