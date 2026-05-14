<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pbl_progress', function (Blueprint $table) {

            // ─── ORIENTASI (Sintaks 1) ────────────────────────────────
            // Tabel pertanyaan Google Form (8 pertanyaan)
            if (!Schema::hasColumn('pbl_progress', 'gform_pertanyaan_1')) {
                $table->text('gform_pertanyaan_1')->nullable();
                $table->string('gform_jenis_1')->nullable();
                $table->text('gform_alasan_1')->nullable();
                $table->string('gform_wajib_1')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'gform_pertanyaan_2')) {
                $table->text('gform_pertanyaan_2')->nullable();
                $table->string('gform_jenis_2')->nullable();
                $table->text('gform_alasan_2')->nullable();
                $table->string('gform_wajib_2')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'gform_pertanyaan_3')) {
                $table->text('gform_pertanyaan_3')->nullable();
                $table->string('gform_jenis_3')->nullable();
                $table->text('gform_alasan_3')->nullable();
                $table->string('gform_wajib_3')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'gform_pertanyaan_4')) {
                $table->text('gform_pertanyaan_4')->nullable();
                $table->string('gform_jenis_4')->nullable();
                $table->text('gform_alasan_4')->nullable();
                $table->string('gform_wajib_4')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'gform_pertanyaan_5')) {
                $table->text('gform_pertanyaan_5')->nullable();
                $table->string('gform_jenis_5')->nullable();
                $table->text('gform_alasan_5')->nullable();
                $table->string('gform_wajib_5')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'gform_pertanyaan_6')) {
                $table->text('gform_pertanyaan_6')->nullable();
                $table->string('gform_jenis_6')->nullable();
                $table->text('gform_alasan_6')->nullable();
                $table->string('gform_wajib_6')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'gform_pertanyaan_7')) {
                $table->text('gform_pertanyaan_7')->nullable();
                $table->string('gform_jenis_7')->nullable();
                $table->text('gform_alasan_7')->nullable();
                $table->string('gform_wajib_7')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'gform_pertanyaan_8')) {
                $table->text('gform_pertanyaan_8')->nullable();
                $table->string('gform_jenis_8')->nullable();
                $table->text('gform_alasan_8')->nullable();
                $table->string('gform_wajib_8')->nullable();
            }
            // Checklist & jumlah responden orientasi
            if (!Schema::hasColumn('pbl_progress', 'jumlah_responden')) {
                $table->integer('jumlah_responden')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'check_tahap1')) {
                $table->text('check_tahap1')->nullable(); // JSON array
            }
            // Link Google Form (jawaban_1 sudah ada, tapi pastikan ada)
            if (!Schema::hasColumn('pbl_progress', 'jawaban_1')) {
                $table->text('jawaban_1')->nullable();
            }

            // ─── ORGANISASI (Sintaks 2) ───────────────────────────────
            // Log Cleaning — 5 baris
            if (!Schema::hasColumn('pbl_progress', 'masalah_jenis_1')) {
                $table->string('masalah_jenis_1')->nullable();
                $table->string('masalah_lokasi_1')->nullable();
                $table->integer('masalah_jumlah_1')->nullable();
                $table->text('masalah_teknik_1')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'masalah_jenis_2')) {
                $table->string('masalah_jenis_2')->nullable();
                $table->string('masalah_lokasi_2')->nullable();
                $table->integer('masalah_jumlah_2')->nullable();
                $table->text('masalah_teknik_2')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'masalah_jenis_3')) {
                $table->string('masalah_jenis_3')->nullable();
                $table->string('masalah_lokasi_3')->nullable();
                $table->integer('masalah_jumlah_3')->nullable();
                $table->text('masalah_teknik_3')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'masalah_jenis_4')) {
                $table->string('masalah_jenis_4')->nullable();
                $table->string('masalah_lokasi_4')->nullable();
                $table->integer('masalah_jumlah_4')->nullable();
                $table->text('masalah_teknik_4')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'masalah_jenis_5')) {
                $table->string('masalah_jenis_5')->nullable();
                $table->string('masalah_lokasi_5')->nullable();
                $table->integer('masalah_jumlah_5')->nullable();
                $table->text('masalah_teknik_5')->nullable();
            }
            // Refleksi cleaning & file
            if (!Schema::hasColumn('pbl_progress', 'refleksi_cleaning_1')) {
                $table->text('refleksi_cleaning_1')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'refleksi_cleaning_2')) {
                $table->text('refleksi_cleaning_2')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'file_url')) {
                $table->text('file_url')->nullable();
            }

            // ─── PENYELIDIKAN (Sintaks 3) ─────────────────────────────
            // Tabel 7 rumus spreadsheet
            if (!Schema::hasColumn('pbl_progress', 'analisis_hasil_1')) {
                for ($i = 1; $i <= 7; $i++) {
                    $table->string("analisis_hasil_{$i}")->nullable();
                    $table->text("analisis_interpretasi_{$i}")->nullable();
                }
            }
            // Sorting & Filtering
            if (!Schema::hasColumn('pbl_progress', 'sorting_keterangan')) {
                $table->text('sorting_keterangan')->nullable();
                $table->text('filtering_keterangan')->nullable();
            }
            // Python dasar — 5 soal
            if (!Schema::hasColumn('pbl_progress', 'python_kode_1')) {
                for ($i = 1; $i <= 5; $i++) {
                    $table->text("python_kode_{$i}")->nullable();
                    $table->text("python_output_{$i}")->nullable();
                }
            }

            // ─── PENYAJIAN (Sintaks 4) ────────────────────────────────
            // Tabel visualisasi — 2 grafik x 8 aspek
            if (!Schema::hasColumn('pbl_progress', 'viz_judul_1')) {
                $table->string('viz_judul_1')->nullable();
                $table->string('viz_jenis_1')->nullable();
                $table->text('viz_alasan_1')->nullable();
                $table->string('viz_sumbu_x_1')->nullable();
                $table->string('viz_sumbu_y_1')->nullable();
                $table->text('viz_temuan_1')->nullable();
                $table->text('viz_bias_1')->nullable();
                $table->text('viz_link_1')->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'viz_judul_2')) {
                $table->string('viz_judul_2')->nullable();
                $table->string('viz_jenis_2')->nullable();
                $table->text('viz_alasan_2')->nullable();
                $table->string('viz_sumbu_x_2')->nullable();
                $table->string('viz_sumbu_y_2')->nullable();
                $table->text('viz_temuan_2')->nullable();
                $table->text('viz_bias_2')->nullable();
                $table->text('viz_link_2')->nullable();
            }
            // Interpretasi 3 langkah
            if (!Schema::hasColumn('pbl_progress', 'interpretasi_apa')) {
                $table->text('interpretasi_apa')->nullable();
                $table->text('interpretasi_pola')->nullable();
                $table->text('interpretasi_makna')->nullable();
            }
            // Laporan mini 7 komponen
            if (!Schema::hasColumn('pbl_progress', 'lap_judul')) {
                $table->string('lap_judul')->nullable();
                $table->text('lap_latar')->nullable();
                $table->text('lap_tujuan')->nullable();
                $table->text('lap_metodologi')->nullable();
                $table->text('lap_hasil')->nullable();
                $table->text('lap_kesimpulan')->nullable();
                $table->text('lap_rekomendasi')->nullable();
            }
            // Python lanjutan — 3 soal
            if (!Schema::hasColumn('pbl_progress', 'python_lanjut_1')) {
                for ($i = 1; $i <= 3; $i++) {
                    $table->text("python_lanjut_{$i}")->nullable();
                    $table->text("python_lanjut_output_{$i}")->nullable();
                }
            }
            // Link infografis/presentasi
            if (!Schema::hasColumn('pbl_progress', 'link_infografis')) {
                $table->text('link_infografis')->nullable();
            }

            // ─── EVALUASI (Sintaks 5) ─────────────────────────────────
            // Refleksi kelompok — 4 pertanyaan
            if (!Schema::hasColumn('pbl_progress', 'ref_1')) {
                $table->text('ref_1')->nullable();
                $table->text('ref_2')->nullable();
                $table->text('ref_3')->nullable();
                $table->text('ref_4')->nullable();
            }
            // Self-assessment 14 indikator
            if (!Schema::hasColumn('pbl_progress', 'self_indikator_0')) {
                for ($i = 0; $i <= 13; $i++) {
                    $table->string("self_indikator_{$i}")->nullable(); // 'ya' / 'tidak'
                }
            }
            // Skor akhir & catatan guru
            if (!Schema::hasColumn('pbl_progress', 'score')) {
                $table->integer('score')->nullable();
                $table->text('catatan_guru')->nullable();
            }
            // Checklist guru 14 indikator
            if (!Schema::hasColumn('pbl_progress', 'indikator_0')) {
                for ($i = 0; $i <= 13; $i++) {
                    $table->string("indikator_{$i}")->nullable();   // 'ya' / 'tidak'
                    $table->string("catatan_{$i}")->nullable();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('pbl_progress', function (Blueprint $table) {
            // Drop semua kolom yang ditambahkan di up()
            $cols = [];

            // Orientasi
            for ($i = 1; $i <= 8; $i++) {
                $cols[] = "gform_pertanyaan_{$i}";
                $cols[] = "gform_jenis_{$i}";
                $cols[] = "gform_alasan_{$i}";
                $cols[] = "gform_wajib_{$i}";
            }
            $cols = array_merge($cols, ['jumlah_responden','check_tahap1','jawaban_1']);

            // Organisasi
            for ($i = 1; $i <= 5; $i++) {
                $cols[] = "masalah_jenis_{$i}";
                $cols[] = "masalah_lokasi_{$i}";
                $cols[] = "masalah_jumlah_{$i}";
                $cols[] = "masalah_teknik_{$i}";
            }
            $cols = array_merge($cols, ['refleksi_cleaning_1','refleksi_cleaning_2','file_url']);

            // Penyelidikan
            for ($i = 1; $i <= 7; $i++) {
                $cols[] = "analisis_hasil_{$i}";
                $cols[] = "analisis_interpretasi_{$i}";
            }
            $cols = array_merge($cols, ['sorting_keterangan','filtering_keterangan']);
            for ($i = 1; $i <= 5; $i++) {
                $cols[] = "python_kode_{$i}";
                $cols[] = "python_output_{$i}";
            }

            // Penyajian
            for ($g = 1; $g <= 2; $g++) {
                foreach (['judul','jenis','alasan','sumbu_x','sumbu_y','temuan','bias','link'] as $k) {
                    $cols[] = "viz_{$k}_{$g}";
                }
            }
            $cols = array_merge($cols, [
                'interpretasi_apa','interpretasi_pola','interpretasi_makna',
                'lap_judul','lap_latar','lap_tujuan','lap_metodologi',
                'lap_hasil','lap_kesimpulan','lap_rekomendasi',
            ]);
            for ($i = 1; $i <= 3; $i++) {
                $cols[] = "python_lanjut_{$i}";
                $cols[] = "python_lanjut_output_{$i}";
            }
            $cols[] = 'link_infografis';

            // Evaluasi
            $cols = array_merge($cols, ['ref_1','ref_2','ref_3','ref_4','score','catatan_guru']);
            for ($i = 0; $i <= 13; $i++) {
                $cols[] = "self_indikator_{$i}";
                $cols[] = "indikator_{$i}";
                $cols[] = "catatan_{$i}";
            }

            // Hanya drop kolom yang memang ada
            $existing = collect($cols)->filter(fn($c) => Schema::hasColumn('pbl_progress', $c))->values()->toArray();
            if (!empty($existing)) {
                $table->dropColumn($existing);
            }
        });
    }
};