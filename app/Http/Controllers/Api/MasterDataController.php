<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\Rombel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MasterDataController extends Controller
{
    // ===== JURUSAN =====
    public function getJurusans(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $jurusans = Jurusan::all();

        return response()->json([
            'data' => $jurusans->map(function ($j) {
                return [
                    'id' => $j->id,
                    'nama' => $j->nama,
                    'kode' => $j->kode,
                ];
            }),
        ]);
    }

    public function createJurusan(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'required|string|unique:jurusans,kode',
            'deskripsi' => 'nullable|string',
        ]);

        $jurusan = Jurusan::create($validated);

        return response()->json([
            'message' => 'Jurusan created successfully',
            'data' => [
                'id' => $jurusan->id,
                'nama' => $jurusan->nama,
                'kode' => $jurusan->kode,
            ],
        ], 201);
    }

    public function updateJurusan($id, Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $jurusan = Jurusan::find($id);

        if (!$jurusan) {
            return response()->json(['message' => 'Jurusan not found'], 404);
        }

        $validated = $request->validate([
            'nama' => 'string|max:255',
            'kode' => 'string|unique:jurusans,kode,' . $id,
            'deskripsi' => 'nullable|string',
        ]);

        $jurusan->update($validated);

        return response()->json([
            'message' => 'Jurusan updated successfully',
            'data' => [
                'id' => $jurusan->id,
                'nama' => $jurusan->nama,
            ],
        ]);
    }

    public function deleteJurusan($id)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $jurusan = Jurusan::find($id);

        if (!$jurusan) {
            return response()->json(['message' => 'Jurusan not found'], 404);
        }

        $jurusan->delete();

        return response()->json(['message' => 'Jurusan deleted successfully']);
    }

    // ===== KELAS =====
    public function getKelas(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $kelas = Kelas::all();

        return response()->json([
            'data' => $kelas->map(function ($k) {
                return [
                    'id' => $k->id,
                    'nama' => $k->nama,
                    'tingkat' => $k->tingkat,
                ];
            }),
        ]);
    }

    public function createKelas(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tingkat' => 'required|in:X,XI,XII',
        ]);

        $kelas = Kelas::create($validated);

        return response()->json([
            'message' => 'Kelas created successfully',
            'data' => [
                'id' => $kelas->id,
                'nama' => $kelas->nama,
                'tingkat' => $kelas->tingkat,
            ],
        ], 201);
    }

    public function updateKelas($id, Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $kelas = Kelas::find($id);

        if (!$kelas) {
            return response()->json(['message' => 'Kelas not found'], 404);
        }

        $validated = $request->validate([
            'nama' => 'string|max:255',
            'tingkat' => 'in:X,XI,XII',
        ]);

        $kelas->update($validated);

        return response()->json([
            'message' => 'Kelas updated successfully',
            'data' => [
                'id' => $kelas->id,
                'nama' => $kelas->nama,
            ],
        ]);
    }

    public function deleteKelas($id)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $kelas = Kelas::find($id);

        if (!$kelas) {
            return response()->json(['message' => 'Kelas not found'], 404);
        }

        $kelas->delete();

        return response()->json(['message' => 'Kelas deleted successfully']);
    }

    // ===== ROMBEL =====
    public function getRombels(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $rombels = Rombel::with('kelas', 'jurusan', 'waliKelas.user')
            ->when($request->kelas_id, function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            })
            ->when($request->jurusan_id, function ($q) use ($request) {
                $q->where('jurusan_id', $request->jurusan_id);
            })
            ->get();

        return response()->json([
            'data' => $rombels->map(function ($r) {
                return [
                    'id' => $r->id,
                    'nama' => $r->nama,
                    'kode' => $r->kode,
                    'kelas' => $r->kelas?->nama,
                    'jurusan' => $r->jurusan?->nama,
                    'wali_kelas' => $r->waliKelas?->nama_lengkap,
                ];
            }),
        ]);
    }

    public function createRombel(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'required|string|unique:rombels,kode',
            'kelas_id' => 'required|exists:kelas,id',
            'jurusan_id' => 'required|exists:jurusans,id',
            'wali_kelas_guru_id' => 'nullable|exists:gurus,id',
        ]);

        $rombel = Rombel::create($validated);

        return response()->json([
            'message' => 'Rombel created successfully',
            'data' => [
                'id' => $rombel->id,
                'nama' => $rombel->nama,
                'kode' => $rombel->kode,
            ],
        ], 201);
    }

    public function updateRombel($id, Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $rombel = Rombel::find($id);

        if (!$rombel) {
            return response()->json(['message' => 'Rombel not found'], 404);
        }

        $validated = $request->validate([
            'nama' => 'string|max:255',
            'kode' => 'string|unique:rombels,kode,' . $id,
            'kelas_id' => 'exists:kelas,id',
            'jurusan_id' => 'exists:jurusans,id',
            'wali_kelas_guru_id' => 'nullable|exists:gurus,id',
        ]);

        $rombel->update($validated);

        return response()->json([
            'message' => 'Rombel updated successfully',
            'data' => [
                'id' => $rombel->id,
                'nama' => $rombel->nama,
            ],
        ]);
    }

    public function deleteRombel($id)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $rombel = Rombel::find($id);

        if (!$rombel) {
            return response()->json(['message' => 'Rombel not found'], 404);
        }

        $rombel->delete();

        return response()->json(['message' => 'Rombel deleted successfully']);
    }
}
