<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

/**
 * EMERGENCY REBUILD MIGRATION
 * Aman dijalankan di atas database manapun.
 * Semua operasi pakai IF NOT EXISTS / hasColumn check.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ══════════════════════════════════════════════════════════
        // 1. TABEL USERS — pastikan semua kolom ada
        // ══════════════════════════════════════════════════════════
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'nama_lengkap'))
                    $table->string('nama_lengkap')->nullable()->after('name');
                if (!Schema::hasColumn('users', 'role'))
                    $table->string('role')->default('siswa')->after('email');
                if (!Schema::hasColumn('users', 'kelas'))
                    $table->string('kelas')->nullable();
                if (!Schema::hasColumn('users', 'no_hp'))
                    $table->string('no_hp')->nullable();
                if (!Schema::hasColumn('users', 'foto'))
                    $table->string('foto')->nullable();
                if (!Schema::hasColumn('users', 'is_approved'))
                    $table->boolean('is_approved')->default(false);
                if (!Schema::hasColumn('users', 'id_user')) {
                    // Cek apakah primary key sudah 'id' atau 'id_user'
                    // Jika belum ada id_user, tambahkan sebagai alias
                }
            });
        }

        // ══════════════════════════════════════════════════════════
        // 2. TABEL KELOMPOK
        // ══════════════════════════════════════════════════════════
        if (!Schema::hasTable('kelompok')) {
            Schema::create('kelompok', function (Blueprint $table) {
                $table->id('id_kelompok');
                $table->string('nama_kelompok');
                $table->string('kode_kelompok')->unique()->nullable();
                $table->string('status')->default('aktif');
                $table->string('status_penyajian')->nullable();
                $table->integer('score')->nullable();
                $table->text('catatan_guru')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('kelompok', function (Blueprint $table) {
                if (!Schema::hasColumn('kelompok', 'kode_kelompok'))
                    $table->string('kode_kelompok')->unique()->nullable();
                if (!Schema::hasColumn('kelompok', 'status_penyajian'))
                    $table->string('status_penyajian')->nullable();
                if (!Schema::hasColumn('kelompok', 'score'))
                    $table->integer('score')->nullable();
                if (!Schema::hasColumn('kelompok', 'catatan_guru'))
                    $table->text('catatan_guru')->nullable();
            });
        }

        // ══════════════════════════════════════════════════════════
        // 3. TABEL ANGGOTA_KELOMPOK
        // ══════════════════════════════════════════════════════════
        if (!Schema::hasTable('anggota_kelompok')) {
            Schema::create('anggota_kelompok', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('id_kelompok');
                $table->unsignedBigInteger('id_siswa');
                $table->string('peran')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('anggota_kelompok', function (Blueprint $table) {
                if (!Schema::hasColumn('anggota_kelompok', 'peran'))
                    $table->string('peran')->nullable();
            });
        }

        // ══════════════════════════════════════════════════════════
        // 4. TABEL PBL_PROGRESS — tabel utama
        // ══════════════════════════════════════════════════════════
        if (!Schema::hasTable('pbl_progress')) {
            Schema::create('pbl_progress', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('id_user');
                $table->unsignedBigInteger('id_kelompok')->nullable();
                $table->string('tahapan'); // orientasi|organisasi|penyelidikan|penyajian|evaluasi
                $table->timestamps();
            });
        }

        // Tambah semua kolom LKPD ke pbl_progress
        Schema::table('pbl_progress', function (Blueprint $table) {

            // ── ORIENTASI ───────────────────────────────────────────
            if (!Schema::hasColumn('pbl_progress', 'jawaban_1'))
                $table->text('jawaban_1')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'jumlah_responden'))
                $table->integer('jumlah_responden')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'check_tahap1'))
                $table->text('check_tahap1')->nullable();

            foreach (range(1, 8) as $i) {
                if (!Schema::hasColumn('pbl_progress', "gform_pertanyaan_{$i}"))
                    $table->text("gform_pertanyaan_{$i}")->nullable();
                if (!Schema::hasColumn('pbl_progress', "gform_jenis_{$i}"))
                    $table->string("gform_jenis_{$i}", 100)->nullable();
                if (!Schema::hasColumn('pbl_progress', "gform_alasan_{$i}"))
                    $table->text("gform_alasan_{$i}")->nullable();
                if (!Schema::hasColumn('pbl_progress', "gform_wajib_{$i}"))
                    $table->string("gform_wajib_{$i}", 20)->nullable();
            }

            // ── ORGANISASI ──────────────────────────────────────────
            foreach (range(1, 5) as $i) {
                if (!Schema::hasColumn('pbl_progress', "masalah_jenis_{$i}"))
                    $table->string("masalah_jenis_{$i}", 100)->nullable();
                if (!Schema::hasColumn('pbl_progress', "masalah_lokasi_{$i}"))
                    $table->string("masalah_lokasi_{$i}")->nullable();
                if (!Schema::hasColumn('pbl_progress', "masalah_jumlah_{$i}"))
                    $table->integer("masalah_jumlah_{$i}")->nullable();
                if (!Schema::hasColumn('pbl_progress', "masalah_teknik_{$i}"))
                    $table->text("masalah_teknik_{$i}")->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'refleksi_cleaning_1'))
                $table->text('refleksi_cleaning_1')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'refleksi_cleaning_2'))
                $table->text('refleksi_cleaning_2')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'file_url'))
                $table->text('file_url')->nullable();

            // ── PENYELIDIKAN ────────────────────────────────────────
            foreach (range(1, 7) as $i) {
                if (!Schema::hasColumn('pbl_progress', "analisis_hasil_{$i}"))
                    $table->string("analisis_hasil_{$i}")->nullable();
                if (!Schema::hasColumn('pbl_progress', "analisis_interpretasi_{$i}"))
                    $table->text("analisis_interpretasi_{$i}")->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'sorting_keterangan'))
                $table->text('sorting_keterangan')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'filtering_keterangan'))
                $table->text('filtering_keterangan')->nullable();
            foreach (range(1, 5) as $i) {
                if (!Schema::hasColumn('pbl_progress', "python_kode_{$i}"))
                    $table->text("python_kode_{$i}")->nullable();
                if (!Schema::hasColumn('pbl_progress', "python_output_{$i}"))
                    $table->text("python_output_{$i}")->nullable();
            }

            // ── PENYAJIAN ───────────────────────────────────────────
            foreach (range(1, 2) as $g) {
                foreach (['judul','jenis','alasan','sumbu_x','sumbu_y','temuan','bias','link'] as $k) {
                    if (!Schema::hasColumn('pbl_progress', "viz_{$k}_{$g}"))
                        $table->text("viz_{$k}_{$g}")->nullable();
                }
            }
            if (!Schema::hasColumn('pbl_progress', 'interpretasi_apa'))
                $table->text('interpretasi_apa')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'interpretasi_pola'))
                $table->text('interpretasi_pola')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'interpretasi_makna'))
                $table->text('interpretasi_makna')->nullable();
            foreach (['judul','latar','tujuan','metodologi','hasil','kesimpulan','rekomendasi'] as $k) {
                if (!Schema::hasColumn('pbl_progress', "lap_{$k}"))
                    $table->text("lap_{$k}")->nullable();
            }
            foreach (range(1, 3) as $i) {
                if (!Schema::hasColumn('pbl_progress', "python_lanjut_{$i}"))
                    $table->text("python_lanjut_{$i}")->nullable();
                if (!Schema::hasColumn('pbl_progress', "python_lanjut_output_{$i}"))
                    $table->text("python_lanjut_output_{$i}")->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'link_infografis'))
                $table->text('link_infografis')->nullable();

            // ── EVALUASI ────────────────────────────────────────────
            foreach (range(1, 4) as $i) {
                if (!Schema::hasColumn('pbl_progress', "ref_{$i}"))
                    $table->text("ref_{$i}")->nullable();
            }
            foreach (range(0, 13) as $i) {
                if (!Schema::hasColumn('pbl_progress', "self_indikator_{$i}"))
                    $table->string("self_indikator_{$i}", 10)->nullable();
                if (!Schema::hasColumn('pbl_progress', "indikator_{$i}"))
                    $table->string("indikator_{$i}", 10)->nullable();
                if (!Schema::hasColumn('pbl_progress', "catatan_{$i}"))
                    $table->string("catatan_{$i}")->nullable();
            }
            if (!Schema::hasColumn('pbl_progress', 'score'))
                $table->integer('score')->nullable();
            if (!Schema::hasColumn('pbl_progress', 'catatan_guru'))
                $table->text('catatan_guru')->nullable();
        });

        // ══════════════════════════════════════════════════════════
        // 5. TABEL AI_PESAN / RIWAYAT_CHAT
        // ══════════════════════════════════════════════════════════
        if (!Schema::hasTable('ai_pesan')) {
            Schema::create('ai_pesan', function (Blueprint $table) {
                $table->id('id_chat');
                $table->text('isi_pesan');
                $table->string('pengirim'); // 'user' | 'bot'
                $table->string('email');
                $table->timestamp('waktu')->nullable();
                $table->timestamps();
            });
        }

        // ══════════════════════════════════════════════════════════
        // 6. TABEL SOAL
        // ══════════════════════════════════════════════════════════
        if (!Schema::hasTable('soal')) {
            Schema::create('soal', function (Blueprint $table) {
                $table->id();
                $table->text('pertanyaan')->nullable();
                $table->string('opsi_a')->nullable();
                $table->string('opsi_b')->nullable();
                $table->string('opsi_c')->nullable();
                $table->string('opsi_d')->nullable();
                $table->string('jawaban_benar', 1)->nullable();
                $table->string('kategori')->nullable();
                $table->string('tingkat_kesulitan')->nullable();
                $table->string('folder')->nullable();
                $table->timestamps();
            });
        }

        // ══════════════════════════════════════════════════════════
        // 7. TABEL SCORES
        // ══════════════════════════════════════════════════════════
        if (!Schema::hasTable('scores')) {
            Schema::create('scores', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('topic');
                $table->integer('score');
                $table->timestamps();
            });
        }

        // ══════════════════════════════════════════════════════════
        // 8. TABEL SESSIONS
        // ══════════════════════════════════════════════════════════
        if (!Schema::hasTable('sessions')) {
            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }

        // ══════════════════════════════════════════════════════════
        // 9. FORUM
        // ══════════════════════════════════════════════════════════
        if (!Schema::hasTable('forum_posts')) {
            Schema::create('forum_posts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->text('content');
                $table->string('kategori')->nullable();
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('forum_replies')) {
            Schema::create('forum_replies', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('post_id');
                $table->unsignedBigInteger('user_id');
                $table->text('content');
                $table->timestamps();
            });
        }

        // ══════════════════════════════════════════════════════════
        // 10. MATERIALS
        // ══════════════════════════════════════════════════════════
        if (!Schema::hasTable('materials')) {
            Schema::create('materials', function (Blueprint $table) {
                $table->id();
                $table->string('judul');
                $table->text('deskripsi')->nullable();
                $table->string('file_path')->nullable();
                $table->string('tipe')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
            });
        }

        // ══════════════════════════════════════════════════════════
        // Tandai semua migration pending sebagai sudah jalan
        // ══════════════════════════════════════════════════════════
        $migrations = [
            '2026_02_02_082852_create_scores_table',
            '2026_02_03_051650_add_timestamps_to_users_table',
            '2026_02_03_052852_create_soal_table',
            '2026_02_05_002345_add_kelas_to_users_table',
            '2026_02_05_004605_create_project_groups_table',
            '2026_02_05_004606_create_group_members_table',
            '2026_04_18_051301_create_pbl_progress_table',
            '2026_05_04_110819_add_is_approved_to_users_table',
            '2026_05_06_034432_update_pbl_progress_table',
            '2026_05_06_000001_add_lkpd_columns_to_pbl_progress',
        ];

        $maxBatch = DB::table('migrations')->max('batch') ?? 0;
        $newBatch = $maxBatch + 1;

        foreach ($migrations as $m) {
            $exists = DB::table('migrations')->where('migration', $m)->exists();
            if (!$exists) {
                DB::table('migrations')->insert([
                    'migration' => $m,
                    'batch'     => $newBatch,
                ]);
            }
        }
    }

    public function down(): void
    {
        // Tidak drop apapun — migration ini hanya menambah yang kurang
    }
};