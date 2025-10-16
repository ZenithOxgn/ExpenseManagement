<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    //
    public function register (Request $request){
        // 1. Validate the input
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ]);

        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422 );
        }
        // 2. Create the user
        $user = User::create([
            'name' =>$validatedData['name'],
            'email' =>$validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);
        // 3. Create a token (This is the secure key the client will use)
        $token = $user->createToken('api-token')->plainTextToken;
         // 4. Return the response
        return response()->json([
            'user' => $user,
            'token' => $token,
            'message' => 'User registered and logged in successfully.'
        ], 201);
    }

    public function login(Request $request){
         // 1. Validate the input
        $request->validate([
            'email'=>'required|email',
            'password'=> 'required',
        ]);
        // 2. Check credentials (Standard Laravel method)
        $user = User::where('email',$request->email)->first();

        if (!$user|| !Hash::check($request->password, $user->password)) {
            # code...
            return response()->json([
                'message' => 'Invalid credentials.',
            ], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'message' => 'Login successful.'
        ]);
    }

    public function logout(Request $request)
    {
        // 1. Get the authenticated user (via the Sanctum token in the Authorization header)
        // 2. Get the current token used for this request
        // 3. Delete that token from the database
        $request->user()->currentAccessToken()->delete();

        // 4. Return a successful, empty response
        return response()->json([
            'message' => 'Logged out successfully.'
        ], 200);
    }
}
