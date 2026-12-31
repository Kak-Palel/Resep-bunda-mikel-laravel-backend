<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// auth
Route::post("/auth/register", [AuthController::class, "register"]);
Route::post("/auth/login", [AuthController::class, "login"]);
Route::delete("/auth/logout", [AuthController::class, "logout"])->middleware('auth:sanctum');
Route::delete("/auth/logout/{device_name}", [AuthController::class, "logout_device"])->middleware('auth:sanctum');
Route::delete("/auth/logout_all", [AuthController::class, "logout_all_device"])->middleware('auth:sanctum');

// basic crud
Route::get("/user", [UserController::class, "index"]);
Route::get("/user/{user}", [UserController::class, "show"]);
Route::get("/user/{user}/recipe", [UserController::class, "show_recipes"]);
Route::put("/user", [UserController::class, "update"])->middleware('auth:sanctum');
Route::delete("/user", [UserController::class, "destroy"])->middleware('auth:sanctum');

// recommendations
Route::get("/recommendation/top_followed_chef", [UserController::class, "index_followed"]);
Route::get("/recommendation/top_liked_chef", [UserController::class, "index_liked"]);

// search
Route::get("/search/user", [UserController::class, "search"]);
