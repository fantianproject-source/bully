<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    // Get monthly report
    public function bulanan(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole(['admin', 'kesiswaan'])) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;
        $rombelId = $request->rombel_id;
        $jurusanId = $request->jurusan_id;

        // Get pengaduan for the month
        $pengaduans = Pengaduan::whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->when($rombelId, function ($q) use ($rombelId) {
                $q->whereHas('siswa', function ($subq) use ($rombelId) {
                    $subq->where('rombel_id', $rombelId);
                });
            })
            ->when($jurusanId, function ($q) use ($jurusanId) {
                $q->whereHas('siswa', function ($subq) use ($jurusanId) {
                    $subq->where('jurusan_id', $jurusanId);
                });
            })
            ->get();

        // Get unique siswa count
        $siswaPengaduan = $pengaduans->pluck('siswa_id')->unique()->count();

        // Breakdown by status
        $breakdown = [
            'menunggu_persetujuan' => $pengaduans->where('status', 'menunggu_persetujuan')->count(),
            'disetujui_walikelas' => $pengaduans->where('status', 'disetujui_walikelas')->count(),
            'ditolak_walikelas' => $pengaduans->where('status', 'ditolak_walikelas')->count(),
            'ditindak_kesiswaan' => $pengaduans->where('status', 'ditindak_kesiswaan')->count(),
            'selesai' => $pengaduans->where('status', 'selesai')->count(),
        ];

        // Breakdown by kategori
        $kategori = [
            'verbal' => $pengaduans->where('kategori', 'verbal')->count(),
            'fisik' => $pengaduans->where('kategori', 'fisik')->count(),
            'siber' => $pengaduans->where('kategori', 'siber')->count(),
            'lainnya' => $pengaduans->where('kategori', 'lainnya')->count(),
        ];

        // Compare with previous month
        $previousBulan = $bulan === 1 ? 12 : $bulan - 1;
        $previousTahun = $bulan === 1 ? $tahun - 1 : $tahun;

        $previousPengaduans = Pengaduan::whereMonth('created_at', $previousBulan)
            ->whereYear('created_at', $previousTahun)
            ->when($rombelId, function ($q) use ($rombelId) {
                $q->whereHas('siswa', function ($subq) use ($rombelId) {
                    $subq->where('rombel_id', $rombelId);
                });
            })
            ->when($jurusanId, function ($q) use ($jurusanId) {
                $q->whereHas('siswa', function ($subq) use ($jurusanId) {
                    $subq->where('jurusan_id', $jurusanId);
                });
            })
            ->get();

        $previousSiswaPengaduan = $previousPengaduans->pluck('siswa_id')->unique()->count();

        return response()->json([
            'periode' => [
                'bulan' => $bulan,
                'tahun' => $tahun,
            ],
            'current_month' => [
                'total_pengaduan' => count($pengaduans),
                'total_siswa' => $siswaPengaduan,
                'breakdown_status' => $breakdown,
                'breakdown_kategori' => $kategori,
            ],
            'previous_month' => [
                'total_pengaduan' => count($previousPengaduans),
                'total_siswa' => $previousSiswaPengaduan,
            ],
            'comparison' => [
                'pengaduan_trend' => count($pengaduans) - count($previousPengaduans),
                'siswa_trend' => $siswaPengaduan - $previousSiswaPengaduan,
            ],
        ]);
    }

    // Get audit log
    public function auditLog(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $logs = \App\Models\AuditLog::when($request->actor_role, function ($q) use ($request) {
            $q->where('actor_role', $request->actor_role);
        })
            ->when($request->action, function ($q) use ($request) {
                $q->where('action', $request->action);
            })
            ->when($request->entity_type, function ($q) use ($request) {
                $q->where('entity_type', $request->entity_type);
            })
            ->latest()
            ->paginate(50);

        return response()->json([
            'data' => $logs->map(function ($log) {
                return [
                    'id' => $log->id,
                    'actor_role' => $log->actor_role,
                    'actor_name' => $log->actor?->name,
                    'action' => $log->action,
                    'action_label' => $log->getActionLabel(),
                    'entity_type' => $log->entity_type,
                    'entity_id' => $log->entity_id,
                    'ip_address' => $log->ip_address,
                    'meta' => $log->meta,
                    'created_at' => $log->created_at?->format('Y-m-d H:i:s'),
                ];
            }),
            'pagination' => [
                'current_page' => $logs->currentPage(),
                'last_page' => $logs->lastPage(),
                'per_page' => $logs->perPage(),
                'total' => $logs->total(),
            ],
        ]);
    }
}
