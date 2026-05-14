<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'nilai';

    // Kolom yang boleh diisi
    protected $fillable = [
        'id_user', 
        'topik', 
        'skor', 
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}