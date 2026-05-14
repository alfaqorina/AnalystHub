@extends('layouts.app')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
/* ─── VARIABLES (seragam dengan halaman PBL) ────────────── */
:root {
    --brand:        #4f46e5;
    --brand-dark:   #3730a3;
    --brand-light:  #eef2ff;
    --blue:         #1d4ed8;
    --blue-light:   #dbeafe;
    --blue-dark:    #1e3a8a;
    --green:        #059669;
    --green-light:  #d1fae5;
    --green-dark:   #065f46;
    --amber:        #d97706;
    --amber-light:  #fef3c7;
    --success:      #10b981;
    --danger:       #ef4444;
    --ink:          #0f172a;
    --ink-mid:      #475569;
    --ink-soft:     #94a3b8;
    --surface:      #f8fafc;
    --card:         #ffffff;
    --border:       #e2e8f0;

    --radius-xl:   28px;
    --radius-lg:   20px;
    --radius-md:   14px;
    --radius-sm:   10px;
    --radius-pill: 999px;

    --shadow-sm:    0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
    --shadow-md:    0 4px 16px rgba(0,0,0,.08), 0 1px 4px rgba(0,0,0,.04);
    --shadow-lg:    0 12px 40px rgba(0,0,0,.10), 0 2px 8px rgba(0,0,0,.06);
    --shadow-brand: 0 8px 32px rgba(79,70,229,.22);
}

/* ─── BASE ──────────────────────────────────────────────── */
body { background: var(--surface) !important; font-family: 'Poppins', sans-serif !important; color: var(--ink); }
.container { max-width: 1080px; }

/* ─── NAVBAR FIXED ────────────────────────────────────── */
.navbar {
    position: sticky !important;
    top: 0 !important;
    z-index: 1050 !important; 
    
    /* Ganti background putih ke gradasi biru khas aplikasi Anda */
    background: linear-gradient(135deg, var(--brand-dark), var(--brand)) !important;
    
    /* Tambahkan bayangan agar terlihat terpisah dari konten saat di-scroll */
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    
    /* Pastikan padding tidak berubah */
    padding: 0.75rem 1rem !important;
}

/* Pastikan semua teks di dalam navbar tetap putih agar terlihat */
.navbar .nav-link, 
.navbar .navbar-brand, 
.navbar .btn {
    color: #ffffff !important;
}
/* ─── GLASS CARD ────────────────────────────────────────── */
.glass-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-md);
}

/* ─── HEADER SECTION ────────────────────────────────────── */
.page-header-name {
    font-size: 1.6rem; font-weight: 800;
    color: var(--ink); letter-spacing: -.5px; margin: 0;
}
.page-header-sub { font-size: .88rem; color: var(--ink-soft); margin: .25rem 0 0; }

.progress-pill {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-pill); padding: .6rem 1.25rem;
    box-shadow: var(--shadow-sm); display: inline-flex; align-items: center; gap: .875rem;
}
.progress-pill .prog-label { font-size: .68rem; font-weight: 800; text-transform: uppercase; letter-spacing: .8px; color: var(--ink-soft); }
.progress-pill .prog-val   { font-size: 1.1rem; font-weight: 800; color: var(--brand); line-height: 1; }
.progress-pill .prog-bar-bg { width: 130px; height: 8px; background: var(--border); border-radius: var(--radius-pill); overflow: hidden; }
.progress-pill .prog-bar-fill { height: 100%; background: linear-gradient(90deg, var(--brand-dark), var(--brand)); border-radius: var(--radius-pill); transition: width .6s; }

/* ─── ALERTS ────────────────────────────────────────────── */
.alert-success-custom {
    background: var(--green-light); border: 1px solid #6ee7b7;
    border-radius: var(--radius-md); padding: .85rem 1.1rem;
    font-size: .88rem; color: var(--green-dark); font-weight: 500;
    display: flex; align-items: center; gap: .6rem; margin-bottom: 1.25rem;
}
.alert-danger-custom {
    background: #fee2e2; border: 1px solid #fca5a5;
    border-radius: var(--radius-md); padding: .85rem 1.1rem;
    font-size: .88rem; color: #991b1b; font-weight: 500;
    display: flex; align-items: center; gap: .6rem; margin-bottom: 1.25rem;
}
.alert-success-custom button,
.alert-danger-custom button { margin-left: auto; background: none; border: none; cursor: pointer; opacity: .5; font-size: 1rem; }
.alert-success-custom button:hover,
.alert-danger-custom button:hover { opacity: 1; }

