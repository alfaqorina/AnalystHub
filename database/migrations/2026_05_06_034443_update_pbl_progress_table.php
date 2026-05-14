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
        Schema::table('pbl_progress', function (Blueprint $table) {
            // Tambahkan kolom jika belum ada
            if (!Schema::hasColumn('pbl_progress', 'id_user')) {
                $table->unsignedBigInteger('id_user')->nullable()->after('id');
            }
            if (!Schema::hasColumn('pbl_progress', 'id_kelompok')) {
                $table->unsignedBigInteger('id_kelompok')->nullable()->after('id_user');
            }
            if (!Schema::hasColumn('pbl_progress', 'tahapan')) {
                $table->string('tahapan')->nullable()->after('id_kelompok');
            }
            if (!Schema::hasColumn('pbl_progress', 'file_url')) {
                $table->text('file_url')->nullable()->after('tahapan');
            }
            if (!Schema::hasColumn('pbl_progress', 'data_json')) {
                $table->json('data_json')->nullable()->after('file_url');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pbl_progress', function (Blueprint $table) {
            if (Schema::hasColumn('pbl_progress', 'id_user')) {
                $table->dropColumn('id_user');
            }
            if (Schema::hasColumn('pbl_progress', 'id_kelompok')) {
                $table->dropColumn('id_kelompok');
            }
            if (Schema::hasColumn('pbl_progress', 'tahapan')) {
                $table->dropColumn('tahapan');
            }
            if (Schema::hasColumn('pbl_progress', 'file_url')) {
                $table->dropColumn('file_url');
            }
            if (Schema::hasColumn('pbl_progress', 'data_json')) {
                $table->dropColumn('data_json');
            }
        });
    }
};
