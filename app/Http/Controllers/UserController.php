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
     * Display a most followed chef.
     */
    public function index_followed(Request $request)
    {
        if($request->has('limit')) {
            return response()->json(User::withCount('followers')->orderByDesc("followers_count")->limit($request->limit)->get(), 200);
        }
        else {
            return response()->json(User::withCount('followers')->orderByDesc("followers_count")->get(), 200);
        }
    }

    /**
     * Display a most liked chef.
     */
    public function index_liked(Request $request)
    {
        if($request->has('limit')) {
            return response()->json(User::withCount('receivedLikes')->orderByDesc("received_likes_count")->limit($request->limit)->get(), 200);
        }
        else {
            return response()->json(User::withCount('receivedLikes')->orderByDesc("received_likes_count")->get(), 200);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return response()->json(User::where("id", $user->id)->with(["likes:id,user_id,recipe_id", "recipes:id,author_id,title", "following:followed_id,following_id", "followers:following_id,followed_id"])->first(), 200);
    }

    public function show_recipes(User $user)
    {
        return response()->json($user->recipes()->get(), 200);
    }

    /**
    * Search a user with typo protection.
    */
    public function search(Request $request)
    {
        $validated = $request->validate(['q' => 'required|string|max:255']);

        $query = strtolower(trim($validated['q']));
        $threshold = 0.3;

        $users = User::query()->get(['id', 'name', 'email'])->map(function (User $user) use ($query) {
                $name = strtolower($user->name);

                if (str_contains($name, $query)) {
                    $user->score = 0.0;
                    return $user;
                }

                $maxLen = max(strlen($query), strlen($name));
                $user->score = $maxLen > 0
                    ? levenshtein($query, $name) / $maxLen
                    : 1.0;

                return $user;
            })->filter(fn (User $user) => $user->score <= $threshold)->sortBy('score')->values();

        return response()->json($users, 200);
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
