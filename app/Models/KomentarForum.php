<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomentarForum extends Model
{
    protected $table = 'komentar_forum';
    protected $primaryKey = 'id_diskusi'; // Berdasarkan screenshot id_diskusi adalah primary key-nya

    // Nonaktifkan timestamp standar jika kamu pakai 'dibuat_pada' secara manual
    public $timestamps = false; 

    protected $fillable = [
        'id_forum', 
        'isi', 
        'dibuat_oleh', 
        'dibuat_pada'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh', 'id_user');
    }
}