<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    use HasFactory;

    // 1. Nama Tabel di Database
    protected $table = 'soal_kuis'; 

    // 2. Primary Key (WAJIB didefinisikan karena bukan 'id')
    protected $primaryKey = 'id_soal';

    // 3. Custom Timestamps (Sesuai permintaan bahasa Indonesia)
    // Pastikan Anda sudah menjalankan SQL: ALTER TABLE soal_kuis ADD COLUMN dibuat_pada TIMESTAMP...
    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    // 4. Daftar Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'id_kuis', 
        'tipe', 
        'pertanyaan', 
        'gambar',          // Penting: Agar upload gambar tersimpan
        'opsi_a',          // Struktur baru (bukan JSON)
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'opsi_e',
        'jawaban_benar',   // Nama kolom kunci jawaban di DB Anda
    ];

    // --- RELASI ANTAR TABEL ---

    // Relasi ke Kuis (Soal ini milik Kuis apa?)
    public function kuis()
    {
        // belongsTo(ModelTujuan, Foreign_Key_di_tabel_ini, Primary_Key_tujuan)
        return $this->belongsTo(Kuis::class, 'id_kuis', 'id_kuis');
    }

    // Relasi ke Jawaban Siswa (Soal ini punya banyak jawaban dari siswa)
    public function jawabanSiswa()
    {
        return $this->hasMany(JawabanSiswa::class, 'id_soal', 'id_soal');
    }
}