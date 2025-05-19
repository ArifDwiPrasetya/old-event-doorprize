<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\ParticipantController;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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
    Route::put('/event-detail/{id}', [EventController::class, 'updateDetail']);
    Route::put('/event-status/{id}', [EventController::class, 'updateStatus']);
    Route::delete('/event/{id}', [EventController::class, 'delete']);


    Route::post('/registration/{id}', [ParticipantController::class, 'store']);
    Route::get('/registration/{id}', [ParticipantController::class, 'index']);
    Route::put('/participant/{id}', [ParticipantController::class, 'update']);


    Route::post('/send', function (Request $request) {
        // Ambil data dari body request
        $nama = $request->input('nama');
        $umur = $request->input('umur');

        // Kembalikan response sederhana (JSON)
        return response()->json([
            'pesan' => 'Data diterima',
            'nama' => $nama,
            'umur' => $umur,
        ]);
    });
});
