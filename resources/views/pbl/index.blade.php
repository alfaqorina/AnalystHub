@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@php
    $userRole  = Auth::user()->role;
    $isGuru    = ($userRole == 'guru' || $userRole == 'admin');
    $userId    = Auth::id();

    // Map tahapan → nama string di kolom 'tahapan'
    $tahapanMap = [
        1 => 'orientasi',
        2 => 'organisasi',
        3 => 'penyelidikan',
        4 => 'penyajian',
        5 => 'evaluasi',
    ];

    // Cek setiap tahap sudah ada record di pbl_progress untuk user ini
    $selesai = [];
    foreach ($tahapanMap as $num => $nama) {
        $selesai[$num] = DB::table('pbl_progress')
            ->where('id_user', $userId)
            ->where('tahapan', $nama)
            ->exists();
    }

    // Tahap terbuka jika: guru, atau tahap sebelumnya sudah selesai
    $unlocked = [];
    $unlocked[1] = true; // Tahap 1 selalu terbuka
    for ($i = 2; $i <= 5; $i++) {
        $unlocked[$i] = $isGuru || $selesai[$i - 1];
    }
@endphp

{{-- ══════════ ALERT HANDLING ══════════ --}}
@if(session('success'))
<div class="alert-toast alert-toast-success" id="toastSuccess">
    <div class="toast-icon"><i class="fas fa-check-circle"></i></div>
    <div class="toast-body">
        <div class="toast-title">Berhasil!</div>
        <div class="toast-msg">{{ session('success') }}</div>
    </div>
    <button class="toast-close" onclick="closeToast('toastSuccess')"><i class="fas fa-times"></i></button>
</div>
@endif

@if(session('error'))
<div class="alert-toast alert-toast-danger" id="toastError">
    <div class="toast-icon"><i class="fas fa-exclamation-circle"></i></div>
    <div class="toast-body">
        <div class="toast-title">Gagal!</div>
        <div class="toast-msg">{{ session('error') }}</div>
    </div>
    <button class="toast-close" onclick="closeToast('toastError')"><i class="fas fa-times"></i></button>
</div>
@endif

@if($errors->any())
<div class="alert-toast alert-toast-warning" id="toastWarning">
    <div class="toast-icon"><i class="fas fa-triangle-exclamation"></i></div>
    <div class="toast-body">
        <div class="toast-title">Perhatian</div>
        <div class="toast-msg">{{ $errors->first() }}</div>
    </div>
    <button class="toast-close" onclick="closeToast('toastWarning')"><i class="fas fa-times"></i></button>
</div>
@endif

