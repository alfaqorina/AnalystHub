<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Score; // Pastikan model Score di-import jika ada

class ProfilController extends Controller
{
    // 1. TAMPILKAN HALAMAN (Index)
    public function index()
    {
        $user = Auth::user();
        
        // --- LOGIKA SKOR ---
        if ($user) {
            // Ambil data skor (pastikan User model punya relasi scores, atau pakai query manual)
            // Jika error "undefined method scores", ganti baris ini dengan: 
            // $scores = \App\Models\Score::where('user_id', $user->id)->latest()->get();
            $scores = $user->scores ?? collect([]); 
        } else {
            $scores = collect([]);
        }

        // --- LOGIKA STATISTIK ---
        $totalQuizzes = $scores->count();
        
        // PENTING: Pastikan nama kolom di database skor Anda adalah 'score'
        $totalScoreSum = $scores->sum('score'); 
        
        // Hitung rata-rata (Cegah error pembagian nol)
        $averageScore = $totalQuizzes > 0 ? ($totalScoreSum / $totalQuizzes) : 0;

        // Kirim ke View (Pastikan nama file view sesuai, misal: 'profil.blade.php')
        return view('profil.index', compact('user', 'scores', 'averageScore'));
    }

    // 2. PROSES LOGIN
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            // Redirect ke profil setelah login
            return redirect()->route('profil')->with('success', 'Login sukses! Selamat datang.');
        }

        return back()->with('error', 'Email atau password salah!');
    }

    // 3. PROSES REGISTER
    public function register(Request $request)
    {
        $request->validate([
            // Ubah 'name' jadi 'nama_lengkap' sesuai input form
            'nama_lengkap' => 'required|string|max:255', 
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:siswa,guru',
        ]);

        $user = User::create([
            // Pastikan kolom database Anda 'nama_lengkap'
            'nama_lengkap' => $request->nama_lengkap, 
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        Auth::login($user); // Auto login setelah daftar

        return redirect()->route('profil')->with('success', 'Registrasi berhasil!');
    }

    // 4. UPDATE PROFIL (Nama fungsi disesuaikan dengan Route)
    public function updateProfil(Request $request)
    {
        $user = Auth::user();
        $id = $user->id;

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            // Email unik kecuali punya sendiri
            'email' => 'required|email|unique:users,email,'.$id,
            // Password opsional (nullable)
            'password' => 'nullable|min:6', 
        ]);

        // Update data dasar
        // Kita pakai cara manual agar aman
        $userData = User::find($id);
        $userData->nama_lengkap = $request->nama_lengkap;
        $userData->email = $request->email;

        // Cek apakah user mengisi password baru
        if ($request->filled('password')) {
            $userData->password = Hash::make($request->password);
        }

        $userData->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    // 5. LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        // Redirect ke halaman profil (yang nanti akan muncul form login)
        return redirect()->route('profil');
    }
}