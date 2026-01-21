<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLogService
{
    public static function log(
        string $action,
        string $entityType,
        ?int $entityId = null,
        ?array $meta = null,
        ?string $ipAddress = null
    ): void
    {
        $user = Auth::user();

        AuditLog::create([
            'actor_role' => $user?->role?->name ?? 'anonymous',
            'actor_id' => $user?->id,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'meta' => $meta,
            'ip_address' => $ipAddress ?? request()->ip(),
        ]);
    }

    public static function login(int $userId, ?string $ipAddress = null): void
    {
        $user = \App\Models\User::find($userId);
        self::log('login', 'user', $userId, [
            'email' => $user?->email,
            'role' => $user?->role?->name,
        ], $ipAddress);
    }

    public static function logout(int $userId, ?string $ipAddress = null): void
    {
        $user = \App\Models\User::find($userId);
        self::log('logout', 'user', $userId, [
            'email' => $user?->email,
            'role' => $user?->role?->name,
        ], $ipAddress);
    }

    public static function createPengaduan(int $pengaduanId, array $data = []): void
    {
        self::log('create_pengaduan', 'pengaduan', $pengaduanId, array_merge([
            'judul' => $data['judul'] ?? null,
            'kategori' => $data['kategori'] ?? null,
        ], $data));
    }

    public static function approvePengaduan(int $pengaduanId, ?string $catatan = null): void
    {
        self::log('approve_pengaduan', 'pengaduan', $pengaduanId, [
            'catatan' => $catatan,
        ]);
    }

    public static function rejectPengaduan(int $pengaduanId, ?string $catatan = null): void
    {
        self::log('reject_pengaduan', 'pengaduan', $pengaduanId, [
            'catatan' => $catatan,
        ]);
    }

    public static function handlePengaduan(int $pengaduanId): void
    {
        self::log('handle_pengaduan', 'pengaduan', $pengaduanId);
    }

    public static function completePengaduan(int $pengaduanId): void
    {
        self::log('complete_pengaduan', 'pengaduan', $pengaduanId);
    }

    public static function sendChat(int $pengaduanId, int $chatId): void
    {
        self::log('send_chat', 'pengaduan_chat', $chatId, [
            'pengaduan_id' => $pengaduanId,
        ]);
    }

    public static function uploadBukti(int $pengaduanId, int $buktiId): void
    {
        self::log('upload_bukti', 'pengaduan_bukti', $buktiId, [
            'pengaduan_id' => $pengaduanId,
        ]);
    }
}
