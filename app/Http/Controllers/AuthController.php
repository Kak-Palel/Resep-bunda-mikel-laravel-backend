<?php

namespace App\Http\Controllers;

use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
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

        return response()->json($user, 201);
    }

    public function login(Request $request) {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string|min:8',
            'device_name' => 'required|string',
            'keep_me_logged_in' => 'sometimes|boolean'
        ]);

        $user = User::where('email', $validated["email"])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $user->tokens()->where("name", $validated["device_name"])->delete();

        $keep_me_logged_in = $validated['keep_me_logged_in'] ?? false;

        if($keep_me_logged_in) {
            $token =  $user->createToken($validated['device_name']);
        }
        else {
            $token =  $user->createToken($validated['device_name'], ['*'], now()->plus(days: 1));
        }

        return response()->json($token, 201);
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response("success", 204);
    }

    public function logout_device(Request $request, String $device_name) {
        $request->user()->tokens()->where("name", $device_name)->delete();
        return response("success", 204);
        }

        public function logout_all_device(Request $request) {
            $request->user()->tokens()->delete();
            return response("success", 204);
    }

}
