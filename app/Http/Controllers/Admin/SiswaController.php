<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    /**
     * Menampilkan daftar siswa dengan fitur Search dan Sorting.
     */
    public function index(Request $request)
    {
        // 1. Cek Hak Akses (Admin & Guru boleh melihat)
        if (!in_array(Auth::user()->role, ['admin', 'guru'])) {
            abort(403, 'Akses Ditolak. Halaman ini hanya untuk Admin & Guru.');
        }

        // 2. Ambil parameter dari Request
        $sort = $request->get('sort', 'name_asc');
        $search = $request->get('search');

        // 3. Tentukan label untuk tombol dropdown sorting di View
        $sortLabels = [
            'name_asc'  => 'Nama (A - Z)',
            'name_desc' => 'Nama (Z - A)',
            'class_asc' => 'Kelas',
        ];
        $sortLabel = $sortLabels[$sort] ?? 'Nama (A - Z)';

        // 4. Query Dasar: Cari user yang role-nya 'siswa'
        $query = User::where('role', 'siswa');

        // 5. Logika Pencarian (Jika ada input search)
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('kelas', 'LIKE', "%{$search}%");
            });
        }

        // 6. Logika Sorting
        switch ($sort) {
            case 'name_desc':
                $query->orderBy('nama_lengkap', 'desc');
                break;
            case 'class_asc':
                $query->orderBy('kelas', 'asc')->orderBy('nama_lengkap', 'asc');
                break;
            default:
                $query->orderBy('nama_lengkap', 'asc');
                break;
        }

        // 7. Eksekusi dengan Pagination
        // appends(request()->query()) agar saat ganti halaman, filter sort/search tidak hilang
        $students = $query->paginate(10)->appends($request->query());

        return view('admin.data_siswa', compact('students', 'sortLabel'));
    }

    /**
     * Update Data Siswa (Khusus Admin)
     */
    public function update(Request $request, $id)
    {
        // 1. Cek Hak Akses
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang boleh mengedit data.');
        }

        // 2. Validasi Input
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'kelas'        => 'required|string|max:50',
            'email'        => [
                'required', 
                'email', 
                'max:100', 
                Rule::unique('users', 'email')->ignore($id, 'id_user')
            ],
            'password'     => 'nullable|min:6',
        ]);

        // 3. Cari user berdasarkan id_user
        $user = User::where('id_user', $id)->firstOrFail();

        // 4. Update Data
        $user->nama_lengkap = $request->nama_lengkap;
        $user->kelas        = $request->kelas;
        $user->email        = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Hapus Data Siswa (Khusus Admin)
     */
    public function destroy($id)
    {
        $user = User::where('id_user', $id)->firstOrFail();

        // CEK: Apakah sudah ada di tabel pbl_progress?
        $hasProgress = \DB::table('pbl_progress')->where('id_user', $id)->exists();

        if ($hasProgress) {
            return redirect()->back()->with('error', 'Siswa ini tidak bisa dihapus karena sudah memiliki progres aktivitas pembelajaran.');
        }

        $user->delete();
        return redirect()->back()->with('success', 'Data siswa berhasil dihapus.');
    }
};