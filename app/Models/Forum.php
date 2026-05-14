<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Forum extends Model
{
    use HasFactory;

    // 1. Nama Tabel
    protected $table = 'forum';

    // 2. Primary Key
    protected $primaryKey = 'id_forum';

    // 3. Setting Timestamp Custom
    // Karena kolom created_at kamu bernama 'dibuat_pada'
    const CREATED_AT = 'dibuat_pada';
    
    // Set null jika tabel tidak memiliki kolom updated_at
    const UPDATED_AT = null; 

    // 4. Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'judul', 
        'isi', 
        'dibuat_oleh'
    ];

    // 5. Relasi ke User (Penulis Topik)
    public function user()
    {
        // Parameter: Model, foreign_key, owner_key
        return $this->belongsTo(User::class, 'dibuat_oleh', 'id_user');
    }

    // 6. Relasi ke Komentar
    public function komentar()
    {
        /**
         * PENTING: 
         * Parameter kedua: Nama kolom di tabel 'komentar_forum' (misal: id_forum)
         * Parameter ketiga: Nama kolom di tabel 'forum' (id_forum)
         */
        return $this->hasMany(KomentarForum::class, 'id_forum', 'id_forum');
    }
}