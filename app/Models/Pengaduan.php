<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengaduan extends Model
{
    protected $guarded = [];
    protected $table = 'pengaduans';
    protected $casts = [
        'approved_at' => 'datetime',
        'handled_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function targetUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function handledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function bukties(): HasMany
    {
        return $this->hasMany(PengaduanBukti::class, 'pengaduan_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(PengaduanResponse::class, 'pengaduan_id')->latest();
    }

    // Accessors
    public function getStatusLabel(): string
    {
        return match($this->status) {
            'menunggu' => 'Menunggu Persetujuan',
            'disetujui_walikelas' => 'Disetujui Wali Kelas',
            'ditindak_kesiswaan' => 'Ditindak Kesiswaan',
            'selesai' => 'Selesai',
            default => $this->status,
        };
    }

    public function getTypeLabel(): string
    {
        return match($this->type) {
            'bullying' => 'Bullying',
            'kekerasan' => 'Kekerasan',
            'pelecehan' => 'Pelecehan',
            'pengucilan' => 'Pengucilan',
            'lainnya' => 'Lainnya',
            default => $this->type,
        };
    }

    // Business Logic
    public function canBeApprovedBy(User $user): bool
    {
        return $this->status === 'menunggu' && 
               $user->hasRole('guru') &&
               $user->guru?->id === $this->user?->siswa?->rombel?->guru_id;
    }

    public function canBeHandledBy(User $user): bool
    {
        return $this->status === 'disetujui_walikelas' && $user->hasRole('kesiswaan');
    }

    public function canViewBy(User $user): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('siswa')) {
            return $this->user_id === $user->id || $this->target_user_id === $user->id;
        }

        if ($user->hasRole('guru')) {
            return $this->user?->siswa?->rombel?->guru_id === $user->guru?->id;
        }

        if ($user->hasRole('kesiswaan')) {
            return in_array($this->status, ['disetujui_walikelas', 'ditindak_kesiswaan', 'selesai']);
        }

        return false;
    }

    public function canAddResponse(User $user): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('siswa')) {
            return $this->user_id === $user->id;
        }

        if ($user->hasRole('guru')) {
            return $this->status === 'menunggu' && 
                   $this->user?->siswa?->rombel?->guru_id === $user->guru?->id;
        }

        if ($user->hasRole('kesiswaan')) {
            return in_array($this->status, ['disetujui_walikelas', 'ditindak_kesiswaan']);
        }

        return false;
    }
}
