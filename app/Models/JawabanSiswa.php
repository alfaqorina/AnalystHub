<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JawabanSiswa extends Model
{
    use HasFactory;

    // 1. Nama Tabel
    protected $table = 'jawaban_siswa';

    // 2. Primary Key
    // Jika primary key tabel ini adalah 'id_jawaban', definisikan disini.
    // Jika tidak didefinisikan, Laravel akan mencari kolom 'id' dan bisa error.
    protected $primaryKey = 'id_jawaban'; 

    // 3. Pengaturan Waktu (Timestamp)
    // Mapping CREATED_AT ke kolom 'dijawab_pada'
    const CREATED_AT = 'dijawab_pada';
    
    // Set null jika tidak ada kolom updated_at di tabel jawaban_siswa
    const UPDATED_AT = null; 

    // 4. Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'id_siswa', // PENTING: Sesuai DB (bukan 'siswa_id')
        'id_soal',  // PENTING: Sesuai DB (bukan 'soal_id')
        'jawaban',  // Text jawaban siswa
        'nilai',    // Nilai/Skor (bukan 'skor' atau 'is_correct')
    ];

    // ==========================================
    // RELASI (RELATIONSHIPS)
    // ==========================================

    /**
     * Relasi ke Siswa (User)
     */
    public function user()
    {
        // Parameter: (ModelTujuan, ForeignKey_DiSini, OwnerKey_DiSana)
        // ForeignKey_DiSini = 'id_siswa' (kolom di tabel jawaban_siswa)
        // OwnerKey_DiSana   = 'id_user'  (primary key di tabel users)
        return $this->belongsTo(User::class, 'id_siswa', 'id_user');
    }

    /**
     * Relasi ke Soal
     */
    public function soal()
    {
        // ForeignKey_DiSini = 'id_soal' (kolom di tabel jawaban_siswa)
        // OwnerKey_DiSana   = 'id_soal' (primary key di tabel soal_kuis)
        // Jika parameter ke-3 tidak diisi, Laravel akan mencari 'id', padahal PK soal Anda 'id_soal'
        return $this->belongsTo(Soal::class, 'id_soal', 'id_soal');
    }
}