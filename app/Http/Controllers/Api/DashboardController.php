<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('siswa')) {
            return $this->siswaDashboard();
        } elseif ($user->hasRole('guru')) {
            return $this->guruDashboard();
        } elseif ($user->hasRole('kesiswaan')) {
            return $this->kesiswaahnDashboard();
        } elseif ($user->hasRole('admin')) {
            return $this->adminDashboard();
        }

        return response()->json(['message' => 'Unauthorized'], 403);
    }

    private function siswaDashboard()
    {
        $siswaId = Auth::user()->siswa?->id;

        $stats = [
            'total' => Pengaduan::where('user_id', Auth::id())->count(),
            'pending' => Pengaduan::where('user_id', Auth::id())
                ->where('status', 'menunggu')->count(),
            'approved' => Pengaduan::where('user_id', Auth::id())
                ->where('status', 'disetujui_walikelas')->count(),
            'completed' => Pengaduan::where('user_id', Auth::id())
                ->where('status', 'selesai')->count(),
        ];

        $recentActivities = Pengaduan::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'title' => $p->title,
                    'description' => $p->description,
                    'timestamp' => $p->created_at->diffForHumans(),
                ];
            });

        return response()->json([
            'stats' => $stats,
            'recentActivities' => $recentActivities,
        ]);
    }

    private function guruDashboard()
    {
        $guruId = Auth::user()->guru?->id;
        $rombelId = Auth::user()->guru?->rombel?->id;

        $stats = [
            'total' => Pengaduan::whereHas('user.siswa', function ($q) use ($rombelId) {
                $q->where('rombel_id', $rombelId);
            })->count(),
            'pending' => Pengaduan::where('status', 'menunggu')
                ->whereHas('user.siswa', function ($q) use ($rombelId) {
                    $q->where('rombel_id', $rombelId);
                })->count(),
            'approved' => Pengaduan::where('status', 'disetujui_walikelas')
                ->where('approved_by', Auth::id())->count(),
            'completed' => Pengaduan::where('status', 'selesai')
                ->where('approved_by', Auth::id())->count(),
        ];

        return response()->json([
            'stats' => $stats,
            'recentActivities' => [],
        ]);
    }

    private function kesiswaahnDashboard()
    {
        $stats = [
            'total' => Pengaduan::count(),
            'pending' => Pengaduan::where('status', 'disetujui_walikelas')->count(),
            'approved' => Pengaduan::where('status', 'ditindak_kesiswaan')->count(),
            'completed' => Pengaduan::where('status', 'selesai')->count(),
        ];

        return response()->json([
            'stats' => $stats,
            'recentActivities' => [],
        ]);
    }

    private function adminDashboard()
    {
        $stats = [
            'total' => Pengaduan::count(),
            'pending' => Pengaduan::where('status', 'menunggu')->count(),
            'approved' => Pengaduan::where('status', 'disetujui_walikelas')->count(),
            'completed' => Pengaduan::where('status', 'selesai')->count(),
        ];

        $recentActivities = AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'title' => $log->action . ' ' . $log->model_type,
                    'description' => 'User: ' . ($log->user?->name ?? 'System'),
                    'timestamp' => $log->created_at->diffForHumans(),
                ];
            });

        return response()->json([
            'stats' => $stats,
            'recentActivities' => $recentActivities,
        ]);
    }
}
