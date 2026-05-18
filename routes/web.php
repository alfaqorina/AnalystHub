<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http; 
use Illuminate\Support\Facades\Response;

// --- IMPORT CONTROLLER ---
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\PblController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\CompilerController; 
use App\Http\Controllers\ChatController; 
use App\Http\Controllers\MateriController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\PanduanController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TujuanController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Akses Tanpa Login)
|--------------------------------------------------------------------------
*/

// Menampilkan Landing Page (File: resources/views/landing.blade.php)
Route::get('/', function () {
    return view('landing'); 
})->name('landing');

// Auth Standard
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Auth Custom (Jika diperlukan)
Route::post('/login-custom', [ProfilController::class, 'login'])->name('auth.login');
Route::post('/register-custom', [ProfilController::class, 'register'])->name('auth.register');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (Harus Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // --- DASHBOARD UTAMA ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- ADMIN PANEL ---
    Route::prefix('admin')->name('admin.')->group(function () {
        
        // Dashboard Admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Kelola Users & Registrasi
        Route::get('/register_user', [UsersController::class, 'create'])->name('register_user');
        Route::post('/register_user', [UsersController::class, 'store'])->name('store_user');
        
        // Kelola Users Index & CRUD
        Route::get('/kelola-user', [UsersController::class, 'index'])->name('kelola_user');
        Route::get('/users', [UsersController::class, 'index'])->name('users.index'); 
        Route::put('/users/{id}', [UsersController::class, 'update'])->name('users.update');
        Route::put('/users/{id}/role', [UsersController::class, 'updateRole'])->name('users.update_role');
        Route::delete('/users/{id}', [UsersController::class, 'destroy'])->name('users.destroy');
        
        // Data Siswa
        Route::get('/data-siswa', [SiswaController::class, 'index'])->name('data_siswa');
        Route::put('/data-siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');
        Route::delete('/data-siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.delete');
    });

    // --- MATERI ---
    Route::resource('materi', MateriController::class);
    Route::put('/materi/{id}', [MateriController::class, 'update'])->name('materi.update');
    Route::get('/materi', [MateriController::class, 'index'])->name('materi.index'); 
    Route::post('/materi', [MateriController::class, 'store'])->name('materi.store');
    Route::delete('/materi/{id}', [MateriController::class, 'destroy'])->name('materi.destroy');

    // --- QUIZ ---
    Route::get('/quiz', [QuizController::class, 'index'])->name('quiz.index');
    Route::post('/quiz/submit', [QuizController::class, 'submit'])->name('quiz.submit');
    Route::post('/quiz/admin', [QuizController::class, 'adminAction'])->name('quiz.admin');
    Route::post('/quiz/import-soal', [QuizController::class, 'importSoal'])->name('quiz.import_soal');
    Route::post('/quiz/store-soal', [QuizController::class, 'storeSoal'])->name('quiz.store_soal');
    Route::put('/quiz/update/{id}', [QuizController::class, 'updateSoal'])->name('soal.update');
    Route::put('/quiz/soal/{id}', [QuizController::class, 'updateSoal'])->name('quiz.update_soal');
    Route::delete('/soal/{id}', [QuizController::class, 'destroySoal'])->name('soal.destroy');
    Route::get('/quiz/ambil-soal/{id}', [QuizController::class, 'ambilSoalAjax']);
    Route::get('/export-excel', [QuizController::class, 'exportExcel'])->name('export.excel');
    Route::get('/quiz/reset/{id_user}/{kategori}', [QuizController::class, 'reset'])->name('quiz.reset');
    Route::post('/quiz/settings', [QuizController::class, 'updateSettings'])->name('quiz.update_settings');
    Route::post('/quiz/folder', [QuizController::class, 'storeFolder'])->name('quiz.store_folder');
    Route::get('/download-template-soal', function () {
    $path = public_path('assets/templates/template_import_soal.docx');
    if (file_exists($path)) {
        return Response::download($path);
    }
    abort(404, 'File tidak ditemukan di sistem server.');
    })->name('download.template.soal');

    // ── PROBLEM BASED LEARNING (PBL) ─────────────────────────
    Route::prefix('pbl')->name('pbl.')->group(function () {

        Route::get('/', [PblController::class, 'index'])->name('index');

        // Kelompok
        Route::get('/kelompok',           [PblController::class, 'kelompok'])->name('kelompok.index');
        Route::post('/kelompok/store',    [PblController::class, 'store'])->name('kelompok.store');
        Route::post('/kelompok/leave',    [PblController::class, 'leave'])->name('kelompok.leave');
        Route::post('/kelompok/validate', [PblController::class, 'validateGroup'])->name('kelompok.validate');
        Route::post('/kelompok/join', [GroupController::class, 'joinGroup'])->name('kelompok.join');
        Route::delete('/kelompok/{groupId}/member/{userId}', [GroupController::class, 'removeMember'])->name('kelompok.removeMember');
        Route::post('/kelompok/update-role', [GroupController::class, 'updateRole'])->name('kelompok.updateRole');
        // Sintaks 1
        Route::get('/orientasi',         [PblController::class, 'orientasi'])->name('orientasi');
        Route::post('/orientasi/store',  [PblController::class, 'storeOrientasi'])->name('orientasi.store');
        Route::put('pbl/orientasi/update', [PblController::class, 'updateOrientasi'])->name('orientasi.update');
        Route::post('/orientasi/update-konten', [PblController::class, 'updateKontenOrientasi'])->name('orientasi.updateKonten');
        // Sintaks 2
        Route::get('/organisasi',        [PblController::class, 'organisasi'])->name('organisasi');
        Route::post('/organisasi/store', [PblController::class, 'storeOrganisasi'])->name('organisasi.store');

        // Sintaks 3
        Route::get('/penyelidikan',        [PblController::class, 'penyelidikan'])->name('penyelidikan');
        Route::post('/penyelidikan/store', [PblController::class, 'storePenyelidikan'])->name('penyelidikan.store');

        // Sintaks 4
        Route::get('/penyajian',        [PblController::class, 'penyajian'])->name('penyajian');
        Route::post('/penyajian/store', [PblController::class, 'storePenyajian'])->name('penyajian.store');

        // Sintaks 5
        Route::get('/evaluasi',              [PblController::class, 'evaluasi'])->name('evaluasi');
        Route::post('/evaluasi/store',       [PblController::class, 'storeEvaluasi'])->name('evaluasi.store');
        Route::post('/evaluasi/nilai',       [PblController::class, 'simpanNilai'])->name('evaluasi.nilai');
        // Route untuk pengecekan progres setiap tahapan sebelum lanjut
        
            Route::post('/check-orientasi', [PblController::class, 'checkOrientasi'])->name('check-orientasi');
            Route::post('/check-organisasi', [PblController::class, 'checkOrganisasi'])->name('check-organisasi');
            Route::post('/check-penyelidikan', [PblController::class, 'checkPenyelidikan'])->name('check-penyelidikan');
            Route::post('/check-penyajian', [PblController::class, 'checkPenyajian'])->name('check-penyajian');
            Route::post('/check-evaluasi', [PblController::class, 'checkEvaluasi'])->name('check-evaluasi');

        // Monitoring Guru
        Route::get('/monitoring/{id}', [PblController::class, 'monitoringDetail'])->name('monitoring.detail');
        // Di dalam group prefix('pbl')
        Route::get('/tujuan',           [TujuanController::class, 'index'])->name('tujuan.index');
        Route::post('/tujuan',          [TujuanController::class, 'store'])->name('tujuan.store');
        Route::get('/tujuan/{id}/edit', [TujuanController::class, 'edit'])->name('tujuan.edit');
        Route::put('/tujuan/{id}',      [TujuanController::class, 'update'])->name('tujuan.update');
        Route::delete('/tujuan/{id}',   [TujuanController::class, 'destroy'])->name('tujuan.destroy');
    });

    // --- FORUM DISKUSI ---
    Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
    Route::post('/forum', [ForumController::class, 'store'])->name('forum.store');
    Route::post('/forum/{id}/reply', [ForumController::class, 'reply'])->name('forum.reply');
    Route::delete('/forum/{id}', [ForumController::class, 'destroy'])->name('forum.destroy');
    
    // --- COMPILER & AI ---
    Route::get('/compiler', [CompilerController::class, 'index'])->name('compiler');
    Route::post('/compiler/upload', [CompilerController::class, 'storeFile'])->name('compiler.upload');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat'); 
    Route::get('/chat/history', [ChatController::class, 'loadHistory'])->name('chat.history');
    Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');

    // --- PROFIL & PENGATURAN ---
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::put('/auth/update', [ProfilController::class, 'updateProfil'])->name('auth.updateprofil');
    Route::get('/auth/logout', [ProfilController::class, 'logout'])->name('auth.logout');

    // --- LAINNYA ---
    Route::get('/panduan', [PanduanController::class, 'index'])->name('panduan.index');
    Route::get('/hubungi-kami', [ContactController::class, 'index'])->name('kontak.index');
    Route::post('/hubungi-kami', [ContactController::class, 'store'])->name('kontak.store');
    Route::get('/bikin-jembatan-storage', function () {
        $targetFolder = storage_path('app/public');
        $linkFolder = $_SERVER['DOCUMENT_ROOT'] . '/storage';
        
        if (!file_exists($linkFolder)) {
            symlink($targetFolder, $linkFolder);
            return 'Selamat! Jembatan storage berhasil dibuat secara manual tanpa terminal.';
        }
        
        return 'Jembatan storage ternyata sudah ada sebelumnya.';
    });
}); // End Middleware Auth

/*
|--------------------------------------------------------------------------
| DEBUG UTILS
|--------------------------------------------------------------------------
*/

// DEBUG — taruh di sini, di luar middleware
Route::get('/cek-model-google', function () {
    $apiKey = env('GEMINI_API_KEY');
    $response = Http::withOptions(['verify' => false])
        ->get("https://generativelanguage.googleapis.com/v1beta/models?key={$apiKey}");
    return $response->json();
});
Route::get('/test-api', function () {
    $apiKey = env('GEMINI_API_KEY');
    
    // Cek apakah key terbaca
    if (empty($apiKey)) {
        return 'API KEY KOSONG — cek file .env!';
    }
    
    $response = \Illuminate\Support\Facades\Http::withOptions(['verify' => false])
        ->timeout(30)
        ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}", [
            'contents' => [
                ['parts' => [['text' => 'Halo, balas dengan kata: BERHASIL']]]
            ]
        ]);
    
    return [
        'status'   => $response->status(),
        'api_key'  => substr($apiKey, 0, 10) . '...',  // Tampilkan 10 karakter pertama
        'response' => $response->json(),
    ];
});