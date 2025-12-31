<?php

use App\Http\Controllers\Api\V1\Admin\KycController as AdminKycController;
use App\Http\Controllers\Api\V1\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Api\V1\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\V1\Admin\WalletController as AdminWalletController;
use App\Http\Controllers\Api\V1\User\AuthController;
use App\Http\Controllers\Api\V1\User\KycController;
use App\Http\Controllers\Api\V1\User\ProfileController;
use App\Http\Controllers\Api\V1\User\TransactionController;
use App\Http\Controllers\Api\V1\User\WalletController;
use Illuminate\Support\Facades\Route;

// API Version 1
Route::prefix('v1')->group(function () {
    
    // User Routes
    Route::prefix('user')->group(function () {
        // Public auth routes
        Route::prefix('auth')->group(function () {
            Route::post('/register', [AuthController::class, 'register']);
            Route::post('/login', [AuthController::class, 'login']);
        });

        // Protected user routes
        Route::middleware('auth:api')->group(function () {
            // Auth routes
            Route::prefix('auth')->group(function () {
                Route::post('/logout', [AuthController::class, 'logout']);
                Route::post('/refresh', [AuthController::class, 'refresh']);
                Route::get('/me', [AuthController::class, 'me']);
            });

            // Profile routes
            Route::prefix('profile')->group(function () {
                Route::get('/', [ProfileController::class, 'show']);
                Route::put('/', [ProfileController::class, 'update']);
                Route::post('/kyc/document', [ProfileController::class, 'uploadDocument']);
            });

            // Wallet routes
            Route::prefix('wallet')->group(function () {
                Route::get('/', [WalletController::class, 'show']);
                Route::get('/transactions', [WalletController::class, 'history']);
            });

            // Transaction routes
            Route::prefix('transaction')->group(function () {
                Route::get('/', [TransactionController::class, 'index']);
                Route::get('/{id}', [TransactionController::class, 'show']);
                Route::post('/transfer', [TransactionController::class, 'transfer']);
                Route::post('/deposit', [TransactionController::class, 'deposit']);
                Route::post('/withdraw', [TransactionController::class, 'withdraw']);
                Route::post('/payment', [TransactionController::class, 'payment']);
            });

            // KYC routes
            Route::prefix('kyc')->group(function () {
                Route::get('/status', [KycController::class, 'status']);
                Route::get('/documents', [KycController::class, 'documents']);
            });
        });
    });

    // Admin Routes
    Route::prefix('admin')->middleware('auth:api')->group(function () {
        // User management
        Route::prefix('user')->group(function () {
            Route::get('/', [AdminUserController::class, 'index']);
            Route::get('/{id}', [AdminUserController::class, 'show']);
            Route::put('/{id}', [AdminUserController::class, 'update']);
            Route::delete('/{id}', [AdminUserController::class, 'destroy']);
        });

        // Transaction management
        Route::prefix('transaction')->group(function () {
            Route::get('/', [AdminTransactionController::class, 'index']);
            Route::get('/{id}', [AdminTransactionController::class, 'show']);
            Route::get('/user/{userId}', [AdminTransactionController::class, 'getUserTransactions']);
        });

        // Wallet management
        Route::prefix('wallet')->group(function () {
            Route::get('/', [AdminWalletController::class, 'index']);
            Route::get('/{id}', [AdminWalletController::class, 'show']);
            Route::get('/user/{userId}', [AdminWalletController::class, 'getUserWallet']);
            Route::put('/{id}/balance', [AdminWalletController::class, 'updateBalance']);
            Route::put('/{id}/status', [AdminWalletController::class, 'updateStatus']);
        });

        // KYC management
        Route::prefix('kyc')->group(function () {
            Route::get('/', [AdminKycController::class, 'index']);
            Route::get('/{id}', [AdminKycController::class, 'show']);
            Route::post('/{id}/approve', [AdminKycController::class, 'approve']);
            Route::post('/{id}/reject', [AdminKycController::class, 'reject']);
        });
    });
});
