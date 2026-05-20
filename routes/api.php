<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\PatientController;
use App\Http\Controllers\Api\V1\VisitController;
use App\Http\Controllers\Api\V1\ReportController;

Route::prefix('v1')->group(function () {

    // Public routes
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login',    [AuthController::class, 'login']);
    });

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);

        // Patients
        Route::apiResource('patients', PatientController::class);
        Route::post('patients/{patient}/restore', [PatientController::class, 'restore'])
            ->withTrashed();

        // Visits
        Route::get('patients/{patient}/visits', [VisitController::class, 'index']);
        Route::post('patients/{patient}/visits', [VisitController::class, 'store']);
        Route::get('visits/{visit}', [VisitController::class, 'show']);
        Route::put('visits/{visit}', [VisitController::class, 'update']);
        Route::delete('visits/{visit}', [VisitController::class, 'destroy']);
        Route::post('visits/{visit}/restore', [VisitController::class, 'restore'])
            ->withTrashed();

        // Reports
        Route::get('reports/patient-summary', [ReportController::class, 'patientSummary']);
        Route::get('reports/audit-logs',      [ReportController::class, 'auditLogs']);
    });

});