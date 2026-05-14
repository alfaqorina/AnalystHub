<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon; // Tambahkan library untuk tanggal/waktu

class AuthController extends Controller
{
    // ===============================
    // LOGIN
    // ===============================
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validasi Input
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        // 2. Coba Login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 3. Cek Role untuk Redirect
            $user = Auth::user();
            
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // Jika Guru/Siswa
            return redirect()->route('dashboard');
        }

        // 4. Jika Gagal
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // ===============================
    // REGISTER
    // ===============================
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:6',
            'role'         => 'required|in:siswa,guru',
        ], [
            'unique' => 'Email sudah terdaftar.',
            'min'    => 'Password minimal 6 karakter.',
            'in'     => 'Role tidak valid.',
        ]);

        // 2. Simpan ke Database (FIXED)
        // Kita tidak menggunakan User::create() agar bisa mengontrol timestamp secara manual
        // untuk menghindari error 'Unknown column updated_at'.
        
        $user = new User();
        $user->nama_lengkap = $validated['nama_lengkap'];
        $user->email        = $validated['email'];
        $user->password     = Hash::make($validated['password']);
        $user->role         = $validated['role'];

        // --- BAGIAN PENTING ---
        // Matikan timestamp otomatis Laravel untuk proses ini saja
        $user->timestamps = false; 
        
        // Isi manual kolom tanggal sesuai database Anda ('dibuat_pada')
        $user->dibuat_pada = Carbon::now(); 
        
        // Simpan data
        $user->save();

        // 3. Redirect ke Login
        return redirect()->route('login')
            ->with('status', 'Registrasi berhasil. Silakan login.');
    }

    // ===============================
    // LOGOUT
    // ===============================
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
    public function updateProfil(Request $request)
{
    // 1. Validasi
    $request->validate([
        'nama_lengkap' => 'required|string|max:255',
        'email'        => 'required|email|unique:users,email,' . Auth::id(), // Abaikan email milik sendiri
    ]);

    // 2. Update Data
    $user = Auth::user();
    $user->nama_lengkap = $request->nama_lengkap; // Sesuaikan dengan nama kolom di database
    $user->email = $request->email;
    
    // Jika ada fitur ganti password, tambahkan di sini (opsional)
    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }

    $user->save(); // Simpan perubahan

    // 3. Redirect kembali
    return redirect()->route('profil')->with('success', 'Profil berhasil diperbarui!');
}
    
    public function profil() {
    $user = Auth::user();
    $scores = \App\Models\Score::where('user_id', $user->id)->latest()->get();
    $averageScore = $scores->avg('score'); // Hitung rata-rata

    return view('profil', compact('scores', 'averageScore'));
}
}