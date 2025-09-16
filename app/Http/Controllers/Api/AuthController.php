<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // POST /api/register
    public function register(Request $r) {
        $data = $r->validate([
            'name' => ['required','string','max:150'],
            'email' => ['required','email','unique:users,email'],
            'password' => ['required','string','min:6'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email'=> $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return response()->json(['message' => 'Registered'], 201);
    }

    // POST /api/login
    public function login(Request $r) {
        $data = $r->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Personal access token
        $token = $user->createToken('flutter-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => ['id'=>$user->id, 'name'=>$user->name, 'email'=>$user->email],
        ]);
    }

    // POST /api/logout  (butuh header Authorization: Bearer <token>)
    public function logout(Request $r) {
        $r->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }
}

