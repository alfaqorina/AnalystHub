<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('soal_kuis')) {
            Schema::table('soal_kuis', function (Blueprint $table) {
                // Tambahkan pengecekan agar tidak error jika kolom sudah ada
                if (!Schema::hasColumn('soal_kuis', 'opsi_e')) {
                    $table->text('opsi_e')->nullable()->after('opsi_d');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('soal_kuis', function (Blueprint $table) {
            if (Schema::hasColumn('soal_kuis', 'opsi_e')) {
                $table->dropColumn('opsi_e');
            }
        });
    }
};