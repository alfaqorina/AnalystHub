<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class GroupController extends Controller
{
    /**
     * GURU: Membuat wadah kelompok kosong
     */
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'guru' && Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', 'Hanya pengajar yang dapat membuat kelompok.');
        }

        $request->validate([
            'group_name' => 'required|string|max:255',
        ]);

        try {
            Group::create([
                'nama_kelompok' => $request->group_name,
                'kode_kelompok' => strtoupper(Str::random(6)),
                'id_guru'       => Auth::user()->id_user,
                'status'        => 'approved',
            ]);

            return redirect()->back()->with('success', 'Kelompok berhasil dibuat. Bagikan kode kepada siswa.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membuat kelompok: ' . $e->getMessage());
        }
    }

    /**
     * SISWA: Join ke kelompok menggunakan group_id + pilih peran
     */
    public function joinGroup(Request $request)
    {
        $request->validate([
            'group_id'   => 'required|exists:kelompok,id_kelompok',
            'role_label' => 'required|in:Data Cleaner,Data Collector,Data Analyst,Visualizer,Reporter',
        ]);

        $user = Auth::user();

        // 1. Pastikan yang join adalah siswa
        if ($user->role !== 'siswa') {
            return redirect()->back()->with('error', 'Hanya siswa yang dapat bergabung ke kelompok.');
        }

        // 2. Cek apakah siswa sudah punya kelompok
        $alreadyJoined = DB::table('anggota_kelompok')
            ->where('id_siswa', $user->id_user)
            ->exists();

        if ($alreadyJoined) {
            return redirect()->back()->with('error', 'Kamu sudah terdaftar dalam sebuah kelompok.');
        }

        // 3. Cari kelompok
        $group = Group::where('id_kelompok', $request->group_id)->first();

        // 4. Cek kapasitas (maks. 5 anggota)
        $jumlahAnggota = DB::table('anggota_kelompok')
            ->where('id_kelompok', $group->id_kelompok)
            ->count();

        if ($jumlahAnggota >= 5) {
            return redirect()->back()->with('error', 'Kelompok ini sudah penuh (maks. 5 anggota).');
        }

        // 5. Cek peran sudah diambil anggota lain
        $peranExists = DB::table('anggota_kelompok')
            ->where('id_kelompok', $group->id_kelompok)
            ->where('peran', $request->role_label)
            ->exists();

        if ($peranExists) {
            return redirect()->back()->with('error', 'Peran ' . $request->role_label . ' sudah diambil anggota lain di kelompok ini.');
        }

        // 6. Gabungkan siswa ke kelompok
        try {
            $group->siswa()->attach($user->id_user, [
                'nama'  => $user->nama_lengkap,
                'peran' => $request->role_label,
            ]);

            return redirect()->back()->with('success', 'Berhasil bergabung sebagai ' . $request->role_label . ' di kelompok ' . $group->nama_kelompok . '!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal bergabung: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan daftar kelompok
     */
    public function kelompok()
    {
        $rawGroups = Group::with('siswa')->get();

        $groups = $rawGroups->map(function ($group) {
            return [
                'id'            => $group->id_kelompok,
                'name'          => $group->nama_kelompok,
                'kode_kelompok' => $group->kode_kelompok,
                'status'        => $group->status,
                'members'       => $group->siswa->map(function ($siswa) {
                    return [
                        'name'       => $siswa->pivot->nama ?? $siswa->nama_lengkap,
                        'role_label' => $siswa->pivot->peran ?? 'Anggota',
                    ];
                })->toArray(),
            ];
        });

        $myGroup = null;
        if (Auth::user()->role === 'siswa') {
            $myGroup = DB::table('anggota_kelompok')
                ->join('kelompok', 'anggota_kelompok.id_kelompok', '=', 'kelompok.id_kelompok')
                ->where('anggota_kelompok.id_siswa', Auth::user()->id_user)
                ->select('kelompok.*', 'anggota_kelompok.peran')
                ->first();
        }

        $students = collect();
        $studentsWithGroup = [];
        if (Auth::user()->role === 'guru' || Auth::user()->role === 'admin') {
            $students = User::where('role', 'siswa')->get();
            $studentsWithGroup = DB::table('anggota_kelompok')->pluck('id_siswa')->toArray();
        }

        return view('pbl.kelompok.index', compact('groups', 'myGroup', 'students', 'studentsWithGroup'));
    }

    /**
     * GURU: Mengeluarkan siswa dari kelompok
     */
    public function removeMember($groupId, $userId)
    {
        if (Auth::user()->role !== 'guru' && Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        DB::table('anggota_kelompok')
            ->where('id_kelompok', $groupId)
            ->where('id_siswa', $userId)
            ->delete();

        return redirect()->back()->with('success', 'Siswa berhasil dikeluarkan dari kelompok.');
    }

    /**
     * GURU: Update peran anggota
     */
    public function updateRole(Request $request)
    {
        if (Auth::user()->role !== 'guru' && Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $request->validate([
            'id_kelompok' => 'required|exists:kelompok,id_kelompok',
            'id_siswa'    => 'required|exists:users,id_user',
            'role_label'  => 'required|in:Data Cleaner,Data Collector,Data Analyst,Visualizer,Reporter,Anggota',
        ]);

        // Cek peran sudah dipakai anggota lain di kelompok yang sama
        $peranExists = DB::table('anggota_kelompok')
            ->where('id_kelompok', $request->id_kelompok)
            ->where('peran', $request->role_label)
            ->where('id_siswa', '!=', $request->id_siswa)
            ->exists();

        if ($peranExists) {
            return redirect()->back()->with('error', 'Peran ' . $request->role_label . ' sudah diambil anggota lain.');
        }

        DB::table('anggota_kelompok')
            ->where('id_kelompok', $request->id_kelompok)
            ->where('id_siswa', $request->id_siswa)
            ->update(['peran' => $request->role_label]);

        return redirect()->back()->with('success', 'Peran berhasil diperbarui.');
    }
}