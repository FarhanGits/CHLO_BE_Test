<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function register(Request $request) {
        try {
            $input = $request->all();
    
            $hashed_password = Hash::make($input['password']);
            $input['password'] = $hashed_password;
    
            User::create($input);
        } catch (Exception $e) {
        }
    }

    public function login(Request $request) {
        try {
            $user = User::where('email', $request->email)->first();
            if (!$user) {
                return response()->json([
                    'message' => 'Invalid credentials'
                ], 401);
            }

            $is_password_match = Hash::check($request->password, $user->password);
            if (!$is_password_match) {
                return response()->json([
                    'message' => 'Invalid credentials'
                ], 401);
            }
    
            $token = $user->createToken('api-token')->plainTextToken;
    
            return response()->json([
                'message' => 'Login success!',
                'token' => $token,
            ], 200);
        } catch(Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                'message' => 'Internal server error!'
            ], 500);
        }
    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout success!'
        ], 200);
    }
}
