<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RekapNilaiExport implements FromCollection, WithHeadings, WithMapping
{
    protected $rekapNilai;
    protected $rowNumber = 0;

    public function __construct($rekapNilai)
    {
        $this->rekapNilai = $rekapNilai;
    }

    public function collection()
    {
        return $this->rekapNilai;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'Nilai Pre-Test',
            'Nilai Post-Test',
            'Keterangan'
        ];
    }

    public function map($siswa): array
    {
        $this->rowNumber++;
        
        // Logika keterangan peningkatan nilai
        $keterangan = 'Tetap';
        if ($siswa->post_test > $siswa->pre_test) {
            $keterangan = 'Meningkat';
        } elseif ($siswa->post_test < $siswa->pre_test) {
            $keterangan = 'Menurun';
        }

        return [
            $this->rowNumber,
            $siswa->nama_lengkap ?? $siswa->nama, // Sesuaikan nama kolom di tabel users kamu
            $siswa->pre_test,
            $siswa->post_test,
            $keterangan
        ];
    }
}