<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request) {
        $fields = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed'
            // via confirmed controleert veld password_confirmation
        ]);

        $user = User::create($fields);

        $token = $user->createToken($request->name);

        return [ 
            'user' => $user,
            'token' => $token->plainTextToken
        ];

    }

    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email|exists:users',
            'password' => 'required'
        ]);
        
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            //return [ 
            //    'message' => 'The provided credentials are incorrect.'
            //];
            
            // use structure of error message of standard Resource output
            return [
                'errors' => [
                    'email' => ['The provided credentials are incorrect.']
                ] 
            ];
        }

        $token = $user->createToken($user->name);

        return [ 
            'user' => $user,
            'token' => $token->plainTextToken
        ];
    }

    public function logout(Request $request) {
        // delete all tokens
        $request->user()->tokens()->delete();
        return [ 
            'message' => 'You are logged out'
        ];
    }

}
