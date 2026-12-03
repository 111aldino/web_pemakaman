<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['blok_id', 'nomor_lahan', 'status'])]
class LahanMakam extends Model
{
    use HasFactory;

    protected $table = 'lahan_makam';

    public const STATUS_KOSONG = 'kosong';
    public const STATUS_DIPESAN = 'dipesan';
    public const STATUS_TERISI = 'terisi';

    public function blok(): BelongsTo
    {
        return $this->belongsTo(Blok::class);
    }

    public function jenazah(): HasOne
    {
        return $this->hasOne(Jenazah::class);
    }

    public function retribusi(): HasMany
    {
        return $this->hasMany(Retribusi::class);
    }

    public function label(): string
    {
        return $this->blok->nama_blok.'-'.$this->nomor_lahan;
    }
}