<div class="pbl-master-container py-5">

    {{-- HERO --}}
    <div class="container mb-5">
        <div class="hero-card position-relative overflow-hidden p-5 rounded-5 shadow-lg text-white">
            <div class="hero-overlay"></div>
            <div class="row align-items-center position-relative" style="z-index:1">
                <div class="col-lg-7 text-center text-lg-start">
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-2 mb-3 fw-bold border border-white border-opacity-25">
                        <i class="fas fa-rocket me-2 text-warning"></i> AnalystHub Problem Based Learning
                    </span>
                    <div class="col-lg-7 text-white">
                        <h1 class="display-3 fw-bold mb-3" style="letter-spacing:-0.025em;">
                            Sintaks <br><span class="text-warning">PBL.</span>
                        </h1>
                    </div>
                    {{-- Progress bar siswa --}}
                    @if(!$isGuru)
                    @php $doneCount = collect($selesai)->filter()->count(); @endphp
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small class="text-white-50 fw-bold">Progress Pembelajaran PBL Kamu</small>
                            <small class="text-white fw-bold">{{ $doneCount }}/5 Tahap</small>
                        </div>
                        <div style="height:8px; background:rgba(255,255,255,0.2); border-radius:4px; overflow:hidden;">
                            <div style="height:100%; width:{{ ($doneCount/5)*100 }}%; background:linear-gradient(90deg,#10b981,#34d399); border-radius:4px; transition:width 0.5s;"></div>
                        </div>
                    </div>
                    @endif

                    <a href="#roadmap" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold shadow-lg">
                        Mulai Kerjakan <i class="fas fa-arrow-down ms-2"></i>
                    </a>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-center">
                    <img src="{{ asset('assets/img/landingpbl.png') }}" class="img-fluid floating-img" alt="Data Illustration" style="max-height:300px;">
                </div>
            </div>
        </div>
    </div>

    {{-- ROADMAP --}}
    <div class="container" id="roadmap">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark mb-2 display-6">Sintaks Pembelajaran PBL</h2>
            <p class="text-muted mx-auto" style="max-width:600px;">Ikuti tahapan secara berurutan. Setiap tahap akan terbuka otomatis setelah kamu menyelesaikan tahap sebelumnya.</p>
        </div>

        <div class="row g-4 justify-content-center">

            @php
            $steps = [
                1 => ['title'=>'Orientasi Peserta Didik pada Masalah',       'desc'=>'Memahami masalah dunia nyata, menentukan tujuan survei, dan merancang instrumen Google Form yang valid.', 'route'=>'pbl.orientasi',   'icon'=>'fa-search'],
                2 => ['title'=>'Mengorganisasi Peserta Didik untuk Belajar', 'desc'=>'Pembagian peran tim dan pembersihan dataset Google Spreadsheet secara sistematis.',                         'route'=>'pbl.organisasi',  'icon'=>'fa-users'],
                3 => ['title'=>'Membimbing Penyelidikan Kelompok',            'desc'=>'Analisis data dengan rumus Spreadsheet dan pengerjaan tugas Python di Mini Compiler.',                      'route'=>'pbl.penyelidikan','icon'=>'fa-flask'],
                4 => ['title'=>'Mengembangkan & Menyajikan Hasil Karya',     'desc'=>'Visualisasi data, interpretasi, dan penyusunan laporan mini dari hasil Analisis.',                        'route'=>'pbl.penyajian',   'icon'=>'fa-chart-bar'],
                5 => ['title'=>'Menganalisis & Mengevaluasi Proses',         'desc'=>'Presentasi, refleksi, dan penilaian akhir oleh guru.',                       'route'=>'pbl.evaluasi',    'icon'=>'fa-graduation-cap'],
            ];
            @endphp

            @foreach($steps as $num => $step)
            @php
                $isOpen   = $unlocked[$num];
                $isDone   = $selesai[$num] ?? false;
                $isActive = $isOpen && !$isDone;
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="pbl-step-card h-100 p-4 rounded-5 bg-white border-0 shadow-sm
                    {{ $isDone ? 'state-done' : ($isOpen ? 'state-active' : 'state-locked') }}">

                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="step-number">{{ str_pad($num, 2, '0', STR_PAD_LEFT) }}</div>
                        @if($isDone)
                            <span class="badge-status done"><i class="fas fa-check-circle me-1"></i> Selesai</span>
                        @elseif($isOpen)
                            <span class="badge-status active"><span class="pulse-dot"></span> Aktif</span>
                        @else
                            <span class="badge-status locked"><i class="fas fa-lock me-1"></i> Terkunci</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        <div class="step-icon-big mb-3 {{ $isDone ? 'bg-success-soft' : ($isOpen ? 'bg-primary-soft' : 'bg-muted-soft') }}">
                            <i class="fas {{ $step['icon'] }}"></i>
                        </div>
                        <h5 class="fw-bold mb-2">{{ $step['title'] }}</h5>
                        <p class="text-muted small mb-0">{{ $step['desc'] }}</p>
                    </div>

                    <div class="mt-auto pt-3">
                        @if($isDone)
                            {{-- Sudah selesai — bisa buka lagi untuk edit --}}
                            <a href="{{ route($step['route']) }}" class="btn btn-success w-100 rounded-pill fw-bold py-3 shadow-sm">
                                <i class="fas fa-check me-2"></i> Sudah Dikerjakan — Buka Lagi
                            </a>
                        @elseif($isOpen)
                            {{-- Terbuka dan belum selesai --}}
                            <a href="{{ route($step['route']) }}" class="btn btn-primary w-100 rounded-pill fw-bold py-3 shadow-sm">
                                {{ $isGuru ? 'Lihat Tahapan' : 'Mulai Tahap '.$num }}
                                <i class="fas fa-chevron-right ms-2"></i>
                            </a>
                        @else
                            {{-- Terkunci --}}
                            <button class="btn btn-light w-100 rounded-pill fw-bold py-3 border text-muted btn-locked"
                                    data-step="{{ $num }}"
                                    data-prev="{{ $steps[$num-1]['title'] ?? '' }}"
                                    onclick="showLockedAlert(this)">
                                <i class="fas fa-lock me-2"></i> Selesaikan Tahap {{ $num - 1 }} Dulu
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach

        </div>

        {{-- Info untuk guru --}}
        @if($isGuru)
        <div class="text-center mt-4">
            <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill" style="background:#eef2ff; color:#4f46e5; font-size:0.85rem; font-weight:600;">
                <i class="fas fa-shield-alt"></i> Mode Guru — Semua tahap terbuka untuk monitoring
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Modal: Tahap Terkunci --}}
<div class="modal fade" id="modalLocked" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-body text-center p-5">
                <div class="lock-icon-big mb-3">🔒</div>
                <h5 class="fw-bold mb-2">Tahap Belum Terbuka</h5>
                <p class="text-muted mb-4" id="modalLockedMsg">Selesaikan tahap sebelumnya terlebih dahulu.</p>
                <a href="#" id="modalLockedBtn" class="btn btn-primary rounded-pill px-4 fw-bold">
                    Kerjakan Sekarang <i class="fas fa-arrow-right ms-1"></i>
                </a>
                <button class="btn btn-light rounded-pill px-4 ms-2" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<style>
