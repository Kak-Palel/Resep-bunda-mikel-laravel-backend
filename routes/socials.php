<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SocialController;

Route::post("/recipe/{recipe}/like", [SocialController::class, "post_like"])->middleware('auth:sanctum');
Route::delete("/recipe/{recipe}/like", [SocialController::class, "delete_like"])->middleware('auth:sanctum');

Route::get("/recipe/{recipe}/comment", [SocialController::class, "get_comment"]);
Route::post("/recipe/{recipe}/comment", [SocialController::class, "post_comment"])->middleware('auth:sanctum');
Route::put("/recipe/{recipe}/comment/{comment}", [SocialController::class, "put_comment"])->middleware('auth:sanctum');
Route::delete("/recipe/{recipe}/comment/{comment}", [SocialController::class, "delete_comment"])->middleware('auth:sanctum');

Route::post("/user/{user}/follow", [SocialController::class, "post_follow"])->middleware('auth:sanctum');
Route::delete("/user/{user}/follow", [SocialController::class, "delete_follow"])->middleware('auth:sanctum');
