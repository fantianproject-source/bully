<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\PengaduanChat;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // Get chats for a pengaduan
    public function index($pengaduanId)
    {
        $user = Auth::user();
        $pengaduan = Pengaduan::find($pengaduanId);

        if (!$pengaduan) {
            return response()->json(['message' => 'Pengaduan not found'], 404);
        }

        // Check access
        if (!$pengaduan->canBeChatBy($user)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $chats = $pengaduan->chats()->paginate(20);

        return response()->json([
            'data' => $chats->map(function ($c) {
                return [
                    'id' => $c->id,
                    'sender_role' => $c->sender_role,
                    'sender_id' => $c->sender_id,
                    'sender_display_name' => $c->getSenderDisplayName(),
                    'message' => $c->message_text,
                    'created_at' => $c->created_at?->format('Y-m-d H:i:s'),
                ];
            }),
            'pagination' => [
                'current_page' => $chats->currentPage(),
                'last_page' => $chats->lastPage(),
                'per_page' => $chats->perPage(),
                'total' => $chats->total(),
            ],
        ]);
    }

    // Send chat message
    public function store($pengaduanId, Request $request)
    {
        $user = Auth::user();
        $pengaduan = Pengaduan::find($pengaduanId);

        if (!$pengaduan) {
            return response()->json(['message' => 'Pengaduan not found'], 404);
        }

        // Check access
        if (!$pengaduan->canBeChatBy($user)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        // Kesiswaan hanya bisa chat jika pengaduan sudah disetujui
        if ($user->hasRole('kesiswaan') && 
            !in_array($pengaduan->status, ['disetujui_walikelas', 'ditindak_kesiswaan', 'selesai'])) {
            return response()->json(['message' => 'Cannot chat on this pengaduan status'], 403);
        }

        $validated = $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        try {
            $chat = PengaduanChat::create([
                'pengaduan_id' => $pengaduanId,
                'sender_role' => $user->role?->name,
                'sender_id' => $user->id,
                'message_text' => $validated['message'],
            ]);

            AuditLogService::sendChat($pengaduanId, $chat->id);

            // Auto-update pengaduan status if kesiswaan sends first message
            if ($user->hasRole('kesiswaan') && $pengaduan->status === 'disetujui_walikelas') {
                $pengaduan->update(['status' => 'ditindak_kesiswaan', 'handled_at' => now()]);
            }

            return response()->json([
                'message' => 'Chat sent successfully',
                'data' => [
                    'id' => $chat->id,
                    'sender_role' => $chat->sender_role,
                    'sender_display_name' => $chat->getSenderDisplayName(),
                    'message' => $chat->message_text,
                    'created_at' => $chat->created_at?->format('Y-m-d H:i:s'),
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error sending chat: ' . $e->getMessage()], 500);
        }
    }
}
