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
        Schema::table('pegawais', function (Blueprint $table) {
            $table->dropUnique('pegawais_nip_unique');
            $table->dropColumn([
                'nip',
                'nama',
                'jabatan',
                'unit_kerja',
                'email',
                'nomor_telepon',
                'status',
            ]);
        });
    }

    /**
     * Recreates legacy columns empty; dropped column data cannot be recovered.
     */
    public function down(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->string('nip')->nullable()->unique();
            $table->string('nama')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('unit_kerja')->nullable();
            $table->string('email')->nullable();
            $table->string('nomor_telepon', 30)->nullable();
            $table->string('status')->default('aktif');
        });
    }
};
