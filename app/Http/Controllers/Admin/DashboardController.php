<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB; // Import DB Facade

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Cek Admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Akses Ditolak');
        }

        // 2. Ambil Data Statistik
        $totalUsers = User::count();
        $totalGuru  = User::where('role', 'guru')->count();
        $totalSiswa = User::where('role', 'siswa')->count();
        
        // PERBAIKAN 1: Ganti 'quiz_sets' jadi 'kuis' (Sesuai tabel DB Anda)
        $totalKuis = \Illuminate\Support\Facades\DB::table('kuis')->count();

        // PERBAIKAN 2: Ganti 'created_at' jadi 'dibuat_pada' (Sesuai kolom DB Anda)
        $latestUsers = User::orderBy('dibuat_pada', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers', 
            'totalGuru', 
            'totalSiswa', 
            'totalKuis', 
            'latestUsers'
        ));
    }
}