<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
	/**
	 * Register a new user
	 */
	public function register(Request $request)
	{
		try {
			$request->validate([
				'name' => 'required|string|max:255',
				'email' => 'required|string|email|max:255|unique:users',
				'password' => 'required|string|min:8|confirmed',
			]);

			$user = User::create([
				'name' => $request->name,
				'email' => $request->email,
				'password' => Hash::make($request->password),
			]);

			$token = $user->createToken('auth_token')->plainTextToken;

			return response()->json([
				'access_token' => $token,
				'token_type' => 'Bearer',
				'user' => $user
			]);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to register user: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Login user
	 */
	public function login(Request $request)
	{
		try {
			$request->validate([
				'email' => 'required|string|email',
				'password' => 'required|string',
			]);

			$user = User::where('email', $request->email)->first();

			if (!$user || !Hash::check($request->password, $user->password)) {
				return response()->json([
					'message' => 'Invalid credentials'
				], 401);
			}

			$token = $user->createToken('auth_token')->plainTextToken;

			return response()->json([
				'access_token' => $token,
				'token_type' => 'Bearer',
				'user' => $user
			]);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to login user: ' . $e->getMessage()], 500);
		}
	}
}
