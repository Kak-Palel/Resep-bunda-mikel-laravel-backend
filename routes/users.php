<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;


Route::get("/user", [UserController::class, "index"]);
Route::get("/user/{user}", [UserController::class, "show"]);
Route::post("/user/register", [AuthController::class, "register"]);
Route::post("/user/login", [AuthController::class, "login"]);
Route::put("/user", [UserController::class, "update"])->middleware('auth:sanctum');
Route::delete("/user", [UserController::class, "destroy"])->middleware('auth:sanctum');
