<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request) {
        $validated = $request->validate([
            "name" => 'required|string|max:256',
            "email" => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:8'
        ]);

        $user = User::create($validated);
        $token =  $user->createToken('api-token-baby');

        return response()->json([

            'user' => $user,
            'token' => $token,
        ], 201);
    }

    public function login(Request $request) {

    }
}
