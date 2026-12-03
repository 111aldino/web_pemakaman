<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tahun', 'jenis_blok', 'nominal', 'jatuh_tempo'])]
class TarifRetribusi extends Model
{
    use HasFactory;

    protected $table = 'tarif_retribusi';

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'nominal' => 'integer',
            'jatuh_tempo' => 'date',
        ];
    }

    public static function untuk(int $tahun, string $jenisBlok): ?self
    {
        return static::where('tahun', $tahun)->where('jenis_blok', $jenisBlok)->first();
    }
}
