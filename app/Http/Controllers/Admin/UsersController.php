<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsersController extends Controller
{
    /**
     * Tampilkan daftar user dengan fitur Search dan Sorting.
     */
    public function index(Request $request)
    {
        // 1. Cek Hak Akses
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat mengakses halaman ini.');
        }

        // 2. Ambil parameter dari Request
        $sort = $request->get('sort', 'latest');
        $search = $request->get('search');

        // 3. Definisikan Labels untuk Sorting (Menghindari error undefined variable)
        $sortLabels = [
            'latest'    => 'Terbaru',
            'oldest'    => 'Terlama',
            'name_asc'  => 'Nama (A-Z)',
            'name_desc' => 'Nama (Z-A)',
        ];
        $sortLabel = $sortLabels[$sort] ?? 'Terbaru';

        // 4. Query Dasar
        $query = User::query();

        // 5. Logika Pencarian
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('role', 'LIKE', "%{$search}%")
                  ->orWhere('kelas', 'LIKE', "%{$search}%");
            });
        }

        // 6. Logika Sorting (Menggunakan kolom 'dibuat_pada' sesuai database Anda)
        switch ($sort) {
            case 'oldest':
                $query->orderBy('dibuat_pada', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('nama_lengkap', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('nama_lengkap', 'desc');
                break;
            default:
                $query->orderBy('dibuat_pada', 'desc');
                break;
        }

        // 7. Eksekusi Pagination (appends agar pencarian/sort tidak hilang saat ganti halaman)
        $users = $query->paginate(10)->appends($request->query());

        // 8. Kirim ke View
        return view('admin.data_user', compact('users', 'sortLabel'));
    }

    /**
     * Update Data User (Siswa/Guru/Admin).
     */
    public function update(Request $request, $id)
    {
        // 1. Cek Hak Akses
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        // 2. Validasi Input
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'kelas'        => 'nullable|string|max:50',
            'role'         => 'required|in:admin,guru,siswa',
            'email'        => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($id, 'id_user')
            ],
            'password'     => 'nullable|min:6',
        ]);

        // 3. Cari berdasarkan id_user
        $user = User::where('id_user', $id)->firstOrFail();
        
        // 4. Update Data
        $user->nama_lengkap = $request->nama_lengkap;
        $user->kelas        = $request->kelas; // Sinkron dengan view
        $user->email        = $request->email;
        $user->role         = $request->role;

        // 5. Hash password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', "Data pengguna {$user->nama_lengkap} berhasil diperbarui.");
    }

    /**
     * Hapus User.
     */
    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $user = User::where('id_user', $id)->firstOrFail();

        // Cegah hapus diri sendiri untuk menghindari terkunci keluar sistem
        if ($user->id_user == Auth::user()->id_user) {
            return redirect()->back()->with('error', 'Keamanan: Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'Akun pengguna berhasil dihapus secara permanen.');
    }
// Tambahkan di dalam class UsersController

/**
 * Menampilkan Form Tambah User
 */
public function create()
{
    return view('admin.register_user');
}

/**
 * Menyimpan data User baru
 */
public function store(Request $request)
{
    $messages = [
        'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
        'email.required'        => 'Alamat email wajib diisi.',
        'email.email'           => 'Format email tidak valid.',
        'email.unique'          => 'Email ini sudah terdaftar di sistem, gunakan email lain.',
        'role.required'         => 'Silakan pilih role akses.',
        'password.required'     => 'Password wajib diisi.',
        'password.min'          => 'Password minimal harus 6 karakter.',
        'password.confirmed'    => 'Konfirmasi password tidak cocok.',
    ];

    $request->validate([
        'nama_lengkap' => 'required|string|max:255',
        'email'        => 'required|email|unique:users,email',
        'role'         => 'required|in:admin,guru,siswa',
        'kelas'        => 'nullable|string|max:50',
        'password'     => 'required|min:6|confirmed',
    ], $messages);

    User::create([
        'nama_lengkap' => $request->nama_lengkap,
        'email'        => $request->email,
        'role'         => $request->role,
        'kelas'        => $request->kelas,
        'password'     => Hash::make($request->password),
    ]);

    return redirect()->route('admin.kelola_user')->with('success', 'Akun pengguna baru berhasil didaftarkan!');
}
}