/* ─── NAV PILLS (tab bank soal) ─────────────────────────── */
.nav-pills .nav-link {
    border-radius: var(--radius-pill) !important;
    font-weight: 600; font-size: .83rem; color: var(--ink-mid);
    padding: 8px 18px; margin-right: 4px;
    border: 1px solid var(--border) !important;
    font-family: 'Poppins', sans-serif;
    transition: .2s;
}
.nav-pills .nav-link:hover { background: var(--brand-light); color: var(--brand); border-color: #c7d2fe !important; }
.nav-pills .nav-link.active {
    background: linear-gradient(135deg, var(--brand-dark), var(--brand)) !important;
    color: #fff !important; border-color: transparent !important;
    box-shadow: var(--shadow-brand);
}
/* Tab rekap (info) */
.nav-pills .nav-link.tab-rekap-btn {
    background: linear-gradient(135deg, #0e7490, #06b6d4) !important;
    color: #fff !important; border-color: transparent !important;
    box-shadow: 0 6px 18px rgba(6,182,212,.25);
}
.nav-pills .nav-link.tab-rekap-btn:hover { opacity: .9; }

/* ─── TAB CONTENT HEADER ────────────────────────────────── */
.tab-section-title { font-size: 1rem; font-weight: 700; color: var(--ink); margin: 0; }

/* ─── BUTTONS ───────────────────────────────────────────── */
.btn-outline-primary {
    border: 1.5px solid var(--brand) !important; color: var(--brand) !important;
    border-radius: var(--radius-pill) !important; font-weight: 600 !important;
    font-size: .82rem !important; padding: .45rem 1.1rem !important;
    transition: .2s !important; background: transparent !important;
    font-family: 'Poppins', sans-serif !important;
}
.btn-outline-primary:hover { background: var(--brand-light) !important; }

.btn-success, .btn-success:focus {
    background: linear-gradient(135deg, var(--green-dark), var(--green)) !important;
    border: none !important; border-radius: var(--radius-pill) !important;
    font-weight: 600 !important; font-size: .82rem !important;
    padding: .45rem 1.1rem !important; font-family: 'Poppins', sans-serif !important;
    box-shadow: 0 4px 12px rgba(5,150,105,.25) !important;
}
.btn-success:hover { transform: translateY(-1px) !important; opacity: .95; }

.btn-gradient {
    background: linear-gradient(135deg, var(--brand-dark), var(--brand));
    color: white; border: none;
    border-radius: var(--radius-pill) !important;
    font-weight: 600 !important; font-family: 'Poppins', sans-serif;
    box-shadow: var(--shadow-brand);
}
.btn-gradient:hover { color: white; opacity: .92; transform: translateY(-1px); }

.btn-primary {
    background: linear-gradient(135deg, var(--brand-dark), var(--brand)) !important;
    border: none !important; border-radius: var(--radius-pill) !important;
    font-weight: 700 !important; font-family: 'Poppins', sans-serif !important;
    box-shadow: var(--shadow-brand) !important;
}
.btn-primary:hover { transform: translateY(-1px) !important; color: #fff !important; }

.btn-danger {
    background: linear-gradient(135deg, #b91c1c, #ef4444) !important;
    border: none !important; border-radius: var(--radius-pill) !important;
    font-weight: 600 !important; font-family: 'Poppins', sans-serif !important;
}

.btn-warning {
    background: linear-gradient(135deg, #b45309, #f59e0b) !important;
    border: none !important; color: #fff !important;
    border-radius: var(--radius-pill) !important;
    font-weight: 600 !important; font-family: 'Poppins', sans-serif !important;
}

.btn-light { font-family: 'Poppins', sans-serif; font-size: .82rem; }

/* ─── SOAL CARD ─────────────────────────────────────────── */
.soal-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-md); box-shadow: var(--shadow-sm);
    overflow: hidden; transition: box-shadow .2s;
}
.soal-card:hover { box-shadow: var(--shadow-md); }
.soal-card .card-body { padding: 1rem 1.25rem; }

.badge-tipe-pg   { background: var(--brand-light); color: var(--brand-dark); font-size: .72rem; font-weight: 800; padding: 3px 10px; border-radius: var(--radius-pill); }
.badge-tipe-esai { background: #e0f2fe; color: #0c4a6e; font-size: .72rem; font-weight: 800; padding: 3px 10px; border-radius: var(--radius-pill); }

.opsi-list { border-left: 3px solid var(--border); padding-left: .75rem; margin-top: .5rem; }
.opsi-list .opsi-item { font-size: .82rem; color: var(--ink-soft); padding: 1px 0; }
.opsi-list .opsi-item.correct { color: var(--success); font-weight: 700; }

.btn-edit-soal {
    width: 32px; height: 32px; border-radius: 50%;
    background: var(--amber-light); color: #92400e;
    border: 1px solid #fde68a; display: inline-flex;
    align-items: center; justify-content: center; font-size: .8rem;
    transition: .2s; cursor: pointer;
}
.btn-edit-soal:hover { background: #f59e0b; color: #fff; border-color: #f59e0b; }

.btn-del-soal {
    width: 32px; height: 32px; border-radius: 50%;
    background: #fee2e2; color: #991b1b;
    border: 1px solid #fca5a5; display: inline-flex;
    align-items: center; justify-content: center; font-size: .8rem;
    transition: .2s; cursor: pointer;
}
.btn-del-soal:hover { background: var(--danger); color: #fff; border-color: var(--danger); }

/* ─── EMPTY STATE ───────────────────────────────────────── */
.empty-soal {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; padding: 3.5rem 1rem; color: var(--ink-soft);
}
.empty-soal img { opacity: .35; width: 60px; margin-bottom: .875rem; }
.empty-soal p { font-size: .88rem; }

/* ─── TABLE REKAP ───────────────────────────────────────── */
.table-wrap-rekap { border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border); }
.table-rekap { width: 100%; border-collapse: collapse; }
.table-rekap thead tr { background: linear-gradient(135deg, var(--brand-dark), var(--brand)); }
.table-rekap thead th { padding: .875rem 1rem; color: #fff; font-family: 'Poppins', sans-serif; font-size: .78rem; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; text-align: left; }
.table-rekap tbody tr { border-bottom: 1px solid var(--border); background: var(--card); transition: background .15s; }
.table-rekap tbody tr:last-child { border-bottom: none; }
.table-rekap tbody tr:hover { background: var(--brand-light); }
.table-rekap tbody td { padding: .8rem 1rem; font-size: .87rem; color: var(--ink-mid); vertical-align: middle; }
.table-rekap tbody td:first-child { font-weight: 700; color: var(--ink); }

.badge-score {
    display: inline-block; padding: 3px 14px; border-radius: var(--radius-pill);
    font-size: .78rem; font-weight: 800;
}
.badge-score.pretest  { background: #f1f5f9; color: var(--ink-mid); }
.badge-score.posttest { background: var(--brand-light); color: var(--brand-dark); }

/* ─── TIMELINE (siswa) ──────────────────────────────────── */
.timeline-wrapper { position: relative; padding-left: 20px; }

.level-item { position: relative; padding-left: 60px; margin-bottom: 40px; }
.level-item::before {
    content: ''; position: absolute; left: 29px; top: 50px; bottom: -50px;
    width: 3px; background: var(--border); z-index: 0;
}
.level-item:last-child::before { display: none; }

.level-badge {
    position: absolute; left: 0; top: 0; width: 60px; height: 60px;
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; color: white;
    box-shadow: var(--shadow-md);
    border: 4px solid white; z-index: 2;
}
.level-locked .level-badge { background: #cbd5e1; color: #94a3b8; }
.level-active .level-badge { background: linear-gradient(135deg, var(--brand-dark), var(--brand)); animation: pulse 2s infinite; }
.level-done   .level-badge { background: linear-gradient(135deg, var(--green-dark), var(--success)); }

@keyframes pulse {
    0%   { box-shadow: 0 0 0 0 rgba(79,70,229,.4); }
    70%  { box-shadow: 0 0 0 10px rgba(79,70,229,.0); }
    100% { box-shadow: 0 0 0 0 rgba(79,70,229,.0); }
}

/* Level card */
.level-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-md); padding: .875rem 1.1rem;
    display: flex; justify-content: space-between; align-items: center;
    gap: 1rem; box-shadow: var(--shadow-sm); transition: box-shadow .2s;
}
.level-card:hover { box-shadow: var(--shadow-md); }
.level-active .level-card { border-color: var(--brand); border-width: 2px; }
.level-done   .level-card { border-color: #6ee7b7; }

.level-card-title { font-size: .95rem; font-weight: 700; color: var(--ink); margin: 0 0 .2rem; }
.level-locked .level-card-title { color: var(--ink-soft); }
.level-card-desc  { font-size: .8rem; color: var(--ink-soft); margin: 0; }

.score-done { font-size: 1.5rem; font-weight: 800; color: var(--success); line-height: 1; }
.score-done-label { font-size: .6rem; text-transform: uppercase; font-weight: 800; color: var(--ink-soft); letter-spacing: .8px; }

.btn-locked { font-size: .8rem; border-radius: var(--radius-pill) !important; font-family: 'Poppins', sans-serif; }

/* ─── TOP SISWA CARD ────────────────────────────────────── */
.top-siswa-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-xl); box-shadow: var(--shadow-md);
    padding: 1.5rem;
}
.top-siswa-card h5 { font-size: 1rem; font-weight: 700; color: var(--ink); margin: 0; }
.top-item { display: flex; align-items: center; gap: .75rem; padding: .6rem 0; border-bottom: 1px solid var(--border); }
.top-item:last-child { border-bottom: none; }
.top-rank { width: 28px; font-size: 1rem; text-align: center; flex-shrink: 0; }
.top-name  { font-size: .88rem; font-weight: 600; color: var(--ink); margin: 0; line-height: 1.2; }
.top-score { font-size: .75rem; color: var(--ink-soft); }

/* ─── MODALS ────────────────────────────────────────────── */
.modal-content { border: none !important; border-radius: var(--radius-xl) !important; overflow: hidden; box-shadow: var(--shadow-lg) !important; }

.modal-header { padding: 1.1rem 1.4rem !important; }
.modal-header.bg-light { background: var(--surface) !important; border-bottom: 1px solid var(--border) !important; }
.modal-header.bg-success { background: linear-gradient(135deg, var(--green-dark), var(--green)) !important; }
.modal-header h5, .modal-header h6 { font-family: 'Poppins', sans-serif !important; font-weight: 700 !important; font-size: .9rem !important; }

.modal-body { background: var(--surface) !important; padding: 1.4rem !important; }
.modal-footer { background: var(--surface) !important; border-top: 1px solid var(--border) !important; padding: 1rem 1.4rem !important; }

/* Formulir dalam modal */
.modal .form-label, .modal .form-label.small { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: .82rem; color: var(--ink); }
.modal .form-control, .modal .form-select {
    border: 1.5px solid var(--border) !important;
    border-radius: var(--radius-md) !important;
    font-family: 'Poppins', sans-serif !important;
    font-size: .88rem !important; padding: .6rem .9rem !important;
    background: var(--card) !important; transition: .2s !important;
}
.modal .form-control:focus, .modal .form-select:focus {
    border-color: var(--brand) !important;
    box-shadow: 0 0 0 3px rgba(79,70,229,.1) !important;
}
.modal .input-group-text { border: 1.5px solid var(--border) !important; border-radius: var(--radius-md) 0 0 var(--radius-md) !important; font-weight: 700; }

.modal .alert-info {
    background: var(--brand-light); border: 1px solid #c7d2fe;
    border-radius: var(--radius-md); padding: .85rem 1rem;
    font-size: .83rem; color: var(--brand-dark);
}

/* ─── REKAP — Btn group reset ───────────────────────────── */
.btn-outline-danger {
    border: 1.5px solid #fca5a5 !important; color: #991b1b !important;
    font-size: .78rem !important; padding: .35rem .75rem !important;
    border-radius: var(--radius-sm) !important; font-family: 'Poppins', sans-serif !important;
    background: #fff1f2 !important; font-weight: 600 !important;
}
.btn-outline-danger:hover { background: var(--danger) !important; color: #fff !important; border-color: var(--danger) !important; }

/* ─── GRADING ───────────────────────────────────────────── */
.grading-item {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-md); padding: 1.1rem 1.25rem;
    margin-bottom: .875rem; box-shadow: var(--shadow-sm);
}
.grading-jawaban {
    background: var(--surface); border-left: 4px solid var(--brand);
    border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
    padding: .75rem 1rem; font-style: italic; font-size: .88rem; color: var(--ink-mid);
}

/* ─── MISC ──────────────────────────────────────────────── */
.img-zoomable { cursor: zoom-in; transition: .3s; border-radius: var(--radius-sm); }
.img-zoomable:hover { opacity: .82; }
.zoom-icon-overlay {
    position: absolute; bottom: 10px; right: 10px;
    background: rgba(0,0,0,.5); color: white;
    width: 28px; height: 28px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    pointer-events: none; font-size: .75rem;
}
.question-step { display: none; }
.question-step.active { display: block; }
.nav-btn.answered { background-color: var(--success); color: white; }
</style>

<div class="container py-5">

    {{-- HEADER SECTION --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5">
        <div>
            <h2 class="page-header-name">Halo, {{ Auth::user()->nama_lengkap ?? Auth::user()->name }}! 👋</h2>
            <p class="page-header-sub">
                @if(in_array(Auth::user()->role, ['admin', 'guru']))
                    Kelola bank soal dan penilaian siswa di sini.
                @else
                    Selesaikan semua misi untuk menjadi juara kelas!
                @endif
            </p>
        </div>

        @if(Auth::user()->role == 'siswa')
            <div class="progress-pill mt-3 mt-md-0">
                <div>
                    <div class="prog-label">Progres Belajar</div>
                    <div class="prog-val">{{ round(min(100, $progress)) }}%</div>
                </div>
                <div>
                    <div class="prog-bar-bg">
                        <div class="prog-bar-fill" style="width: {{ min(100, $progress) }}%"></div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- ALERT MESSAGES --}}
    @if(session('success'))
        <div class="alert-success-custom" role="alert">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert-danger-custom" role="alert">
            <i class="fas fa-exclamation-triangle"></i>
            <span>{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    {{-- LOGIC TAMPILAN: ADMIN/GURU --}}
    @if(in_array(Auth::user()->role, ['admin', 'guru']))
        <div class="glass-card p-4">
            {{-- Nav Tabs --}}
            <ul class="nav nav-pills mb-4 overflow-auto flex-nowrap pb-2" role="tablist">
                @foreach($timeline as $t)
                    <li class="nav-item">
                        <button class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#tab-{{ $t['key'] }}">
                            <i class="fas {{ $t['i'] }} me-2"></i>{{ $t['t'] }}
                        </button>
                    </li>
                @endforeach

                <li class="nav-item">
                    <button class="nav-link tab-rekap-btn ms-2" data-bs-toggle="pill" data-bs-target="#tab-rekap">
                        <i class="fas fa-file-invoice me-2"></i>Rekap Nilai
                    </button>
                </li>
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                {{-- Loop Konten Bank Soal --}}
                @foreach($timeline as $t)
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab-{{ $t['key'] }}">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="tab-section-title">Bank Soal: {{ $t['t'] }}</h5>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalManual_{{ $t['key'] }}">
                                <i class="fas fa-plus me-1"></i> Tambah
                            </button>
                            <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalImport_{{ $t['key'] }}">
                                <i class="fas fa-file-import me-1"></i> Import
                            </button>
                        </div>
                    </div>

                    @if(!isset($questions[$t['key']]) || $questions[$t['key']]->count() == 0)
                        <div class="empty-soal">
                            <img src="https://img.icons8.com/color/96/opened-folder.png" alt="">
                            <p>Belum ada soal untuk kategori ini.</p>
                        </div>
                    @else
                        <div class="d-flex flex-column gap-3">
                            @foreach($questions[$t['key']] as $q)
                            <div class="soal-card">
                                <div class="card-body d-flex align-items-start">
                                    <span class="badge-tipe-{{ $q->tipe }} me-3 mt-1 flex-shrink-0">
                                        {{ strtoupper($q->tipe) }}
                                    </span>
                                    <div class="flex-grow-1">
                                        @if($q->gambar)
                                            <div class="mb-2">
                                                <img src="{{ asset('storage/' . $q->gambar) }}" class="img-thumbnail rounded" style="height: 100px; object-fit: cover;">
                                            </div>
                                        @endif
                                       <p class="mb-1 fw-bold" style="font-size:.9rem;color:var(--ink);">
                                            {!! html_entity_decode($q->pertanyaan) !!}
                                        </p>
                                        @if($q->tipe == 'pg')
                                            <div class="opsi-list mt-2">
                                                <div class="opsi-item {{ $q->jawaban_benar == 'a' ? 'correct' : '' }}">A. {!! html_entity_decode($q->opsi_a) !!}</div>
                                                    <div class="opsi-item {{ $q->jawaban_benar == 'b' ? 'correct' : '' }}">B. {!! html_entity_decode($q->opsi_b) !!}</div>
                                                    <div class="opsi-item {{ $q->jawaban_benar == 'c' ? 'correct' : '' }}">C. {!! html_entity_decode($q->opsi_c) !!}</div>
                                                    <div class="opsi-item {{ $q->jawaban_benar == 'd' ? 'correct' : '' }}">D. {!! html_entity_decode($q->opsi_d) !!}</div>
                                                    <div class="opsi-item {{ $q->jawaban_benar == 'e' ? 'correct' : '' }}">E. {!! html_entity_decode($q->opsi_e) !!}</div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="ms-3 d-flex gap-2 flex-shrink-0">
                                        <button class="btn-edit-soal" data-bs-toggle="modal" data-bs-target="#editSoal{{ $q->id_soal }}" title="Edit">
                                            <i class="fas fa-pencil-alt"></i>
                                        </button>
                                        <form action="{{ route('soal.destroy', $q->id_soal) }}" method="POST" onsubmit="return confirm('Hapus soal ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-del-soal" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                @endforeach

{{-- Tab Rekap Nilai --}}
<div class="tab-pane fade" id="tab-rekap">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="tab-section-title">Rekapitulasi Nilai Siswa</h5>
            <p style="font-size:.82rem;color:var(--ink-soft);margin:.25rem 0 0;">Perbandingan hasil Pre-Test dan Post-Test</p>
        </div>
        {{-- Perubahan pada route, warna tombol (success = hijau), dan ikon --}}
        <a href="{{ route('export.excel') }}" class="btn btn-success btn-sm">
            <i class="fas fa-file-excel me-2"></i>Unduh Excel
        </a>
    </div>
    <div class="table-wrap-rekap">
        <table class="table-rekap">
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th style="text-align:center;">Pre-Test</th>
                    <th style="text-align:center;">Post-Test</th>
                    <th style="text-align:center;">Peningkatan</th>
                    @if(in_array(Auth::user()->role, ['admin', 'guru']))
                        <th style="text-align:center;">Aksi Reset</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($rekapNilai as $rn)
                <tr>
                    <td>{{ $rn->nama_lengkap }}</td>
                    <td style="text-align:center;"><span class="badge-score pretest">{{ $rn->pre_test ?? 0 }}</span></td>
                    <td style="text-align:center;"><span class="badge-score posttest">{{ $rn->post_test ?? 0 }}</span></td>
                    <td style="text-align:center;">
                        @php $gain = ($rn->post_test ?? 0) - ($rn->pre_test ?? 0); @endphp
                        <span class="fw-bold" style="color:{{ $gain >= 0 ? 'var(--success)' : 'var(--danger)' }};">
                            {{ $gain >= 0 ? '+' : '' }}{{ $gain }}
                        </span>
                    </td>
                    @if(in_array(Auth::user()->role, ['admin', 'guru']))
                    <td style="text-align:center;">
                        <div class="btn-group">
                            <a href="{{ route('quiz.reset', [$rn->id_user, 'pretest']) }}"
                               class="btn btn-outline-danger btn-sm"
                               onclick="return confirm('Reset Pre-test siswa ini?')">
                               <i class="fas fa-undo me-1"></i> Pre
                            </a>
                            <a href="{{ route('quiz.reset', [$rn->id_user, 'posttest']) }}"
                               class="btn btn-outline-danger btn-sm"
                               onclick="return confirm('Reset Post-test siswa ini?')">
                               <i class="fas fa-undo me-1"></i> Post
                            </a>
                        </div>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

                {{-- Tab Grading --}}
                <div class="tab-pane fade" id="tab-grading">
                    @if(count($submissions) == 0)
                        <div class="empty-soal">
                            <i class="fas fa-clipboard-check fa-3x mb-3" style="font-size:2.5rem;opacity:.25;"></i>
                            <h5 style="font-size:.95rem;font-weight:700;color:var(--ink);">Semua Beres!</h5>
                            <p>Tidak ada jawaban siswa yang perlu dinilai.</p>
                        </div>
                    @else
                        @foreach($submissions as $sub)
                            <div class="grading-item">
                                <div class="row align-items-center">
                                    <div class="col-md-9">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <span class="badge-tipe-pg">{{ $sub->user?->nama_lengkap ?? 'User' }}</span>
                                            <small style="color:var(--ink-soft);font-size:.77rem;">{{ $sub->created_at->format('d M H:i') }}</small>
                                        </div>
                                        <h6 style="font-size:.88rem;font-weight:700;color:var(--ink);margin-bottom:.5rem;">{{ $sub->soal?->pertanyaan ?? 'Soal dihapus' }}</h6>
                                        <div class="grading-jawaban">"{{ $sub->jawaban }}"</div>
                                    </div>
                                    <div class="col-md-3 mt-3 mt-md-0">
                                        <form action="{{ route('quiz.grade.store') }}" method="POST" class="d-flex gap-2">
                                            @csrf
                                            <input type="hidden" name="submission_id" value="{{ $sub->id }}">
                                            <input type="number" name="nilai" class="form-control text-center fw-bold" placeholder="0-100" required>
                                            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div> {{-- tab-content end --}}
        </div> {{-- glass-card end --}}

    {{-- LOGIC TAMPILAN: SISWA --}}
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="glass-card p-4 p-md-5">
                    <h5 class="fw-bold mb-5" style="font-size:1rem;color:var(--ink);">
                        <i class="fas fa-map-signs me-2" style="color:var(--brand);"></i>Kuis
                    </h5>
                    <div class="timeline-wrapper">
                    @foreach($timeline as $t)

                        @php
                            $status = 'locked';

                            if ($t['status'] == 'done') {
                                $status = 'done';
                            } elseif ($t['status'] == 'available') {
                                $status = 'active';
                            }

                            $currentQuiz = null;

                            if ($t['quiz_db_id']) {
                                $currentQuiz = \App\Models\Kuis::find($t['quiz_db_id']);
                            }
                        @endphp

                        <div class="level-item level-{{ $status }}">

                            <div class="level-badge">
                                <i class="fas {{ $status == 'done' ? 'fa-check' : $t['i'] }}"></i>
                            </div>

                            <div class="level-card ms-2">

                                <div>
                                    <h5 class="level-card-title">{{ $t['t'] }}</h5>

                                    <p class="level-card-desc">
                                        {{ $t['d'] }}
                                    </p>

                                    @if($status == 'locked' && $currentQuiz && $currentQuiz->waktu_mulai)

                                        <div style="font-size:.72rem;color:var(--amber);margin-top:4px;font-weight:600;">
                                            <i class="fas fa-clock me-1"></i>
                                            Dibuka:
                                            {{ \Carbon\Carbon::parse($currentQuiz->waktu_mulai)->format('d M Y • H:i') }}
                                        </div>

                                    @endif
                                </div>

                                <div class="text-end flex-shrink-0 ms-3">

                                    @if($status == 'done')

                                        <div class="score-done">
                                            {{ floor($t['s']) == $t['s']
                                                ? number_format($t['s'], 0)
                                                : number_format($t['s'], 1) }}
                                        </div>

                                        <div class="score-done-label">
                                            Poin
                                        </div>

                                    @elseif($status == 'locked')

                                        <button class="btn btn-light btn-sm btn-locked" disabled>
                                            <i class="fas fa-lock me-1"></i>
                                            Terkunci
                                        </button>

                                    @else

                                        @if($t['quiz_db_id'])

                                            @php
                                                $durasiMenit = $currentQuiz->durasi ?? 60;
                                            @endphp

                                            <button class="btn btn-gradient btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#quizModal{{ $t['quiz_db_id'] }}">

                                                Mulai
                                                <i class="fas fa-arrow-right ms-1"></i>

                                            </button>

                                            @include('quiz.modal', [
                                                'quizId'     => $t['quiz_db_id'],
                                                'questions'  => $questions[$t['key']] ?? [],
                                                'durasiKuis' => $durasiMenit
                                            ])

                                        @else

                                            <span style="font-size:.75rem;color:var(--ink-soft);font-style:italic;">
                                                Soal Belum Ada
                                            </span>

                                        @endif

                                    @endif

                                </div>

                            </div>

                        </div>

                    @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="top-siswa-card sticky-top" style="top: 20px;">
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <i class="fas fa-trophy text-warning fa-lg"></i>
                        <h5>Top Siswa</h5>
                    </div>
                    @foreach($topSiswa as $key => $siswa)
                        <div class="top-item">
                            <div class="top-rank">{{ $key < 3 ? ['🥇','🥈','🥉'][$key] : '#'.($key+1) }}</div>
                            <div class="flex-grow-1">
                                <p class="top-name">{{ $siswa->nama_lengkap }}</p>
                                <div class="top-score">{{ ($siswa->total_skor ?? 0) + 0 }} Poin</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>

{{-- MODALS SECTION --}}
@if(in_array(Auth::user()->role, ['admin', 'guru']))
    @foreach($timeline as $t)
        @php $key = $t['key']; @endphp

        {{-- Modal Tambah --}}
        <div class="modal fade" id="modalManual_{{ $key }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('quiz.store_soal') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="kategori" value="{{ $key }}">
                    <div class="modal-content">
                        <div class="modal-header bg-light">
                            <h6 class="modal-title fw-bold">
                                <i class="fas fa-plus-circle me-2" style="color:var(--brand);"></i>Tambah Soal — {{ $t['t'] }}
                            </h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Gambar <span style="font-weight:400;color:var(--ink-soft);">(Opsional)</span></label>
                                <input type="file" name="gambar" class="form-control form-control-sm">
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Tipe</label>
                                    <select name="tipe"
                                            class="form-select form-select-sm tipe-selector"
                                            data-target="#form_mc_{{ $key }}">
                                        <option value="pg">PG</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">
                                        Waktu Mulai
                                    </label>
                                    <input type="datetime-local"
                                        name="waktu_mulai"
                                        class="form-control form-control-sm">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">
                                        Waktu Selesai
                                    </label>

                                    <input type="datetime-local"
                                        name="waktu_selesai"
                                        class="form-control form-control-sm">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">
                                    Pertanyaan
                                </label>
                                <textarea name="pertanyaan"
                                        class="form-control form-control-sm"
                                        rows="2"
                                        required></textarea>
                            </div>                                                <div id="form_mc_{{ $key }}" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);padding:1rem;">
                                @foreach(['a','b','c','d','e'] as $opt)
                                    <div class="input-group input-group-sm mb-2">
                                        <span class="input-group-text text-uppercase fw-bold" style="background:var(--brand-light);color:var(--brand-dark);border-color:var(--border);">{{ $opt }}</span>
                                        <input type="text" name="opsi_{{ $opt }}" class="form-control">
                                    </div>
                                @endforeach
                                <label class="form-label small fw-bold mt-1" style="color:var(--success);">Kunci Jawaban</label>
                                <select name="kunci_jawaban" class="form-select form-select-sm">
                                    <option value="a">A</option><option value="b">B</option><option value="c">C</option><option value="d">D</option><option value="e">E</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save me-2"></i>Simpan Soal
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Import --}}
        <div class="modal fade" id="modalImport_{{ $key }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <form action="{{ route('quiz.import_soal') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="kategori" value="{{ $key }}">
                    <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                            <h6 class="modal-title fw-bold">
                                <i class="fas fa-file-import me-2"></i>Import Soal dari Word (.docx)
                            </h6>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="alert-info rounded-3 mb-4 p-3" style="background:var(--brand-light);border:1px solid #c7d2fe;border-radius:var(--radius-md);font-size:.83rem;color:var(--brand-dark);">
                                Fitur ini dirancang untuk mempercepat penginputan bank soal dalam jumlah banyak sekaligus tanpa harus mengisi formulir satu per satu.
                            </div>
                            <div class="row g-4">
                                <div class="col-md-7">
                                    <h6 class="fw-bold" style="font-size:.88rem;color:var(--ink);">
                                        <i class="fas fa-info-circle me-2" style="color:var(--brand);"></i>Panduan Import
                                    </h6>
                                    <ul class="small text-muted ps-3">
                                        <li><strong>Efisiensi Waktu:</strong> Unggah ratusan soal dalam hitungan detik.</li>
                                        <li><strong>Penyusunan Offline:</strong> Ketik soal di Word tanpa perlu internet.</li>
                                        <li><strong>Standardisasi:</strong> Format seragam untuk semua kategori.</li>
                                    </ul>
                                    <h6 class="fw-bold mt-4" style="font-size:.88rem;color:var(--ink);">
                                        <i class="fas fa-exclamation-triangle me-2" style="color:var(--amber);"></i>Kelebihan &amp; Kekurangan
                                    </h6>
                                    <div class="table-responsive mt-2">
                                        <table class="table table-sm table-bordered" style="font-size:.75rem;border-radius:var(--radius-sm);overflow:hidden;">
                                            <thead class="table-light text-center">
                                                <tr><th width="50%">Kelebihan</th><th width="50%">Kekurangan</th></tr>
                                            </thead>
                                            <tbody>
                                                <tr><td>Sangat cepat dibanding input manual.</td><td>Sensitif terhadap format yang salah.</td></tr>
                                                <tr><td>Mudah diedit secara offline di Word.</td><td>Gambar seringkali tidak terbaca.</td></tr>
                                                <tr><td>Menjadi cadangan bank soal fisik.</td><td>Simbol matematika kompleks bisa error.</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);padding:1.1rem;height:100%;">
                                        <h6 class="fw-bold" style="font-size:.85rem;color:var(--ink);">
                                            <i class="fas fa-download me-2" style="color:var(--success);"></i>Template Dokumen
                                        </h6>
                                        <p class="text-muted mb-3" style="font-size:.75rem;">Gunakan file template agar sistem dapat mengenali soal dengan benar.</p>
                                        <a href="{{ asset('assets/templates/template_import_soal.docx') }}" class="btn btn-success btn-sm w-100 mb-3">
                                            <i class="fas fa-file-word me-1"></i> Unduh Template .docx
                                        </a>
                                        <h6 class="fw-bold" style="font-size:.82rem;color:var(--ink);">Tips Anti-Error:</h6>
                                        <ul class="text-muted ps-3 mb-0" style="font-size:.72rem;">
                                            <li>Jangan gunakan penomoran otomatis.</li>
                                            <li>Pastikan tidak ada baris kosong antar pilihan.</li>
                                            <li>Gunakan format .docx versi terbaru.</li>
                                            <li>Hindari Header, Footer, atau Logo.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <hr style="border-color:var(--border);margin:1.5rem 0;">
                            <div class="text-center">
                                <label class="fw-bold mb-2 d-block" style="font-size:.88rem;color:var(--ink);">Pilih File Word Anda</label>
                                <input type="file" name="file_word" class="form-control" accept=".docx" required>
                                <p class="small text-muted mt-2">Pastikan format soal sudah sesuai panduan di atas.</p>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-upload me-2"></i>Proses File Sekarang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

{{-- Modal Edit Global Loop --}}
    @foreach($timeline as $t)
        @isset($questions[$t['key']])
            @foreach($questions[$t['key']] as $q)
                <div class="modal fade" id="editSoal{{ $q->id_soal }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <form action="{{ route('soal.update', $q->id_soal) }}" method="POST" enctype="multipart/form-data">
                                @csrf @method('PUT')
                                <div class="modal-header bg-light">
                                    <h5 class="modal-title fw-bold">
                                        <i class="fas fa-pencil-alt me-2" style="color:var(--amber);"></i>Edit Soal
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Pertanyaan</label>
                                        <textarea name="pertanyaan" class="form-control" rows="3" required>{{ $q->pertanyaan }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Gambar Soal <span style="font-weight:400;color:var(--ink-soft);">(Opsional)</span></label>
                                        @if($q->gambar)
                                            <div class="mb-2">
                                                <small class="text-muted d-block mb-1">Gambar saat ini:</small>
                                                <img src="{{ asset('storage/' . $q->gambar) }}" alt="Gambar Soal" class="img-thumbnail" style="max-height: 150px;">
                                            </div>
                                        @endif
                                        <input type="file" name="gambar" class="form-control" accept="image/*">
                                        <small class="text-muted" style="font-size:.75rem;">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                                    </div>
                                    <div id="opsiEdit{{ $q->id_soal }}" style="display: {{ $q->tipe == 'pg' ? 'block' : 'none' }};">
                                        <div class="row">
                                            @foreach(['a','b','c','d','e'] as $opt)
                                                <div class="col-md-6 mb-2">
                                                    <label class="form-label small fw-bold text-uppercase">Opsi {{ $opt }}</label>
                                                    <input type="text" name="opsi_{{ $opt }}" class="form-control" value="{{ $q->{'opsi_'.$opt} }}">
                                                </div>
                                            @endforeach
                                        </div>
                                        <label class="form-label small fw-bold mt-2">Kunci Jawaban</label>
                                        <select name="kunci_jawaban" class="form-select">
                                            @foreach(['a','b','c','d','e'] as $opt)
                                                <option value="{{ $opt }}" {{ $q->jawaban_benar == $opt ? 'selected' : '' }}>
                                                    Opsi {{ strtoupper($opt) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-warning px-4">
                                        <i class="fas fa-save me-2"></i>Update Soal
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @endisset
    @endforeach

@endif {{-- Tutup if role admin/guru --}}

@endsection {{-- Akhir section content --}}

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

<script>
    // Konfigurasi Lightbox
    lightbox.option({
      'resizeDuration': 200,
      'wrapAround': true,
      'albumLabel': "Gambar %1 dari %2"
    })
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Logika tambahan jika diperlukan
    });
</script>
@endpush