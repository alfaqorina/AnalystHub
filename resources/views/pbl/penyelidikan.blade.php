@extends('layouts.app')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
    --brand:#4f46e5; --brand-dark:#3730a3; --brand-light:#eef2ff;
    --blue:#1d4ed8; --blue-light:#dbeafe; --blue-dark:#1e3a8a;
    --green:#059669; --green-light:#d1fae5; --green-dark:#065f46;
    --accent:#f59e0b; --accent-light:#fef3c7;
    --success:#10b981; --danger:#ef4444;
    --ink:#0f172a; --ink-mid:#475569; --ink-soft:#94a3b8;
    --surface:#f8fafc; --card:#ffffff; --border:#e2e8f0;
    --teacher-bg:#0f172a; --teacher-mid:#1e293b;
    --radius-xl:28px; --radius-lg:20px; --radius-md:14px; --radius-sm:10px; --radius-pill:999px;
    --shadow-sm:0 1px 3px rgba(0,0,0,.06); --shadow-md:0 4px 16px rgba(0,0,0,.08);
    --shadow-lg:0 12px 40px rgba(0,0,0,.10); --shadow-blue:0 8px 32px rgba(29,78,216,.22);
}
body { background:var(--surface); font-family:'Poppins',sans-serif; color:var(--ink); min-height:100vh; }
.ori-wrap { max-width:1080px; margin:0 auto; padding:2.5rem 1.5rem 5rem; }

.breadcrumb-pill { display:inline-flex; align-items:center; gap:.5rem; background:var(--card); border:1px solid var(--border); border-radius:var(--radius-pill); padding:7px 18px; font-size:.82rem; color:var(--ink-mid); box-shadow:var(--shadow-sm); }
.breadcrumb-pill a { color:var(--ink-mid); text-decoration:none; }
.breadcrumb-pill a:hover { color:var(--blue); }
.breadcrumb-pill .sep { color:var(--ink-soft); }
.breadcrumb-pill .current { color:var(--blue); font-weight:600; }

