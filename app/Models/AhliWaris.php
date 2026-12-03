<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['jenazah_id', 'user_id', 'nama', 'no_hp', 'alamat'])]
class AhliWaris extends Model
{
    use HasFactory;

    protected $table = 'ahli_waris';

    public function jenazah(): BelongsTo
    {
        return $this->belongsTo(Jenazah::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
