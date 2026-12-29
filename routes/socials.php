<?php

use Illuminate\Support\Facades\Route;

Route::post("/like", function () {return 0;})->middleware('auth:sanctum');
Route::post("/unlike", function () {return 0;})->middleware('auth:sanctum');
Route::post("/follow", function () {return 0;})->middleware('auth:sanctum');
Route::post("/unfollow", function () {return 0;})->middleware('auth:sanctum');
Route::post("/comment", function () {return 0;})->middleware('auth:sanctum');

