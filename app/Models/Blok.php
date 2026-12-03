<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_blok', 'jenis'])]
class Blok extends Model
{
    use HasFactory;

    protected $table = 'blok';

    public function lahanMakam(): HasMany
    {
        return $this->hasMany(LahanMakam::class);
    }

    public function jumlahStatus(string $status): int
    {
        return $this->lahanMakam->where('status', $status)->count();
    }
}
