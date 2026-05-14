<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class PblController extends Controller
{
    // ═══════════════════════════════════════════════════════
    // HELPER METHODS
    // ═══════════════════════════════════════════════════════
    private function getAllGroups()
    {
        return DB::table('kelompok')->get();
    }

    private function getGroupWithMembers($idKelompok)
    {
        return DB::table('anggota_kelompok')
            ->join('users', 'anggota_kelompok.id_siswa', '=', 'users.id_user')
            ->where('anggota_kelompok.id_kelompok', $idKelompok)
            ->select('users.*', 'anggota_kelompok.peran')
            ->get();
    }

    private function getUserGroup($userId)
    {
        return DB::table('anggota_kelompok')
            ->join('kelompok', 'anggota_kelompok.id_kelompok', '=', 'kelompok.id_kelompok')
            ->where('anggota_kelompok.id_siswa', $userId)
            ->select('kelompok.*', 'anggota_kelompok.peran')
            ->first();
    }

    private function getUserMembers($idKelompok)
    {
        return DB::table('anggota_kelompok')
            ->join('users', 'anggota_kelompok.id_siswa', '=', 'users.id_user')
            ->where('anggota_kelompok.id_kelompok', $idKelompok)
            ->select('users.nama_lengkap', 'users.id_user', 'anggota_kelompok.peran')
            ->get();
    }

    private function sudahSubmit($userId, $tahapan, $kolom = null)
    {
        $q = DB::table('pbl_progress')
            ->where('id_user', $userId)
            ->where('tahapan', $tahapan);

        if ($kolom) {
            $q->whereNotNull($kolom)->where($kolom, '!=', '');
        }

        return $q->exists();
    }

    // Helper ambil konten orientasi dari pbl_config
    private function getKontenOrientasi()
    {
        $defaultPoin = [
            'Berapa jam siswa belajar per hari',
            'Mata pelajaran yang paling sulit',
            'Metode belajar yang disukai (Visual / Audio / Kinestetik)',
            'Tingkat kepuasan pembelajaran (skala 1–5)',
        ];

        $poinRaw = DB::table('pbl_config')->where('key', 'sk_poin_kasus')->value('value');
        $poin    = $poinRaw ? json_decode($poinRaw, true) : $defaultPoin;
        $poin    = (is_array($poin) && count($poin) > 0) ? $poin : $defaultPoin;

        return (object)[
            'judul'           => DB::table('pbl_config')->where('key', 'sk_judul')->value('value')
                                 ?? 'Monitoring Orientasi Masalah',
            'subjudul'        => DB::table('pbl_config')->where('key', 'sk_subjudul')->value('value')
                                 ?? 'Pantau progres instrumen pengumpulan data yang dirancang oleh setiap kelompok.',
            'judul_kasus'     => DB::table('pbl_config')->where('key', 'sk_judul_kasus')->value('value')
                                 ?? 'Studi Kasus · OSIS SMKN 1 Sarirejo',
            'deskripsi_kasus' => DB::table('pbl_config')->where('key', 'sk_konten')->value('value')
                                 ?? 'OSIS SMKN 1 Sarirejo ingin mengetahui kebiasaan belajar dan minat peserta didik untuk merencanakan program bimbingan belajar yang efektif.',
            'poin_kasus'      => $poin,
        ];
    }

    // ═══════════════════════════════════════════════════════
    // DASHBOARD PBL
    // ═══════════════════════════════════════════════════════
    public function index()
    {
        $user    = Auth::user();
        $myGroup = $this->getUserGroup($user->id_user);
        return view('pbl.index', compact('myGroup'));
    }

    // ═══════════════════════════════════════════════════════
    // TAHAP 1: ORIENTASI
    // Kolom DB: jawaban_1 (link google form)
    // ═══════════════════════════════════════════════════════
    public function orientasi()
    {
        $user    = Auth::user();
        $myGroup = $this->getUserGroup($user->id_user);

        if ($user->role == 'siswa' && !$myGroup) {
            return redirect()->route('pbl.kelompok.index')
                ->with('error', 'Pilih kelompok terlebih dahulu sebelum memulai.');
        }

        $progress = DB::table('pbl_progress')
            ->where('id_user', $user->id_user)
            ->where('tahapan', 'orientasi')
            ->first();

        $members = $myGroup ? $this->getUserMembers($myGroup->id_kelompok) : collect();

        $groups = in_array($user->role, ['guru', 'admin'])
            ? $this->getAllGroups()->map(function ($g) {
                $g->members = $this->getGroupWithMembers($g->id_kelompok);
                // Ambil link form tiap kelompok untuk monitoring guru
                $firstMember = DB::table('anggota_kelompok')
                    ->where('id_kelompok', $g->id_kelompok)
                    ->value('id_siswa');
                $g->link_form = $firstMember
                    ? DB::table('pbl_progress')
                        ->where('id_user', $firstMember)
                        ->where('tahapan', 'orientasi')
                        ->value('jawaban_1')
                    : null;
                return $g;
            })
            : collect();

        $kontentOrientasi = $this->getKontenOrientasi();

        return view('pbl.orientasi', compact(
            'progress', 'myGroup', 'members', 'groups', 'user', 'kontentOrientasi'
        ));
    }

    // Simpan link Google Form → kolom: jawaban_1
    public function storeOrientasi(Request $request)
    {
        $request->validate(
            ['link_gform' => 'required|url'],
            ['link_gform.required' => 'Link Google Form wajib diisi!',
             'link_gform.url'      => 'Format link tidak valid.']
        );

        $user    = Auth::user();
        $myGroup = $this->getUserGroup($user->id_user);

        DB::table('pbl_progress')->updateOrInsert(
            ['id_user' => $user->id_user, 'tahapan' => 'orientasi'],
            [
                'jawaban_1'   => $request->link_gform,
                'id_kelompok' => $myGroup->id_kelompok ?? null,
                'updated_at'  => now(),
                'created_at'  => now(),
            ]
        );

        if ($myGroup && ($myGroup->progress ?? 1) <= 1) {
            DB::table('kelompok')
                ->where('id_kelompok', $myGroup->id_kelompok)
                ->update(['progress' => 2, 'updated_at' => now()]);
        }

        return redirect()->route('pbl.orientasi')->with('success', 'Link Google Form berhasil disimpan!');
    }

    // Cek sebelum lanjut ke Sintaks 2
    public function checkOrientasi()
    {
        $cek = DB::table('pbl_progress')
            ->where('id_user', Auth::user()->id_user)
            ->where('tahapan', 'orientasi')
            ->whereNotNull('jawaban_1')
            ->exists();

        if (!$cek) {
            return back()->with('warning', 'Simpan Link Google Form dulu sebelum lanjut ke Sintaks 2!');
        }

        return redirect()->route('pbl.organisasi');
    }

    // GURU: Edit konten studi kasus → simpan ke pbl_config
    public function updateKontenOrientasi(Request $request)
    {
        if (!in_array(Auth::user()->role, ['guru', 'admin'])) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $data = $request->json()->all();
        $type = $data['type'] ?? null;

        if ($type === 'judul') {
            if (empty(trim($data['judul'] ?? ''))) {
                return response()->json(['success' => false, 'message' => 'Judul tidak boleh kosong.'], 422);
            }
            DB::table('pbl_config')->updateOrInsert(
                ['key' => 'sk_judul'],
                ['value' => $data['judul'], 'updated_at' => now()]
            );
            DB::table('pbl_config')->updateOrInsert(
                ['key' => 'sk_subjudul'],
                ['value' => $data['subjudul'] ?? '', 'updated_at' => now()]
            );

        } elseif ($type === 'kasus') {
            if (empty(trim($data['judul_kasus'] ?? ''))) {
                return response()->json(['success' => false, 'message' => 'Judul studi kasus tidak boleh kosong.'], 422);
            }
            if (empty(trim($data['deskripsi_kasus'] ?? ''))) {
                return response()->json(['success' => false, 'message' => 'Deskripsi tidak boleh kosong.'], 422);
            }
            $poin = array_values(array_filter($data['poin_kasus'] ?? [], fn($p) => trim($p) !== ''));
            if (count($poin) === 0) {
                return response()->json(['success' => false, 'message' => 'Minimal 1 poin data harus diisi.'], 422);
            }

            DB::table('pbl_config')->updateOrInsert(
                ['key' => 'sk_judul_kasus'],
                ['value' => $data['judul_kasus'], 'updated_at' => now()]
            );
            DB::table('pbl_config')->updateOrInsert(
                ['key' => 'sk_konten'],
                ['value' => $data['deskripsi_kasus'], 'updated_at' => now()]
            );
            DB::table('pbl_config')->updateOrInsert(
                ['key' => 'sk_poin_kasus'],
                ['value' => json_encode($poin), 'updated_at' => now()]
            );

        } else {
            return response()->json(['success' => false, 'message' => 'Tipe tidak dikenali.'], 400);
        }

        return response()->json(['success' => true]);
    }

    // ═══════════════════════════════════════════════════════
    // TAHAP 2: ORGANISASI
    // Kolom DB: file_url (link spreadsheet data bersih)
    // ═══════════════════════════════════════════════════════
    public function organisasi()
    {
        $user    = Auth::user();
        $myGroup = $this->getUserGroup($user->id_user);

        if ($user->role == 'siswa') {
            if (!$myGroup) return redirect()->route('pbl.kelompok.index');
            $sudahOrientasi = $this->sudahSubmit($user->id_user, 'orientasi', 'jawaban_1');
            if (!$sudahOrientasi) {
                return redirect()->route('pbl.orientasi')
                    ->with('warning', 'Selesaikan Sintaks 1 dulu sebelum ke Sintaks 2!');
            }
        }

        $myProgress = DB::table('pbl_progress')
            ->where('id_user', $user->id_user)
            ->where('tahapan', 'organisasi')
            ->first();

        $members = $myGroup ? $this->getUserMembers($myGroup->id_kelompok) : collect();
        $groups  = $this->getAllGroups();

        $totalKelompok = $groups->count();
        $usersSudah    = DB::table('pbl_progress')
            ->where('tahapan', 'organisasi')
            ->whereNotNull('file_url')
            ->pluck('id_user');
        $sudahSubmit = DB::table('anggota_kelompok')
            ->whereIn('id_siswa', $usersSudah)
            ->distinct('id_kelompok')
            ->count('id_kelompok');
        $belumSubmit = max(0, $totalKelompok - $sudahSubmit);

        return view('pbl.organisasi', compact(
            'groups', 'totalKelompok', 'sudahSubmit', 'belumSubmit',
            'myProgress', 'myGroup', 'members', 'user'
        ));
    }

    public function storeOrganisasi(Request $request)
    {
        $request->validate(
            ['file_url' => 'required|url'],
            ['file_url.required' => 'Link Spreadsheet wajib diisi!',
             'file_url.url'      => 'Format link tidak valid.']
        );

        $user    = Auth::user();
        $myGroup = $this->getUserGroup($user->id_user);

        if (!$myGroup) return back()->with('error', 'Kamu belum terdaftar dalam kelompok.');

        DB::table('pbl_progress')->updateOrInsert(
            ['id_user' => $user->id_user, 'tahapan' => 'organisasi'],
            [
                'id_kelompok' => $myGroup->id_kelompok,
                'file_url'    => $request->file_url,
                'updated_at'  => now(),
                'created_at'  => now(),
            ]
        );

        if ($myGroup && ($myGroup->progress ?? 1) <= 2) {
            DB::table('kelompok')
                ->where('id_kelompok', $myGroup->id_kelompok)
                ->update(['progress' => 3, 'updated_at' => now()]);
        }

        return redirect()->back()->with('success', 'Link Spreadsheet berhasil disimpan! Lanjut ke Sintaks 3.');
    }

    public function checkOrganisasi()
    {
        $cek = $this->sudahSubmit(Auth::user()->id_user, 'organisasi', 'file_url');

        if (!$cek) {
            return back()->with('warning', 'Simpan Link Spreadsheet dulu sebelum lanjut ke Sintaks 3!');
        }

        return redirect()->route('pbl.penyelidikan');
    }

    // ═══════════════════════════════════════════════════════
    // TAHAP 3: PENYELIDIKAN
    // Kolom DB: analisis_hasil_1..3, python_kode_1..3, python_output_1..3, file_url
    // ═══════════════════════════════════════════════════════
    public function penyelidikan()
    {
        $user    = Auth::user();
        $myGroup = $this->getUserGroup($user->id_user);

        if ($user->role == 'siswa') {
            if (!$myGroup) return redirect()->route('pbl.kelompok.index');
            $sudahOrganisasi = $this->sudahSubmit($user->id_user, 'organisasi', 'file_url');
            if (!$sudahOrganisasi) {
                return redirect()->route('pbl.organisasi')
                    ->with('warning', 'Selesaikan Sintaks 2 dulu sebelum ke Sintaks 3!');
            }
        }

        $myProgress = DB::table('pbl_progress')
            ->where('id_user', $user->id_user)
            ->where('tahapan', 'penyelidikan')
            ->first();

        $orgProgress = DB::table('pbl_progress')
            ->where('id_user', $user->id_user)
            ->where('tahapan', 'organisasi')
            ->first();
        $spreadsheetUrl = $orgProgress->file_url ?? null;

        $members = $myGroup ? $this->getUserMembers($myGroup->id_kelompok) : collect();
        $groups  = $this->getAllGroups();

        return view('pbl.penyelidikan', compact(
            'groups', 'myProgress', 'myGroup', 'members', 'user', 'spreadsheetUrl'
        ));
    }

    public function storePenyelidikan(Request $request)
    {
        $request->validate(
            ['file_url' => 'required|url'],
            ['file_url.required' => 'Link Spreadsheet hasil analisis wajib diisi!',
             'file_url.url'      => 'Format link tidak valid.']
        );

        $user    = Auth::user();
        $myGroup = $this->getUserGroup($user->id_user);

        $data = [
            'id_kelompok'     => $myGroup->id_kelompok ?? null,
            'file_url'        => $request->file_url,
            'updated_at'      => now(),
            'created_at'      => now(),
            'analisis_hasil_1' => $request->input('analisis_hasil_1'),
            'analisis_hasil_2' => $request->input('analisis_hasil_2'),
            'analisis_hasil_3' => $request->input('analisis_hasil_3'),
            'python_kode_1'    => $request->input('python_kode_1'),
            'python_output_1'  => $request->input('python_output_1'),
            'python_kode_2'    => $request->input('python_kode_2'),
            'python_output_2'  => $request->input('python_output_2'),
            'python_kode_3'    => $request->input('python_kode_3'),
            'python_output_3'  => $request->input('python_output_3'),
        ];

        DB::table('pbl_progress')->updateOrInsert(
            ['id_user' => $user->id_user, 'tahapan' => 'penyelidikan'],
            $data
        );

        if ($myGroup && ($myGroup->progress ?? 1) <= 3) {
            DB::table('kelompok')
                ->where('id_kelompok', $myGroup->id_kelompok)
                ->update(['progress' => 4, 'updated_at' => now()]);
        }

        return redirect()->back()->with('success', 'Hasil penyelidikan berhasil disimpan!');
    }

    public function checkPenyelidikan()
    {
        $cek = $this->sudahSubmit(Auth::user()->id_user, 'penyelidikan', 'file_url');

        if (!$cek) {
            return back()->with('warning', 'Simpan Link Spreadsheet hasil analisis dulu sebelum lanjut ke Sintaks 4!');
        }

        return redirect()->route('pbl.penyajian');
    }

    // ═══════════════════════════════════════════════════════
    // TAHAP 4: PENYAJIAN
    // Kolom DB: viz_judul_1, viz_jenis_1, viz_temuan_1, viz_link_1,
    //           viz_foto_grafik, interpretasi, lap_judul, lap_temuan,
    //           lap_kesimpulan, lap_rekomendasi, file_url (PDF laporan)
    // ═══════════════════════════════════════════════════════
    public function penyajian()
    {
        $user    = Auth::user();
        $myGroup = $this->getUserGroup($user->id_user);

        if ($user->role == 'siswa') {
            if (!$myGroup) return redirect()->route('pbl.kelompok.index');
            $sudahPenyelidikan = $this->sudahSubmit($user->id_user, 'penyelidikan', 'file_url');
            if (!$sudahPenyelidikan) {
                return redirect()->route('pbl.penyelidikan')
                    ->with('warning', 'Selesaikan Sintaks 3 dulu sebelum ke Sintaks 4!');
            }
        }

        $myProgress = DB::table('pbl_progress')
            ->where('id_user', $user->id_user)
            ->where('tahapan', 'penyajian')
            ->first();

        $members = $myGroup ? $this->getGroupWithMembers($myGroup->id_kelompok) : collect();
        $groups  = $this->getAllGroups();

        $totalKelompok = $groups->count();
        $usersSudah    = DB::table('pbl_progress')
            ->where('tahapan', 'penyajian')
            ->whereNotNull('file_url')
            ->pluck('id_user');
        $sudahSubmit = DB::table('anggota_kelompok')
            ->whereIn('id_siswa', $usersSudah)
            ->distinct('id_kelompok')
            ->count('id_kelompok');
        $belumSubmit = max(0, $totalKelompok - $sudahSubmit);

        return view('pbl.penyajian', compact(
            'groups', 'totalKelompok', 'sudahSubmit', 'belumSubmit',
            'myProgress', 'myGroup', 'members', 'user'
        ));
    }

    public function storePenyajian(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'foto_grafik'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'file_laporan' => 'nullable|file|mimes:pdf|max:10240',
        ], [
            'foto_grafik.mimes'  => 'Foto grafik harus berformat JPG/PNG/WEBP.',
            'foto_grafik.max'    => 'Ukuran foto maksimal 5 MB.',
            'file_laporan.mimes' => 'Laporan harus berformat PDF!',
            'file_laporan.max'   => 'Ukuran PDF maksimal 10 MB.',
        ]);

        $user    = Auth::user();
        // Gunakan getUserGroup atau query langsung untuk mendapatkan kelompok
        $myGroup = $this->getUserGroup($user->id_user);

        $existing = DB::table('pbl_progress')
            ->where('id_user', $user->id_user)
            ->where('tahapan', 'penyajian')
            ->first();

        // 2. Handle Upload Foto Grafik (Tab 1)
        $fotoGrafik = $existing->viz_foto_grafik ?? null;
        if ($request->hasFile('foto_grafik')) {
            if ($fotoGrafik) Storage::disk('public')->delete($fotoGrafik);
            $fotoGrafik = $request->file('foto_grafik')->store('foto_grafik', 'public');
        }

        // 3. Handle Upload PDF Laporan (Tab 3)
        // Variabel disamakan agar tidak terjadi "Undefined variable"
        $fileLaporan = $existing->file_url ?? $existing->file_laporan ?? null;
        if ($request->hasFile('file_laporan')) {
            if ($fileLaporan) Storage::disk('public')->delete($fileLaporan);
            $fileLaporan = $request->file('file_laporan')->store('laporan_penyajian', 'public');
        }

        // 4. Susun Data untuk Database
        $data = [
            'id_user'            => $user->id_user,
            'tahapan'            => 'penyajian',
            'id_kelompok'        => $myGroup->id_kelompok ?? null,
            'updated_at'         => now(),
            'created_at'         => $existing ? $existing->created_at : now(),

            // --- BAGIAN VISUALISASI (Tab 1) ---
            'viz_judul'        => $request->viz_judul,
            'viz_jenis'        => $request->viz_jenis,
            'viz_sumbu_x'      => $request->viz_sumbu_x, 
            'viz_sumbu_y'      => $request->viz_sumbu_y, 
            'viz_temuan'       => $request->viz_temuan,
            'viz_foto_grafik'    => $fotoGrafik,

            // --- BAGIAN INTERPRETASI (Tab 2) ---
            'interpretasi_apa'   => $request->interpretasi_apa, 
            'interpretasi_pola'  => $request->interpretasi_pola,
            'interpretasi_makna' => $request->interpretasi_makna,

            // --- FILE PENDUKUNG (Tab 3) ---
            // Kita isi kedua kolom (file_url dan file_laporan) agar sinkron dengan struktur DB Anda
            'file_laporan'       => $fileLaporan,
        ];

        // 5. Update atau Insert ke tabel pbl_progress
        DB::table('pbl_progress')->updateOrInsert(
            ['id_user' => $user->id_user, 'tahapan' => 'penyajian'],
            $data
        );

        // 6. Update Progress Kelompok ke Sintaks 5
        if ($myGroup && ($myGroup->progress ?? 1) <= 4) {
            DB::table('kelompok')
                ->where('id_kelompok', $myGroup->id_kelompok)
                ->update(['progress' => 5, 'updated_at' => now()]);
        }

        return redirect()->back()->with('success', 'Data Sintaks 4 berhasil disimpan!');
    }
    public function checkPenyajian()
    {
        $cek = $this->sudahSubmit(Auth::user()->id_user, 'penyajian', 'file_url');

        if (!$cek) {
            return back()->with('warning', 'Upload laporan PDF dulu sebelum lanjut ke Sintaks 5!');
        }

        return redirect()->route('pbl.evaluasi');
    }

    // ═══════════════════════════════════════════════════════
    // TAHAP 5: EVALUASI
    // Kolom DB: file_url (file presentasi), refleksi_1, refleksi_2,
    //           score, catatan_guru (dari guru)
    // ═══════════════════════════════════════════════════════
