<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Kuis;
use App\Models\Soal; 
use App\Models\JawabanSiswa;
use App\Exports\RekapNilaiExport;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;

class QuizController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $categories = [
            'pretest'  => ['label' => 'Pre-Test', 'desc' => 'Uji Kemampuan Awal', 'icon' => 'fa-flag'],
            'posttest' => ['label' => 'Post-Test', 'desc' => 'Evaluasi Akhir', 'icon' => 'fa-crown'],
        ];

        $allQuizzes = Kuis::with('soal')->get();
        
        $timeline = [];
        $questions = [];
        $completedStages = 0;
        $previousCompleted = true;

        foreach ($categories as $key => $meta) {
            $quizData = $allQuizzes->where('kategori', $key)->first();
            
            $rekapNilaiUser = DB::table('nilai')
                ->where('id_user', $user->id_user)
                ->where('kategori', $key)
                ->first();

            $hasAttempted = !empty($rekapNilaiUser);
            if ($hasAttempted) $completedStages++;

            $now = now();

            $status = 'locked';

            if ($hasAttempted) {

                $status = 'done';

            }
            elseif (
                $previousCompleted &&
                $quizData &&
                $quizData->waktu_mulai &&
                $quizData->waktu_selesai &&
                $now->between($quizData->waktu_mulai, $quizData->waktu_selesai)
            ) {

                $status = 'available';

            }

            $timeline[] = [
                'key'        => $key, 
                't'          => $quizData->nama_kuis ?? $meta['label'],
                'd'          => $meta['desc'],
                'i'          => $meta['icon'],
                's'          => $rekapNilaiUser ? $rekapNilaiUser->skor : 0,
                'status'     => $status, 
                'quiz_db_id' => $quizData ? $quizData->id_kuis : null
            ];

            $questions[$key] = $quizData ? $quizData->soal : collect();
            $previousCompleted = $hasAttempted;
        }

        $progress = (count($categories) > 0) ? ($completedStages / count($categories)) * 100 : 0;

        // --- PERBAIKAN LOGIKA TOP SISWA (SINKRON DENGAN TABEL NILAI) ---
        $topSiswa = User::where('role', 'siswa')
            ->leftJoin('nilai', 'users.id_user', '=', 'nilai.id_user')
            ->select('users.id_user', 'users.nama_lengkap', DB::raw('SUM(nilai.skor) as total_skor'))
            ->groupBy('users.id_user', 'users.nama_lengkap')
            ->orderByDesc('total_skor')
            ->take(5)
            ->get();

        $submissions = [];
        $rekapNilai = [];

        if (in_array($user->role, ['admin', 'guru'])) {
            $submissions = JawabanSiswa::with(['user', 'soal'])->whereNull('nilai')->get();

            $rekapNilai = User::where('role', 'siswa')->get()->map(function($siswa) {
                $siswa->pre_test = DB::table('nilai')
                    ->where('id_user', $siswa->id_user)
                    ->where('kategori', 'pretest')
                    ->value('skor') ?? 0;
                
                $siswa->post_test = DB::table('nilai')
                    ->where('id_user', $siswa->id_user)
                    ->where('kategori', 'posttest')
                    ->value('skor') ?? 0;
                
                return $siswa;
            });
        }

        return view('quiz.index', compact('timeline', 'progress', 'questions', 'submissions', 'rekapNilai', 'topSiswa'));
    }
    public function show($id)
    {
        $quiz = Kuis::with('soal')->where('id_kuis', $id)->orWhere('kategori', $id)->firstOrFail();
        $userId = Auth::user()->id_user;
        
        // Cek apakah user sudah punya nilai untuk kategori kuis ini
        $sudahMengerjakan = DB::table('nilai')
            ->where('id_user', $userId)
            ->where('kategori', $quiz->kategori)
            ->exists();

        if ($sudahMengerjakan) {
            return redirect()->route('quiz.index')->with('error', 'Anda sudah mengerjakan kuis ini.');
        }

        $questions = $quiz->soal;
        return view('quiz.show', compact('quiz', 'questions'));
    }

