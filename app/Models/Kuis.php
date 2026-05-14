<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kuis extends Model
{
    use HasFactory;

    // 1. Nama Tabel (Sesuaikan dengan nama tabel di database Anda, biasanya 'kuis' atau 'tb_kuis')
    protected $table = 'kuis'; 

    // 2. Primary Key (Wajib didefinisikan karena bukan 'id')
    protected $primaryKey = 'id_kuis';

    // 3. Custom Timestamps (Agar konsisten dengan tabel Soal)
    // Pastikan tabel 'kuis' di database juga menggunakan kolom ini, bukan created_at/updated_at
    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    // 4. Daftar Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'judul',          // Contoh: "Kuis Materi 1"
        'deskripsi',      // Penjelasan singkat
        'kategori',       // Penting untuk logika controller: 'pretest', 'materi_1', 'posttest'
        'durasi',   // Opsional: Untuk timer saat mengerjakan
        'kkm',            // Opsional: Nilai minimal kelulusan
        'gambar_sampul',  // Opsional: Icon/cover kuis
        'status'          // Opsional: 'aktif' / 'draft'
    ];

    // --- RELASI ANTAR TABEL ---

    /**
     * Relasi ke Soal
     * Satu Kuis memiliki BANYAK Soal
     * Cara panggil: $kuis->soal
     */
    public function soal()
    {
        // hasMany(ModelTujuan, Foreign_Key_di_tabel_tujuan, Primary_Key_di_tabel_ini)
        return $this->hasMany(Soal::class, 'id_kuis', 'id_kuis');
    }

    /**
     * Relasi ke JawabanSiswa (Log/History Pengerjaan)
     * Satu Kuis bisa dikerjakan oleh banyak siswa (menghasilkan banyak data jawaban)
     */
    public function jawabanSiswa()
    {
        return $this->hasMany(JawabanSiswa::class, 'id_kuis', 'id_kuis');
    }
}