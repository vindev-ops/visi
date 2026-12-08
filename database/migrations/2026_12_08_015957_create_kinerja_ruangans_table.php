<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kinerja_ruangans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ruangan_id')->constrained('ruangans')->restrictOnDelete();
            $table->foreignId('supervisor_id')->constrained('users')->restrictOnDelete();
            $table->date('tanggal_supervisi');
            $table->unsignedInteger('jumlah_pasien');
            $table->unsignedInteger('tempat_tidur_tersedia');
            $table->unsignedInteger('jumlah_rekam_medis_24_jam');
            $table->unsignedInteger('jumlah_asesmen_awal_keperawatan');
            $table->unsignedInteger('jumlah_kepatuhan_ews');
            $table->unsignedInteger('jumlah_discharge_planning');
            $table->unsignedInteger('jumlah_gelang_identitas');
            $table->unsignedInteger('jumlah_komunikasi_ppa_diamati');
            $table->unsignedInteger('jumlah_komunikasi_efektif');
            $table->unsignedInteger('jumlah_asesmen_ulang_resiko_jatuh');
            $table->decimal('skor_akhir', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kinerja_ruangans');
    }
};
