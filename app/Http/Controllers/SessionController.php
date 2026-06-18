<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SessionController extends Controller
{
    // 1. Menyimpan data ke dalam Session
    public function storeSession(Request $request)
    {
        // Menyimpan nama lengkap Anda dan peran ke dalam session web
        $request->session()->put('user_login', 'RIZKY ALGHI BHISMA RAMADHAN');
        $request->session()->put('role', 'Mahasiswa TIF');
        
        return response()->json([
            'message' => 'Session data TIF berhasil disimpan!',
            'session_stored' => [
                'user_login' => $request->session()->get('user_login'),
                'role' => $request->session()->get('role')
            ]
        ]);
    }

    // 2. Mengambil data dari Session
    public function getSession(Request $request)
    {
        // Memeriksa apakah session 'user_login' ada
        if ($request->session()->has('user_login')) {
            return response()->json([
                'status' => 'Session Aktif',
                'user_login' => $request->session()->get('user_login'),
                'role' => $request->session()->get('role')
            ]);
        }
        
        return response()->json(['message' => 'Tidak ada session aktif.'], 401);
    }

    // 3. Menghapus Session (Simulasi Logout)
    public function deleteSession(Request $request)
    {
        // Menghapus data session spesifik
        $request->session()->forget(['user_login', 'role']);
        
        return response()->json(['message' => 'Session data TIF berhasil dihapus!']);
    }
}