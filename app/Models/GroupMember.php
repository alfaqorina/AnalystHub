<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    protected $table = 'kelompok'; 
    protected $primaryKey = 'id_kelompok'; 

    // WAJIB ADA karena pakai Primary Key kustom
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nama_kelompok', // Pastikan di DB namanya 'nama_kelompok', bukan 'nama'
        'kode_kelompok',
        'id_guru',
    ];

    public $timestamps = true; 

    public function siswa(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class, 
            'anggota_kelompok', 
            'id_kelompok',      
            'id_user' // Tadi di SQL kamu pakai 'id_user', pastikan di sini SAMA
        )->withPivot('nama'); // Tambahkan ini agar kolom 'nama' di tabel anggota bisa dipanggil
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'id_guru', 'id_user');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(Progress::class, 'id_kelompok', 'id_kelompok');
    }
}