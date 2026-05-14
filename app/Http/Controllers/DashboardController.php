<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user           = Auth::user();
        $completedTasks = 0;
        $pendingTasks   = 0;
        $avgScore       = 0;
        $totalSiswa     = 0;
        $totalKelompok  = 0;
        $kelompokSubmit = 0;
        $kelompokBelumSubmit = 0;
        $rank           = '-';
        $chartLabels    = ['Belum Ada Data'];
        $chartData      = [0];
        $saranMateri    = null;
        $topSiswa       = collect();
        $groups         = collect();
        $pblProgress    = [];
        $progress       = 0;

        if (!$user) {
            return view('dashboard.index', compact(
                'user', 'topSiswa', 'completedTasks', 'pendingTasks',
                'avgScore', 'totalSiswa', 'rank', 'chartLabels', 'chartData',
                'saranMateri', 'groups', 'pblProgress', 'progress',
                'totalKelompok', 'kelompokSubmit', 'kelompokBelumSubmit'
            ));
        }

        $userId = $user->id_user;

        // ── TOP SISWA (shared) ──────────────────────────────────
        $topSiswa = User::where('role', 'siswa')
            ->withSum('jawabanSiswa as total_skor', 'nilai')
            ->orderByDesc('total_skor')
            ->take(3)
            ->get();

        // ════════════════════════════════════════════════════════
        // GURU / ADMIN
        // ════════════════════════════════════════════════════════
        if (in_array($user->role, ['guru', 'admin'])) {

            $totalSiswa  = DB::table('users')->where('role', 'siswa')->count();
            $totalKelompok = DB::table('kelompok')->count();

            // Kelompok yang sudah submit minimal sintaks 1
            $kelompokSubmit = DB::table('kelompok')
                ->whereExists(function ($q) {
                    $q->select(DB::raw(1))
                      ->from('anggota_kelompok')
                      ->join('pbl_progress', 'anggota_kelompok.id_siswa', '=', 'pbl_progress.id_user')
                      ->whereColumn('anggota_kelompok.id_kelompok', 'kelompok.id_kelompok')
                      ->where('pbl_progress.tahapan', 'orientasi')
                      ->whereNotNull('pbl_progress.jawaban_1');
                })->count();

            $kelompokBelumSubmit = $totalKelompok - $kelompokSubmit;

            // Ambil semua kelompok dengan members
            $groups = DB::table('kelompok')->get()->map(function ($g) {
                $g->members = DB::table('anggota_kelompok')
                    ->join('users', 'anggota_kelompok.id_siswa', '=', 'users.id_user')
                    ->where('anggota_kelompok.id_kelompok', $g->id_kelompok)
                    ->select('users.*', 'anggota_kelompok.peran')
                    ->get();
                return $g;
            });

        // ════════════════════════════════════════════════════════
        // SISWA
        // ════════════════════════════════════════════════════════
        } else {

            // ── Statistik kuis ──────────────────────────────────
            $completedTasks = DB::table('nilai')
                ->where('id_user', $userId)
                ->count();

            $avgScore = round(
                DB::table('nilai')->where('id_user', $userId)->avg('skor') ?? 0,
                1
            );

            $totalKuis    = DB::table('kuis')->count();
            $pendingTasks = max(0, $totalKuis - $completedTasks);

            // ── Rank kelas ──────────────────────────────────────
            $allRankings = User::where('role', 'siswa')
                ->withSum('jawabanSiswa as total_skor', 'nilai')
                ->orderByDesc('total_skor')
                ->get();

            $position = $allRankings->search(fn($u) => $u->id_user === $userId);
            $rank = $position !== false ? $position + 1 : '-';

            // ── Chart data ──────────────────────────────────────
            $dataNilai = DB::table('nilai')
                ->where('id_user', $userId)
                ->orderBy('dibuat_pada', 'asc')
                ->take(7)
                ->get();

            if ($dataNilai->isNotEmpty()) {
                $chartData   = $dataNilai->pluck('skor')->toArray();
                $chartLabels = $dataNilai->map(function ($item, $key) {
                    return $item->kategori ?? 'Kuis ' . ($key + 1);
                })->toArray();
            }

            $totalSiswa = DB::table('users')->where('role', 'siswa')->count();

            // ── Saran materi ────────────────────────────────────
            $nilaiRendah = DB::table('nilai')
                ->where('id_user', $userId)
                ->where('skor', '<', 70)
                ->first();

            if ($nilaiRendah) {
                $saranMateri = DB::table('materi')->inRandomOrder()->first();
            }

            // ── Progress PBL ────────────────────────────────────
            // Kolom yang dicek berbeda per tahapan
            $kolom = [
                'orientasi'    => 'jawaban_1',
                'organisasi'   => 'file_url',
                'penyelidikan' => 'file_url',
                'penyajian'    => 'file_url',
                'evaluasi'     => 'file_url',
            ];

            foreach ($kolom as $tahapan => $kolomCek) {
                $pblProgress[$tahapan] = DB::table('pbl_progress')
                    ->where('id_user', $userId)
                    ->where('tahapan', $tahapan)
                    ->whereNotNull($kolomCek)
                    ->exists();
            }

            // Persentase progress (dari 5 sintaks)
            $progress = (collect($pblProgress)->filter()->count() / count($pblProgress)) * 100;
        }

        return view('dashboard.index', compact(
            'user',
            'topSiswa',
            'completedTasks',
            'pendingTasks',
            'avgScore',
            'totalSiswa',
            'totalKelompok',
            'kelompokSubmit',
            'kelompokBelumSubmit',
            'rank',
            'chartLabels',
            'chartData',
            'saranMateri',
            'groups',
            'pblProgress',
            'progress'
        ));
    }
}