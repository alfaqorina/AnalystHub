<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatChat extends Model
{
    use HasFactory;

    protected $table = 'ai_pesan'; 

    // Wajib: Beritahu Laravel kalau primary key-nya adalah id_chat
    protected $primaryKey = 'id_chat';

    // Matikan timestamps bawaan karena kita pakai kolom 'waktu'
    public $timestamps = false;

    // Kolom yang diizinkan untuk diisi (id_chat dihapus karena auto increment)
    protected $fillable = [
        'isi_pesan',
        'waktu',    
        'pengirim', 
        'email'
    ];
}