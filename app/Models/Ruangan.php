<?php

namespace App\Models;

use Database\Factories\RuanganFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode_ruangan', 'nama_ruangan', 'keterangan'])]
class Ruangan extends Model
{
    /** @use HasFactory<RuanganFactory> */
    use HasFactory;

    public function kinerjaRuangans(): HasMany
    {
        return $this->hasMany(KinerjaRuangan::class, 'ruangan_id');
    }
}
