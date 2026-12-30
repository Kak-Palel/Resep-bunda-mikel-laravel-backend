<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use App\Models\Comment;
use App\Models\Like;
use App\Models\User;
use App\Models\Follow;

class SocialController extends Controller
{
    public function post_comment(Recipe $recipe, Request $request) {
        $validated = $request->validate([
            "content" => 'required|string',
        ]);

        $validated["user_id"] = $request->user()->id;
        $validated["recipe_id"] = $recipe->id;

        $comment = Comment::create($validated);

        return response()->json($comment, 201);
    }

    public function get_comment(Recipe $recipe) {
        $comments = Comment::where("recipe_id", $recipe->id)->orderBy('updated_at')->get();

        return response()->json($comments, 201);
    }

    public function put_comment(Recipe $recipe, Comment $comment, Request $request) {
        $validated = $request->validate([
            "content" => 'required|string',
        ]);

        $validated["user_id"] = $request->user()->id;
        $validated["recipe_id"] = $recipe->id;

        if($comment->user_id != $request->user()->id) {
            return response("Forbidden\n", 401);
        }
        else{
            Comment::where("id", $comment["id"])->update($validated);
            return response()->json($comment, 201);
        }
    }

    public function delete_comment(Recipe $recipe, Comment $comment, Request $request) {
        if($recipe["author_id"] != $request->user()->id and $comment["user_id"] != $request->user()->id) {
            return response("Forbidden\n", 401);
        }
        else{
            $comment->delete();
        return response("", 204);
        }
    }

    public function post_like(Recipe $recipe, Request $request) {

        if (Like::where("recipe_id", $recipe->id)->where("user_id", $request->user()->id)->first() != null) {
            return response("Forbidden\n", 401);
        }
        else {
            $like = Like::create([
                "recipe_id" => $recipe->id,
                "user_id" => $request->user()->id
            ]);
            return response()->json($like, 201);
        }

    }

    public function delete_like(Recipe $recipe, Request $request) {
        $like = Like::where("recipe_id", $recipe->id)->where("user_id", $request->user()->id)->first();
        if($like == null) {
            return response("Forbidden\n", 401);
        }
        if($like["user_id"] != $request->user()->id) {
            return response("Forbidden\n", 401);
        }
        else{
            $like->delete();
            return response("", 204);
        }
    }

    public function post_follow(User $user, Request $request) {

        if (Follow::where("followed_id", $user->id)->where("following_id", $request->user()->id)->first() != null) {
            return response("Forbidden\n", 401);
        }
        if ( $user->id == $request->user()->id) {
            return response("Forbidden\n", 401);
        }
        else {
            $follow = Follow::create([
                "followed_id" => $user->id,
                "following_id" => $request->user()->id
            ]);
            return response()->json($follow, 201);
        }

    }

    public function delete_follow(User $user, Request $request) {
        $follow = Follow::where("followed_id", $user->id)->where("following_id", $request->user()->id)->first();
        if($follow == null) {
            return response("Forbidden\n", 401);
        }
        if($follow["following_id"] != $request->user()->id and $follow["followed_id"] != $request->user()->id) {
            return response("Forbidden\n", 401);
        }
        else{
            $follow->delete();
            return response("", 204);
        }
    }

}
