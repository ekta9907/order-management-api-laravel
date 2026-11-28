<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;

class AuthController extends Controller
{
            

 public function register(RegisterRequest $request)
    {


        //1. validate first with RegisterRequest

        // 2. Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer',
        ]);

        // 3. Generate Sanctum token
        $token = $user->createToken('auth_token')->plainTextToken;

        // 4. Return JSON response
        return response()->json([
            'status' => true,
            'message' => 'Registration successful',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
                'token' => $token,
                'token_type' => 'Bearer',
            ],
        ], 201);
    }




public function login(LoginRequest $request)
{
    // 1. Validate request with LoginRequest

    // 2. serach user by email
    $user = User::where('email', $request->email)->first();

    // 3. Verify user and password
    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid email or password',
        ], 401);
    }

    // 4. Generate Sanctum token
    $token = $user->createToken('auth_token')->plainTextToken;

    // 5. Return response
    return response()->json([
        'status' => true,
        'message' => 'Login successful',
        'data' => [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'token' => $token,
            'token_type' => 'Bearer',
        ],
    ], 200);
}

    
    }
