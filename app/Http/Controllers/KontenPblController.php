<?php

namespace App\Http\Controllers;

use App\Models\KontenPbl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KontenPblController extends Controller
{
    // Middleware: hanya guru/admin
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!in_array(Auth::user()->role, ['guru', 'admin'])) {
                abort(403, 'Akses ditolak.');
            }
            return $next($request);
        });
    }

    // ── Halaman utama pengaturan konten PBL ──────────────────────
    public function index()
    {
        $data = [
            'tujuan' => [
                'orientasi'    => KontenPbl::tujuan('orientasi'),
                'organisasi'   => KontenPbl::tujuan('organisasi'),
                'penyelidikan' => KontenPbl::tujuan('penyelidikan'),
            ],
            'studi_kasus_narasi'  => KontenPbl::studiKasusNarasi(),
            'data_wajib'          => KontenPbl::dataWajib(),
            'pertanyaan_wajib'    => KontenPbl::pertanyaanWajib(),
        ];

        return view('guru.konten-pbl.index', $data);
    }

    // ── STUDI KASUS — update narasi ──────────────────────────────
    public function updateStudiKasus(Request $request)
    {
        $request->validate(['narasi' => 'required|string']);

        KontenPbl::where('sintaks', 'orientasi')
            ->where('bagian', 'studi_kasus_narasi')
            ->update(['isi' => $request->narasi]);

        return back()->with('success', 'Narasi studi kasus berhasil diperbarui!');
    }

    // ── DATA WAJIB — update satu item ───────────────────────────
    public function updateDataWajib(Request $request, $id)
    {
        $request->validate(['isi' => 'required|string']);

        KontenPbl::where('id', $id)
            ->where('bagian', 'studi_kasus_data_wajib')
            ->update(['isi' => $request->isi]);

        return back()->with('success', 'Data wajib berhasil diperbarui!');
    }

    public function storeDataWajib(Request $request)
    {
        $request->validate(['isi' => 'required|string']);

        $max = KontenPbl::where('sintaks', 'orientasi')
            ->where('bagian', 'studi_kasus_data_wajib')
            ->max('urutan') ?? 0;

        KontenPbl::create([
            'sintaks'    => 'orientasi',
            'bagian'     => 'studi_kasus_data_wajib',
            'urutan'     => $max + 1,
            'isi'        => $request->isi,
            'keterangan' => null,
        ]);

        return back()->with('success', 'Data wajib berhasil ditambahkan!');
    }

    public function destroyDataWajib($id)
    {
        KontenPbl::where('id', $id)
            ->where('bagian', 'studi_kasus_data_wajib')
            ->delete();

        // Re-urut
        $items = KontenPbl::where('sintaks', 'orientasi')
            ->where('bagian', 'studi_kasus_data_wajib')
            ->orderBy('urutan')->get();
        foreach ($items as $i => $item) {
            $item->update(['urutan' => $i + 1]);
        }

        return back()->with('success', 'Item dihapus.');
    }

    // ── TUJUAN PEMBELAJARAN — CRUD ───────────────────────────────
    public function updateTujuan(Request $request, $id)
    {
        $request->validate(['isi' => 'required|string']);

        KontenPbl::where('id', $id)
            ->where('bagian', 'tujuan')
            ->update(['isi' => $request->isi]);

        return back()->with('success', 'Tujuan berhasil diperbarui!');
    }

    public function storeTujuan(Request $request)
    {
        $request->validate([
            'isi'     => 'required|string',
            'sintaks' => 'required|in:orientasi,organisasi,penyelidikan',
        ]);

        $max = KontenPbl::where('sintaks', $request->sintaks)
            ->where('bagian', 'tujuan')
            ->max('urutan') ?? 0;

        KontenPbl::create([
            'sintaks'    => $request->sintaks,
            'bagian'     => 'tujuan',
            'urutan'     => $max + 1,
            'isi'        => $request->isi,
            'keterangan' => null,
        ]);

        return back()->with('success', 'Tujuan berhasil ditambahkan!');
    }

    public function destroyTujuan($id)
    {
        $item = KontenPbl::where('id', $id)->where('bagian', 'tujuan')->firstOrFail();
        $sintaks = $item->sintaks;
        $item->delete();

        // Re-urut
        $items = KontenPbl::where('sintaks', $sintaks)
            ->where('bagian', 'tujuan')
            ->orderBy('urutan')->get();
        foreach ($items as $i => $it) {
            $it->update(['urutan' => $i + 1]);
        }

        return back()->with('success', 'Tujuan dihapus.');
    }

    // ── PERTANYAAN WAJIB FORM — CRUD ─────────────────────────────
    public function updatePertanyaan(Request $request, $id)
    {
        $request->validate([
            'isi'    => 'required|string',
            'jenis'  => 'required|string',
            'alasan' => 'required|string',
        ]);

        KontenPbl::where('id', $id)
            ->where('bagian', 'pertanyaan_wajib')
            ->update([
                'isi'        => $request->isi,
                'keterangan' => json_encode([
                    'jenis'  => $request->jenis,
                    'alasan' => $request->alasan,
                ]),
            ]);

        return back()->with('success', 'Pertanyaan berhasil diperbarui!');
    }

    public function storePertanyaan(Request $request)
    {
        $request->validate([
            'isi'    => 'required|string',
            'jenis'  => 'required|string',
            'alasan' => 'required|string',
        ]);

        $max = KontenPbl::where('sintaks', 'orientasi')
            ->where('bagian', 'pertanyaan_wajib')
            ->max('urutan') ?? 0;

        KontenPbl::create([
            'sintaks'    => 'orientasi',
            'bagian'     => 'pertanyaan_wajib',
            'urutan'     => $max + 1,
            'isi'        => $request->isi,
            'keterangan' => json_encode([
                'jenis'  => $request->jenis,
                'alasan' => $request->alasan,
            ]),
        ]);

        return back()->with('success', 'Pertanyaan berhasil ditambahkan!');
    }

    public function destroyPertanyaan($id)
    {
        KontenPbl::where('id', $id)
            ->where('bagian', 'pertanyaan_wajib')
            ->delete();

        $items = KontenPbl::where('sintaks', 'orientasi')
            ->where('bagian', 'pertanyaan_wajib')
            ->orderBy('urutan')->get();
        foreach ($items as $i => $item) {
            $item->update(['urutan' => $i + 1]);
        }

        return back()->with('success', 'Pertanyaan dihapus.');
    }
}