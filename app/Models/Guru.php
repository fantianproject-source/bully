<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guru extends Model
{
    protected $guarded = [];
    protected $table = 'gurus';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function waliKelasRombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class, 'wali_kelas_rombel_id');
    }

    public function rombelAsWaliKelas(): HasMany
    {
        return $this->hasMany(Rombel::class, 'wali_kelas_guru_id');
    }

    public function isWaliKelas(): bool
    {
        return $this->is_wali_kelas;
    }

    public function getRombelId()
    {
        return $this->wali_kelas_rombel_id;
    }

    public function getRombelStudents()
    {
        if (!$this->isWaliKelas()) {
            return collect();
        }
        return Siswa::where('rombel_id', $this->getRombelId())->get();
    }
}
