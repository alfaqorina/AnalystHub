<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    /**
     * Fungsi Helper untuk Konversi URL YouTube ke Embed
     */
    private function formatYoutube($url)
    {
        if (!$url) return null;

        // Jika sudah format embed, biarkan saja
        if (strpos($url, '/embed/') !== false) {
            return $url;
        }

        $videoId = '';
        // Regex untuk menangkap ID Video dari berbagai format link YouTube
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(embed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match)) {
            $videoId = $match[1];
        }

        return $videoId ? "https://www.youtube.com/embed/" . $videoId : $url;
    }

    /**
     * Menampilkan daftar materi
     */
    public function index()
    {
        $data_materi = Materi::orderBy('id_materi', 'desc')->get();

        return view('materi.index', [
            'materi' => $data_materi,
            'role'   => Auth::user()->role
        ]);
    }

    /**
     * Menyimpan materi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'         => 'required|string|max:150',
            'topik'         => 'required|string|max:100', 
            'deskripsi'     => 'nullable|string',
            'thumbnail'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file_pdf'      => 'nullable|mimes:pdf|max:10240',
            'link_flipbook' => 'nullable|url',
            'link_youtube'  => 'nullable|url',
        ]);

        $data = [
            'judul'         => $request->judul,
            'topik'         => $request->topik,
            'deskripsi'     => $request->deskripsi,
            'link_flipbook' => $request->link_flipbook,
            'link_youtube'  => $this->formatYoutube($request->link_youtube), // Konversi otomatis
            'dibuat_oleh'   => Auth::user()->id_user,
            'dibuat_pada'   => now(),
            'tipe'          => 'link',
            'konten'        => null,
        ];

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        if ($request->hasFile('file_pdf')) {
            $data['konten'] = $request->file('file_pdf')->store('materi', 'public');
            $data['tipe']   = 'file'; 
        }

        Materi::create($data);

        return redirect()->route('materi.index')->with('success', 'Materi berhasil ditambahkan!');
    }

    /**
     * Mengupdate materi
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'topik' => 'required|string|max:255',
        ]);

        $materi = \App\Models\Materi::findOrFail($id);

        $materi->judul        = $request->judul;
        $materi->topik        = $request->topik;
        $materi->deskripsi    = $request->deskripsi;
        $materi->link_flipbook = $request->link_flipbook;
        $materi->link_youtube  = $request->link_youtube;

        if ($request->hasFile('thumbnail')) {
            $materi->thumbnail = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        if ($request->hasFile('file_pdf')) {
            $materi->konten = $request->file('file_pdf')->store('materi', 'public');
            $materi->tipe   = 'file';
        }

        $materi->save();

        return redirect()->back()->with('success', 'Materi berhasil diperbarui!');
    }

    /**
     * Menghapus materi
     */
    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);

        if ($materi->thumbnail) Storage::disk('public')->delete($materi->thumbnail);
        if ($materi->konten) Storage::disk('public')->delete($materi->konten);

        $materi->delete();

        return redirect()->back()->with('success', 'Materi berhasil dihapus!');
    }
}