<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $validated['username'])
            ->orWhere('email', $validated['username'])
            ->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        if ($user->status !== 'active') {
            return response()->json(['message' => 'User account is not active'], 403);
        }

        AuditLogService::login($user->id);

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username,
                'role' => $user->role?->name,
                'role_display' => $user->role?->display_name,
            ],
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        
        if ($user) {
            AuditLogService::logout($user->id);
            $user->currentAccessToken()->delete();
        }

        return response()->json(['message' => 'Logout successful']);
    }

    public function me(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $data = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'username' => $user->username,
            'role' => $user->role?->name,
            'role_display' => $user->role?->display_name,
            'status' => $user->status,
        ];

        // Add role-specific data
        if ($user->hasRole('siswa')) {
            $siswa = $user->siswa;
            $data['siswa'] = [
                'id' => $siswa?->id,
                'nis' => $siswa?->nis,
                'nama_lengkap' => $siswa?->nama_lengkap,
                'rombel' => $siswa?->rombel?->nama,
                'kelas' => $siswa?->kelas?->nama,
                'jurusan' => $siswa?->jurusan?->nama,
            ];
        } elseif ($user->hasRole('guru')) {
            $guru = $user->guru;
            $data['guru'] = [
                'id' => $guru?->id,
                'nip' => $guru?->nip,
                'nama_lengkap' => $guru?->nama_lengkap,
                'is_wali_kelas' => $guru?->is_wali_kelas,
                'rombel' => $guru?->waliKelasRombel?->nama,
            ];
        }

        return response()->json(['user' => $data]);
    }

    public function refresh(Request $request)
    {
        $user = Auth::user();
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'token' => $token,
        ]);
    }
}
