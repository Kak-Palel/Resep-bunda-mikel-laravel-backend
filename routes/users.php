<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::get("/user", function () {return 0;});
Route::get("/user/{user}", function () {return 0;});
Route::post("/user/register", [AuthController::class, "register"]);
Route::post("/user/login", [AuthController::class, "login"]);
Route::put("/user/{user}", function () {return 0;})->middleware('auth:sanctum');
Route::delete("/user/{user}", function () {return 0;})->middleware('auth:sanctum');
