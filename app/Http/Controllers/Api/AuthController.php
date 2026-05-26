<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // POST /api/auth/register
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('summitsync')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil!',
            'data'    => [
                'user'  => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                ],
                'token' => $token,
            ],
        ], 201);
    }

    // POST /api/auth/login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        // Hapus token lama
        $user->tokens()->delete();

        $token = $user->createToken('summitsync')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil!',
            'data'    => [
                'user'  => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                ],
                'token' => $token,
            ],
        ]);
    }

    // POST /api/auth/logout
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil!',
        ]);
    }

    // GET /api/auth/me
    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'data'    => [
                'id'    => $request->user()->id,
                'name'  => $request->user()->name,
                'email' => $request->user()->email,
            ],
        ]);
    }

    // GET /api/auth/stats
    public function stats(Request $request)
    {
        $userId = $request->user()->id;

        // Total pendakian (semua booking CONFIRMED)
        $totalPendakian = Booking::where('user_id', $userId)
            ->where('status', 'CONFIRMED')
            ->count();

        // Jalur favorit (jalur yang paling sering di-booking)
        $jalurFavorit = Booking::where('user_id', $userId)
            ->where('status', 'CONFIRMED')
            ->selectRaw('route_name, COUNT(*) as total')
            ->groupBy('route_name')
            ->orderByDesc('total')
            ->first();

        // Tiket aktif (CONFIRMED dengan hiking_date >= hari ini)
        $tiketAktif = Booking::where('user_id', $userId)
            ->where('status', 'CONFIRMED')
            ->where('hiking_date', '>=', today())
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total_pendakian' => $totalPendakian,
                'jalur_favorit' => $jalurFavorit ? str_replace('Jalur ', '', $jalurFavorit->route_name) : '-',
                'tiket_aktif'     => $tiketAktif,
            ],
        ]);
    }
}
