<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'lahan_makam_id', 'tahun', 'nominal', 'jatuh_tempo',
    'status', 'tgl_bayar', 'dibayar_oleh', 'dicatat_oleh',
])]
class Retribusi extends Model
{
    use HasFactory;

    protected $table = 'retribusi';

    public const BELUM = 'belum';
    public const LUNAS = 'lunas';

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'nominal' => 'integer',
            'jatuh_tempo' => 'date',
            'tgl_bayar' => 'date',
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

    /** Tunggakan = belum lunas dan tanggal jatuh tempo sudah lewat hari ini (konsisten dengan query < hari ini). */
    public function isTunggakan(): bool
    {
        return $this->status === self::BELUM && $this->jatuh_tempo->lt(now()->startOfDay());
    }

    public function statusLabel(): string
    {
        if ($this->status === self::LUNAS) {
            return 'Lunas';
        }

        return $this->isTunggakan() ? 'Tunggakan' : 'Belum lunas';
    }

    public function nomorKuitansi(): string
    {
        return sprintf('KW-SIMAKAM-%d-%05d', $this->tahun, $this->id);
    }
}
