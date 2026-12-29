<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Recipe::all(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "title" => 'required|string|max:256',
            "description" => 'string',
            'image' => 'string',
            'ingredients' => 'required|array',
            'instructions' => 'required|array',
            'time_to_create' => 'required|integer',
            'difficulty' => 'required|integer|max:3',
            'servings' => 'required|integer',
        ]);

        $validated["author"] = $request->user()["id"];
        $validated["ingredients"] = "[" . implode(",",$validated["ingredients"]) . "]";
        $validated["instructions"] = "[" . implode(",",$validated["instructions"]) . "]";

        $recipe = Recipe::create($validated);

        return response()->json($validated, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Recipe $recipe)
    {
        return response()->json($recipe, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Recipe $recipe)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recipe $recipe)
    {
        $recipe->delete();
        return response("", 204);
    }
}
