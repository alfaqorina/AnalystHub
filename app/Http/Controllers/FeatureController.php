<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use App\Models\Proyek;
use App\Models\Forum;
use App\Models\KomentarForum;
use App\Models\Kelompok;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FeatureController extends Controller
{

    /* ================= FORUM ================= */

    public function forumIndex()
    {
        $forum = Forum::with('pembuat', 'komentar.pembuat')
            ->latest()
            ->get();

        return view('features.forum', compact('forum'));
    }

    public function forumStore(Request $request)
    {
        Forum::create([
            'judul'       => $request->judul,
            'isi'         => $request->isi,
            'dibuat_oleh' => Auth::id(),
        ]);

        return back()->with('success', 'Diskusi berhasil dibuat');
    }

    public function forumReply(Request $request)
    {
        KomentarForum::create([
            'forum_id'    => $request->forum_id,
            'isi'         => $request->isi,
            'dibuat_oleh' => Auth::id(),
        ]);

        return back();
    }

    /* ================= KELOMPOK ================= */

    public function groupIndex()
    {
        $kelompok = Kelompok::with('anggota')->get();
        $siswa = User::where('role', 'siswa')->get();

        return view('features.groups', compact('kelompok', 'siswa'));
    }

    public function groupStore(Request $request)
    {
        Kelompok::create([
            'nama_kelompok' => $request->nama_kelompok,
            'proyek_id'     => $request->proyek_id,
        ]);

        return back()->with('success', 'Kelompok berhasil dibuat');
    }
}
