<?php

use App\Http\Controllers\AffiliateApprovalController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\ConnectionController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\PerformanceReportController;
use App\Http\Controllers\PremiumAccessController;
use App\Http\Controllers\ProductRestrictionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RecommendationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [UserAuthController::class, 'login']);
Route::post('/register', [UserAuthController::class, 'register']);

Route::middleware(['auth:api'])->group(function () {
    Route::apiResource('/users', UserAuthController::class)->only(['index', 'show', 'update', 'destroy', 'store']);
    Route::post('/logout', [UserAuthController::class, 'logout']);

    Route::middleware(['user_type:kol'])->group(function () {

        Route::apiResource('/conncections', ConnectionController::class)->only(['index', 'show', 'update', 'destroy', 'store']);
        Route::apiResource('/premiums', PremiumAccessController::class)->only(['index', 'show', 'update', 'destroy', 'store']);
        Route::apiResource('/invitations', InvitationController::class)->only(['index', 'show', 'update', 'destroy', 'store']);
        Route::apiResource('/products', ProductController::class)->only(['index', 'show', 'update', 'destroy', 'store']);
        Route::apiResource('/recommendations', RecommendationController::class)->only(['index', 'show', 'update', 'destroy', 'store']);
        Route::apiResource('/product_restrictions', ProductRestrictionController::class)->only(['index', 'show', 'update', 'destroy', 'store']);
        Route::apiResource('/affiliate_approvals', AffiliateApprovalController::class)->only(['index', 'show', 'update', 'destroy', 'store']);
        Route::apiResource('/performance_reports', PerformanceReportController::class)->only(['index', 'show', 'update', 'destroy', 'store']);
    });
});