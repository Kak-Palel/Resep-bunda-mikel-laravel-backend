<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(User::with(["likes:id,user_id,recipe_id", "recipes:id,author_id,title", "following:followed_id,following_id", "followers:following_id,followed_id"])->get(), 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return response()->json(User::where("id", $user->id)->with(["likes:id,user_id,recipe_id", "recipes:id,author_id,title", "following:followed_id,following_id", "followers:following_id,followed_id"])->first(), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            "name" => 'sometimes|string|max:256',
            "email" => 'sometimes|string|email|unique:users,email',
            'password' => 'sometimes|string|min:8'
        ]);

        $request->user()->update($validated);

        return response($validated, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $request->user()->delete();
        return response("", 204);
    }
}
