<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\PengaduanBukti;
use App\Models\PengaduanChat;
use App\Services\AuditLogService;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengaduanController extends Controller
{
    // Siswa: Create Pengaduan
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('siswa')) {
            return response()->json(['message' => 'Only siswa can create pengaduan'], 403);
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|in:verbal,fisik,siber,lainnya',
            'kronologi' => 'required|string',
            'lokasi' => 'nullable|string',
            'tanggal_kejadian' => 'required|date',
            'terlapor' => 'nullable|string|max:255',
            'kelas_terlapor' => 'nullable|string',
            'is_anonim' => 'boolean',
            'bukti.*' => 'file|mimes:jpeg,png,jpg,pdf,doc,docx,xls,xlsx|max:10240',
        ]);

        $siswa = $user->siswa;

        if (!$siswa) {
            return response()->json(['message' => 'User is not registered as siswa'], 400);
        }

        try {
            DB::beginTransaction();

            $pengaduan = Pengaduan::create([
                'siswa_id' => $siswa->id,
                'judul' => $validated['judul'],
                'kategori' => $validated['kategori'],
                'kronologi' => $validated['kronologi'],
                'lokasi' => $validated['lokasi'] ?? null,
                'tanggal_kejadian' => $validated['tanggal_kejadian'],
                'terlapor' => $validated['terlapor'] ?? null,
                'kelas_terlapor' => $validated['kelas_terlapor'] ?? null,
                'is_anonim' => $validated['is_anonim'] ?? false,
                'status' => 'menunggu_persetujuan',
            ]);

            // Upload bukti if provided
            if ($request->hasFile('bukti')) {
                foreach ($request->file('bukti') as $file) {
                    try {
                        $fileData = FileUploadService::uploadPengaduanBukti($file);
                        PengaduanBukti::create([
                            'pengaduan_id' => $pengaduan->id,
                            'file_url' => $fileData['file_url'],
                            'file_type' => $fileData['file_type'],
                            'original_filename' => $fileData['original_filename'],
                            'file_size' => $fileData['file_size'],
                        ]);
                    } catch (\Exception $e) {
                        // Log and continue with other files
                        \Log::warning('Failed to upload bukti: ' . $e->getMessage());
                    }
                }
            }

            AuditLogService::createPengaduan($pengaduan->id, $validated);

            DB::commit();

            return response()->json([
                'message' => 'Pengaduan created successfully',
                'data' => $this->formatPengaduan($pengaduan),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error creating pengaduan: ' . $e->getMessage()], 500);
        }
    }

    // Siswa: View own pengaduan
    public function indexSiswa(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('siswa')) {
            return response()->json(['message' => 'Only siswa can access this'], 403);
        }

        $siswa = $user->siswa;

        if (!$siswa) {
            return response()->json(['message' => 'User is not registered as siswa'], 400);
        }

        $pengaduans = $siswa->pengaduans()
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $pengaduans->map(fn($p) => $this->formatPengaduan($p)),
            'pagination' => [
                'current_page' => $pengaduans->currentPage(),
                'last_page' => $pengaduans->lastPage(),
                'per_page' => $pengaduans->perPage(),
                'total' => $pengaduans->total(),
            ],
        ]);
    }

    // Guru: View pengaduan dari siswanya (jika wali kelas)
    public function indexGuru(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('guru')) {
            return response()->json(['message' => 'Only guru can access this'], 403);
        }

        $guru = $user->guru;

        if (!$guru) {
            return response()->json(['message' => 'User is not registered as guru'], 400);
        }

        $query = Pengaduan::query();

        if ($guru->isWaliKelas()) {
            $rombelId = $guru->getRombelId();
            $query = $query->whereHas('siswa', function ($q) use ($rombelId) {
                $q->where('rombel_id', $rombelId);
            });
        } else {
            // Non-wali kelas guru tidak bisa melihat pengaduan
            return response()->json([
                'message' => 'Only wali kelas can view pengaduan',
                'data' => [],
            ]);
        }

        $pengaduans = $query
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $pengaduans->map(fn($p) => $this->formatPengaduan($p)),
            'pagination' => [
                'current_page' => $pengaduans->currentPage(),
                'last_page' => $pengaduans->lastPage(),
                'per_page' => $pengaduans->perPage(),
                'total' => $pengaduans->total(),
            ],
        ]);
    }

    // Kesiswaan: View pengaduan yang sudah disetujui wali kelas
    public function indexKesiswaan(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('kesiswaan')) {
            return response()->json(['message' => 'Only kesiswaan can access this'], 403);
        }

        $pengaduans = Pengaduan::where('status', '!=', 'menunggu_persetujuan')
            ->where('status', '!=', 'ditolak_walikelas')
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $pengaduans->map(fn($p) => $this->formatPengaduan($p)),
            'pagination' => [
                'current_page' => $pengaduans->currentPage(),
                'last_page' => $pengaduans->lastPage(),
                'per_page' => $pengaduans->perPage(),
                'total' => $pengaduans->total(),
            ],
        ]);
    }

    // Admin: View all pengaduan
    public function indexAdmin(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            return response()->json(['message' => 'Only admin can access this'], 403);
        }

        $pengaduans = Pengaduan::when($request->status, function ($q) use ($request) {
            $q->where('status', $request->status);
        })
            ->when($request->rombel_id, function ($q) use ($request) {
                $q->whereHas('siswa', function ($subq) use ($request) {
                    $subq->where('rombel_id', $request->rombel_id);
                });
            })
            ->latest()
            ->paginate(10);

        return response()->json([
            'data' => $pengaduans->map(fn($p) => $this->formatPengaduan($p)),
            'pagination' => [
                'current_page' => $pengaduans->currentPage(),
                'last_page' => $pengaduans->lastPage(),
                'per_page' => $pengaduans->perPage(),
                'total' => $pengaduans->total(),
            ],
        ]);
    }

    // Get detail pengaduan
    public function show($id)
    {
        $user = Auth::user();
        $pengaduan = Pengaduan::find($id);

        if (!$pengaduan) {
            return response()->json(['message' => 'Pengaduan not found'], 404);
        }

        // Check access
        if (!$this->canAccessPengaduan($user, $pengaduan)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json([
            'data' => $this->formatPengaduan($pengaduan, true),
        ]);
    }

    // Wali Kelas: Approve pengaduan
    public function approve($id, Request $request)
    {
        $user = Auth::user();
        $pengaduan = Pengaduan::find($id);

        if (!$pengaduan) {
            return response()->json(['message' => 'Pengaduan not found'], 404);
        }

        if (!$pengaduan->canBeApprovedBy($user)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        try {
            DB::beginTransaction();

            $pengaduan->update([
                'status' => 'disetujui_walikelas',
                'approved_at' => now(),
            ]);

            AuditLogService::approvePengaduan($pengaduan->id, $request->catatan ?? null);

            DB::commit();

            return response()->json([
                'message' => 'Pengaduan approved successfully',
                'data' => $this->formatPengaduan($pengaduan),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error approving pengaduan: ' . $e->getMessage()], 500);
        }
    }

    // Wali Kelas: Reject pengaduan
    public function reject($id, Request $request)
    {
        $user = Auth::user();
        $pengaduan = Pengaduan::find($id);

        if (!$pengaduan) {
            return response()->json(['message' => 'Pengaduan not found'], 404);
        }

        if (!$pengaduan->canBeApprovedBy($user)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'catatan_penolakan' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $pengaduan->update([
                'status' => 'ditolak_walikelas',
                'rejected_at' => now(),
                'catatan_penolakan' => $validated['catatan_penolakan'],
            ]);

            AuditLogService::rejectPengaduan($pengaduan->id, $validated['catatan_penolakan']);

            DB::commit();

            return response()->json([
                'message' => 'Pengaduan rejected successfully',
                'data' => $this->formatPengaduan($pengaduan),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error rejecting pengaduan: ' . $e->getMessage()], 500);
        }
    }

    // Kesiswaan: Handle pengaduan (change status to ditindak)
    public function handle($id)
    {
        $user = Auth::user();
        $pengaduan = Pengaduan::find($id);

        if (!$pengaduan) {
            return response()->json(['message' => 'Pengaduan not found'], 404);
        }

        if (!$pengaduan->canBeHandledBy($user)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        try {
            DB::beginTransaction();

            $pengaduan->update([
                'status' => 'ditindak_kesiswaan',
                'handled_at' => now(),
            ]);

            AuditLogService::handlePengaduan($pengaduan->id);

            DB::commit();

            return response()->json([
                'message' => 'Pengaduan status updated',
                'data' => $this->formatPengaduan($pengaduan),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error updating pengaduan: ' . $e->getMessage()], 500);
        }
    }

    // Kesiswaan: Complete pengaduan
    public function complete($id)
    {
        $user = Auth::user();
        $pengaduan = Pengaduan::find($id);

        if (!$pengaduan) {
            return response()->json(['message' => 'Pengaduan not found'], 404);
        }

        if (!$pengaduan->canBeHandledBy($user) && !$user->hasRole('admin')) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        try {
            DB::beginTransaction();

            $pengaduan->update([
                'status' => 'selesai',
                'completed_at' => now(),
            ]);

            AuditLogService::completePengaduan($pengaduan->id);

            DB::commit();

            return response()->json([
                'message' => 'Pengaduan completed',
                'data' => $this->formatPengaduan($pengaduan),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error completing pengaduan: ' . $e->getMessage()], 500);
        }
    }

    // Helper methods
    private function canAccessPengaduan($user, Pengaduan $pengaduan): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('siswa')) {
            return $pengaduan->siswa_id === $user->siswa?->id;
        }

        if ($user->hasRole('guru')) {
            $guru = $user->guru;
            if ($guru?->isWaliKelas()) {
                return $guru->getRombelId() === $pengaduan->siswa?->rombel_id;
            }
            return false;
        }

        if ($user->hasRole('kesiswaan')) {
            return $pengaduan->status !== 'menunggu_persetujuan' &&
                   $pengaduan->status !== 'ditolak_walikelas';
        }

        return false;
    }

    private function formatPengaduan(Pengaduan $pengaduan, $detailed = false): array
    {
        $data = [
            'id' => $pengaduan->id,
            'judul' => $pengaduan->judul,
            'kategori' => $pengaduan->kategori,
            'status' => $pengaduan->status,
            'status_label' => $pengaduan->getStatusLabel(),
            'kronologi' => $pengaduan->kronologi,
            'lokasi' => $pengaduan->lokasi,
            'tanggal_kejadian' => $pengaduan->tanggal_kejadian?->format('Y-m-d'),
            'terlapor' => $pengaduan->terlapor,
            'kelas_terlapor' => $pengaduan->kelas_terlapor,
            'is_anonim' => $pengaduan->is_anonim,
            'siswa' => [
                'id' => $pengaduan->siswa->id,
                'nama_lengkap' => $pengaduan->is_anonim ? 'Anonim' : $pengaduan->siswa->nama_lengkap,
                'nis' => $pengaduan->is_anonim ? null : $pengaduan->siswa->nis,
                'rombel' => $pengaduan->siswa->rombel?->nama,
            ],
            'created_at' => $pengaduan->created_at?->format('Y-m-d H:i'),
            'updated_at' => $pengaduan->updated_at?->format('Y-m-d H:i'),
        ];

        if ($detailed) {
            $data['bukti'] = $pengaduan->bukties->map(function ($b) {
                return [
                    'id' => $b->id,
                    'file_url' => $b->file_url,
                    'file_type' => $b->file_type,
                    'file_type_label' => $b->getFileTypeLabel(),
                    'original_filename' => $b->original_filename,
                    'file_size' => $b->file_size,
                ];
            })->toArray();

            $data['chats'] = $pengaduan->chats->map(function ($c) {
                return [
                    'id' => $c->id,
                    'sender_role' => $c->sender_role,
                    'sender_display_name' => $c->getSenderDisplayName(),
                    'message' => $c->message_text,
                    'created_at' => $c->created_at?->format('Y-m-d H:i'),
                ];
            })->toArray();

            if ($pengaduan->catatan_penolakan) {
                $data['catatan_penolakan'] = $pengaduan->catatan_penolakan;
            }
        }

        return $data;
    }
}
