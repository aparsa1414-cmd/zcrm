<?php

use App\Http\Controllers\Api\Admin\AdCampaignController;
use App\Http\Controllers\Api\Admin\AnnouncementController;
use App\Http\Controllers\Api\Admin\ArticleController;
use App\Http\Controllers\Api\Admin\CommercialContentController as AdminCommercialContentController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\Admin\ProductPromotionController;
use App\Http\Controllers\Api\Admin\ProductVisibilityController;
use App\Http\Controllers\Api\Admin\ServiceRequestController as AdminServiceController;
use App\Http\Controllers\Api\Admin\TraderController;
use App\Http\Controllers\Api\Admin\TraderSegmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Public\CatalogController;
use App\Http\Controllers\Api\Trader\ChatController;
use App\Http\Controllers\Api\Trader\CommercialContentController as TraderCommercialContentController;
use App\Http\Controllers\Api\Trader\OrderController as TraderOrderController;
use App\Http\Controllers\Api\Trader\ProductController as TraderProductController;
use App\Http\Controllers\Api\Trader\ServiceRequestController as TraderServiceController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/public')->group(function () {
    Route::get('catalog',              [CatalogController::class, 'index']);
    Route::get('catalog/{product}',    [CatalogController::class, 'show']);
    Route::get('categories',           [CatalogController::class, 'categories']);
    Route::get('announcements',        [CatalogController::class, 'announcements']);
    Route::get('articles',             [CatalogController::class, 'articles']);
    Route::get('articles/{article}',   [CatalogController::class, 'article']);
});

Route::prefix('v1')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
});

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    Route::post('logout',        [AuthController::class, 'logout']);
    Route::get('me',             [AuthController::class, 'me']);
    Route::patch('me/language',  [AuthController::class, 'updateLanguage']);
});

Route::prefix('v1/admin')
    ->middleware(['auth:sanctum', 'role.admin'])
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index']);

        Route::apiResource('traders', TraderController::class);
        Route::patch('traders/{trader}/toggle-active', [TraderController::class, 'toggleActive']);

        Route::apiResource('segments', TraderSegmentController::class);
        Route::post('segments/{segment}/traders',     [TraderSegmentController::class, 'addTrader']);
        Route::delete('segments/{segment}/traders',   [TraderSegmentController::class, 'removeTrader']);
        Route::put('segments/{segment}/traders/sync', [TraderSegmentController::class, 'syncTraders']);

        Route::get('products',                             [AdminProductController::class, 'index']);
        Route::get('products/{product}',                   [AdminProductController::class, 'show']);
        Route::patch('products/{product}/approve',         [AdminProductController::class, 'approve']);
        Route::patch('products/{product}/reject',          [AdminProductController::class, 'reject']);

        Route::get('products/{product}/visibility',        [ProductVisibilityController::class, 'index']);
        Route::put('products/{product}/visibility',        [ProductVisibilityController::class, 'update']);
        Route::delete('products/{product}/visibility',     [ProductVisibilityController::class, 'destroy']);

        Route::get('orders',                               [AdminOrderController::class, 'index']);
        Route::get('orders/{order}',                       [AdminOrderController::class, 'show']);
        Route::patch('orders/{order}',                     [AdminOrderController::class, 'update']);
        Route::patch('receipts/{receipt}/verify',          [AdminOrderController::class, 'verifyReceipt']);

        // Service Requests
        Route::get('services/requests',                             [AdminServiceController::class, 'index']);
        Route::get('services/requests/{serviceRequest}',            [AdminServiceController::class, 'show']);
        Route::patch('services/requests/{serviceRequest}/approve',  [AdminServiceController::class, 'approve']);
        Route::patch('services/requests/{serviceRequest}/reject',   [AdminServiceController::class, 'reject']);
        Route::patch('services/requests/{serviceRequest}/start',    [AdminServiceController::class, 'start']);
        Route::patch('services/requests/{serviceRequest}/complete', [AdminServiceController::class, 'complete']);

        // Commercial Content
        Route::post('services/requests/{serviceRequest}/content',   [AdminCommercialContentController::class, 'store']);
        Route::patch('services/content/{content}',                  [AdminCommercialContentController::class, 'update']);

        // Ad Campaigns
        Route::get('services/campaigns',                            [AdCampaignController::class, 'index']);
        Route::patch('services/campaigns/{campaign}',               [AdCampaignController::class, 'update']);

        // Product Promotions
        Route::get('services/promotions',                           [ProductPromotionController::class, 'index']);
        Route::patch('services/promotions/{promotion}',             [ProductPromotionController::class, 'update']);

        Route::apiResource('announcements', AnnouncementController::class)->except('show');
        Route::apiResource('articles', ArticleController::class);
        Route::patch('articles/{article}/publish', [ArticleController::class, 'publish']);
    });

Route::prefix('v1/trader')
    ->middleware(['auth:sanctum', 'role.trader'])
    ->group(function () {
        Route::apiResource('products', TraderProductController::class);

        Route::get('orders',                        [TraderOrderController::class, 'index']);
        Route::post('orders',                       [TraderOrderController::class, 'store']);
        Route::get('orders/{order}',                [TraderOrderController::class, 'show']);
        Route::post('orders/{order}/receipts',      [TraderOrderController::class, 'uploadReceipt']);

        Route::get('catalog',                       [CatalogController::class, 'index']);
        Route::get('catalog/{product}',             [CatalogController::class, 'show']);

        Route::get('conversations',                              [ChatController::class, 'conversations']);
        Route::post('conversations',                             [ChatController::class, 'startConversation']);
        Route::get('conversations/{conversation}/messages',      [ChatController::class, 'messages']);
        Route::post('conversations/{conversation}/messages',     [ChatController::class, 'sendMessage']);
        Route::patch('conversations/{conversation}/read',        [ChatController::class, 'markRead']);

        Route::get('services/requests',                          [TraderServiceController::class, 'index']);
        Route::post('services/requests',                         [TraderServiceController::class, 'store']);
        Route::get('services/requests/{serviceRequest}',         [TraderServiceController::class, 'show']);

        // Commercial Content Delivery
        Route::get('services/content',                           [TraderCommercialContentController::class, 'index']);
        Route::get('services/content/{content}',                 [TraderCommercialContentController::class, 'show']);
    });
