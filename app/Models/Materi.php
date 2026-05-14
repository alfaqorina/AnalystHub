<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database
     */
    protected $table = 'materi';

    /**
     * Primary key
     */
    protected $primaryKey = 'id_materi';

    /**
     * Matikan auto timestamps Laravel (created_at/updated_at)
     * karena kita pakai kolom custom dibuat_pada
     */
    public $timestamps = false;

    /**
     * Field yang boleh diisi secara mass assignment
     * PASTIKAN semua field yang dipakai controller ada di sini
     */
    protected $fillable = [
        'judul',
        'topik',
        'deskripsi',
        'thumbnail',
        'konten',
        'tipe',
        'link_youtube',
        'link_flipbook',
        'dibuat_oleh',
        'dibuat_pada',
    ];

    /**
     * Cast tipe data
     */
    protected $casts = [
        'dibuat_pada' => 'datetime',
    ];
}