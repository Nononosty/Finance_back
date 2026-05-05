<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;

use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\BudgetController;
use App\Http\Controllers\Api\GoalController;
use App\Http\Controllers\Api\DebtController;
use App\Http\Controllers\Api\GroupController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\AnalyticsController;

// Публичные маршруты (не требуют токена)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Защищённые маршруты (требуют Bearer-токен)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    // Все маршруты с префиксом /api
    Route::apiResource('transactions', TransactionController::class);
    Route::apiResource('budgets', BudgetController::class);
    Route::apiResource('goals', GoalController::class);
    Route::post('/goals/{id}/add-money', [GoalController::class, 'addMoney']);
    Route::apiResource('debts', DebtController::class);
    Route::apiResource('groups', GroupController::class);
    Route::post('/groups/{groupId}/invite', [GroupController::class, 'invite']);
    //Route::apiResource('categories', CategoryController::class)->only(['index']); // только чтение
    Route::apiResource('categories', CategoryController::class);

    Route::get('/analytics/plan-vs-fact', [AnalyticsController::class, 'planVsFact']);
    Route::get('/analytics/503020', [AnalyticsController::class, 'fiftyThirtyTwenty']);
});
