<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TagController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LikesController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public post routes
Route::get('posts', [PostController::class, 'index']);
Route::get('posts/{post}', [PostController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);

    // User-specific endpoints
    Route::get('/user/posts', [PostController::class, 'userPosts']);
    
    // Protected post routes
    Route::post('posts', [PostController::class, 'store']);
    Route::put('posts/{post}', [PostController::class, 'update']);
    Route::delete('posts/{post}', [PostController::class, 'destroy']);
    
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('tags', TagController::class);
    
    // Likes routes
    Route::post('/posts/{post}/like', [LikesController::class, 'toggleLike']);
    Route::get('/posts/{post}/likes', [LikesController::class, 'getLikesCount']);
    
    // Comments routes
    Route::get('/posts/{post}/comments', [CommentController::class, 'index']);
    Route::post('/posts/{post}/comments', [CommentController::class, 'store']);
    Route::put('/comments/{comment}', [CommentController::class, 'update']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);

    Route::put('/posts/{id}/publish', [PostController::class, 'publish']);
    Route::delete('/posts/{id}', [PostController::class, 'destroy']);

    Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
});

// Public routes
Route::get('/posts/{post}/comments', [CommentController::class, 'index']);
Route::get('/posts/{post}/likes', [LikesController::class, 'getLikesCount']);
