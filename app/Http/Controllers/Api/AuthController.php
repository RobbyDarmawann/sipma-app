<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Validasi input dari frontend
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'role'     => 'required|in:mahasiswa,dosen'
        ]);

        if ($request->role === 'mahasiswa') {
            $user = Mahasiswa::where('NIM', $request->username)->first();
            
            // Cek user dan verifikasi password hash
            if (!$user || !Hash::check($request->password, $user->password_hash)) {
                return response()->json(['message' => 'Kredensial tidak valid'], 401);
            }
            
            // Buat token Sanctum
            $token = $user->createToken('auth_token', ['role:mahasiswa'])->plainTextToken;
            
            return response()->json([
                'message' => 'Login Mahasiswa Berhasil',
                'token'   => $token,
                'user'    => $user
            ]);
        }

        if ($request->role === 'dosen') {
            $user = Dosen::where('username_dosen', $request->username)->first();
            
            if (!$user || !Hash::check($request->password, $user->password_hash)) {
                return response()->json(['message' => 'Kredensial tidak valid'], 401);
            }
            
            $token = $user->createToken('auth_token', ['role:dosen'])->plainTextToken;
            
            return response()->json([
                'message' => 'Login Dosen Berhasil',
                'token'   => $token,
                'user'    => $user
            ]);
        }

        return response()->json(['message' => 'Role tidak valid'], 400);
    }

    public function logout(Request $request)
    {
        // Pengecekan ekstra agar tidak error jika token sudah kadaluarsa/tidak ada
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();
            return response()->json(['message' => 'Logout berhasil']);
        }

        return response()->json(['message' => 'Tidak ada sesi aktif'], 401);
    }
}