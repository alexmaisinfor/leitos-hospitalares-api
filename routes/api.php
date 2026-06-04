<?php

use App\Http\Controllers\Api\BedController;
use App\Http\Controllers\Api\BedOccupationController;
use App\Http\Controllers\Api\BedStatusController;
use App\Http\Controllers\Api\PatientBedSearchController;
use App\Http\Controllers\Api\PatientTransferController;
use Illuminate\Support\Facades\Route;

Route::get('/beds', [BedController::class, 'index']);
Route::get('/beds/{bed}/status', BedStatusController::class);
Route::post('/beds/{bed}/occupy', [BedOccupationController::class, 'occupy']);
Route::delete('/beds/{bed}/vacate', [BedOccupationController::class, 'vacate']);

Route::post('/patients/{patient}/transfer', PatientTransferController::class);
Route::get('/patients/search-bed', PatientBedSearchController::class);
