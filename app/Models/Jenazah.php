<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'lahan_makam_id', 'lahan_snapshot', 'dicatat_oleh', 'diverifikasi_oleh',
    'nama', 'tanggal_wafat', 'tanggal_dimakamkan', 'status_pendaftaran', 'alasan_penolakan',
])]
class Jenazah extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'jenazah';

    public const MENUNGGU = 'menunggu';
    public const DISETUJUI = 'disetujui';
    public const DITOLAK = 'ditolak';

    protected function casts(): array
    {
        return [
            'tanggal_wafat' => 'date',
            'tanggal_dimakamkan' => 'date',
        ];
    }

    public function lahanMakam(): BelongsTo
    {
        return $this->belongsTo(LahanMakam::class);
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function pemverifikasi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function ahliWaris(): HasMany
    {
        return $this->hasMany(AhliWaris::class);
    }

    /** Label lahan untuk tampilan (snapshot bila lahan sudah dilepas). */
    public function labelLahan(): string
    {
        return $this->lahanMakam?->label() ?? $this->lahan_snapshot ?? '-';
    }
}
