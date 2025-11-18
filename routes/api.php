<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TestController;
use App\Http\Controllers\Api\SectionController;
use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\ResultController;
use App\Http\Controllers\Api\UserController;

Route::get('/user', function (Request $request) {
	return $request->user();
})->middleware('auth:sanctum');

// Authentication routes
Route::post('register', [UserController::class, 'register']);
Route::post('login', [UserController::class, 'login']);

// Test Management Routes (Admin)
Route::prefix('admin')->group(function () {
	Route::apiResource('tests', TestController::class);
	Route::apiResource('sections', SectionController::class);
	Route::apiResource('questions', QuestionController::class);
	Route::get('results', [ResultController::class, 'index']);
	Route::get('results/filter', [ResultController::class, 'filter']);
});

// Student Test Routes
Route::prefix('student')->group(function () {
	Route::get('tests/{test}', [TestController::class, 'show']);
	Route::post('tests/{test}/start', [TestController::class, 'start']);
	Route::post('tests/{test}/submit', [TestController::class, 'submit']);
	Route::get('results/{result}', [ResultController::class, 'show']);
});

// Public Test Access
Route::get('tests/access/{token}', [TestController::class, 'access']);
