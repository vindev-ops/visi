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
        Schema::table('kinerja_individus', function (Blueprint $table) {
            $table->date('tanggal_supervisi')->nullable();
            $table->string('shift_kerja', 50)->nullable();
            $table->time('jam_kedatangan')->nullable();
            $table->time('jam_kepulangan')->nullable();
            $table->unsignedTinyInteger('kebersihan_kerapian')->nullable();
            $table->unsignedTinyInteger('atribut_seragam')->nullable();
            $table->unsignedTinyInteger('pelayanan_prima')->nullable();
            $table->unsignedTinyInteger('kebersihan_tangan')->nullable();
            $table->unsignedTinyInteger('kepatuhan_apd')->nullable();
            $table->unsignedTinyInteger('tindakan_sop')->nullable();
            $table->unsignedTinyInteger('komunikasi_sop')->nullable();
            $table->decimal('skor_akhir', 4, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kinerja_individus', function (Blueprint $table) {
            $table->dropColumn([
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
            ]);
        });
    }
};
