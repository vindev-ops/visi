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
            $table->foreignId('ruangan_id')
                ->nullable()
                ->constrained('ruangans')
                ->restrictOnDelete();
            $table->foreignId('tim_id')
                ->nullable()
                ->constrained('tims')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ruangan_id');
            $table->dropConstrainedForeignId('tim_id');
        });
    }
};
