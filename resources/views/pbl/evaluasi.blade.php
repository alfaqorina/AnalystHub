@extends('layouts.app')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --brand:         #4f46e5;
    --brand-dark:    #3730a3;
    --brand-light:   #eef2ff;
    --violet:        #7c3aed;
    --violet-light:  #ede9fe;
    --violet-dark:   #4c1d95;
    --green:         #059669;
    --green-light:   #d1fae5;
    --green-dark:    #065f46;
    --amber:         #d97706;
    --amber-light:   #fef3c7;
    --success:       #10b981;
    --danger:        #ef4444;
    --ink:           #0f172a;
    --ink-mid:       #475569;
    --ink-soft:      #94a3b8;
    --surface:       #f8fafc;
    --card:          #ffffff;
    --border:        #e2e8f0;
    --teacher-bg:    #0f172a;
    --teacher-mid:   #1e293b;
    --radius-xl:     28px;
    --radius-lg:     20px;
    --radius-md:     14px;
    --radius-sm:     10px;
    --radius-pill:   999px;
    --shadow-sm:     0 1px 3px rgba(0,0,0,.06);
    --shadow-md:     0 4px 16px rgba(0,0,0,.08);
    --shadow-lg:     0 12px 40px rgba(0,0,0,.10);
    --shadow-violet: 0 8px 32px rgba(124,58,237,.22);
}

body { background: var(--surface); font-family: 'Poppins', sans-serif; color: var(--ink); min-height: 100vh; }
h1,h2,h3,h4,h5,h6 { font-family: 'Poppins', sans-serif; }
.ori-wrap { max-width: 1080px; margin: 0 auto; padding: 2.5rem 1.5rem 5rem; }

.breadcrumb-pill {
    display: inline-flex; align-items: center; gap: .5rem;
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-pill); padding: 7px 18px;
    font-size: .82rem; color: var(--ink-mid); box-shadow: var(--shadow-sm);
}
.breadcrumb-pill a { color: var(--ink-mid); text-decoration: none; }
.breadcrumb-pill a:hover { color: var(--violet); }
.breadcrumb-pill .sep { color: var(--ink-soft); }
.breadcrumb-pill .current { color: var(--violet); font-weight: 600; }

.hero {
    position: relative; overflow: hidden;
    border-radius: var(--radius-xl); padding: 3rem 3.5rem;
    margin: 1.5rem 0 2rem; color: #fff;
}
.hero.student { background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 60%, #a78bfa 100%); }
.hero.teacher { background: linear-gradient(135deg, var(--teacher-bg) 0%, var(--teacher-mid) 100%); }
.hero-bg-shapes { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
.hero-bg-shapes span { position: absolute; border-radius: 50%; background: rgba(255,255,255,.06); }
.hero-bg-shapes span:nth-child(1) { width: 280px; height: 280px; right: -50px; top: -70px; }
.hero-bg-shapes span:nth-child(2) { width: 150px; height: 150px; right: 140px; bottom: -50px; background: rgba(255,255,255,.04); }
.hero-bg-shapes span:nth-child(3) { width: 70px; height: 70px; right: 70px; top: 35px; background: rgba(255,255,255,.08); }
.hero-tag {
    display: inline-flex; align-items: center; gap: .5rem;
    background: rgba(255,255,255,.15); backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.25); border-radius: var(--radius-pill);
    padding: 4px 13px; font-size: .75rem; font-weight: 600;
    letter-spacing: .8px; text-transform: uppercase; margin-bottom: 1rem;
}
.hero h1 { font-size: clamp(1.75rem,4vw,2.8rem); font-weight: 800; line-height: 1.1; letter-spacing: -1.5px; margin-bottom: .6rem; }
.hero p { font-size: .95rem; font-weight: 300; color: rgba(255,255,255,.72); max-width: 520px; line-height: 1.6; }
.hero-meta { display: flex; flex-wrap: wrap; gap: .65rem; margin-top: 1.5rem; }
.hero-chip {
    display: inline-flex; align-items: center; gap: .4rem;
    background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.2);
    border-radius: var(--radius-pill); padding: 4px 13px; font-size: .78rem; font-weight: 500;
}

