<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Rombel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruController extends Controller
{
    // Admin: Get all guru
    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $gurus = Guru::with('user', 'waliKelasRombel')
            ->when($request->is_wali_kelas, function ($q) use ($request) {
                $q->where('is_wali_kelas', $request->boolean('is_wali_kelas'));
            })
            ->paginate(20);

        return response()->json([
            'data' => $gurus->map(function ($g) {
                return [
                    'id' => $g->id,
                    'user_id' => $g->user_id,
                    'nama_lengkap' => $g->nama_lengkap,
                    'nip' => $g->nip,
                    'nomor_telepon' => $g->nomor_telepon,
                    'is_wali_kelas' => $g->is_wali_kelas,
                    'rombel' => $g->waliKelasRombel?->nama,
                    'user' => [
                        'name' => $g->user->name,
                        'email' => $g->user->email,
                        'username' => $g->user->username,
                    ],
                ];
            }),
            'pagination' => [
                'current_page' => $gurus->currentPage(),
                'last_page' => $gurus->lastPage(),
                'per_page' => $gurus->perPage(),
                'total' => $gurus->total(),
            ],
        ]);
    }

    // Admin: Create guru
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:gurus,user_id',
            'nip' => 'required|string|unique:gurus,nip',
            'nama_lengkap' => 'required|string|max:255',
            'nomor_telepon' => 'nullable|string',
            'is_wali_kelas' => 'boolean',
            'wali_kelas_rombel_id' => 'nullable|exists:rombels,id',
        ]);

        $guru = Guru::create($validated);

        return response()->json([
            'message' => 'Guru created successfully',
            'data' => [
                'id' => $guru->id,
                'nama_lengkap' => $guru->nama_lengkap,
                'nip' => $guru->nip,
                'is_wali_kelas' => $guru->is_wali_kelas,
            ],
        ], 201);
    }

    // Admin: Update guru
    public function update($id, Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $guru = Guru::find($id);

        if (!$guru) {
            return response()->json(['message' => 'Guru not found'], 404);
        }

        $validated = $request->validate([
            'nip' => 'string|unique:gurus,nip,' . $id,
            'nama_lengkap' => 'string|max:255',
            'nomor_telepon' => 'nullable|string',
            'is_wali_kelas' => 'boolean',
            'wali_kelas_rombel_id' => 'nullable|exists:rombels,id',
        ]);

        $guru->update($validated);

        return response()->json([
            'message' => 'Guru updated successfully',
            'data' => [
                'id' => $guru->id,
                'nama_lengkap' => $guru->nama_lengkap,
                'is_wali_kelas' => $guru->is_wali_kelas,
            ],
        ]);
    }

    // Admin: Delete guru
    public function destroy($id)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $guru = Guru::find($id);

        if (!$guru) {
            return response()->json(['message' => 'Guru not found'], 404);
        }

        $guru->delete();

        return response()->json(['message' => 'Guru deleted successfully']);
    }
}
