<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkspaceController;
use App\Http\Controllers\WorkspaceInvitationController;



// Public routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:sanctum')->prefix('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
});


Route::middleware('auth:sanctum')->group(function () {

    Route::post('/workspaces', [WorkspaceController::class, 'store']);

    Route::get('/workspaces', [WorkspaceController::class, 'index']);
    Route::post(
        '/workspaces/{workspace}/invite',
        [WorkspaceInvitationController::class, 'invite']
    );

    Route::post(
        '/invitations/{token}/accept',
        [WorkspaceInvitationController::class, 'accept']
    );
});

// Example: Dashboard data (protected)
Route::middleware('auth:sanctum')->get('/dashboard/stats', function () {
    return response()->json([
        'total_users' => \App\Models\User::count(),
        'active_sessions' => rand(10, 50), // contoh dummy
        'revenue' => '$' . number_format(rand(1000, 10000), 2),
    ]);
});


Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {

    Route::get('/admin', function () {
        return response()->json([
            'message' => 'Welcome Admin'
        ]);
    });
});
