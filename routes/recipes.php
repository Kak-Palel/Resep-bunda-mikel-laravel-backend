<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;

// default CRUD
Route::get("/recipe", [RecipeController::class, "index"]);
Route::get("/recipe/{recipe}", [RecipeController::class, "show"]);
Route::post("/recipe", [RecipeController::class, "store"])->middleware('auth:sanctum');
Route::put("/recipe/{recipe}", [RecipeController::class, "update"])->middleware('auth:sanctum');
Route::delete("/recipe/{recipe}", [RecipeController::class, "destroy"])->middleware('auth:sanctum');

// recommendations
Route::get("/recommendation/top_recent_recipe", [RecipeController::class, "index_recent"]);
Route::get("/recommendation/top_liked_recipe", [RecipeController::class, "index_liked"]);

// search
Route::get("/search/recipe", [RecipeController::class, "search"]);
