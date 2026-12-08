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
            $table->decimal('skor_akhir', 5, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kinerja_individus', function (Blueprint $table) {
            $table->decimal('skor_akhir', 4, 2)->nullable()->change();
        });
    }
};
