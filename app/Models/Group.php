<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    // Nama tabel di database
    protected $table = 'kelompok'; 

    // Nama primary key
    protected $primaryKey = 'id_kelompok'; 

    // Beritahu Laravel bahwa id_kelompok adalah auto-incrementing integer
    public $incrementing = true;
    protected $keyType = 'int';

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama_kelompok',
        'kode_kelompok',
        'id_guru',
        'status' // Menampung 'pending' atau 'approved'
    ];

    public $timestamps = true; 

    /**
     * Relasi ke User (Siswa) melalui tabel pivot anggota_kelompok
     */
    public function siswa(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class, 
            'anggota_kelompok', 
            'id_kelompok',      // FK di tabel pivot untuk Group
            'id_siswa'           // FK di tabel pivot untuk User
        )->withPivot('nama', 'role_label'); // Ambil data tambahan dari pivot
    }

    /**
     * Relasi ke Guru yang membuat kelompok
     */
    public function guru()
    {
        return $this->belongsTo(User::class, 'id_guru', 'id_user');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(Progress::class, 'id_kelompok', 'id_kelompok');
    }
}