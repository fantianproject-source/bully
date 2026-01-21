<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengaduanChat extends Model
{
    protected $guarded = [];
    protected $table = 'pengaduan_chats';

    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function getSenderDisplayName(): string
    {
        $user = $this->sender;
        
        if ($this->sender_role === 'siswa') {
            return $user->siswa?->nama_lengkap ?? $user->name;
        }
        
        if ($this->sender_role === 'guru') {
            return $user->guru?->nama_lengkap ?? $user->name;
        }
        
        if ($this->sender_role === 'kesiswaan') {
            return 'Bagian Kesiswaan/BK';
        }
        
        if ($this->sender_role === 'admin') {
            return 'Administrator';
        }

        return $user->name;
    }
}
