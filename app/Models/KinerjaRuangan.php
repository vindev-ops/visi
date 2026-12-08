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
    'ruangan_id',
    'supervisor_id',
    'tanggal_supervisi',
    'jumlah_pasien',
    'tempat_tidur_tersedia',
    'jumlah_rekam_medis_24_jam',
    'jumlah_asesmen_awal_keperawatan',
    'jumlah_kepatuhan_ews',
    'jumlah_discharge_planning',
    'jumlah_gelang_identitas',
    'jumlah_komunikasi_ppa_diamati',
    'jumlah_komunikasi_efektif',
    'jumlah_asesmen_ulang_resiko_jatuh',
    'skor_akhir',
])]
class KinerjaRuangan extends Model
{
    use HasFactory;

    public function ruangan(): BelongsTo
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    protected function casts(): array
    {
        return [
            'tanggal_supervisi' => 'date',
            'jumlah_pasien' => 'integer',
            'tempat_tidur_tersedia' => 'integer',
            'jumlah_rekam_medis_24_jam' => 'integer',
            'jumlah_asesmen_awal_keperawatan' => 'integer',
            'jumlah_kepatuhan_ews' => 'integer',
            'jumlah_discharge_planning' => 'integer',
            'jumlah_gelang_identitas' => 'integer',
            'jumlah_komunikasi_ppa_diamati' => 'integer',
            'jumlah_komunikasi_efektif' => 'integer',
            'jumlah_asesmen_ulang_resiko_jatuh' => 'integer',
            'skor_akhir' => 'decimal:2',
        ];
    }
}
