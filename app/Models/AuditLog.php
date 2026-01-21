<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $guarded = [];
    protected $table = 'audit_logs';
    protected $casts = [
        'meta' => 'json',
    ];
    public $timestamps = true;

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function getActionLabel(): string
    {
        return match($this->action) {
            'login' => 'Login',
            'logout' => 'Logout',
            'create_pengaduan' => 'Membuat Pengaduan',
            'approve_pengaduan' => 'Menyetujui Pengaduan',
            'reject_pengaduan' => 'Menolak Pengaduan',
            'send_chat' => 'Mengirim Chat',
            'upload_bukti' => 'Upload Bukti',
            'handle_pengaduan' => 'Menangani Pengaduan',
            'complete_pengaduan' => 'Menyelesaikan Pengaduan',
            default => $this->action,
        };
    }
}