:root { --pbl-primary:#4F46E5; --pbl-secondary:#7C3AED; }
body { background-color:#FDFEFE; }
.pbl-master-container { font-family:'Outfit',sans-serif; }

/* ── Hero ─────────────────────────────── */
.hero-card {
    background: linear-gradient(135deg, var(--pbl-primary) 0%, var(--pbl-secondary) 100%);
    border: none;
}
.hero-overlay {
    position:absolute; top:0; left:0; width:100%; height:100%;
    background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.15) 1px, transparent 0);
    background-size: 24px 24px;
}
.floating-img { animation: float 6s ease-in-out infinite; }
@keyframes float { 0%,100%{transform:translateY(0) rotate(0deg)} 50%{transform:translateY(-15px) rotate(2deg)} }

/* ── Step Cards ───────────────────────── */
.pbl-step-card {
    position:relative; overflow:hidden;
    transition: all 0.4s cubic-bezier(0.165,0.84,0.44,1);
    display:flex; flex-direction:column;
    border: 1.5px solid transparent !important;
}
.pbl-step-card.state-active {
    border-color: rgba(79,70,229,0.15) !important;
    box-shadow: 0 10px 30px -5px rgba(79,70,229,0.12) !important;
}
.pbl-step-card.state-active:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px -10px rgba(79,70,229,0.2) !important;
}
.pbl-step-card.state-done {
    border-color: rgba(16,185,129,0.2) !important;
    background: linear-gradient(135deg, #f0fdf4 0%, #fff 100%) !important;
}
.pbl-step-card.state-done:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px -5px rgba(16,185,129,0.15) !important;
}
.pbl-step-card.state-locked {
    background-color: #f8fafc !important;
    opacity: 0.75;
}

