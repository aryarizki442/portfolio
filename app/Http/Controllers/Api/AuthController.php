<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Email atau password salah'
            ], 401);
        }

        // Token sementara (bisa diganti dengan Sanctum)
        $token = bin2hex(random_bytes(32));

        // Simpan token ke database
        $user->api_token = $token;
        $user->save();

        return response()->json([
            'message' => 'Login berhasil',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $token = $request->bearerToken(); // Ambil token dari Authorization: Bearer <token>

        $user = User::where('api_token', $token)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Token tidak valid atau tidak ditemukan.'
            ], 401);
        }

        // Kosongkan token
        $user->api_token = null;
        $user->save();

        return response()->json([
            'message' => 'Logout berhasil.'
        ]);
    }
}