public function evaluasi()
{
    $user    = Auth::user();
    $myGroup = $this->getUserGroup($user->id_user);

    if ($user->role == 'siswa') {
        if (!$myGroup) return redirect()->route('pbl.kelompok.index');
        
        // Cek apakah sudah submit di Tahap 4
        $sudahPenyajian = $this->sudahSubmit($user->id_user, 'penyajian', 'file_url');
        if (!$sudahPenyajian) {
            return redirect()->route('pbl.penyajian')
                ->with('warning', 'Upload laporan PDF di Sintaks 4 dulu sebelum ke Sintaks 5!');
        }
    }

    // Ambil data progres evaluasi (termasuk score dan catatan_guru dari DB)
    $myProgress = DB::table('pbl_progress')
        ->where('id_user', $user->id_user)
        ->where('tahapan', 'evaluasi')
        ->first();

    $members = $myGroup ? $this->getUserMembers($myGroup->id_kelompok) : collect();
    $groups  = $this->getAllGroups();

    return view('pbl.evaluasi', compact('groups', 'myProgress', 'myGroup', 'members', 'user'));
}

public function storeEvaluasi(Request $request)
{
    $request->validate([
        'file_presentasi' => 'nullable|file|mimes:pdf,ppt,pptx|max:10240',
        'refleksi_1'      => 'required|string|min:10',
        'refleksi_2'      => 'required|string|min:10',
    ], [
        'file_presentasi.mimes' => 'File harus berformat PDF, PPT, atau PPTX!',
        'refleksi_1.required'   => 'Refleksi 1 wajib diisi!',
        'refleksi_2.required'   => 'Refleksi 2 wajib diisi!',
    ]);

    $user    = Auth::user();
    $myGroup = $this->getUserGroup($user->id_user);

    $existing = DB::table('pbl_progress')
        ->where('id_user', $user->id_user)
        ->where('tahapan', 'evaluasi')
        ->first();

    // Handle File Presentasi
    $fileUrl = $existing->file_url ?? null;
    if ($request->hasFile('file_presentasi')) {
        if ($fileUrl && Storage::disk('public')->exists($fileUrl)) {
            Storage::disk('public')->delete($fileUrl);
        }
        $fileUrl = $request->file('file_presentasi')->store('presentasi', 'public');
    }

    // UPDATE DATA: Hanya update kolom yang diinput siswa
    $data = [
        'id_kelompok' => $myGroup->id_kelompok ?? null,
        'file_url'    => $fileUrl,
        'refleksi_1'  => $request->refleksi_1,
        'refleksi_2'  => $request->refleksi_2,
        'updated_at'  => now(),
        'created_at'  => $existing->created_at ?? now(),
    ];

    DB::table('pbl_progress')->updateOrInsert(
        ['id_user' => $user->id_user, 'tahapan' => 'evaluasi'],
        $data
    );

    // Update Progress Kelompok
    if ($myGroup && ($myGroup->progress ?? 1) <= 5) {
        DB::table('kelompok')
            ->where('id_kelompok', $myGroup->id_kelompok)
            ->update(['progress' => 6, 'updated_at' => now()]);
    }

    return redirect()->back()->with('success', 'Refleksi dan file presentasi berhasil disimpan!');
}
    public function checkEvaluasi()
    {
        return redirect()->route('pbl.index')->with('success', 'Selamat! Semua tahapan PBL telah selesai. 🎉');
    }

    // ═══════════════════════════════════════════════════════
    // GURU: Simpan Nilai & Catatan
    // ═══════════════════════════════════════════════════════
