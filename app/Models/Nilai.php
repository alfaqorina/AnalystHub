<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $primaryKey = 'id_nilai';
    public $timestamps = false; // Karena di SQL kamu pakai dibuat_pada manual
    
    protected $fillable = ['id_user', 'skor', 'kategori', 'dibuat_pada'];
}