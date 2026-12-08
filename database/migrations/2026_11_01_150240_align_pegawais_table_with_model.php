<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->string('nama_pegawai')->nullable();
            $table->string('ruangan')->nullable();
            $table->string('tim')->nullable();

            $table->string('nip')->nullable()->change();
            $table->string('nama')->nullable()->change();
            $table->string('jabatan')->nullable()->change();
            $table->string('unit_kerja')->nullable()->change();
        });

        DB::table('pegawais')
            ->whereNull('nama_pegawai')
            ->update(['nama_pegawai' => DB::raw('nama')]);

        DB::table('pegawais')
            ->whereNull('ruangan')
            ->update(['ruangan' => DB::raw('unit_kerja')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->dropColumn(['nama_pegawai', 'ruangan', 'tim']);
        });
    }
};
