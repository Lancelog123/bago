<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PondController;
use App\Http\Controllers\NetController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\HarvestLogController;
use App\Http\Controllers\TransferLogController;
use App\Http\Controllers\StockingLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PondSupplyController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\BreederStockingLogController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
| These routes are loaded by the RouteServiceProvider within a group 
| which is assigned the "api" middleware group.
|
*/

// 🔹 Authentication Routes
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

// 🔹 User Approval (Admin)
Route::get('/users/pending', [UserController::class, 'pending']);
Route::put('/users/{id}/approve', [UserController::class, 'approve']);
Route::put('/users/{id}/reject', [UserController::class, 'reject']);
Route::get('/users/workers/approved', [UserController::class, 'approvedWorkers']);

// 🔹 Pond Management
Route::apiResource('ponds', PondController::class);
Route::get('/ponds/{id}/status', [PondController::class, 'getPondStatus']);

// 🔹 Net Management
Route::apiResource('nets', NetController::class);

// 🔹 Assignments
Route::apiResource('assignments', AssignmentController::class);
Route::get('/assignments/worker/{user_id}', [AssignmentController::class, 'getByWorker']);

// 🔹 Harvest Logs
Route::apiResource('harvest-logs', HarvestLogController::class)->except(['update']); // update optional
// If you want custom routes:
Route::get('harvest-logs', [HarvestLogController::class,'index']);
Route::post('harvest-logs', [HarvestLogController::class,'store']);
Route::get('harvest-logs/{id}', [HarvestLogController::class,'show']);
Route::delete('harvest-logs/{id}', [HarvestLogController::class,'destroy']);

// 🔹 Transfer Logs
Route::apiResource('transfer-logs', TransferLogController::class);

// 🔹 Stocking Logs
Route::get('stocking-logs', [StockingLogController::class,'index']);
Route::post('stocking-logs', [StockingLogController::class,'store']);
Route::delete('stocking-logs/{id}', [StockingLogController::class,'destroy']);
Route::get('stocking-logs/{pond_id}/worker/{user_id}', [StockingLogController::class,'getByWorker']);

// 🔹 Pond Supplies
Route::get('/pond-supplies', [PondSupplyController::class,'index']);
Route::post('/pond-supplies', [PondSupplyController::class,'store']);
Route::put('/pond-supplies/{supply}', [PondSupplyController::class,'updateStatus']);

// 🔹 Reports
Route::get('/reports', [ReportController::class, 'index']);
Route::post('/reports', [ReportController::class, 'store']);
Route::put('/reports/{id}', [ReportController::class, 'update']);
Route::delete('/reports/{id}', [ReportController::class, 'destroy']);

// 🔹 Tasks
Route::get('/tasks', [TaskController::class, 'index']);
Route::post('/tasks', [TaskController::class, 'store']);
Route::get('/tasks/{id}', [TaskController::class, 'show']);
Route::put('/tasks/{task}', [TaskController::class, 'update']); // Use {task} for model binding
Route::put('/tasks/{id}/status', [TaskController::class, 'updateStatus']);
Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);
Route::get('/tasks/worker/{user_id}', [TaskController::class, 'tasksForWorker']);

// 🔹 Breeder Stocking Logs
Route::get('/breederlogs', [BreederStockingLogController::class, 'index']);
Route::post('/breederlogs', [BreederStockingLogController::class, 'store']);
Route::put('/breederlogs/{id}', [BreederStockingLogController::class, 'update']);
Route::delete('/breederlogs/{id}', [BreederStockingLogController::class, 'destroy']);

// 🔹 Test Route
Route::get('/test', function () {
    return response()->json(['message' => 'API working!']);
});
