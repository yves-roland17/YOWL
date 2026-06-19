<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\LikeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');


//curd sur les comments protéger
Route::middleware('auth:api')->group(function () {
    Route::get('/comments/user', [CommentController::class, 'userComments']);

    Route::post('/comments', [CommentController::class, 'store']);
    Route::patch('/comments/{comment}', [CommentController::class, 'update']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);
    Route::post('/likes/toggle', [LikeController::class, 'toggle']);
});

//recupérer tous les comments et les voir
Route::get('/comments', [CommentController::class, 'index']);
Route::get('/comments/{comment}', [CommentController::class, 'show']);


//recupérer tous les urls et les voir
Route::get('/urls', [CommentController::class, 'index']);
Route::get('/urls/{url}', [CommentController::class, 'show']);

//curd sur les urls protéger
Route::middleware('auth:api')->group(function () {
    Route::post('/urls', [CommentController::class, 'store']);
    Route::patch('/urls/{url}', [CommentController::class, 'update']);
    Route::delete('/urls/{url}', [CommentController::class, 'destroy']);
});

//routes publiques
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// routes protéger par middleware auth:api seulement
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::patch('/profile', [AuthController::class, 'updateProfile']);

});
// route proteger par middleware auth:api et isAdmin
Route::middleware(['auth:api', 'isAdmin'])->group(function () {
    Route::get('/admin/users', [AdminController::class, 'index']);
    Route::delete('/admin/users/{id}', [AdminController::class, 'destroy']);
    Route::patch('/admin/users/{id}/role', [AdminController::class, 'updateRole']);
});