/* Step Number */
.step-number {
    font-family:'Space Grotesk',sans-serif;
    font-size: 2.5rem; font-weight:700; line-height:1; color:#E2E8F0;
}
.state-active .step-number, .state-done .step-number {
    background: linear-gradient(to bottom, var(--pbl-primary), var(--pbl-secondary));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; opacity:0.2;
}
.state-done .step-number {
    background: linear-gradient(to bottom, #059669, #10b981);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; opacity:0.25;
}

/* Step icon big */
.step-icon-big {
    width:48px; height:48px; border-radius:14px;
    display:flex; align-items:center; justify-content:center;
    font-size:1.2rem;
}
.bg-primary-soft { background:#eef2ff; color:#4f46e5; }
.bg-success-soft { background:#d1fae5; color:#059669; }
.bg-muted-soft   { background:#f1f5f9; color:#94a3b8; }

/* Status Badges */
.badge-status {
    font-size:0.72rem; padding:5px 12px; border-radius:50px;
    font-weight:700; display:flex; align-items:center; gap:5px;
}
.badge-status.active { background:#ECFDF5; color:#059669; }
.badge-status.done   { background:#d1fae5; color:#065f46; }
.badge-status.locked { background:#f1f5f9; color:#64748b; }

/* Pulse */
.pulse-dot {
    width:7px; height:7px; background:#10B981; border-radius:50%;
    box-shadow:0 0 0 0 rgba(16,185,129,0.7); animation:pulse 1.5s infinite;
}
@keyframes pulse {
    0%{transform:scale(0.95);box-shadow:0 0 0 0 rgba(16,185,129,0.7)}
    70%{transform:scale(1);box-shadow:0 0 0 10px rgba(16,185,129,0)}
    100%{transform:scale(0.95);box-shadow:0 0 0 0 rgba(16,185,129,0)}
}

/* Locked button */
.btn-locked { cursor: not-allowed !important; }
.lock-icon-big { font-size:3rem; }

/* ── Toast Alerts ─────────────────────── */
.alert-toast {
    position: fixed; top: 80px; right: 20px; z-index: 9999;
    display: flex; align-items: flex-start; gap: 12px;
    padding: 14px 18px; border-radius: 14px; min-width: 300px; max-width: 400px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    animation: slideIn 0.35s ease;
}
@keyframes slideIn {
    from { opacity:0; transform: translateX(40px); }
    to   { opacity:1; transform: translateX(0); }
}
.alert-toast-success { background:#f0fdf4; border:1px solid #bbf7d0; }
.alert-toast-success .toast-icon { color:#16a34a; font-size:1.3rem; padding-top:2px; }
.alert-toast-danger  { background:#fef2f2; border:1px solid #fecaca; }
.alert-toast-danger  .toast-icon { color:#dc2626; font-size:1.3rem; padding-top:2px; }
.alert-toast-warning { background:#fffbeb; border:1px solid #fde68a; }
.alert-toast-warning .toast-icon { color:#d97706; font-size:1.3rem; padding-top:2px; }
.toast-title { font-weight:700; font-size:0.88rem; color:#1e293b; }
.toast-msg   { font-size:0.82rem; color:#475569; margin-top:2px; }
.toast-close {
    margin-left:auto; background:none; border:none; cursor:pointer;
    color:#94a3b8; font-size:0.9rem; padding:0; flex-shrink:0;
}
.toast-close:hover { color:#475569; }
</style>

<script>
// Auto-close toast setelah 4 detik
document.addEventListener('DOMContentLoaded', function () {
    ['toastSuccess','toastError','toastWarning'].forEach(function(id) {
        var el = document.getElementById(id);
        if (el) setTimeout(function() { closeToast(id); }, 4000);
    });
});

function closeToast(id) {
    var el = document.getElementById(id);
    if (el) {
        el.style.opacity = '0';
        el.style.transform = 'translateX(40px)';
        el.style.transition = 'all 0.3s ease';
        setTimeout(function() { el.remove(); }, 300);
    }
}

// Modal tahap terkunci
var prevRoutes = {
    2: "{{ route('pbl.orientasi') }}",
    3: "{{ route('pbl.organisasi') }}",
    4: "{{ route('pbl.penyelidikan') }}",
    5: "{{ route('pbl.penyajian') }}"
};
var prevTitles = {
    2: "Orientasi Masalah",
    3: "Organisasi & Data Cleaning",
    4: "Penyelidikan & Analisis",
    5: "Penyajian & Laporan"
};

function showLockedAlert(btn) {
    var step = parseInt(btn.getAttribute('data-step'));
    var msg  = document.getElementById('modalLockedMsg');
    var link = document.getElementById('modalLockedBtn');
    msg.textContent  = 'Kamu harus menyelesaikan tahap ' + (step-1) + ' (' + prevTitles[step] + ') terlebih dahulu sebelum bisa mengakses tahap ini.';
    link.href        = prevRoutes[step];
    link.textContent = 'Kerjakan Tahap ' + (step-1) + ' Sekarang';
    new bootstrap.Modal(document.getElementById('modalLocked')).show();
}
</script>
@endsection