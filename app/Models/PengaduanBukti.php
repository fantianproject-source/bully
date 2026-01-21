<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengaduanBukti extends Model
{
    protected $guarded = [];
    protected $table = 'pengaduan_bukties';
    public $timestamps = true;

    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function getFileTypeLabel(): string
    {
        return match($this->file_type) {
            'image' => 'Gambar',
            'pdf' => 'PDF',
            'document' => 'Dokumen',
            default => $this->file_type,
        };
    }
}
