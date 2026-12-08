<?php

namespace App\Models;

use Database\Factories\TimFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_tim', 'ruangan_id'])]
class Tim extends Model
{
    /** @use HasFactory<TimFactory> */
    use HasFactory;

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class);
    }

    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'tim_id');
    }
}