public function submit(Request $request)
{
    $request->validate([
        'quiz_id' => 'required',
        'jawaban' => 'required|array',
    ]);

    $userId = Auth::user()->id_user;

    // 1. Ambil data kuis beserta soalnya
    $kuis      = \App\Models\Kuis::with('soal')->findOrFail($request->quiz_id);
    $totalSoal = $kuis->soal->count();

    if ($totalSoal == 0) {
        return redirect()->route('quiz.index')->with('error', 'Kuis tidak memiliki soal.');
    }

    // 2. Hitung jumlah benar & simpan jawaban siswa
    $jumlahBenar = 0;

    foreach ($request->jawaban as $soalId => $isi) {
        $soal    = \App\Models\Soal::find($soalId);
        $isBenar = false;

        if ($soal && $soal->tipe == 'pg') {
            $isBenar = strtolower(trim($soal->jawaban_benar)) === strtolower(trim($isi));
            if ($isBenar) $jumlahBenar++;
        }

        // Nilai per soal = 100 / totalSoal, dibulatkan 1 desimal
        $nilaiPerSoal = $isBenar ? round(100 / $totalSoal, 1) : 0;

        \App\Models\JawabanSiswa::updateOrCreate(
            ['id_siswa' => $userId, 'id_soal' => $soalId],
            [
                'jawaban' => $isi,
                'nilai'   => $nilaiPerSoal,
                'status'  => 'dinilai',
            ]
        );
    }

    // 3. Hitung nilai akhir — rumus: (jumlah benar / total soal) × 100
    //    Dibulatkan ke 1 desimal agar rapi di rapor
    //    Contoh: 15 benar dari 30 → (15/30) × 100 = 50.0
    //            24 benar dari 30 → (24/30) × 100 = 80.0
    //            27 benar dari 30 → (27/30) × 100 = 90.0
    $totalSkor = round(($jumlahBenar / $totalSoal) * 100, 1);

    // 4. Simpan/update ke tabel nilai
    \DB::table('nilai')->updateOrInsert(
        [
            'id_user'  => $userId,
            'kategori' => $kuis->kategori,
        ],
        [
            'skor'        => $totalSkor,
            'dibuat_pada' => now(),
        ]
    );

    return redirect()->route('quiz.index')
        ->with('success', "Kuis selesai! Skor kamu: {$totalSkor} (benar {$jumlahBenar} dari {$totalSoal} soal)");
}
public function importSoal(Request $request)
{
    $request->validate([
        'file_word' => 'required|file|mimes:docx,doc',
        'kategori'  => 'required',
    ]);

    try {
        // ── 1. Ambil file dari request ──────────────────────────────
        $file = $request->file('file_word'); // ← FIX: $file didefinisikan

        // ── 2. Buat / ambil kuis ────────────────────────────────────
        $kuis = \App\Models\Kuis::firstOrCreate(
            ['kategori' => $request->kategori],
            [
                'nama_kuis'   => ucfirst($request->kategori),
                'dibuat_oleh' => Auth::id(),
                'durasi'      => $request->durasi ?? 60,
            ]
        );

        if ($request->filled('durasi')) {
            $kuis->update(['durasi' => $request->durasi]);
        }

        // ── 3. Load file DOCX dengan PhpWord ────────────────────────
        // FIX: hapus IOFactory (PhpSpreadsheet), ganti dengan PhpWord
        $phpWord = \PhpOffice\PhpWord\IOFactory::load($file->getPathname());

        $currentSoal = null;
        $count        = 0;

        // ── 4. Kumpulkan semua baris teks & gambar ──────────────────
        $lines = [];
        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {

                // Tangkap gambar
                if ($element instanceof \PhpOffice\PhpWord\Element\Image) {
                    $lines[] = ['type' => 'image', 'element' => $element];
                    continue;
                }

                // Tangkap teks dari Paragraph / TextRun
                $text = '';
                if (method_exists($element, 'getText')) {
                    $text = $element->getText();
                } elseif ($element instanceof \PhpOffice\PhpWord\Element\TextRun) {
                    foreach ($element->getElements() as $e) {
                        if (method_exists($e, 'getText')) {
                            $text .= $e->getText();
                        }
                    }
                } elseif ($element instanceof \PhpOffice\PhpWord\Element\Table) {
                    // Jika ada tabel di DOCX, ambil teks tiap cell
                    foreach ($element->getRows() as $row) {
                        foreach ($row->getCells() as $cell) {
                            foreach ($cell->getElements() as $ce) {
                                $ct = '';
                                if (method_exists($ce, 'getText')) {
                                    $ct = $ce->getText();
                                } elseif ($ce instanceof \PhpOffice\PhpWord\Element\TextRun) {
                                    foreach ($ce->getElements() as $te) {
                                        if (method_exists($te, 'getText')) $ct .= $te->getText();
                                    }
                                }
                                $ct = trim($ct);
                                if ($ct !== '') $lines[] = ['type' => 'text', 'text' => $ct];
                            }
                        }
                    }
                    continue;
                }

                $text = trim($text);
                if ($text !== '') {
                    $lines[] = ['type' => 'text', 'text' => $text];
                }
            }
        }

        // ── 5. Proses baris satu per satu ───────────────────────────
        foreach ($lines as $line) {

            // ── Gambar: lampirkan ke soal terakhir ──
            if ($line['type'] === 'image') {
                $element = $line['element'];
                if ($currentSoal) {
                    try {
                        $imageData = $element->getImageStringData(true);
                        if ($imageData) {
                            $ext       = $element->getImageExtension() ?? 'jpg';
                            $imageName = 'import_' . \Illuminate\Support\Str::random(10) . '.' . $ext;
                            \Illuminate\Support\Facades\Storage::disk('public')
                                ->put('soal_images/' . $imageName, base64_decode($imageData));
                            $currentSoal->update(['gambar' => 'soal_images/' . $imageName]);
                        }
                    } catch (\Throwable $imgErr) {
                        // Gambar gagal disimpan, lanjutkan
                    }
                }
                continue;
            }

            $text = $line['text'];

            // Normalisasi quote Word
            $text = str_replace(
                ['‘', '’', '“', '”'],
                ["'", "'", '"', '"'],
                $text
            );

            // Hapus karakter unicode tersembunyi
            $text = preg_replace('/[^\PC\s]/u', '', $text);

            $text = trim($text);

            // ── 1. CEK OPSI A–E DULU (prioritas tertinggi) ──
            if ($currentSoal && preg_match('/^([A-E])[\.\)]\s*(.*)/iu', $text, $matches)) {
                $kolom               = 'opsi_' . strtolower($matches[1]);
                $currentSoal->tipe   = 'pg';
                $currentSoal->$kolom = trim($matches[2]);
                $currentSoal->save();

            // ── 2. CEK KUNCI JAWABAN ──
            } elseif ($currentSoal && preg_match('/^kunci\s*:/i', $text)) {
                $parts = explode(':', $text);
                $kunci = strtolower(preg_replace('/[^a-eA-E]/', '', end($parts)));
                if ($kunci) {
                    $currentSoal->update(['jawaban_benar' => $kunci]);
                }

            // ── 3. BUKAN OPSI DAN BUKAN KUNCI → PERTANYAAN BARU ATAU LANJUTAN ──
            } else {
                if ($currentSoal && $currentSoal->opsi_a === null) {
                    // Belum ada opsi → lanjutan pertanyaan multi-baris
                    $currentSoal->pertanyaan .= ' ' . $text;
                    $currentSoal->save();
                } else {
                    // Pertanyaan baru
                    $currentSoal               = new \App\Models\Soal();
                    $currentSoal->id_kuis       = $kuis->id_kuis;
                    $currentSoal->pertanyaan    = $text;
                    $currentSoal->jawaban_benar = '-';
                    $currentSoal->save();
                    $count++;
                }
            }
        }

        return back()->with('success', "Berhasil mengimpor {$count} soal dari file DOCX!");

    } catch (\Exception $e) {
        return back()->with('error', 'Gagal: ' . $e->getMessage());
    }
}

    public function storeSoal(Request $request)
    {
        // 1. Cari atau buat kuis berdasarkan kategori
        $kuis = Kuis::firstOrCreate(
            ['kategori' => $request->kategori],
            [
                'nama_kuis' => ucfirst($request->kategori), 
                'dibuat_oleh' => Auth::id(),
                'durasi' => $request->durasi ?? 60 // Set durasi saat pertama kali dibuat
            ]
        );

        // 2. UPDATE DURASI: Setiap kali tambah soal, durasi kuis tersebut diperbarui
        // Ini agar input durasi yang baru saja dimasukkan guru tersimpan ke tabel 'kuis'
        $kuis->update([
            'durasi'         => $request->durasi ?? $kuis->durasi,
            'waktu_mulai'    => $request->waktu_mulai,
            'waktu_selesai'  => $request->waktu_selesai,
        ]);

        // 3. Simpan detail soal seperti biasa
        $soal = new Soal();
        $soal->id_kuis = $kuis->id_kuis;
        $soal->tipe = $request->tipe;
        $soal->pertanyaan = $request->pertanyaan;
        $soal->jawaban_benar = $request->kunci_jawaban ?? '-';
        
        if ($request->hasFile('gambar')) {
            $soal->gambar = $request->file('gambar')->store('soal_images', 'public');
        }

        if ($request->tipe == 'pg') {
            $soal->opsi_a = $request->opsi_a;
            $soal->opsi_b = $request->opsi_b;
            $soal->opsi_c = $request->opsi_c;
            $soal->opsi_d = $request->opsi_d;
            $soal->opsi_e = $request->opsi_e;
        }

        $soal->save();
        return back()->with('success', 'Soal dan Durasi berhasil diperbarui!');
    }

    public function destroySoal($id)
    {
        $soal = Soal::findOrFail($id);
        if ($soal->gambar) Storage::disk('public')->delete($soal->gambar);
        $soal->delete();
        return back()->with('success', 'Soal dihapus.');
    }