.card-glass {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-xl); box-shadow: var(--shadow-md);
    padding: 1.75rem 2rem; margin-bottom: 1.25rem; transition: box-shadow .25s;
}
.card-glass:hover { box-shadow: var(--shadow-lg); }
.card-section-label { display: flex; align-items: center; gap: .75rem; margin-bottom: 1.25rem; }
.card-section-label .icon-wrap {
    width: 40px; height: 40px; border-radius: var(--radius-md);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.05rem; flex-shrink: 0;
}
.icon-violet { background: var(--violet-light); color: var(--violet); }
.icon-amber  { background: var(--amber-light); color: #92400e; }
.icon-green  { background: var(--green-light); color: var(--green-dark); }
.card-section-label h4 { font-size: 1.05rem; font-weight: 700; color: var(--ink); margin: 0; }
.card-section-label small { font-size: .77rem; color: var(--ink-soft); display: block; margin-top: 1px; }

.ori-tabs { display: flex; gap: 0; border-bottom: 2px solid var(--border); margin-bottom: 1.5rem; overflow-x: auto; }
.ori-tab-btn {
    display: inline-flex; align-items: center; gap: .45rem;
    padding: .65rem 1.25rem; font-size: .85rem; font-weight: 600;
    color: var(--ink-soft); background: transparent; border: none;
    border-bottom: 2px solid transparent; margin-bottom: -2px;
    cursor: pointer; font-family: 'Poppins', sans-serif; transition: .2s; white-space: nowrap;
}
.ori-tab-btn:hover { color: var(--violet); }
.ori-tab-btn.active { color: var(--violet); border-bottom-color: var(--violet); }
.ori-tab-btn .tab-badge {
    background: var(--violet); color: #fff;
    font-size: .65rem; font-weight: 800; padding: 1px 6px;
    border-radius: 999px; line-height: 1.4;
}
.ori-tab-pane { display: none; }
.ori-tab-pane.active { display: block; }

.input-url {
    width: 100%; padding: .8rem 1rem; font-size: .9rem;
    border: 1.5px solid var(--border); border-radius: var(--radius-md);
    background: var(--card); color: var(--ink); outline: none; transition: .2s;
    font-family: 'Poppins', sans-serif;
}
.input-url:focus { border-color: var(--violet); box-shadow: 0 0 0 3px rgba(124,58,237,.1); }
.input-url::placeholder { color: var(--ink-soft); }
.input-label { font-size: .82rem; font-weight: 700; color: var(--ink); display: block; margin-bottom: .4rem; }

.upload-slot {
    background: #f5f3ff; border: 2px dashed #c4b5fd;
    border-radius: var(--radius-lg); padding: 2rem 1.5rem;
    text-align: center; transition: .2s; cursor: pointer; display: block;
}
.upload-slot:hover { border-color: var(--violet); background: #ede9fe; }

.refleksi-item {
    background: #faf5ff; border: 1px solid #ddd6fe;
    border-radius: var(--radius-md); padding: 1.1rem; margin-bottom: .75rem;
}
.refleksi-q {
    font-size: .86rem; font-weight: 700; color: var(--violet-dark);
    margin-bottom: .65rem; display: flex; align-items: flex-start; gap: .65rem;
}
.refleksi-icon {
    width: 26px; height: 26px; border-radius: 50%; flex-shrink: 0;
    background: var(--violet-light); color: var(--violet);
    display: flex; align-items: center; justify-content: center; font-size: .75rem;
}

.score-display {
    background: #f5f3ff; border: 1px solid #ddd6fe;
    border-radius: var(--radius-lg); padding: 1.5rem 2rem;
    display: flex; align-items: center; justify-content: space-between;
    gap: 1rem; flex-wrap: wrap;
}
.score-circle {
    width: 80px; height: 80px; background: var(--violet-light);
    color: var(--violet); border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 1.6rem; flex-shrink: 0;
}

.btn-submit-violet {
    display: inline-flex; align-items: center; gap: .55rem;
    background: linear-gradient(135deg, #4c1d95, #7c3aed);
    color: #fff; border: none; padding: .8rem 1.75rem;
    border-radius: var(--radius-pill); font-weight: 700;
    font-size: .9rem; font-family: 'Poppins', sans-serif;
    box-shadow: var(--shadow-violet); cursor: pointer; transition: .2s;
}
.btn-submit-violet:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(124,58,237,.3); color: #fff; }
.btn-submit-violet:disabled { opacity: .5; cursor: not-allowed; transform: none; }
.btn-back {
    display: inline-flex; align-items: center; gap: .55rem;
    border: 2px solid var(--border); color: var(--ink-mid);
    background: var(--card); padding: .75rem 1.5rem;
    border-radius: var(--radius-pill); font-weight: 600;
    font-size: .87rem; text-decoration: none; transition: .2s; cursor: pointer;
    font-family: 'Poppins', sans-serif;
}
.btn-back:hover { border-color: var(--ink-mid); color: var(--ink); }
.btn-lanjut {
    display: inline-flex; align-items: center; gap: .55rem;
    background: linear-gradient(135deg, #4c1d95, #7c3aed);
    color: #fff; border: none; padding: .8rem 1.75rem;
    border-radius: var(--radius-pill); font-weight: 700;
    font-size: .9rem; font-family: 'Poppins', sans-serif;
    box-shadow: var(--shadow-violet); cursor: pointer; transition: .2s;
}
.btn-lanjut:hover { transform: translateY(-2px); color: #fff; }

.nav-actions {
    display: flex; justify-content: space-between; align-items: center;
    flex-wrap: wrap; gap: .75rem; margin-top: 1.5rem;
    padding-top: 1.25rem; border-top: 1px dashed var(--border);
}

.info-alert-violet {
    background: #f5f3ff; border: 1px solid #ddd6fe;
    border-radius: var(--radius-md); padding: .75rem 1rem;
    font-size: .83rem; color: var(--violet-dark);
    display: flex; align-items: flex-start; gap: .55rem; margin-bottom: 1rem;
}
.info-alert-yellow {
    background: var(--amber-light); border: 1px solid #fde68a;
    border-radius: var(--radius-md); padding: .75rem 1rem;
    font-size: .83rem; color: #92400e;
    display: flex; align-items: flex-start; gap: .55rem; margin-bottom: 1rem;
}
.info-alert-green {
    background: #f0fdf4; border: 1px solid var(--green-light);
    border-radius: var(--radius-md); padding: .75rem 1rem;
    font-size: .83rem; color: var(--green-dark);
    display: flex; align-items: flex-start; gap: .55rem; margin-bottom: 1rem;
}
.flash-alert {
    display: flex; align-items: center; gap: .75rem;
    background: var(--green-light); border: 1px solid #6ee7b7;
    border-radius: var(--radius-md); padding: .85rem 1.1rem;
    margin-bottom: 1.25rem; font-size: .88rem; color: var(--green-dark); font-weight: 500;
}
.flash-alert button { margin-left: auto; background: none; border: none; cursor: pointer; color: var(--green-dark); font-size: 1rem; opacity: .6; }

.stats-row { display: grid; grid-template-columns: repeat(3,1fr); gap: 1rem; margin-bottom: 1.5rem; }
.stat-card { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1.25rem; text-align: center; box-shadow: var(--shadow-sm); }
.stat-card .stat-label { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; color: var(--ink-soft); margin-bottom: .35rem; }
.stat-card .stat-val { font-size: 2.2rem; font-weight: 800; line-height: 1; }
.stat-card.total .stat-val { color: var(--ink); }
.stat-card.done  .stat-val { color: var(--success); }
.stat-card.undone .stat-val { color: var(--danger); }
.stat-card.done   { border-bottom: 3px solid var(--success); }
.stat-card.undone { border-bottom: 3px solid var(--danger); }

.table-wrap { border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border); }
.table-custom { width: 100%; border-collapse: collapse; }
.table-custom thead tr { background: linear-gradient(135deg, #4c1d95, #7c3aed); }
.table-custom thead th { padding: .8rem 1rem; color: #fff; font-size: .76rem; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; text-align: left; }
.table-custom tbody tr { border-bottom: 1px solid var(--border); background: var(--card); transition: background .15s; }
.table-custom tbody tr:last-child { border-bottom: none; }
.table-custom tbody tr:hover { background: #f5f3ff; }
.table-custom tbody td { padding: .8rem 1rem; font-size: .85rem; color: var(--ink-mid); vertical-align: middle; }
.table-custom tbody td:first-child { font-weight: 700; color: var(--violet-dark); text-align: center; }

.badge-pill { display: inline-flex; align-items: center; gap: .3rem; padding: 3px 11px; border-radius: var(--radius-pill); font-size: .72rem; font-weight: 700; }
.badge-success { background: var(--green-light); color: var(--green-dark); }
.badge-warning { background: var(--amber-light); color: #92400e; }
.badge-slate   { background: #f1f5f9; color: var(--ink-mid); }
.btn-sm-pill { display: inline-flex; align-items: center; gap: .3rem; padding: 4px 13px; border-radius: var(--radius-pill); font-size: .77rem; font-weight: 600; text-decoration: none; transition: .2s; cursor: pointer; border: none; }
.btn-dark-pill { background: var(--ink); color: #fff; }
.btn-dark-pill:hover { background: #1e293b; color: #fff; }

.progress-dot { display: inline-flex; align-items: center; gap: .4rem; padding: 5px 14px; border-radius: var(--radius-pill); font-size: .78rem; font-weight: 700; }
.dot-active { background: #d1fae5; color: #065f46; }
.dot-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; animation: blink 1.4s ease-in-out infinite; }
@keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }

/* ── CHECKLIST GURU ── */
.checklist-select-wrap {
    background: linear-gradient(135deg, #f5f3ff, #ede9fe);
    border: 1px solid #ddd6fe; border-radius: var(--radius-lg);
    padding: 1.25rem 1.5rem; margin-bottom: 1.5rem;
    display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;
}
.checklist-select-wrap label { font-weight: 700; font-size: .88rem; color: var(--violet-dark); white-space: nowrap; }
.select-kelompok {
    flex: 1; min-width: 200px; padding: .65rem 1rem;
    border: 1.5px solid #c4b5fd; border-radius: var(--radius-md);
    font-family: 'Poppins', sans-serif; font-size: .88rem; font-weight: 600;
    color: var(--violet-dark); background: #fff; outline: none; cursor: pointer;
}
.select-kelompok:focus { border-color: var(--violet); box-shadow: 0 0 0 3px rgba(124,58,237,.1); }

.checklist-panel { display: none; }
.checklist-panel.active { display: block; }

/* Tabel checklist indikator */
.checklist-table { width: 100%; border-collapse: collapse; font-size: .83rem; }
.checklist-table thead tr { background: linear-gradient(135deg, #4c1d95, #7c3aed); }
.checklist-table thead th { padding: .75rem 1rem; color: #fff; font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; }
.checklist-table thead th:first-child { width: 36px; text-align: center; }
.checklist-table thead th:nth-child(3),
.checklist-table thead th:nth-child(4) { width: 70px; text-align: center; }
.checklist-table thead th:last-child { width: 180px; }

.checklist-table tbody tr { border-bottom: 1px solid var(--border); transition: background .15s; }
.checklist-table tbody tr:nth-child(even) { background: #faf5ff; }
.checklist-table tbody tr:hover { background: #f5f3ff; }
.checklist-table tbody td { padding: .75rem 1rem; vertical-align: middle; color: var(--ink-mid); line-height: 1.5; }
.checklist-table tbody td:first-child { font-weight: 700; color: var(--violet); text-align: center; font-size: .8rem; }
.checklist-table tbody td:nth-child(3),
.checklist-table tbody td:nth-child(4) { text-align: center; }

/* Radio Ya/Tidak styled */
.radio-ya, .radio-tidak {
    width: 18px; height: 18px; cursor: pointer; accent-color: var(--violet);
}
.radio-ya   { accent-color: #16a34a; }
.radio-tidak { accent-color: #dc2626; }

/* Summary checklist */
.checklist-summary {
    display: flex; align-items: center; justify-content: space-between;
    background: #f5f3ff; border: 1px solid #ddd6fe;
    border-radius: var(--radius-md); padding: 1rem 1.25rem;
    margin-top: 1rem; flex-wrap: wrap; gap: .75rem;
}
.checklist-score-auto {
    font-size: .82rem; color: var(--violet-dark);
}
.checklist-score-auto strong { font-size: 1.1rem; color: var(--violet); }

/* Indikator read-only untuk siswa */
.indikator-row {
    display: flex; align-items: flex-start; gap: .75rem;
    padding: .75rem 1rem; border-radius: var(--radius-md);
    border: 1px solid var(--border); background: var(--card);
    margin-bottom: .4rem;
}
.indikator-row:nth-child(even) { background: #faf5ff; }
.indikator-num { font-size: .72rem; font-weight: 800; color: var(--ink-soft); min-width: 22px; margin-top: 2px; }
.indikator-text { flex: 1; font-size: .83rem; color: var(--ink-mid); line-height: 1.5; }
.indikator-badge {
    flex-shrink: 0; font-size: .68rem; font-weight: 700;
    padding: 2px 10px; border-radius: var(--radius-pill);
}
.badge-ya    { background: var(--green-light); color: var(--green-dark); }
.badge-tidak { background: #fee2e2; color: #991b1b; }
.badge-belum { background: #f1f5f9; color: var(--ink-soft); }
.indikator-catatan { font-size: .72rem; color: var(--ink-soft); font-style: italic; margin-top: 2px; }

@media(max-width:640px) {
    .hero { padding: 2rem 1.5rem; }
    .hero h1 { font-size: 1.75rem; }
    .stats-row { grid-template-columns: 1fr; }
    .card-glass { padding: 1.25rem; }
}
</style>

@php
$role = auth()->user()->role ?? 'siswa';

$indikatorList = [
    1  => 'Peserta didik membuat Google Form dengan minimal 8 pertanyaan.',
    2  => 'Variasi jenis pertanyaan mencakup Short Answer, Multiple Choice, Checkboxes, dan Linear Scale.',
    3  => 'Google Form disebarkan ke minimal 10 responden dan respons berhasil dikumpulkan.',
    4  => 'Backup dataset dibuat sebelum data cleaning dilakukan.',
    5  => 'Seluruh jenis masalah data (duplikat, missing value, format tidak konsisten) berhasil diidentifikasi.',
    6  => 'Data cleaning dilakukan dengan teknik yang tepat untuk setiap jenis masalah.',
    7  => 'Minimal 5 rumus Spreadsheet digunakan dengan benar.',
    8  => 'Sorting dan filtering diterapkan dengan tepat sesuai tujuan analisis.',
    9  => 'Minimal 2 grafik yang berbeda jenis dibuat dengan tepat dan tidak bias.',
    10 => 'Grafik memiliki judul, label sumbu, dan legenda yang jelas.',
    11 => 'Interpretasi menggunakan kerangka 3 langkah dilengkapi angka spesifik.',
    12 => 'Laporan mini memiliki komponen lengkap dan terstruktur.',
    13 => 'Presentasi disampaikan dengan percaya diri dan berbasis data.',
    14 => 'Peserta didik mampu menjawab pertanyaan audiens dengan tepat.',
];
@endphp

<div class="ori-wrap">

    @if(session('success'))
    <div class="flash-alert">
        <i class="fas fa-check-circle"></i>
        <span><strong>Berhasil!</strong> {{ session('success') }}</span>
        <button onclick="this.parentElement.remove()">×</button>
    </div>
    @endif

    {{-- ══ TAMPILAN GURU ══ --}}
    @if($role == 'guru' || $role == 'admin')

    <div class="mb-4">
        <div class="breadcrumb-pill">
            <a href="{{ route('pbl.index') }}"><i class="fas fa-map me-1"></i>Sintaks PBL</a>
            <span class="sep">/</span>
            <span class="current">Sintaks 5 · Evaluasi & Refleksi</span>
        </div>
    </div>

    <div class="hero teacher">
        <div class="hero-bg-shapes"><span></span><span></span><span></span></div>
        <div class="hero-tag"><i class="fas fa-circle-dot" style="font-size:.6rem;"></i> Sintaks PBL 5 dari 5</div>
        <h1>Evaluasi &amp;<br>Penilaian Akhir</h1>
        <p>Pilih kelompok, isi checklist 14 indikator, berikan skor dan umpan balik setelah presentasi selesai.</p>
        <div class="hero-meta">
            <div class="hero-chip"><i class="fas fa-chalkboard-teacher"></i> Panel Guru</div>
            <div class="hero-chip"><i class="fas fa-layer-group"></i> Semua Kelompok</div>
            <div class="hero-chip"><i class="fas fa-clock"></i> Pertemuan 3 · Penutup</div>
        </div>
    </div>

    <div class="stats-row">
        <div class="stat-card total"><div class="stat-label">Total Kelompok</div><div class="stat-val">{{ $groups->count() }}</div></div>
        <div class="stat-card done"><div class="stat-label">Sudah Dinilai</div>
            <div class="stat-val">
                {{ $groups->filter(function($g) {
                    $e = DB::table('pbl_progress')->where('tahapan','evaluasi')->where('id_kelompok',$g->id_kelompok)->first();
                    return $e && $e->score;
                })->count() }}
            </div>
        </div>
        <div class="stat-card undone"><div class="stat-label">Belum Dinilai</div>
            <div class="stat-val">
                {{ $groups->filter(function($g) {
                    $e = DB::table('pbl_progress')->where('tahapan','evaluasi')->where('id_kelompok',$g->id_kelompok)->first();
                    return !$e || !$e->score;
                })->count() }}
            </div>
        </div>
    </div>

    {{-- Ringkasan status --}}
    <div class="card-glass">
        <div class="card-section-label">
            <div class="icon-wrap icon-violet"><i class="fas fa-clipboard-list"></i></div>
            <div><h4>Status Penilaian per Kelompok</h4><small>Pilih kelompok di bawah untuk membuka form checklist penilaian</small></div>
        </div>
        <div class="table-wrap">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th style="width:40px;">#</th>
                        <th>Kelompok</th>
                        <th>Presentasi</th>
                        <th>Refleksi</th>
                        <th>Skor</th>
                        <th>Checklist</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($groups as $i => $group)
                    @php
                        $evalData = DB::table('pbl_progress')
                            ->where('tahapan','evaluasi')
                            ->where('id_kelompok', $group->id_kelompok)
                            ->first();
                        $yaCount = 0;
                        for($x = 0; $x <= 13; $x++) {
                            if(($evalData->{"indikator_{$x}"} ?? '') === 'ya') $yaCount++;
                        }
                    @endphp
                    <tr>
                        <td style="text-align:center;color:var(--ink-soft);font-size:.8rem;">{{ $i+1 }}</td>
                        <td><span style="font-weight:700;color:var(--violet-dark);">{{ $group->nama_kelompok }}</span></td>
                        <td>
                            @if($evalData && $evalData->file_url)
                                <span class="badge-pill badge-success"><i class="fas fa-check" style="font-size:.62rem;"></i> Ada</span>
                            @else
                                <span class="badge-pill badge-slate"><i class="fas fa-minus" style="font-size:.62rem;"></i> Belum</span>
                            @endif
                        </td>
                        <td>
                            @if($evalData && $evalData->refleksi_1)
                                <span class="badge-pill badge-success"><i class="fas fa-check" style="font-size:.62rem;"></i> Terisi</span>
                            @else
                                <span class="badge-pill badge-slate"><i class="fas fa-minus" style="font-size:.62rem;"></i> Kosong</span>
                            @endif
                        </td>
                        <td>
                            @if($evalData && $evalData->score)
                                <span style="font-weight:800;color:var(--violet);font-size:1.05rem;">{{ $evalData->score }}</span>
                                <span style="color:var(--ink-soft);font-size:.75rem;">/100</span>
                            @else
                                <span style="color:var(--ink-soft);font-size:.82rem;font-style:italic;">–</span>
                            @endif
                        </td>
                        <td>
                            @if($yaCount > 0)
                                <span class="badge-pill badge-success">{{ $yaCount }}/14 ✓</span>
                            @else
                                <span class="badge-pill badge-slate">Belum diisi</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;padding:1.5rem;color:var(--ink-soft);font-style:italic;">
                        <i class="fas fa-inbox me-2"></i>Belum ada kelompok.
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── FORM CHECKLIST + NILAI (dropdown pilih kelompok) ── --}}
    <div class="card-glass">
        <div class="card-section-label">
            <div class="icon-wrap icon-violet"><i class="fas fa-pen-nib"></i></div>
            <div><h4>Form Penilaian Checklist</h4><small>Pilih kelompok terlebih dahulu untuk membuka form</small></div>
        </div>

        {{-- Dropdown pilih kelompok --}}
        <div class="checklist-select-wrap">
            <label><i class="fas fa-users me-1"></i> Pilih Kelompok:</label>
            <select class="select-kelompok" id="selectKelompok" onchange="showChecklist(this.value)">
                <option value="">— Pilih kelompok —</option>
                @foreach($groups as $group)
                <option value="{{ $group->id_kelompok }}">{{ $group->nama_kelompok }}</option>
                @endforeach
            </select>
        </div>

        {{-- Panel per kelompok --}}
        @foreach($groups as $group)
        @php
            $evalData = DB::table('pbl_progress')
                ->where('tahapan','evaluasi')
                ->where('id_kelompok', $group->id_kelompok)
                ->first();

            $anggotaIds = DB::table('anggota_kelompok')
                ->where('id_kelompok', $group->id_kelompok)
                ->pluck('id_siswa');

            $refleksiSiswa = DB::table('pbl_progress')
                ->where('tahapan','evaluasi')
                ->whereIn('id_user', $anggotaIds)
                ->whereNotNull('refleksi_1')
                ->first();
        @endphp

        <div class="checklist-panel" id="panel-{{ $group->id_kelompok }}">
            <form action="{{ url('/pbl/evaluasi/nilai') }}" method="POST">
                @csrf
                <input type="hidden" name="id_kelompok" value="{{ $group->id_kelompok }}">

                {{-- File presentasi --}}
                @if($evalData && $evalData->file_url)
                <div class="info-alert-green" style="margin-bottom:1rem;">
                    <i class="fas fa-file-pdf" style="flex-shrink:0;margin-top:1px;"></i>
                    <div>
                        File presentasi sudah diupload.
                        <a href="{{ Storage::url($evalData->file_url) }}" target="_blank"
                        style="font-weight:700;color:var(--green-dark);margin-left:.5rem;">
                            <i class="fas fa-eye me-1"></i>Lihat File
                        </a>
                    </div>
                </div>
                @endif

                {{-- Refleksi siswa --}}
                @if($refleksiSiswa)
                <div style="background:#faf5ff;border:1px solid #ddd6fe;border-radius:var(--radius-md);
                            padding:1rem;margin-bottom:1.25rem;">
                    <p style="font-size:.78rem;font-weight:700;color:var(--violet-dark);margin-bottom:.6rem;">
                        <i class="fas fa-comment me-1"></i>Refleksi Siswa:
                    </p>
                    <p style="font-size:.82rem;color:var(--ink-mid);margin-bottom:.4rem;">
                        <strong>Yang dipelajari:</strong> {{ $refleksiSiswa->refleksi_1 }}
                    </p>
                    <p style="font-size:.82rem;color:var(--ink-mid);margin:0;">
                        <strong>Yang terasa sulit:</strong> {{ $refleksiSiswa->refleksi_2 }}
                    </p>
                </div>
                @endif

                {{-- ── Checklist 14 Indikator ── --}}
                <p style="font-size:.82rem;font-weight:700;color:var(--ink);margin-bottom:.75rem;">
                    <i class="fas fa-list-check me-1" style="color:var(--violet);"></i>
                    Checklist Penilaian Keterampilan Praktik — Bagian F
                </p>

                <div class="table-wrap" style="margin-bottom:1.25rem;">
                    <table class="checklist-table">
                        <thead>
                            <tr>
                                <th style="text-align:center;width:36px;">No</th>
                                <th>Indikator Keterampilan</th>
                                <th style="text-align:center;width:65px;">Ya ✓</th>
                                <th style="text-align:center;width:65px;">Tidak ✗</th>
                                <th style="width:200px;">Catatan Guru</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($indikatorList as $idx => $item)
                            @php
                                $col      = $idx - 1;
                                $nilaiKol = "indikator_{$col}";
                                $catatKol = "catatan_{$col}";
                                $savedVal = $evalData ? ($evalData->{$nilaiKol} ?? null) : null;
                                $savedCat = $evalData ? ($evalData->{$catatKol} ?? '') : '';
                            @endphp
                            <tr>
                                <td style="text-align:center;font-weight:700;color:var(--violet);">
                                    {{ $idx }}
                                </td>
                                <td>{{ $item }}</td>

                                {{-- Radio Ya --}}
                                <td style="text-align:center;">
                                    <input type="radio"
                                        class="radio-ya"
                                        name="{{ $nilaiKol }}"
                                        value="ya"
                                        {{ $savedVal === 'ya' ? 'checked' : '' }}>
                                </td>

                                {{-- Radio Tidak --}}
                                <td style="text-align:center;">
                                    <input type="radio"
                                        class="radio-tidak"
                                        name="{{ $nilaiKol }}"
                                        value="tidak"
                                        {{ $savedVal === 'tidak' ? 'checked' : '' }}>
                                </td>

                                {{-- Catatan per indikator --}}
                                <td>
                                    <input type="text"
                                        name="{{ $catatKol }}"
                                        class="input-url"
                                        style="padding:.4rem .65rem;font-size:.78rem;"
                                        placeholder="Catatan opsional..."
                                        value="{{ $savedCat }}">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- ── Skor & Umpan Balik ── --}}
                <div style="display:grid;grid-template-columns:auto 1fr;gap:1rem;
                            align-items:start;margin-bottom:1rem;">
                    <div>
                        <label class="input-label">Skor Akhir (0–100)</label>
                        <input type="number"
                            name="score"
                            value="{{ $evalData->score ?? '' }}"
                            style="width:110px;padding:.65rem .85rem;border:2px solid var(--violet);
                                    border-radius:var(--radius-pill);font-family:'Poppins',sans-serif;
                                    font-weight:800;font-size:1.1rem;text-align:center;
                                    outline:none;color:var(--violet);"
                            placeholder="0-100" min="0" max="100" required>
                    </div>
                    <div>
                        <label class="input-label">
                            <i class="fas fa-comment-dots me-1" style="color:var(--violet);"></i>
                            Catatan Umpan Balik
                        </label>
                        <textarea name="catatan_guru"
                                class="input-url"
                                rows="3"
                                style="resize:vertical;"
                                placeholder="Tuliskan umpan balik konstruktif untuk kelompok ini...">{{ $evalData->catatan_guru ?? '' }}</textarea>
                    </div>
                </div>

                <button type="submit" class="btn-submit-violet" style="width:100%;justify-content:center;">
                    <i class="fas fa-check-double"></i> Simpan Penilaian — {{ $group->nama_kelompok }}
                </button>

            </form>
        </div>
        @endforeach
    </div>

    {{-- ══ TAMPILAN SISWA ══ --}}
    @else

    <div class="mb-4">
        <div class="breadcrumb-pill">
            <a href="{{ route('pbl.index') }}"><i class="fas fa-map me-1"></i>PBL</a>
            <span class="sep">/</span>
            <a href="{{ route('pbl.penyajian') }}">Sintaks 4</a>
            <span class="sep">/</span>
            <span class="current">Sintaks 5 · Evaluasi & Refleksi</span>
        </div>
    </div>

    <div class="hero student">
        <div class="hero-bg-shapes"><span></span><span></span><span></span></div>
        <div class="hero-tag"><i class="fas fa-circle-dot" style="font-size:.6rem;"></i> Sintaks PBL 5 dari 5 — Penutup</div>
        <h1>Evaluasi &amp;<br>Refleksi</h1>
        <p>Presentasikan hasil karyamu, refleksikan pengalaman belajar, dan lihat penilaian dari guru.</p>
        <div class="hero-meta">
            <div class="hero-chip"><i class="fas fa-clock"></i> Pertemuan 3 · Penutup</div>
            <div class="hero-chip"><i class="fas fa-users"></i> Kerja Kelompok</div>
            @if(isset($myProgress) && $myProgress && $myProgress->file_url)
            <div class="progress-dot dot-active"><span class="dot-dot"></span> Presentasi Sudah Dikumpulkan</div>
            @endif
        </div>
    </div>

    <div class="ori-tabs" id="oriTabs">
        <button class="ori-tab-btn active" onclick="switchTab('presentasi', this)">
            <i class="fas fa-file-powerpoint"></i> Presentasi
            @if(isset($myProgress) && $myProgress && $myProgress->file_url)
                <span class="tab-badge"><i class="fas fa-check"></i></span>
            @else
                <span class="tab-badge">!</span>
            @endif
        </button>
        <button class="ori-tab-btn" onclick="switchTab('refleksi', this)">
            <i class="fas fa-sync-alt"></i> Refleksi
            @if(isset($myProgress) && $myProgress && $myProgress->refleksi_1)
                <span class="tab-badge"><i class="fas fa-check"></i></span>
            @else
                <span class="tab-badge">!</span>
            @endif
        </button>
        <button class="ori-tab-btn" onclick="switchTab('penilaian', this)">
            <i class="fas fa-star"></i> Penilaian Guru
        </button>
    </div>

    <form action="{{ url('/pbl/evaluasi/store') }}" method="POST" enctype="multipart/form-data" id="evalForm">
    @csrf

    {{-- Tab 1: Presentasi --}}
    <div class="ori-tab-pane active" id="pane-presentasi">
        <div class="card-glass">
            <div class="card-section-label">
                <div class="icon-wrap icon-violet"><i class="fas fa-file-powerpoint"></i></div>
                <div><h4>Upload File Presentasi</h4><small>Upload slide atau PDF laporan mini kelompokmu</small></div>
            </div>
            <div class="info-alert-violet">
                <i class="fas fa-circle-info" style="flex-shrink:0;margin-top:1px;"></i>
                <div>Upload file presentasi (PDF atau PPT/PPTX) sebelum sesi presentasi dimulai. Pastikan file sudah final.</div>
            </div>
            @if(isset($myProgress) && $myProgress && $myProgress->file_url)
            <div class="info-alert-green">
                <i class="fas fa-circle-check" style="flex-shrink:0;"></i>
                <div>
                    File sudah terupload.
                    <a href="{{ Storage::url($myProgress->file_url) }}" target="_blank" style="font-weight:700;color:var(--green-dark);margin-left:.5rem;">
                        <i class="fas fa-eye me-1"></i>Lihat File
                    </a>
                </div>
            </div>
            @endif
            <label class="upload-slot" for="file_presentasi">
                <i class="fas fa-cloud-upload-alt" style="font-size:2rem;color:var(--violet);margin-bottom:.5rem;display:block;"></i>
                <div style="font-weight:700;color:var(--violet);margin-bottom:.25rem;">Klik untuk upload file</div>
                <div style="font-size:.78rem;color:var(--ink-soft);">PDF atau PPT/PPTX · Maks. 10MB</div>
                <input type="file" id="file_presentasi" name="file_presentasi" style="display:none;" accept=".pdf,.ppt,.pptx" onchange="showFileName(this)">
            </label>
            <div id="fileNameDisplay" style="margin-top:.6rem;font-size:.8rem;color:var(--violet);font-weight:600;display:none;">
                <i class="fas fa-file me-1"></i><span id="fileNameText"></span>
            </div>
            <div class="nav-actions">
                <a href="{{ route('pbl.penyajian') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Sintaks 4</a>
                <button type="button" class="btn-lanjut" onclick="switchTab('refleksi', document.querySelectorAll('.ori-tab-btn')[1])">
                    Lanjut ke Refleksi <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- Tab 2: Refleksi --}}
    <div class="ori-tab-pane" id="pane-refleksi">
        <div class="card-glass">
            <div class="card-section-label">
                <div class="icon-wrap icon-violet"><i class="fas fa-sync-alt"></i></div>
                <div><h4>Refleksi Kelompok</h4><small>Jawab 2 pertanyaan refleksi dengan jujur setelah presentasi selesai</small></div>
            </div>
            <div class="info-alert-yellow">
                <i class="fas fa-triangle-exclamation" style="flex-shrink:0;margin-top:1px;"></i>
                <div>Jawab dengan jujur berdasarkan pengalaman nyata kelompokmu selama mengerjakan proyek ini.</div>
            </div>
            <div class="refleksi-item">
                <div class="refleksi-q">
                    <div class="refleksi-icon"><i class="fas fa-star"></i></div>
                    Apa yang kamu pelajari dari proyek analisis data ini?
                </div>
                <textarea name="refleksi_1" class="input-url" rows="4"
                    placeholder="Ceritakan hal paling berkesan yang kamu pelajari...">{{ old('refleksi_1', $myProgress->refleksi_1 ?? '') }}</textarea>
            </div>
            <div class="refleksi-item">
                <div class="refleksi-q">
                    <div class="refleksi-icon"><i class="fas fa-triangle-exclamation"></i></div>
                    Apa yang terasa paling sulit selama mengerjakan proyek ini?
                </div>
                <textarea name="refleksi_2" class="input-url" rows="4"
                    placeholder="Jelaskan tantangan yang dihadapi...">{{ old('refleksi_2', $myProgress->refleksi_2 ?? '') }}</textarea>
            </div>
            <div class="nav-actions">
                <button type="button" class="btn-back" onclick="switchTab('presentasi', document.querySelectorAll('.ori-tab-btn')[0])">
                    <i class="fas fa-arrow-left"></i> Kembali
                </button>
                <button type="submit" class="btn-submit-violet">
                    <i class="fas fa-save"></i> Simpan & Selesai
                </button>
            </div>
        </div>
    </div>

    </form>

    {{-- Tab 3: Penilaian Guru (read-only) --}}
    <div class="ori-tab-pane" id="pane-penilaian">
        <div class="card-glass">
            <div class="card-section-label">
                <div class="icon-wrap icon-green"><i class="fas fa-star"></i></div>
                <div><h4>Penilaian dari Guru</h4><small>Skor, checklist indikator, dan umpan balik dari guru</small></div>
            </div>

            @php
                $nilaiGuru = isset($myProgress) ? DB::table('pbl_progress')
                    ->where('id_user', auth()->user()->id_user)
                    ->whereNotNull('score')
                    ->first() : null;
                // Coba ambil dari tahapan evaluasi kelompok
                if (!$nilaiGuru && isset($myGroup)) {
                    $anggotaIds = DB::table('anggota_kelompok')->where('id_kelompok', $myGroup->id_kelompok)->pluck('id_siswa');
                    $nilaiGuru = DB::table('pbl_progress')
                        ->whereIn('id_user', $anggotaIds)
                        ->where('tahapan', 'evaluasi')
                        ->whereNotNull('score')
                        ->first();
                }
            @endphp

            @if($nilaiGuru && $nilaiGuru->score)

                {{-- Skor --}}
                <div class="score-display" style="margin-bottom:1.25rem;">
                    <div>
                        <div style="font-weight:700;color:#15803d;font-size:1.1rem;">Skor Akhir Proyekmu</div>
                        <div style="font-size:.8rem;color:#64748b;margin-top:4px;">Berdasarkan evaluasi seluruh proses Sintaks 1–5</div>
                    </div>
                    <div class="score-circle" style="background:#22c55e;color:#fff;box-shadow:0 4px 12px rgba(34,197,94,.3);">
                        {{ $nilaiGuru->score }}
                    </div>
                </div>

                {{-- Checklist Indikator --}}
                <p style="font-size:.82rem;font-weight:700;color:var(--ink);margin-bottom:.75rem;">
                    <i class="fas fa-list-check me-1" style="color:var(--violet);"></i>
                    Checklist Penilaian Keterampilan — Bagian F
                </p>
                @php $yaTotal = 0; @endphp
                @foreach($indikatorList as $idx => $item)
                @php
                    $colIdx   = $idx - 1;
                    $nilaiInd = $nilaiGuru->{"indikator_{$colIdx}"} ?? null;
                    $catatanInd = $nilaiGuru->{"catatan_{$colIdx}"} ?? null;
                    if ($nilaiInd === 'ya') $yaTotal++;
                @endphp
                <div class="indikator-row">
                    <div class="indikator-num">{{ $idx }}</div>
                    <div class="indikator-text">
                        {{ $item }}
                        @if($catatanInd)
                        <div class="indikator-catatan"><i class="fas fa-comment me-1"></i>{{ $catatanInd }}</div>
                        @endif
                    </div>
                    @if($nilaiInd === 'ya')
                        <span class="indikator-badge badge-ya"><i class="fas fa-check"></i> Ya</span>
                    @elseif($nilaiInd === 'tidak')
                        <span class="indikator-badge badge-tidak"><i class="fas fa-times"></i> Tidak</span>
                    @else
                        <span class="indikator-badge badge-belum">–</span>
                    @endif
                </div>
                @endforeach

                <div style="text-align:right;margin-top:.75rem;font-size:.82rem;color:var(--violet-dark);font-weight:600;">
                    Total indikator terpenuhi: <strong>{{ $yaTotal }} / 14</strong>
                </div>

                {{-- Catatan Guru --}}
                @if($nilaiGuru->catatan_guru)
                <div style="margin-top:1.25rem;padding:1.25rem;background:#fff;border-left:4px solid #22c55e;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,.05);">
                    <small style="font-weight:800;color:#1e293b;letter-spacing:.5px;display:block;margin-bottom:8px;">
                        <i class="fas fa-comment-dots me-1"></i> CATATAN GURU:
                    </small>
                    <p style="font-size:.9rem;color:#475569;line-height:1.6;font-style:italic;margin:0;">"{{ $nilaiGuru->catatan_guru }}"</p>
                </div>
                @endif

                <div style="margin-top:1.5rem;text-align:center;">
                    <a href="{{ route('pbl.index') }}" class="btn-back"><i class="fas fa-house"></i> Kembali ke Dashboard PBL</a>
                </div>

            @else
                <div style="text-align:center;padding:3.5rem 1rem;">
                    <div style="width:72px;height:72px;background:#f1f5f9;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;">
                        <i class="fas fa-hourglass-half" style="font-size:2rem;color:#94a3b8;"></i>
                    </div>
                    <h5 style="color:#1e293b;font-weight:700;margin-bottom:.5rem;">Penilaian Belum Tersedia</h5>
                    <p style="color:#64748b;font-size:.88rem;max-width:320px;margin:0 auto;line-height:1.6;">
                        Guru akan mengisi skor dan checklist indikator setelah sesi presentasi kelompokmu selesai.
                    </p>
                </div>
            @endif
        </div>
    </div>

    @endif

</div>

<script>
function switchTab(paneId, element) {
    document.querySelectorAll('.ori-tab-pane').forEach(p => {
        p.style.display = 'none';
        p.classList.remove('active');
    });
    var target = document.getElementById('pane-' + paneId);
    if (target) { target.style.display = 'block'; target.classList.add('active'); }
    document.querySelectorAll('.ori-tab-btn').forEach(b => b.classList.remove('active'));
    if (element) element.classList.add('active');
    var tabs = document.getElementById('oriTabs');
    if (tabs) window.scrollTo({ top: tabs.offsetTop - 80, behavior: 'smooth' });
}

function showChecklist(idKelompok) {
    document.querySelectorAll('.checklist-panel').forEach(p => p.classList.remove('active'));
    if (idKelompok) {
        var panel = document.getElementById('panel-' + idKelompok);
        if (panel) panel.classList.add('active');
    }
}

function showFileName(input) {
    var display = document.getElementById('fileNameDisplay');
    var text    = document.getElementById('fileNameText');
    if (input.files && input.files[0]) {
        display.style.display = 'block';
        text.innerText = input.files[0].name;
    }
}

@if(session('success'))
window.addEventListener('DOMContentLoaded', function() {
    @php
        $hasFile  = (isset($myProgress) && $myProgress && $myProgress->file_url)   ? 'true' : 'false';
        $hasRefle = (isset($myProgress) && $myProgress && $myProgress->refleksi_1) ? 'true' : 'false';
    @endphp
    if ({{ $hasRefle }}) {
        switchTab('penilaian', document.querySelectorAll('.ori-tab-btn')[2]);
    } else if ({{ $hasFile }}) {
        switchTab('refleksi', document.querySelectorAll('.ori-tab-btn')[1]);
    }
});
@endif
</script>

@endsection