<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Tujuan;          // sesuaikan nama model jika berbeda
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TujuanController extends Controller
{
    /**
     * GET /pbl/tujuan
     * pbl.tujuan.index
     *
     * Tampilkan semua tujuan pembelajaran PBL.
     * Guru/admin bisa tambah, edit, hapus.
     * Siswa hanya bisa membaca.
     */
    public function index()
    {
        $tujuan = Tujuan::orderBy('urutan')->get();

        return view('pbl.tujuan.index', compact('tujuan'));
    }

    /**
     * POST /pbl/tujuan
     * pbl.tujuan.store
     */
    public function store(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required|string|max:500',
            'urutan'    => 'nullable|integer|min:1',
        ]);

        Tujuan::create([
            'deskripsi' => $request->deskripsi,
            'urutan'    => $request->urutan ?? (Tujuan::max('urutan') + 1),
        ]);

        return redirect()->route('pbl.tujuan.index')
            ->with('success', 'Tujuan pembelajaran berhasil ditambahkan.');
    }

    /**
     * GET /pbl/tujuan/{id}/edit
     * pbl.tujuan.edit
     */
    public function edit($id)
    {
        $item = Tujuan::findOrFail($id);

        return view('pbl.tujuan.edit', compact('item'));
    }

    /**
     * PUT /pbl/tujuan/{id}
     * pbl.tujuan.update
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'deskripsi' => 'required|string|max:500',
            'urutan'    => 'nullable|integer|min:1',
        ]);

        $item = Tujuan::findOrFail($id);
        $item->update([
            'deskripsi' => $request->deskripsi,
            'urutan'    => $request->urutan ?? $item->urutan,
        ]);

        return redirect()->route('pbl.tujuan.index')
            ->with('success', 'Tujuan pembelajaran berhasil diperbarui.');
    }

    /**
     * DELETE /pbl/tujuan/{id}
     * pbl.tujuan.destroy
     */
    public function destroy($id)
    {
        Tujuan::findOrFail($id)->delete();

        return redirect()->route('pbl.tujuan.index')
            ->with('success', 'Tujuan pembelajaran berhasil dihapus.');
    }
}