public function simpanNilai(Request $request)
{
    $request->validate([
        'id_kelompok' => 'required',
        'score'       => 'required|numeric|min:0|max:100',
    ]);

    // ── Build update array ──────────────────────────────
    $updateData = [
        'score'        => $request->score,
        'catatan_guru' => $request->catatan_guru,
        'updated_at'   => now(),
    ];

    // Indikator 0–13 (sesuai kolom DB: indikator_0 s/d indikator_13)
    for ($i = 0; $i <= 13; $i++) {
        $updateData["indikator_{$i}"] = $request->input("indikator_{$i}"); // 'ya' | 'tidak' | null
        $updateData["catatan_{$i}"]   = $request->input("catatan_{$i}") ?: null;
    }

    // ── Ambil semua anggota kelompok ────────────────────
    $anggota = DB::table('anggota_kelompok')
        ->where('id_kelompok', $request->id_kelompok)
        ->pluck('id_siswa');

    if ($anggota->isEmpty()) {
        return redirect()->back()->with('error', 'Tidak ada anggota di kelompok ini!');
    }

    // ── Cek apakah row evaluasi sudah ada per anggota ───
    // Jika belum ada row evaluasi untuk anggota tsb, insert dulu lalu update
    foreach ($anggota as $idSiswa) {
        $exists = DB::table('pbl_progress')
            ->where('id_user', $idSiswa)
            ->where('tahapan', 'evaluasi')
            ->exists();

        if (!$exists) {
            DB::table('pbl_progress')->insert([
                'id_user'     => $idSiswa,
                'id_kelompok' => $request->id_kelompok,
                'tahapan'     => 'evaluasi',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }

    // ── Update semua anggota sekaligus ──────────────────
    DB::table('pbl_progress')
        ->whereIn('id_user', $anggota)
        ->where('tahapan', 'evaluasi')
        ->update($updateData);

    return redirect()->back()->with('success', 'Nilai, checklist, dan umpan balik berhasil disimpan!');
}

    // ═══════════════════════════════════════════════════════
    // MONITORING DETAIL (GURU)
    // ═══════════════════════════════════════════════════════
    public function monitoringDetail(Request $request, $id)
    {
        $kelompok = DB::table('kelompok')->where('id_kelompok', $id)->first();
        if (!$kelompok) return redirect()->back()->with('error', 'Kelompok tidak ditemukan.');

        $idSiswa = DB::table('anggota_kelompok')
            ->where('id_kelompok', $id)
            ->pluck('id_siswa');

        $anggota  = DB::table('users')->whereIn('id_user', $idSiswa)->get();
        $progress = DB::table('pbl_progress')
            ->whereIn('id_user', $idSiswa)
            ->orderBy('tahapan')
            ->get();

        $tahap = $request->query('tahap', 'orientasi');

        return view('pbl.monitoring_detail', compact('kelompok', 'anggota', 'progress', 'tahap'));
    }

    // ═══════════════════════════════════════════════════════
    // KELOMPOK MANAGEMENT
    // ═══════════════════════════════════════════════════════
public function kelompok()
{
    $user      = Auth::user();
    $rawGroups = $this->getAllGroups();

    $groups = $rawGroups->map(function ($g) {
        $members = $this->getGroupWithMembers($g->id_kelompok);

        return [
            'id'      => $g->id_kelompok,
            'name'    => $g->nama_kelompok,
            'status'  => $g->status ?? 'pending',
            'members' => collect($members)->map(fn($m) => [
                'name'       => $m->nama_lengkap,
                'role_label' => $m->peran ?? 'Anggota',
            ])->toArray(),
        ];
    });

    $students          = User::where('role', 'siswa')->orderBy('nama_lengkap')->get();
    $studentsWithGroup = DB::table('anggota_kelompok')->pluck('id_siswa')->toArray();
    $myGroup           = $this->getUserGroup($user->id_user);

    return view('pbl.kelompok.index', compact('groups', 'students', 'studentsWithGroup', 'myGroup'));
}
    public function store(Request $request)
    {
        $request->validate(
            ['group_name' => 'required|string'],
            ['group_name.required' => 'Nama kelompok tidak boleh kosong!']
        );

        try {
            DB::transaction(function () use ($request) {
                $idKelompok = DB::table('kelompok')->insertGetId([
                    'nama_kelompok' => $request->group_name,
                    'status'        => 'pending',
                    'progress'      => 1,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);

                $roles = [
                    'member_collector'  => 'Data Collector',
                    'member_cleaner'    => 'Data Cleaner',
                    'member_analyst'    => 'Data Analyst',
                    'member_visualizer' => 'Visualizer',
                    'member_reporter'   => 'Reporter',
                ];

                foreach ($roles as $inputName => $peranLabel) {
                    $studentId = $request->input($inputName);
                    if ($studentId) {
                        DB::table('anggota_kelompok')->insert([
                            'id_kelompok' => $idKelompok,
                            'id_siswa'    => $studentId,
                            'peran'       => $peranLabel,
                            'created_at'  => now(),
                            'updated_at'  => now(),
                        ]);
                    }
                }
            });

            return redirect()->back()->with('success', 'Kelompok berhasil dibuat!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membuat kelompok: ' . $e->getMessage());
        }
    }

public function join(Request $request)
{
    $request->validate([
        'group_id'   => 'required',
        'role_label' => 'required|string',
    ]);

    $user = Auth::user();

    if (DB::table('anggota_kelompok')->where('id_siswa', $user->id_user)->exists()) {
        return back()->with('error', 'Kamu sudah terdaftar di kelompok lain.');
    }

    DB::table('anggota_kelompok')->insert([
        'id_kelompok' => $request->group_id,
        'id_siswa'    => $user->id_user,
        'peran'       => $request->role_label,
        'created_at'  => now(),
        'updated_at'  => now(),
    ]);

    return back()->with('success', 'Berhasil bergabung dengan kelompok!');
}
    public function leave()
    {
        DB::table('anggota_kelompok')->where('id_siswa', Auth::id())->delete();
        return back()->with('success', 'Kamu telah keluar dari kelompok.');
    }

    public function validateGroup(Request $request)
    {
        $request->validate(['id_kelompok' => 'required']);
        DB::table('kelompok')
            ->where('id_kelompok', $request->id_kelompok)
            ->update(['status' => 'aktif', 'updated_at' => now()]);
        return back()->with('success', 'Kelompok berhasil diaktifkan!');
    }
}