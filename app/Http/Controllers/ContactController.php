<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pesan; // Pastikan model Pesan di-import

class ContactController extends Controller
{
    public function index()
    {
        // Jika user sedang login, kita bisa mengambil datanya untuk auto-fill form
        $user = Auth::user();
        return view('kontak.index', compact('user'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string',
        ]);

        // 2. Simpan ke Database
        Pesan::create([
            'user_id'   => Auth::id() ?? null, // Simpan ID jika login, null jika tamu
            'nama'      => $request->name,
            'email'     => $request->email,
            'isi_pesan' => $request->message,
        ]);

        // 3. Redirect kembali dengan pesan sukses
        return redirect()->route('kontak.index')
            ->with('success', 'Terima kasih! Pesan Anda telah terkirim. Admin akan segera membalasnya.');
    }
}