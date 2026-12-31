<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// CRUD standar Media. parameters() dipakai agar parameter route tetap {media}
// (tanpa ini Laravel menyingularkan "media" menjadi {medium}).
Route::apiResource('media', MediaController::class)
    ->parameters(['media' => 'media']);

// Pengguna: daftar, tambah, dan detail.
Route::apiResource('users', UserController::class)->only(['index', 'store', 'show']);

// Custom action: kelola koleksi media milik pengguna (relasi many-to-many).
Route::get('/users/{user}/collection', [UserController::class, 'collection']);
Route::post('/users/{user}/collection', [UserController::class, 'addToCollection']);
Route::delete('/users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);
