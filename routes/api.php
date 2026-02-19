<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PrizeWinnerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ExportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


Route::get('/event-ongoing', [EventController::class, 'getOnGoing']);
Route::post('/registration/{id}', [ParticipantController::class, 'store']);

// Untuk login
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'username' => ['required'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return response()->json([
            'message' => 'Login berhasil',
            'user' => $request->user(),
        ]);
    }

    return response()->json([
        'message' => 'Login gagal',
    ], 401);
});

// Untuk logout
Route::post('/logout', function (Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return response()->json(['message' => 'Logout berhasil']);
});

// Mendapatkan data user yang login (harus sudah login)

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/event', [EventController::class, 'store']);
    Route::get('/event', [EventController::class, 'index']);
    Route::get('/event-detail/{id}', [EventController::class, 'show']);
    Route::post('/update-detail/{id}', [EventController::class, 'updateDetail']);
    Route::put('/event-status/{id}', [EventController::class, 'updateStatus']);
    Route::delete('/event/{id}', [EventController::class, 'delete']);


    Route::get('/registration', [ParticipantController::class, 'index']);
    Route::put('/participant/{id}', [ParticipantController::class, 'update']);

    Route::post('/prize-winners/{id}', [PrizeWinnerController::class, 'storeWinners']);

    Route::post('/export-peserta', [ExportController::class, 'exportPDF']);

    // Route KHUSUS Superadmin
    Route::middleware(['can:superadmin-only'])->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{id}', [UserController::class, 'update']);
        Route::delete('/users/{id}', [UserController::class, 'destroy']);
    });
});
