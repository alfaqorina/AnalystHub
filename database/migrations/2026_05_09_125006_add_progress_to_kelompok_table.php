<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('kelompok', function (Blueprint $table) {
            // Default 1 artinya mereka baru mulai di Tahap 1 (Syntax 1)
            $table->integer('progress')->default(1)->after('nama_kelompok');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kelompok', function (Blueprint $table) {
            //
        });
    }
};
