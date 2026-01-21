<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jurusan extends Model
{
    protected $guarded = [];

    public function siswas(): HasMany
    {
        return $this->hasMany(Siswa::class);
    }

    public function rombels(): HasMany
    {
        return $this->hasMany(Rombel::class);
    }
}
