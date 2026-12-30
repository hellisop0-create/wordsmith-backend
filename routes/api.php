<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\InteractionController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\PasswordController;

Route::get('/health', fn () => response()->json([
    'status' => 'ok',
    'service' => 'wordsmith-api',
    'framework' => app()->version(),
]));

Route::get('/auth/me', [ApiAuthController::class, 'me']);
Route::post('/auth/register', [ApiAuthController::class, 'register']);
Route::post('/auth/verify-email', [ApiAuthController::class, 'verifyEmail']);
Route::post('/auth/resend-verification', [ApiAuthController::class, 'resendVerification']);
Route::post('/auth/login', [ApiAuthController::class, 'login']);
Route::get('/auth/google/redirect', [ApiAuthController::class, 'googleRedirect']);
Route::get('/auth/google/callback', [ApiAuthController::class, 'googleCallback']);
Route::post('/admin/login', [ApiAuthController::class, 'adminLogin']);
Route::get('/admin/status', [ApiAuthController::class, 'adminStatus']);
Route::post('/admin/setup', [ApiAuthController::class, 'adminSetup']);
Route::post('/auth/logout', [ApiAuthController::class, 'logout']);
Route::get('/posts', [PostController::class, 'index']);
Route::get('/posts/trending', [PostController::class, 'trending']);
Route::get('/posts/by-id/{id}', [PostController::class, 'byId']);
Route::get('/posts/{slug}', [PostController::class, 'show']);
Route::post('/posts', [PostController::class, 'store']);
Route::get('/categories', [CommunityController::class, 'categories']);
Route::get('/users/suggested', [CommunityController::class, 'suggested']);
Route::get('/users/{username}/bookmarks', [CommunityController::class, 'bookmarks']);
Route::get('/users/{username}/posts', [CommunityController::class, 'posts']);
Route::get('/users/{username}', [CommunityController::class, 'profile']);
Route::post('/users/{id}/follow', [CommunityController::class, 'follow']);
Route::post('/posts/{id}/like', [InteractionController::class, 'like']);
Route::post('/posts/{id}/bookmark', [InteractionController::class, 'bookmark']);
Route::get('/posts/{id}/comments', [InteractionController::class, 'comments']);
Route::post('/posts/{id}/comments', [InteractionController::class, 'comment']);
Route::post('/comments/{id}/like', [InteractionController::class, 'commentLike']);
Route::delete('/comments/{id}', [InteractionController::class, 'deleteComment']);
Route::put('/posts/{id}', [ManagementController::class, 'updatePost']);
Route::delete('/posts/{id}', [ManagementController::class, 'deletePost']);
Route::patch('/users/me', [ManagementController::class, 'updateProfile']);
Route::get('/users/me', [CommunityController::class, 'me']);
Route::post('/reports', [ManagementController::class, 'report']);
Route::get('/admin/stats', [AdminController::class, 'stats']);
Route::get('/admin/users', [AdminController::class, 'users']);
Route::get('/admin/reports', [AdminController::class, 'reports']);
Route::post('/admin/reports/{id}/resolve', [AdminController::class, 'resolveReport']);
Route::get('/admin/posts', [AdminController::class, 'posts']);
Route::patch('/admin/posts/{id}/status', [AdminController::class, 'updatePostStatus']);
Route::delete('/admin/posts/{id}', [AdminController::class, 'deletePost']);
Route::post('/admin/categories', [AdminController::class, 'createCategory']);
Route::delete('/admin/categories/{id}', [AdminController::class, 'deleteCategory']);
Route::post('/admin/users/{id}/ban', [AdminController::class, 'ban']);
Route::post('/uploads', [UploadController::class, 'store']);
Route::get('/media/{path}', [UploadController::class, 'show'])->where('path', '.*');
Route::post('/auth/forgot-password', [PasswordController::class, 'forgot']);
Route::post('/auth/reset-password', [PasswordController::class, 'reset']);
