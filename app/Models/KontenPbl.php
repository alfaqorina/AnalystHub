<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KontenPbl extends Model
{
    protected $table    = 'konten_pbl';
    protected $fillable = ['sintaks', 'bagian', 'urutan', 'isi', 'keterangan'];

    // Helper: ambil tujuan per sintaks
    public static function tujuan(string $sintaks)
    {
        return static::where('sintaks', $sintaks)
            ->where('bagian', 'tujuan')
            ->orderBy('urutan')
            ->get();
    }

    // Helper: ambil studi kasus narasi
    public static function studiKasusNarasi(): string
    {
        return static::where('sintaks', 'orientasi')
            ->where('bagian', 'studi_kasus_narasi')
            ->value('isi') ?? '';
    }

    // Helper: ambil data wajib studi kasus
    public static function dataWajib()
    {
        return static::where('sintaks', 'orientasi')
            ->where('bagian', 'studi_kasus_data_wajib')
            ->orderBy('urutan')
            ->get();
    }

    // Helper: ambil pertanyaan wajib Google Form
    public static function pertanyaanWajib()
    {
        return static::where('sintaks', 'orientasi')
            ->where('bagian', 'pertanyaan_wajib')
            ->orderBy('urutan')
            ->get()
            ->map(function ($item) {
                $ket = json_decode($item->keterangan, true);
                $item->jenis  = $ket['jenis']  ?? '';
                $item->alasan = $ket['alasan'] ?? '';
                return $item;
            });
    }
}