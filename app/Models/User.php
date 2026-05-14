<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// IMPORT MODEL RELASI
// Pastikan file model ini ada di folder app/Models
use App\Models\Score;        // Cek apakah nama modelnya Score atau Nilai?
use App\Models\JawabanSiswa; 
use App\Models\Forum;
use App\Models\Materi;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nama tabel di database
     */
    protected $table = 'users';

    /**
     * PENTING: Primary Key Kustom
     * Laravel defaultnya 'id', tapi database Anda pakai 'id_user'.
     * Baris ini WAJIB ada agar relasi dan login tidak error 'users.id not found'.
     */
    protected $primaryKey = 'id_user';

    /**
     * Konfigurasi nama kolom timestamp kustom
     */
    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';
    
    /**
     * Daftar kolom yang boleh diisi (Mass Assignment)
     */
    protected $fillable = [
        'nama_lengkap', // Sesuai kolom DB
        'email',
        'password',
        'role',         // admin, guru, siswa
        'kelas',        // Tambahkan jika ada kolom kelas
        'foto_profil',  // Opsional
    ];

    /**
     * Kolom yang disembunyikan saat data dikonversi ke Array/JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting tipe data otomatis
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'dibuat_pada'       => 'datetime',
            'diperbarui_pada'   => 'datetime',
        ];
    }

    public function jawabanSiswa()
    {
        return $this->hasMany(jawabanSiswa::class, 'id_siswa', 'id_user');
    }

    /**
     * Relasi ke Score (Tabel Nilai)
     */
    public function scores()
    {
        // Asumsi tabel 'nilai' punya kolom foreign key 'id_user'
        return $this->hasMany(Score::class, 'id_user', 'id_user');
    }
    
    /**
     * Relasi ke Forum (Postingan yang dibuat user)
     */
    public function forums()
    {
        // Tabel 'forum' punya kolom foreign key 'dibuat_oleh'
        return $this->hasMany(Forum::class, 'dibuat_oleh', 'id_user');
    }

    /**
     * Relasi ke Materi (Materi yang diupload guru)
     */
    public function materi()
    {
        // Tabel 'materi' punya kolom foreign key 'dibuat_oleh'
        return $this->hasMany(Materi::class, 'dibuat_oleh', 'id_user');
    }
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_members', 'id_user', 'id_kelompok');
    }
}