.hero { position:relative; overflow:hidden; border-radius:var(--radius-xl); padding:3.5rem; margin:1.5rem 0 2.5rem; color:#fff; }
.hero.student { background:linear-gradient(135deg,#1e3a8a 0%,#1d4ed8 60%,#3b82f6 100%); }
.hero.teacher { background:linear-gradient(135deg,var(--teacher-bg) 0%,var(--teacher-mid) 100%); }
.hero-bg-shapes { position:absolute; inset:0; pointer-events:none; overflow:hidden; }
.hero-bg-shapes span { position:absolute; border-radius:50%; background:rgba(255,255,255,.06); }
.hero-bg-shapes span:nth-child(1) { width:320px; height:320px; right:-60px; top:-80px; }
.hero-bg-shapes span:nth-child(2) { width:180px; height:180px; right:160px; bottom:-60px; background:rgba(255,255,255,.04); }
.hero-bg-shapes span:nth-child(3) { width:80px; height:80px; right:80px; top:40px; background:rgba(255,255,255,.08); }
.hero-tag { display:inline-flex; align-items:center; gap:.5rem; background:rgba(255,255,255,.15); backdrop-filter:blur(8px); border:1px solid rgba(255,255,255,.25); border-radius:var(--radius-pill); padding:5px 14px; font-size:.78rem; font-weight:600; letter-spacing:.8px; text-transform:uppercase; margin-bottom:1.25rem; }
.hero h1 { font-size:clamp(2rem,5vw,3.2rem); font-weight:800; line-height:1.1; letter-spacing:-1.5px; margin-bottom:.75rem; }
.hero p { font-size:1.05rem; font-weight:300; color:rgba(255,255,255,.72); max-width:560px; line-height:1.65; }
.hero-meta { display:flex; flex-wrap:wrap; gap:.75rem; margin-top:2rem; }
.hero-chip { display:inline-flex; align-items:center; gap:.4rem; background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.2); border-radius:var(--radius-pill); padding:5px 14px; font-size:.82rem; font-weight:500; }

.s3-tabs { display:flex; gap:4px; background:var(--card); border:1px solid var(--border); border-radius:var(--radius-xl); padding:6px; box-shadow:var(--shadow-sm); margin-bottom:1.5rem; overflow-x:auto; scrollbar-width:none; }
.s3-tabs::-webkit-scrollbar { display:none; }
.s3-tab-btn { display:inline-flex; align-items:center; gap:.45rem; border-radius:var(--radius-lg); color:var(--ink-mid); font-weight:600; font-size:.83rem; padding:10px 18px; border:none; background:transparent; cursor:pointer; transition:.2s; white-space:nowrap; font-family:'Poppins',sans-serif; flex-shrink:0; }
.s3-tab-btn:hover { background:var(--surface); color:var(--blue); }
.s3-tab-btn.active { background:linear-gradient(135deg,#1e3a8a 0%,#1d4ed8 100%); color:#fff; box-shadow:var(--shadow-blue); }
.tab-num { display:inline-flex; align-items:center; justify-content:center; width:20px; height:20px; border-radius:50%; font-size:.68rem; font-weight:800; background:rgba(255,255,255,.25); }
.s3-tab-btn:not(.active) .tab-num { background:var(--border); color:var(--ink-soft); }

.s3-pane { display:none; animation:fadeUp .28s ease; }
.s3-pane.active { display:block; }
@keyframes fadeUp { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }

.card-glass { background:var(--card); border:1px solid var(--border); border-radius:var(--radius-xl); box-shadow:var(--shadow-md); padding:2rem 2.25rem; margin-bottom:1.5rem; transition:box-shadow .25s; }
.card-glass:hover { box-shadow:var(--shadow-lg); }
.card-section-label { display:flex; align-items:center; gap:.75rem; margin-bottom:1.5rem; }
.card-section-label .icon-wrap { width:44px; height:44px; border-radius:var(--radius-md); display:flex; align-items:center; justify-content:center; font-size:1.15rem; flex-shrink:0; }
.icon-blue   { background:var(--blue-light);   color:var(--blue-dark); }
.icon-green  { background:var(--green-light);  color:var(--green-dark); }
.icon-python { background:#ecfdf5; color:#065f46; }
.card-section-label h4 { font-size:1.15rem; font-weight:700; color:var(--ink); margin:0; }
.card-section-label small { font-size:.8rem; color:var(--ink-soft); display:block; margin-top:1px; }

.table-wrap { border-radius:var(--radius-lg); overflow:hidden; border:1px solid var(--border); }
.table-custom { width:100%; border-collapse:collapse; }
.table-custom thead tr { background:linear-gradient(135deg,#1e3a8a,#1d4ed8); }
.table-custom thead th { padding:.9rem 1rem; color:#fff; font-family:'Poppins',sans-serif; font-size:.8rem; font-weight:700; letter-spacing:.5px; text-transform:uppercase; text-align:left; }
.table-custom tbody tr { border-bottom:1px solid var(--border); background:var(--card); transition:background .15s; }
.table-custom tbody tr:last-child { border-bottom:none; }
.table-custom tbody tr:hover { background:#eff6ff; }
.table-custom tbody td { padding:.9rem 1rem; font-size:.88rem; color:var(--ink-mid); vertical-align:middle; }
.table-custom tbody td:first-child { font-weight:700; color:var(--blue-dark); text-align:center; }

.input-url { width:100%; padding:.875rem 1.1rem; font-size:.95rem; border:1.5px solid var(--border); border-radius:var(--radius-md); background:var(--card); color:var(--ink); outline:none; transition:.2s; font-family:'Poppins',sans-serif; }
.input-url:focus { border-color:var(--blue); box-shadow:0 0 0 3px rgba(29,78,216,.12); }
.input-url::placeholder { color:var(--ink-soft); }
.step-form-wrap { background:#eff6ff; border:2px dashed rgba(29,78,216,.25); border-radius:var(--radius-lg); padding:1.75rem; transition:border-color .2s; }
.step-form-wrap:focus-within { border-color:var(--blue); }

.python-task-card { background:var(--card); border:1px solid var(--border); border-radius:var(--radius-lg); overflow:hidden; transition:box-shadow .2s; }
.python-task-card:hover { box-shadow:var(--shadow-md); }
.python-task-header { background:linear-gradient(135deg,#0f172a,#1e293b); color:#fff; padding:14px 20px; display:flex; align-items:center; gap:10px; }
.python-task-body { padding:1.25rem; }
.code-editor { font-family:'Courier New',monospace; background:#0f172a; color:#e2e8f0; border:none; border-radius:var(--radius-md); padding:1rem; font-size:.79rem; width:100%; min-height:300px; resize:vertical; line-height:1.7; }
.code-editor:focus { outline:2px solid var(--blue); outline-offset:2px; }
.code-output { font-family:'Courier New',monospace; background:#1e293b; color:#4ade80; border-radius:var(--radius-sm); padding:.75rem 1rem; font-size:.77rem; min-height:44px; margin-top:.75rem; white-space:pre-wrap; border:1px solid #334155; }
.btn-run { display:inline-flex; align-items:center; gap:.4rem; background:linear-gradient(135deg,#059669,#10b981); color:#fff; border:none; padding:7px 18px; border-radius:var(--radius-pill); font-weight:700; font-size:.8rem; cursor:pointer; transition:.2s; font-family:'Poppins',sans-serif; }
.btn-run:hover { transform:translateY(-1px); box-shadow:0 4px 12px rgba(5,150,105,.35); }

.btn-submit-blue { display:inline-flex; align-items:center; gap:.6rem; background:linear-gradient(135deg,#1d4ed8,#3b82f6); color:#fff; border:none; padding:.875rem 2rem; border-radius:var(--radius-pill); font-weight:700; font-size:.95rem; font-family:'Poppins',sans-serif; box-shadow:var(--shadow-blue); cursor:pointer; transition:.2s; }
.btn-submit-blue:hover { transform:translateY(-2px); box-shadow:0 12px 32px rgba(29,78,216,.3); color:#fff; }
.btn-back { display:inline-flex; align-items:center; gap:.6rem; border:2px solid var(--border); color:var(--ink-mid); background:var(--card); padding:.8rem 1.75rem; border-radius:var(--radius-pill); font-weight:600; font-size:.9rem; text-decoration:none; transition:.2s; cursor:pointer; font-family:'Poppins',sans-serif; }
.btn-back:hover { border-color:var(--ink-mid); color:var(--ink); }

.info-alert { background:#eff6ff; border:1px solid var(--blue-light); border-radius:var(--radius-md); padding:.85rem 1.1rem; font-size:.86rem; color:var(--blue-dark); display:flex; align-items:flex-start; gap:.6rem; margin-bottom:1.25rem; }
.info-alert-green { background:#f0fdf4; border:1px solid var(--green-light); border-radius:var(--radius-md); padding:.85rem 1.1rem; font-size:.86rem; color:var(--green-dark); display:flex; align-items:flex-start; gap:.6rem; margin-bottom:1.25rem; }
.info-alert-yellow { background:var(--accent-light); border:1px solid #fde68a; border-radius:var(--radius-md); padding:.85rem 1.1rem; font-size:.86rem; color:#92400e; display:flex; align-items:flex-start; gap:.6rem; margin-bottom:1.25rem; }
.flash-alert { display:flex; align-items:center; gap:.75rem; background:var(--green-light); border:1px solid #6ee7b7; border-radius:var(--radius-md); padding:.9rem 1.1rem; margin-bottom:1.5rem; font-size:.9rem; color:var(--green-dark); font-weight:500; }
.flash-alert button { margin-left:auto; background:none; border:none; cursor:pointer; color:var(--green-dark); font-size:1rem; opacity:.6; }

.stats-row { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:1.5rem; }
.stat-card { background:var(--card); border:1px solid var(--border); border-radius:var(--radius-lg); padding:1.5rem; text-align:center; box-shadow:var(--shadow-sm); }
.stat-card .stat-label { font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.8px; color:var(--ink-soft); margin-bottom:.4rem; }
.stat-card .stat-val { font-size:2.4rem; font-weight:800; line-height:1; }
.stat-card.done { border-bottom:3px solid var(--success); } .stat-card.done .stat-val { color:var(--success); }
.stat-card.undone { border-bottom:3px solid var(--danger); } .stat-card.undone .stat-val { color:var(--danger); }
.badge-pill { display:inline-flex; align-items:center; gap:.3rem; padding:3px 12px; border-radius:var(--radius-pill); font-size:.75rem; font-weight:700; }
.badge-success { background:var(--green-light); color:var(--green-dark); }
.badge-warning { background:var(--accent-light); color:#92400e; }
.badge-slate   { background:#f1f5f9; color:var(--ink-mid); }
.btn-sm-pill { display:inline-flex; align-items:center; gap:.35rem; padding:5px 14px; border-radius:var(--radius-pill); font-size:.8rem; font-weight:600; text-decoration:none; transition:.2s; cursor:pointer; border:none; }
.btn-dark-pill { background:var(--ink); color:#fff; } .btn-dark-pill:hover { background:#1e293b; }
.btn-blue-pill { background:var(--blue-light); color:var(--blue-dark); } .btn-blue-pill:hover { background:#bfdbfe; }

.progress-dot { display:inline-flex; align-items:center; gap:.4rem; padding:5px 14px; border-radius:var(--radius-pill); font-size:.78rem; font-weight:700; }
.dot-active { background:var(--blue-light); color:var(--blue-dark); }
.dot-dot { width:7px; height:7px; border-radius:50%; background:currentColor; animation:blink 1.4s ease-in-out infinite; }
@keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }

/* Indikator simpan otomatis */
.autosave-hint { font-size:.75rem; color:var(--ink-soft); font-style:italic; display:flex; align-items:center; gap:.35rem; }

@media(max-width:640px) {
    .hero { padding:2rem 1.5rem; } .hero h1 { font-size:2rem; }
    .stats-row { grid-template-columns:1fr 1fr; } .card-glass { padding:1.25rem; }
    .s3-tab-btn { font-size:.78rem; padding:9px 13px; }
}
</style>

<div class="ori-wrap">

@if(session('success'))
<div class="flash-alert" role="alert" id="flashMsg">
    <i class="fas fa-check-circle"></i>
    <span><strong>Berhasil!</strong> {{ session('success') }}</span>
    <button onclick="this.parentElement.remove()">×</button>
</div>
@endif

{{-- Breadcrumb --}}
<div class="mb-4">
    <div class="breadcrumb-pill">
        <a href="{{ route('pbl.index') }}"><i class="fas fa-map me-1"></i>PBL</a>
        <span class="sep">/</span>
        <a href="{{ route('pbl.orientasi') }}">Sintaks 1</a>
        <span class="sep">/</span>
        <a href="{{ route('pbl.organisasi') }}">Sintaks 2</a>
        <span class="sep">/</span>
        <span class="current">Sintaks 3 · Penyelidikan</span>
    </div>
</div>

{{-- HERO --}}
@php $isGuru = in_array(Auth::user()->role, ['guru','admin']); @endphp
<div class="hero {{ $isGuru ? 'teacher' : 'student' }}">
    <div class="hero-bg-shapes"><span></span><span></span><span></span></div>
    <div class="hero-tag"><i class="fas fa-circle-dot" style="font-size:.65rem;"></i> Sintaks PBL 3 dari 5</div>
    @if($isGuru)
        <h1>Monitoring<br>Penyelidikan</h1>
        <p>Pantau progres analisis Spreadsheet dan eksplorasi Python dasar tiap kelompok.</p>
        <div class="hero-meta">
            <div class="hero-chip"><i class="fas fa-chalkboard-teacher"></i> Panel Guru</div>
            <div class="hero-chip"><i class="fas fa-layer-group"></i> Semua Kelompok</div>
        </div>
    @else
        <h1>Penyelidikan &amp;<br>Analisis Data</h1>
        <p>Analisis dataset bersih dengan rumus Spreadsheet, eksplorasi Python dasar, lalu kumpulkan hasilnya.</p>
        <div class="hero-meta">
            <div class="hero-chip"><i class="fas fa-clock"></i> Pertemuan 1–2</div>
            <div class="hero-chip"><i class="fas fa-table"></i> Spreadsheet</div>
            <div class="hero-chip"><i class="fab fa-python"></i> Python Dasar</div>
            @if(isset($myProgress) && $myProgress && $myProgress->file_url)
            <div class="progress-dot dot-active"><span class="dot-dot"></span> Progress Tersimpan</div>
            @endif
        </div>
    @endif
</div>

{{-- ══════ GURU ══════ --}}
@if($isGuru)

<div class="info-alert-yellow">
    <i class="fas fa-lightbulb" style="flex-shrink:0;margin-top:1px;"></i>
    <div><strong>Peran Fasilitator:</strong> Pantau progress tiap kelompok, bantu debugging Python jika ada error, ingatkan siswa untuk submit link Spreadsheet setelah analisis selesai.</div>
</div>

<div class="stats-row">
    <div class="stat-card"><div class="stat-label">Total Kelompok</div><div class="stat-val" style="color:var(--ink);">{{ $groups->count() }}</div></div>
    <div class="stat-card done"><div class="stat-label">Sudah Submit</div>
        <div class="stat-val">{{ $groups->filter(function($g) {
            $p = DB::table('pbl_progress')->where('tahapan','penyelidikan')->where('id_kelompok',$g->id_kelompok)->whereNotNull('file_url')->first();
            return $p && $p->file_url;
        })->count() }}</div>
    </div>
    <div class="stat-card undone"><div class="stat-label">Belum Submit</div>
        <div class="stat-val">{{ $groups->filter(function($g) {
            $p = DB::table('pbl_progress')->where('tahapan','penyelidikan')->where('id_kelompok',$g->id_kelompok)->whereNotNull('file_url')->first();
            return !$p || !$p->file_url;
        })->count() }}</div>
    </div>
</div>

<div class="card-glass">
    <div class="card-section-label">
        <div class="icon-wrap icon-blue"><i class="fas fa-list-check"></i></div>
        <div><h4>Progress Kelompok – Sintaks 3</h4><small>Klik Preview untuk melihat detail tiap kelompok</small></div>
    </div>
    <div class="table-wrap">
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th>Kelompok</th>
                    <th>Analisis Spreadsheet</th>
                    <th>Python Dasar</th>
                    <th>Link Spreadsheet</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groups as $i => $group)
                @php
                    $prog = DB::table('pbl_progress')
                        ->where('tahapan','penyelidikan')
                        ->where('id_kelompok', $group->id_kelompok ?? null)
                        ->first();
                @endphp
                <tr>
                    <td style="text-align:center;color:var(--ink-soft);font-size:.82rem;">{{ $i+1 }}</td>
                    <td><span style="font-weight:700;color:var(--blue-dark);">{{ $group->nama_kelompok }}</span></td>
                    <td>
                        @if($prog && !empty($prog->analisis_hasil_1))
                            <span class="badge-pill badge-success"><i class="fas fa-circle-check" style="font-size:.65rem;"></i> Terisi</span>
                        @else
                            <span class="badge-pill badge-warning"><i class="fas fa-clock" style="font-size:.65rem;"></i> Proses</span>
                        @endif
                    </td>
                    <td>
                        @if($prog && !empty($prog->python_kode_1))
                            <span class="badge-pill badge-success"><i class="fas fa-circle-check" style="font-size:.65rem;"></i> Terisi</span>
                        @else
                            <span class="badge-pill badge-slate">Belum</span>
                        @endif
                    </td>
                    <td>
                        @if($prog && $prog->file_url)
                            <a href="{{ $prog->file_url }}" target="_blank" class="btn-sm-pill btn-blue-pill">
                                <i class="fas fa-external-link-alt"></i> Buka
                            </a>
                        @else
                            <span style="color:var(--ink-soft);font-size:.82rem;font-style:italic;">Belum</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('pbl.monitoring.detail', $group->id_kelompok) }}?tahap=penyelidikan"
                           class="btn-sm-pill btn-dark-pill">
                            Preview <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:1.5rem;color:var(--ink-soft);font-style:italic;">
                    <i class="fas fa-inbox me-2"></i>Belum ada kelompok yang memulai.
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ══════ SISWA — 3 TAB dalam 1 FORM ══════ --}}
@else

<div class="info-alert-yellow">
    <i class="fas fa-bell" style="flex-shrink:0;margin-top:1px;"></i>
    <div><strong>Pengingat:</strong> Gunakan dataset yang sudah dibersihkan di Sintaks 2. Isi Tab 1 (analisis) dan Tab 2 (Python), lalu submit link Spreadsheet di Tab 3 untuk menyimpan semua data sekaligus.</div>
</div>

{{-- ── SATU FORM BESAR — semua tab ada di dalamnya ── --}}
<form action="{{ url('/pbl/penyelidikan/store') }}" method="POST" id="formPenyelidikan">
@csrf

{{-- Tab Nav --}}
<div class="s3-tabs" id="s3Tabs">
    <button type="button" class="s3-tab-btn active" id="s3btn0" onclick="switchS3Tab(0,this)">
        <span class="tab-num">1</span>
        <i class="fas fa-table-list"></i> Analisis Spreadsheet
        @if(isset($myProgress) && $myProgress && $myProgress->analisis_hasil_1)
            <span style="background:var(--success);color:#fff;font-size:.62rem;font-weight:800;padding:1px 6px;border-radius:999px;line-height:1.4;">✓</span>
        @endif
    </button>
    <button type="button" class="s3-tab-btn" id="s3btn1" onclick="switchS3Tab(1,this)">
        <span class="tab-num">2</span>
        <i class="fab fa-python"></i> Python Dasar
        @if(isset($myProgress) && $myProgress && $myProgress->python_kode_1)
            <span style="background:var(--success);color:#fff;font-size:.62rem;font-weight:800;padding:1px 6px;border-radius:999px;line-height:1.4;">✓</span>
        @endif
    </button>
    <button type="button" class="s3-tab-btn" id="s3btn2" onclick="switchS3Tab(2,this)">
        <span class="tab-num">3</span>
        <i class="fas fa-save"></i> Kumpulkan
        @if(isset($myProgress) && $myProgress && $myProgress->file_url)
            <span style="background:var(--success);color:#fff;font-size:.62rem;font-weight:800;padding:1px 6px;border-radius:999px;line-height:1.4;">✓</span>
        @else
            <span style="background:var(--accent);color:#92400e;font-size:.62rem;font-weight:800;padding:1px 6px;border-radius:999px;line-height:1.4;">!</span>
        @endif
    </button>
</div>

{{-- ══ TAB 1: ANALISIS SPREADSHEET ══ --}}
<div class="s3-pane active" id="s3pane0">
    <div class="card-glass">
        <div class="card-section-label">
            <div class="icon-wrap icon-blue"><i class="fas fa-table-list"></i></div>
            <div>
                <h4>Analisis Spreadsheet</h4>
                <small>Peran: Data Analyst · Terapkan 7 rumus wajib pada dataset bersih dari Sintaks 2</small>
            </div>
        </div>

        <div class="info-alert">
            <i class="fas fa-circle-info" style="flex-shrink:0;margin-top:1px;"></i>
            <div>Gunakan dataset yang sudah dibersihkan di Sintaks 2. Isi kolom <strong>Hasil</strong> dan <strong>Interpretasi</strong> di bawah — data ini akan tersimpan saat kamu submit di Tab 3.</div>
        </div>

        {{-- Referensi Rumus --}}
        <p style="font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:var(--ink-soft);margin-bottom:.6rem;">Referensi Rumus Cepat:</p>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:.5rem;margin-bottom:1.25rem;">
            @foreach([
                ['=COUNTA(B2:B100)','Hitung semua sel terisi'],
                ['=AVERAGE(C2:C100)','Rata-rata nilai numerik'],
                ['=MAX(C2:C100)','Nilai tertinggi'],
                ['=MIN(C2:C100)','Nilai terendah'],
                ['=COUNTIF(D2:D100,"X")','Hitung kondisi tertentu'],
                ['=IF(C2>=2,"Cukup","Kurang")','Kondisi / kategorisasi']
            ] as $ref)
            <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-sm);padding:.6rem .75rem;">
                <code style="background:var(--blue-light);color:var(--blue-dark);padding:2px 7px;border-radius:5px;font-size:.72rem;display:block;margin-bottom:.3rem;font-family:Courier New,monospace;">{{ $ref[0] }}</code>
                <div style="font-size:.76rem;color:var(--ink-mid);">{{ $ref[1] }}</div>
            </div>
            @endforeach
        </div>

        {{-- ── TABEL 7 RUMUS — input name tersinkron dengan controller ── --}}
        @php
        $rumusData = [
            1 => ['=COUNTA(...)','Hitung total responden yang mengisi survei'],
            2 => ['=AVERAGE(...)','Rata-rata jam belajar per hari'],
            3 => ['=MAX(...)','Jam belajar tertinggi'],
            4 => ['=MIN(...)','Jam belajar terendah'],
            5 => ['=COUNTIF(...)','Jumlah siswa per kelas tertentu'],
            6 => ['=COUNTIF(...)','Mapel tersulit terbanyak dipilih'],
            7 => ['=IF(...)','Kategorikan: Cukup belajar atau Kurang'],
        ];
        // Controller hanya punya analisis_hasil_1, _2, _3
        // Kita map: baris 1-7 → disimpan ke 3 field sebagai JSON per blok
        // ATAU kita simpan semua dalam 1 field per row; karena controller hanya ada _1 _2 _3,
        // kita gunakan: hasil baris 1-3 → analisis_hasil_1, _2, _3
        // dan hasil baris 4-7 dikompres ke field yang sama jika perlu,
        // TAPI LEBIH BAIK: kita gunakan hidden field yang encode semua ke JSON di analisis_hasil_1
        // Solusi terbersih: simpan hasil & interpretasi tiap baris lewat hidden + JS sebelum submit
        @endphp

        <div class="table-wrap">
            <table class="table-custom" style="font-size:.83rem;">
                <thead>
                    <tr>
                        <th style="width:36px;">No</th>
                        <th style="width:140px;">Rumus</th>
                        <th>Tujuan Analisis</th>
                        <th style="width:140px;">Hasil</th>
                        <th>Interpretasi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    // Decode saved analisis data (disimpan sebagai JSON di analisis_hasil_1)
                    $savedAnalisis = [];
                    if (isset($myProgress) && $myProgress && $myProgress->analisis_hasil_1) {
                        $decoded = json_decode($myProgress->analisis_hasil_1, true);
                        if (is_array($decoded)) {
                            $savedAnalisis = $decoded;
                        }
                    }
                    @endphp
                    @foreach($rumusData as $rowNum => $r)
                    <tr>
                        <td>{{ $rowNum }}</td>
                        <td><code style="background:var(--blue-light);color:var(--blue-dark);padding:3px 8px;border-radius:6px;font-size:.78rem;font-weight:700;font-family:Courier New,monospace;white-space:nowrap;">{{ $r[0] }}</code></td>
                        <td style="font-size:.84rem;color:var(--ink);">{{ $r[1] }}</td>
                        <td>
                            <input type="text"
                                   class="input-url analisis-hasil"
                                   data-row="{{ $rowNum }}"
                                   data-field="hasil"
                                   placeholder="Isi hasil..."
                                   style="padding:.5rem .7rem;font-size:.82rem;"
                                   value="{{ $savedAnalisis[$rowNum]['hasil'] ?? '' }}">
                        </td>
                        <td>
                            <input type="text"
                                   class="input-url analisis-hasil"
                                   data-row="{{ $rowNum }}"
                                   data-field="interpretasi"
                                   placeholder="Interpretasi singkat..."
                                   style="padding:.5rem .7rem;font-size:.82rem;"
                                   value="{{ $savedAnalisis[$rowNum]['interpretasi'] ?? '' }}">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Hidden field: analisis_hasil_1 akan diisi JSON oleh JS sebelum submit --}}
        <input type="hidden" name="analisis_hasil_1" id="hiddenAnalisis1">
        {{-- analisis_hasil_2 & _3 bisa dipakai untuk data lain; untuk sekarang kosongkan --}}
        <input type="hidden" name="analisis_hasil_2" value="">
        <input type="hidden" name="analisis_hasil_3" value="">

        <div style="margin-top:.75rem;" class="autosave-hint">
            <i class="fas fa-info-circle"></i>
            Data ini disimpan saat kamu klik <strong>Simpan Progres</strong> di Tab 3.
        </div>

        {{-- Link Spreadsheet --}}
        <div style="margin-top:1.25rem;background:#eff6ff;border:1px solid var(--blue-light);border-radius:var(--radius-md);padding:.875rem;display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;">
            <i class="fas fa-table-cells-large fa-lg" style="color:var(--blue);flex-shrink:0;"></i>
            <div style="flex:1;min-width:200px;">
                <div style="font-weight:700;font-size:.85rem;">Buka Spreadsheet (Dataset Bersih dari Sintaks 2)</div>
                <div style="font-size:.76rem;color:var(--ink-soft);">Pastikan sudah login dengan akun Google kelompok</div>
            </div>
            @if(isset($spreadsheetUrl) && $spreadsheetUrl)
            <a href="{{ $spreadsheetUrl }}" target="_blank" class="btn-sm-pill btn-blue-pill">
                <i class="fas fa-external-link-alt"></i> Buka Spreadsheet
            </a>
            @else
            <a href="{{ route('pbl.organisasi') }}" class="btn-sm-pill btn-blue-pill">
                <i class="fas fa-arrow-left"></i> Ambil dari Sintaks 2
            </a>
            @endif
        </div>

        <div style="margin-top:1.25rem;display:flex;justify-content:flex-end;">
            <button type="button" class="btn-submit-blue" onclick="switchS3Tab(1,document.getElementById('s3btn1'))">
                Lanjut ke Python <i class="fas fa-arrow-right"></i>
            </button>
        </div>
    </div>
</div>{{-- end s3pane0 --}}

{{-- ══ TAB 2: PYTHON DASAR ══ --}}
<div class="s3-pane" id="s3pane1">
    <div class="card-glass">
        <div class="card-section-label">
            <div class="icon-wrap icon-python"><i class="fab fa-python"></i></div>
            <div>
                <h4>Ruang Kerja Python Dasar</h4>
                <small>Coba olah data hasil survei kelompokmu menggunakan Python sederhana</small>
            </div>
        </div>

        <div class="info-alert">
            <i class="fas fa-circle-info" style="flex-shrink:0;margin-top:1px;"></i>
            <div>Ubah nilai variabel sesuai hasil analisis kelompokmu, klik <strong>▶ Jalankan</strong> untuk melihat hasilnya. Kode yang kamu tulis akan tersimpan saat submit di Tab 3.</div>
        </div>

        <div class="python-task-card">
            <div class="python-task-header">
                <div style="width:32px;height:32px;background:var(--blue);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:.95rem;flex-shrink:0;color:#fff;">
                    <i class="fab fa-python"></i>
                </div>
                <div>
                    <div style="font-weight:700;font-size:.92rem;">Editor Python Sederhana</div>
                    <div style="font-size:.74rem;opacity:.7;">Variabel · List · Loop · Percabangan</div>
                </div>
            </div>
            <div class="python-task-body">
                <p style="font-size:.85rem;color:var(--ink-mid);margin-bottom:.9rem;line-height:1.7;">
                    <strong>Instruksi:</strong> Jalankan program berikut, lalu ubah nilai data sesuai hasil survei kelompokmu. Kode ini akan tersimpan secara otomatis.
                </p>

                {{-- ── Textarea python_kode_1 langsung sebagai name form ── --}}
                <textarea
                    class="code-editor"
                    id="pythonWorkspace"
                    name="python_kode_1"
                    spellcheck="false">{{ old('python_kode_1', $myProgress->python_kode_1 ?? '# Data hasil survei kelompok (ganti dengan data nyata!)
jam_belajar = [2, 3, 1, 4, 2, 3, 1, 2, 5, 2]

# Hitung jumlah responden
total_responden = len(jam_belajar)

# Hitung rata-rata
total_jam = 0
for jam in jam_belajar:
    total_jam = total_jam + jam

rata_rata = total_jam / total_responden

print("=== HASIL ANALISIS DATA ===")
print("Jumlah Responden  :", total_responden)
print("Total Jam Belajar :", total_jam)
print("Rata-rata         :", rata_rata, "jam/hari")

# Kategorisasi
if rata_rata >= 3:
    kategori = "Rajin"
elif rata_rata >= 2:
    kategori = "Cukup"
else:
    kategori = "Perlu Ditingkatkan"

print("Kategori Belajar  :", kategori)') }}</textarea>

                <div style="display:flex;align-items:center;justify-content:space-between;margin-top:1rem;gap:1rem;flex-wrap:wrap;">
                    <button type="button" class="btn-run" onclick="runPython('pythonWorkspace','pythonOutput')">
                        ▶ Jalankan
                    </button>
                    <span style="font-size:.74rem;color:var(--ink-soft);">Python Dasar untuk Analisis Data</span>
                </div>

                {{-- Output tampil di sini (tidak disimpan ke DB, hanya preview) --}}
                <div class="code-output" id="pythonOutput">{{ $myProgress->python_output_1 ?? 'Hasil program akan muncul di sini...' }}</div>

                {{-- Hidden field untuk output — disimpan ke python_output_1 via JS saat run ── --}}
                <input type="hidden" name="python_output_1" id="hiddenOutput1"
                       value="{{ old('python_output_1', $myProgress->python_output_1 ?? '') }}">
                {{-- Kolom _2 dan _3 kosong (bisa dikembangkan nanti) --}}
                <input type="hidden" name="python_kode_2"   value="{{ $myProgress->python_kode_2   ?? '' }}">
                <input type="hidden" name="python_output_2" value="{{ $myProgress->python_output_2 ?? '' }}">
                <input type="hidden" name="python_kode_3"   value="{{ $myProgress->python_kode_3   ?? '' }}">
                <input type="hidden" name="python_output_3" value="{{ $myProgress->python_output_3 ?? '' }}">
            </div>
        </div>

        <div style="display:flex;justify-content:space-between;margin-top:1.25rem;">
            <button type="button" class="btn-back" onclick="switchS3Tab(0,document.getElementById('s3btn0'))">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            <button type="button" class="btn-submit-blue" onclick="switchS3Tab(2,document.getElementById('s3btn2'))">
                Kumpulkan Hasil <i class="fas fa-arrow-right"></i>
            </button>
        </div>
    </div>
</div>{{-- end s3pane1 --}}

{{-- ══ TAB 3: KUMPULKAN ══ --}}
<div class="s3-pane" id="s3pane2">
    <div class="card-glass">
        <div class="card-section-label">
            <div class="icon-wrap icon-green"><i class="fas fa-save"></i></div>
            <div><h4>Kumpulkan Hasil Penyelidikan</h4><small>Submit link Spreadsheet — semua data Tab 1 &amp; Tab 2 akan tersimpan sekaligus</small></div>
        </div>

        <div class="info-alert">
            <i class="fas fa-lightbulb" style="flex-shrink:0;margin-top:1px;"></i>
            <div>Pastikan Spreadsheet sudah berisi <strong>7 rumus analisis</strong>. Set akses ke <strong>"Anyone with the link can view"</strong>. Klik <strong>Simpan Progres</strong> untuk menyimpan semua pekerjaan sekaligus.</div>
        </div>

        {{-- Ringkasan progres --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:1.25rem;">
            <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);padding:1rem;display:flex;align-items:center;gap:.65rem;">
                <i class="fas fa-table-list" style="color:var(--blue);font-size:1.1rem;flex-shrink:0;"></i>
                <div>
                    <div style="font-size:.8rem;font-weight:700;color:var(--ink);">Analisis Spreadsheet</div>
                    <div id="statusAnalisis" style="font-size:.75rem;color:var(--ink-soft);">
                        @if(isset($myProgress) && $myProgress && $myProgress->analisis_hasil_1)
                            <span style="color:var(--green-dark);font-weight:600;"><i class="fas fa-check me-1"></i>Data tersimpan</span>
                        @else
                            <span style="color:var(--accent);">Belum diisi</span>
                        @endif
                    </div>
                </div>
            </div>
            <div style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);padding:1rem;display:flex;align-items:center;gap:.65rem;">
                <i class="fab fa-python" style="color:#059669;font-size:1.1rem;flex-shrink:0;"></i>
                <div>
                    <div style="font-size:.8rem;font-weight:700;color:var(--ink);">Python Dasar</div>
                    <div id="statusPython" style="font-size:.75rem;color:var(--ink-soft);">
                        @if(isset($myProgress) && $myProgress && $myProgress->python_kode_1)
                            <span style="color:var(--green-dark);font-weight:600;"><i class="fas fa-check me-1"></i>Kode tersimpan</span>
                        @else
                            <span style="color:var(--accent);">Belum diisi</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="step-form-wrap">
            <label style="font-size:.85rem;font-weight:700;color:var(--blue-dark);display:block;margin-bottom:.6rem;">
                <i class="fas fa-link me-1"></i> Link Spreadsheet (Hasil Analisis Lengkap):
            </label>
            <div style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:center;">
                <input type="url"
                       name="file_url"
                       class="input-url"
                       id="inputFileUrl"
                       placeholder="https://docs.google.com/spreadsheets/d/..."
                       value="{{ old('file_url', $myProgress->file_url ?? '') }}"
                       required
                       style="flex:1;min-width:240px;">
                <button type="submit" class="btn-submit-blue" onclick="prepareSubmit()">
                    <i class="fas fa-save"></i> Simpan Progres
                </button>
            </div>
            @if(isset($myProgress) && $myProgress && $myProgress->file_url)
            <div class="info-alert-green" style="margin-top:.75rem;margin-bottom:0;">
                <i class="fas fa-circle-check" style="flex-shrink:0;"></i>
                <span>Link tersimpan. Kamu bisa update kapan saja.</span>
            </div>
            @endif
        </div>

        <div style="margin-top:1.5rem;padding-top:1.25rem;border-top:1px dashed var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.75rem;">
            <a href="{{ route('pbl.organisasi') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Sintaks 2
            </a>
            @if(isset($myProgress) && $myProgress && $myProgress->file_url)
            <a href="{{ route('pbl.penyajian') }}" class="btn-submit-blue">
                Lanjut ke Sintaks 4 · Penyajian <i class="fas fa-arrow-right"></i>
            </a>
            @else
            <div style="font-size:.84rem;color:var(--ink-soft);font-style:italic;">
                <i class="fas fa-lock me-1"></i> Tombol lanjut muncul setelah <strong>Simpan Progres</strong>.
            </div>
            @endif
        </div>
    </div>
</div>{{-- end s3pane2 --}}

</form>{{-- end formPenyelidikan --}}

@endif {{-- end role check --}}
</div>{{-- end ori-wrap --}}

<script>
// ── TAB SWITCHER ─────────────────────────────────────────
function switchS3Tab(idx, btn) {
    document.querySelectorAll('.s3-pane').forEach(function(p) { p.classList.remove('active'); });
    document.querySelectorAll('.s3-tab-btn').forEach(function(b) { b.classList.remove('active'); });
    var pane = document.getElementById('s3pane' + idx);
    if (pane) pane.classList.add('active');
    if (btn) btn.classList.add('active');
    var tabsEl = document.getElementById('s3Tabs');
    if (tabsEl) window.scrollTo({ top: tabsEl.offsetTop - 80, behavior: 'smooth' });
}

// ── PREPARE SUBMIT: encode analisis tabel ke JSON sebelum form submit ──
function prepareSubmit() {
    // Kumpulkan data tabel analisis ke dalam object
    var analisisData = {};
    document.querySelectorAll('.analisis-hasil').forEach(function(input) {
        var row   = input.getAttribute('data-row');
        var field = input.getAttribute('data-field');
        if (!analisisData[row]) analisisData[row] = {};
        analisisData[row][field] = input.value;
    });
    document.getElementById('hiddenAnalisis1').value = JSON.stringify(analisisData);
}

// ── PYTHON RUNNER: jalankan + simpan output ke hidden field ──
function runPython(codeId, outputId) {
    var code = document.getElementById(codeId).value;
    var out  = document.getElementById(outputId);
    var vars = {}, prints = [];
    try {
        var lines = code.split('\n');
        var inFor = false, forVar = '', forList = [], forBody = [];
        for (var i = 0; i < lines.length; i++) {
            var line = lines[i], t = line.trim();
            if (t.startsWith('#') || t === '') continue;
            var forM = t.match(/^for\s+(\w+)\s+in\s+(.+)\s*:$/);
            if (forM) {
                inFor = true; forVar = forM[1]; forBody = [];
                var src = forM[2].trim();
                if (vars[src]) forList = vars[src];
                else if (src.startsWith('[')) { try { forList = JSON.parse(src.replace(/'/g,'"')); } catch(e){} }
                else if (src.startsWith('range(')) {
                    var rm = src.match(/range\((.+)\)/);
                    if (rm) { var args = rm[1].split(',').map(function(s){return parseInt(s.trim());}); forList = []; for(var x=(args.length>1?args[0]:0);x<(args.length>1?args[1]:args[0]);x++) forList.push(x); }
                }
                continue;
            }
            if (inFor) {
                if (line.startsWith('    ') || line.startsWith('\t')) { forBody.push(t); continue; }
                else {
                    forList.forEach(function(fval){ vars[forVar]=fval; forBody.forEach(function(bt){ if(bt.startsWith('print(')) prints.push(evalPrint(bt,vars)); else { var am=bt.match(/^([a-zA-Z_]\w*)\s*[+\-]?=\s*(.+)$/); if(am){ var v=evalExpr(am[2].trim(),vars); if(v!==undefined){ if(bt.includes('+=')) vars[am[1]]=(vars[am[1]]||0)+v; else vars[am[1]]=v; }}}})});
                    inFor = false; forBody = []; i--;
                    continue;
                }
            }
            if (!t.startsWith('print(')) {
                var am = t.match(/^([a-zA-Z_]\w*)\s*=\s*(.+)$/);
                if (am) {
                    var rv = am[2].trim();
                    if (!isNaN(rv)) vars[am[1]] = parseFloat(rv);
                    else if (/^["'].*["']$/.test(rv)) vars[am[1]] = rv.slice(1,-1);
                    else if (rv.startsWith('[')) { try { vars[am[1]] = JSON.parse(rv.replace(/'/g,'"')); } catch(e){} }
                    else { var v2 = evalExpr(rv,vars); if(v2!==undefined) vars[am[1]]=v2; }
                }
            }
            if (t.startsWith('print(')) prints.push(evalPrint(t, vars));
        }
        if (inFor && forBody.length) { forList.forEach(function(fval){ vars[forVar]=fval; forBody.forEach(function(bt){ if(bt.startsWith('print(')) prints.push(evalPrint(bt,vars)); }); }); }
        var outputText = prints.length ? prints.join('\n') : '(tidak ada output print)';
        out.textContent = outputText;
        out.style.color = '#4ade80';
        // Simpan output ke hidden field agar ikut ter-submit
        var hiddenOut = document.getElementById('hiddenOutput1');
        if (hiddenOut) hiddenOut.value = outputText;
    } catch(e) {
        out.textContent = 'Error: ' + e.message;
        out.style.color = '#f87171';
    }
}

function evalExpr(expr, vars) {
    expr = expr.trim();
    if (vars[expr] !== undefined) return vars[expr];
    if (!isNaN(expr)) return parseFloat(expr);
    if (/^["'].*["']$/.test(expr)) return expr.slice(1,-1);
    var lenM = expr.match(/^len\((\w+)\)$/); if (lenM && Array.isArray(vars[lenM[1]])) return vars[lenM[1]].length;
    var sumM = expr.match(/^sum\((\w+)\)$/); if (sumM && Array.isArray(vars[sumM[1]])) return vars[sumM[1]].reduce(function(a,b){return a+b;},0);
    var divM = expr.match(/^(.+)\s*\/\s*(.+)$/); if (divM){var a=evalExpr(divM[1],vars),b=evalExpr(divM[2],vars);if(!isNaN(a)&&!isNaN(b))return a/b;}
    var addM = expr.match(/^(.+)\s*\+\s*(.+)$/); if (addM){var a2=evalExpr(addM[1],vars),b2=evalExpr(addM[2],vars);if(a2!==undefined&&b2!==undefined)return typeof a2==='string'||typeof b2==='string'?String(a2)+String(b2):a2+b2;}
    return undefined;
}

function evalPrint(stmt, vars) {
    var inner = stmt.replace(/^print\(/, '').replace(/\)\s*$/, '').trim();
    if ((inner.startsWith('f"') || inner.startsWith("f'")) && inner.length > 3) {
        var s = inner.slice(2,-1);
        return s.replace(/\{([^}:]+)(:[^}]*)?\}/g, function(full, ve, fmt) {
            var v = evalExpr(ve.trim(), vars);
            if (v === undefined) return '{' + ve + '}';
            if (fmt){ var m2=fmt.match(/:\.(\d+)f/); if(m2&&!isNaN(v)) return parseFloat(v).toFixed(parseInt(m2[1])); }
            return Array.isArray(v) ? JSON.stringify(v) : String(v);
        });
    }
    if (/^["'].*["']$/.test(inner)) return inner.slice(1,-1);

    // Handle print dengan koma: print("teks :", var)
    if (inner.includes(',')) {
        var parts = inner.split(',').map(function(p){ return p.trim(); });
        return parts.map(function(p){
            if (/^["'].*["']$/.test(p)) return p.slice(1,-1);
            var v = evalExpr(p, vars);
            return v !== undefined ? (Array.isArray(v) ? JSON.stringify(v) : String(v)) : p;
        }).join(' ');
    }

    var v = evalExpr(inner, vars);
    if (v !== undefined) return Array.isArray(v) ? JSON.stringify(v) : String(v);
    return '[output: ' + inner + ']';
}

// ── AUTO BUKA TAB 3 SETELAH SIMPAN ───────────────────────
@if(session('success'))
window.addEventListener('DOMContentLoaded', function() {
    switchS3Tab(2, document.getElementById('s3btn2'));
});
@endif

// ── AUTO-CLOSE FLASH ──────────────────────────────────────
var fm = document.getElementById('flashMsg');
if (fm) setTimeout(function() {
    fm.style.transition = 'all .3s';
    fm.style.opacity = '0';
    setTimeout(function() { if (fm.parentElement) fm.remove(); }, 300);
}, 4000);
</script>

@endsection