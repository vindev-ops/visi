<?php

namespace App\Models;

use Database\Factories\PegawaiFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_pegawai', 'ruangan_id', 'tim_id'])]
class Pegawai extends Model
{
    /** @use HasFactory<PegawaiFactory> */
    use HasFactory;

    public function masterRuangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    public function masterTim(): BelongsTo
    {
        return $this->belongsTo(Tim::class, 'tim_id');
    }

    public function kinerjaIndividus(): HasMany
    {
        return $this->hasMany(KinerjaIndividu::class, 'pegawai_id');
    }
}