public function exportExcel()
{
    // Ambil data siswa dan skor nilai (Logika sama dengan PDF kamu)
    $rekapNilai = User::where('role', 'siswa')->get()->map(function($siswa) {
        $siswa->pre_test = DB::table('nilai')
            ->where('id_user', $siswa->id_user)
            ->where('kategori', 'pretest')
            ->value('skor') ?? 0;
            
        $siswa->post_test = DB::table('nilai')
            ->where('id_user', $siswa->id_user)
            ->where('kategori', 'posttest')
            ->value('skor') ?? 0;
            
        return $siswa;
    });

    // Download sebagai file .xlsx
    return Excel::download(new RekapNilaiExport($rekapNilai), 'rekap_nilai_siswa.xlsx');
}
// Pastikan namanya persis updateSoal
public function updateSoal(Request $request, $id)
{
    $request->validate([
        'pertanyaan'    => 'required',
        'kunci_jawaban' => 'required', // ← sesuai nama field di form
    ]);

    $soal = Soal::findOrFail($id);

    $soal->pertanyaan    = $request->pertanyaan;
    $soal->opsi_a        = $request->opsi_a;
    $soal->opsi_b        = $request->opsi_b;
    $soal->opsi_c        = $request->opsi_c;
    $soal->opsi_d        = $request->opsi_d;
    $soal->opsi_e        = $request->opsi_e;
    $soal->jawaban_benar = $request->kunci_jawaban; // ← baca kunci_jawaban bukan jawaban_benar
    $soal->tipe          = $request->tipe ?? 'pg';

    if ($request->hasFile('gambar')) {
        if ($soal->gambar) Storage::disk('public')->delete($soal->gambar);
        $soal->gambar = $request->file('gambar')->store('soal_images', 'public');
    }

    $soal->save();

    return redirect()->back()->with('success', 'Soal berhasil diperbarui!');
}
public function reset($id_user, $kategori)
{
    // Hanya izinkan admin atau guru
    if (!in_array(Auth::user()->role, ['admin', 'guru'])) {
        return back()->with('error', 'Anda tidak memiliki akses untuk mereset kuis.');
    }

    // 1. Hapus data rekap di tabel nilai
    \DB::table('nilai')
        ->where('id_user', $id_user)
        ->where('kategori', $kategori)
        ->delete();

    // 2. Cari ID soal yang termasuk dalam kategori kuis tersebut
    $idSoals = \App\Models\Soal::whereHas('kuis', function($q) use ($kategori) {
        $q->where('kategori', $kategori);
    })->pluck('id_soal');

    // 3. Hapus detail jawaban siswa agar bisa mengulang dari awal
    \App\Models\JawabanSiswa::where('id_siswa', $id_user)
        ->whereIn('id_soal', $idSoals)
        ->delete();

    return back()->with('success', 'Kuis siswa berhasil direset! Siswa sekarang dapat mengerjakan ulang.');
}
public function storeFolder(Request $request)
{
    // Your logic to save a new quiz category/folder
    return back()->with('success', 'Kategori berhasil ditambahkan!');
}
}