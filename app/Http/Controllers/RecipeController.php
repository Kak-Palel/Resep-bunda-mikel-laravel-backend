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
        return response()->json(Recipe::withCount('likes')->get(), 200);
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

        $validated["author_id"] = $request->user()->id;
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
        return response()->json(Recipe::where("id", $recipe->id)->withCount('likes')->first(), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Recipe $recipe)
    {
        $validated = $request->validate([
            "title" => 'sometimes|string|max:256',
            "description" => 'sometimes|string',
            'image' => 'sometimes|string',
            'ingredients' => 'sometimes|array',
            'instructions' => 'sometimes|array',
            'time_to_create' => 'sometimes|integer',
            'difficulty' => 'sometimes|integer|max:3',
            'servings' => 'sometimes|integer',
        ]);

        if(array_key_exists("ingredients", $validated)) {
            $validated["ingredients"] = "[" . implode(",",$validated["ingredients"]) . "]";
        }
        if(array_key_exists("instructions", $validated)) {
            $validated["instructions"] = "[" . implode(",",$validated["instructions"]) . "]";
        }

        if($recipe["author_id"] != $request->user()->id) {
            return response("Forbidden\n", 401);
        }
        else {
            Recipe::where("id", $recipe["id"])->update($validated);
            return response($validated, 200);
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recipe $recipe, Request $request)
    {
        if($recipe["author_id"] != $request->user()->id) {
            return response("Forbidden\n", 401);
        }
        else{
            $recipe->delete();
            return response("", 204);
        }
    }
}
