<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    protected $guarded = [];

    public function jurusans(): HasMany
    {
        return $this->hasMany(Jurusan::class);
    }
}
