<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $user = User::create([
    'name'     => $request->name,
    'email'    => $request->email,
    'password' => Hash::make($request->password),
    'role'     => 'user', // Tambahkan baris ini sekarang
]);
        return response()->json([
            'message' => 'User berhasil didaftarkan',
            'data'    => $user
        ]);
    }

    public function login(Request $request)
    {
        // Cari user berdasarkan email
        $user = User::where('email', $request->email)->first();

        // Cek jika user tidak ada atau password salah
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Login gagal, email atau password salah'
            ], 401);
        }

        // Buat token menggunakan Sanctum
        $token = $user->createToken('token-api')->plainTextToken;

        return response()->json([
            'message' => 'Login sukses',
            'token'   => $token
        ]);
    }
}