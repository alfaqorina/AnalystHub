<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Forum;          // <--- PERBAIKAN: Hapus 'Http'
use App\Models\KomentarForum;  // <--- Pastikan ini juga benar
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ForumController extends Controller
{
    public function index()
    {
        // Ambil data forum, urutkan berdasarkan 'dibuat_pada' terbaru
        // Pastikan kolom 'dibuat_pada' ada di database
        $posts = Forum::orderBy('dibuat_pada', 'desc')->get();
        
        return view('forum.index', compact('posts'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // CEK AKSES: Jika role bukan guru atau admin, maka dilarang
        if (!in_array($user->role, ['guru', 'admin'])) {
            return redirect()->back()->with('error', 'Hanya Guru yang dapat membuat topik diskusi baru.');
        }

        $request->validate([
            'judul' => 'required|string|max:150',
            'isi'   => 'required|string',
        ]);

        Forum::create([
            'dibuat_oleh' => Auth::id(), 
            'judul'       => $request->judul,
            'isi'         => $request->isi,
            'dibuat_pada' => \Carbon\Carbon::now(), 
        ]);

        return redirect()->back()->with('success', 'Topik diskusi berhasil dibuat!');
    }
    public function reply(Request $request, $forumId)
    {
        $request->validate([
            'isi' => 'required|string',
        ]);

        // Menggunakan nama kolom yang sesuai dengan screenshot database kamu
        KomentarForum::create([
            'id_forum'    => $forumId,       // SESUAIKAN: di DB kamu namanya id_forum (bukan forum_id)
            'dibuat_oleh' => Auth::id(),    // Gunakan Auth::id()
            'isi'         => $request->isi,
            'dibuat_pada' => \Carbon\Carbon::now(),
        ]);

        return redirect()->back()->with('success', 'Balasan terkirim!');
    }
    public function destroy($id)
    {
        $post = Forum::findOrFail($id);
        $user = Auth::user();

        // Cek hak akses: Pemilik Postingan ATAU Admin/Guru
        // Pastikan kolom 'role' ada di tabel users
        if ($post->dibuat_oleh == $user->id_user || in_array($user->role, ['admin', 'guru'])) {
            $post->delete();
            return redirect()->back()->with('success', 'Topik dihapus.');
        }

        return redirect()->back()->with('error', 'Anda tidak punya akses.');
    }
}