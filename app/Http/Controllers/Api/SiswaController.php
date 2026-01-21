<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    // Admin: Get all siswa
    public function index(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $siswas = Siswa::with('user', 'rombel', 'kelas', 'jurusan')
            ->when($request->rombel_id, function ($q) use ($request) {
                $q->where('rombel_id', $request->rombel_id);
            })
            ->when($request->kelas_id, function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            })
            ->when($request->jurusan_id, function ($q) use ($request) {
                $q->where('jurusan_id', $request->jurusan_id);
            })
            ->paginate(20);

        return response()->json([
            'data' => $siswas->map(function ($s) {
                return [
                    'id' => $s->id,
                    'user_id' => $s->user_id,
                    'nis' => $s->nis,
                    'nama_lengkap' => $s->nama_lengkap,
                    'nomor_telepon' => $s->nomor_telepon,
                    'rombel' => $s->rombel?->nama,
                    'kelas' => $s->kelas?->nama,
                    'jurusan' => $s->jurusan?->nama,
                    'user' => [
                        'name' => $s->user->name,
                        'email' => $s->user->email,
                        'username' => $s->user->username,
                    ],
                ];
            }),
            'pagination' => [
                'current_page' => $siswas->currentPage(),
                'last_page' => $siswas->lastPage(),
                'per_page' => $siswas->perPage(),
                'total' => $siswas->total(),
            ],
        ]);
    }

    // Admin: Create siswa
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:siswas,user_id',
            'nis' => 'required|string|unique:siswas,nis',
            'nama_lengkap' => 'required|string|max:255',
            'nomor_telepon' => 'nullable|string',
            'nama_ortu' => 'nullable|string',
            'kontak_ortu' => 'nullable|string',
            'kelas_id' => 'required|exists:kelas,id',
            'jurusan_id' => 'required|exists:jurusans,id',
            'rombel_id' => 'required|exists:rombels,id',
        ]);

        $siswa = Siswa::create($validated);

        return response()->json([
            'message' => 'Siswa created successfully',
            'data' => [
                'id' => $siswa->id,
                'nis' => $siswa->nis,
                'nama_lengkap' => $siswa->nama_lengkap,
                'rombel' => $siswa->rombel?->nama,
            ],
        ], 201);
    }

    // Admin: Update siswa
    public function update($id, Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json(['message' => 'Siswa not found'], 404);
        }

        $validated = $request->validate([
            'nis' => 'string|unique:siswas,nis,' . $id,
            'nama_lengkap' => 'string|max:255',
            'nomor_telepon' => 'nullable|string',
            'nama_ortu' => 'nullable|string',
            'kontak_ortu' => 'nullable|string',
            'kelas_id' => 'exists:kelas,id',
            'jurusan_id' => 'exists:jurusans,id',
            'rombel_id' => 'exists:rombels,id',
        ]);

        $siswa->update($validated);

        return response()->json([
            'message' => 'Siswa updated successfully',
            'data' => [
                'id' => $siswa->id,
                'nis' => $siswa->nis,
                'nama_lengkap' => $siswa->nama_lengkap,
            ],
        ]);
    }

    // Admin: Delete siswa
    public function destroy($id)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $siswa = Siswa::find($id);

        if (!$siswa) {
            return response()->json(['message' => 'Siswa not found'], 404);
        }

        $siswa->delete();

        return response()->json(['message' => 'Siswa deleted successfully']);
    }
}
