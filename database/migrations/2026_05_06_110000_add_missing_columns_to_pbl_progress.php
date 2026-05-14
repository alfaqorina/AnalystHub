<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pbl_progress', function (Blueprint $table) {

            // ── Kolom masalah_teknik (1–5) ──────────────────────────
            if (!Schema::hasColumn('pbl_progress', 'masalah_teknik_1'))
                $table->string('masalah_teknik_1')->nullable()->after('masalah_jumlah_1');
            if (!Schema::hasColumn('pbl_progress', 'masalah_teknik_2'))
                $table->string('masalah_teknik_2')->nullable()->after('masalah_jumlah_2');
            if (!Schema::hasColumn('pbl_progress', 'masalah_teknik_3'))
                $table->string('masalah_teknik_3')->nullable()->after('masalah_jumlah_3');
            if (!Schema::hasColumn('pbl_progress', 'masalah_teknik_4'))
                $table->string('masalah_teknik_4')->nullable()->after('masalah_jumlah_4');
            if (!Schema::hasColumn('pbl_progress', 'masalah_teknik_5'))
                $table->string('masalah_teknik_5')->nullable()->after('masalah_jumlah_5');

            // ── Kolom masalah_jenis, lokasi, jumlah (1–5) ───────────
            // (antisipasi kalau ada yang juga belum ada)
            if (!Schema::hasColumn('pbl_progress', 'masalah_jenis_1'))
                $table->string('masalah_jenis_1')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'masalah_lokasi_1'))
                $table->string('masalah_lokasi_1')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'masalah_jumlah_1'))
                $table->integer('masalah_jumlah_1')->default(0)->nullable();

            if (!Schema::hasColumn('pbl_progress', 'masalah_jenis_2'))
                $table->string('masalah_jenis_2')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'masalah_lokasi_2'))
                $table->string('masalah_lokasi_2')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'masalah_jumlah_2'))
                $table->integer('masalah_jumlah_2')->default(0)->nullable();

            if (!Schema::hasColumn('pbl_progress', 'masalah_jenis_3'))
                $table->string('masalah_jenis_3')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'masalah_lokasi_3'))
                $table->string('masalah_lokasi_3')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'masalah_jumlah_3'))
                $table->integer('masalah_jumlah_3')->default(0)->nullable();

            if (!Schema::hasColumn('pbl_progress', 'masalah_jenis_4'))
                $table->string('masalah_jenis_4')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'masalah_lokasi_4'))
                $table->string('masalah_lokasi_4')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'masalah_jumlah_4'))
                $table->integer('masalah_jumlah_4')->default(0)->nullable();

            if (!Schema::hasColumn('pbl_progress', 'masalah_jenis_5'))
                $table->string('masalah_jenis_5')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'masalah_lokasi_5'))
                $table->string('masalah_lokasi_5')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'masalah_jumlah_5'))
                $table->integer('masalah_jumlah_5')->default(0)->nullable();

            // ── Kolom refleksi cleaning ──────────────────────────────
            if (!Schema::hasColumn('pbl_progress', 'refleksi_cleaning_1'))
                $table->text('refleksi_cleaning_1')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'refleksi_cleaning_2'))
                $table->text('refleksi_cleaning_2')->nullable();

            // ── Kolom file_url ───────────────────────────────────────
            if (!Schema::hasColumn('pbl_progress', 'file_url'))
                $table->string('file_url')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pbl_progress', function (Blueprint $table) {
            $cols = [
                'masalah_teknik_1','masalah_teknik_2','masalah_teknik_3',
                'masalah_teknik_4','masalah_teknik_5',
                'masalah_jenis_1','masalah_lokasi_1','masalah_jumlah_1',
                'masalah_jenis_2','masalah_lokasi_2','masalah_jumlah_2',
                'masalah_jenis_3','masalah_lokasi_3','masalah_jumlah_3',
                'masalah_jenis_4','masalah_lokasi_4','masalah_jumlah_4',
                'masalah_jenis_5','masalah_lokasi_5','masalah_jumlah_5',
                'refleksi_cleaning_1','refleksi_cleaning_2','file_url',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('pbl_progress', $col))
                    $table->dropColumn($col);
            }
        });
    }
};