<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property Carbon|null $tanggal_supervisi
 * @property string|null $skor_akhir
 */
#[Fillable([
    'pegawai_id',
    'supervisor_id',
    'tanggal_supervisi',
    'shift_kerja',
    'jam_kedatangan',
    'jam_kepulangan',
    'kebersihan_kerapian',
    'atribut_seragam',
    'pelayanan_prima',
    'kebersihan_tangan',
    'kepatuhan_apd',
    'tindakan_sop',
    'komunikasi_sop',
    'skor_akhir',
])]
class KinerjaIndividu extends Model
{
    use HasFactory;

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    protected function casts(): array
    {
        return [
            'tanggal_supervisi' => 'date',
            'jam_kedatangan' => 'datetime:H:i',
            'jam_kepulangan' => 'datetime:H:i',
            'skor_akhir' => 'decimal:2',
        ];
    }
}
