@extends('layouts.app')

@section('content')

@if(session('warning'))
<div class="floating-alert-wrapper">
    <div class="floating-alert">
        <div class="alert-icon"><i class="fas fa-exclamation-circle"></i></div>
        <div class="alert-content">
            <strong>Opps! Belum Bisa Lanjut</strong>
            <p>{{ session('warning') }}</p>
        </div>
        <button class="alert-close" onclick="this.closest('.floating-alert-wrapper').remove()">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
@endif

<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --brand:        #4f46e5;
    --brand-dark:   #3730a3;
    --brand-light:  #eef2ff;
    --brand-glow:   rgba(79,70,229,.18);
    --green:        #059669;
    --green-light:  #d1fae5;
    --green-dark:   #065f46;
    --accent:       #f59e0b;
    --accent-light: #fef3c7;
    --success:      #10b981;
    --danger:       #ef4444;
    --ink:          #0f172a;
    --ink-mid:      #475569;
    --ink-soft:     #94a3b8;
    --surface:      #f8fafc;
    --card:         #ffffff;
    --border:       #e2e8f0;
    --teacher-bg:   #0f172a;
    --teacher-mid:  #1e293b;
    --radius-xl:    28px;
    --radius-lg:    20px;
    --radius-md:    14px;
    --radius-sm:    10px;
    --radius-pill:  999px;
    --shadow-sm:    0 1px 3px rgba(0,0,0,.06);
    --shadow-md:    0 4px 16px rgba(0,0,0,.08);
    --shadow-lg:    0 12px 40px rgba(0,0,0,.10);
    --shadow-brand: 0 8px 32px rgba(79,70,229,.22);
    --shadow-green: 0 8px 32px rgba(5,150,105,.22);
}

body { background:var(--surface); font-family:'Poppins',sans-serif; color:var(--ink); min-height:100vh; }
h1,h2,h3,h4,h5,h6 { font-family:'Poppins',sans-serif; }
.ori-wrap { max-width:1080px; margin:0 auto; padding:2.5rem 1.5rem 5rem; }

.breadcrumb-pill {
    display:inline-flex; align-items:center; gap:.5rem;
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius-pill); padding:7px 18px;
    font-size:.82rem; color:var(--ink-mid); box-shadow:var(--shadow-sm);
}
.breadcrumb-pill a { color:var(--ink-mid); text-decoration:none; }
.breadcrumb-pill a:hover { color:var(--green); }
.breadcrumb-pill .sep { color:var(--ink-soft); }
.breadcrumb-pill .current { color:var(--green); font-weight:600; }

.hero {
    position:relative; overflow:hidden;
    border-radius:var(--radius-xl); padding:3.5rem;
    margin:1.5rem 0 2.5rem; color:#fff;
}
.hero.student { background:linear-gradient(135deg,#064e3b 0%,#059669 60%,#10b981 100%); }
.hero.teacher { background:linear-gradient(135deg,var(--teacher-bg) 0%,var(--teacher-mid) 100%); }
.hero-bg-shapes { position:absolute; inset:0; pointer-events:none; overflow:hidden; }
.hero-bg-shapes span { position:absolute; border-radius:50%; background:rgba(255,255,255,.06); }
.hero-bg-shapes span:nth-child(1) { width:320px; height:320px; right:-60px; top:-80px; }
.hero-bg-shapes span:nth-child(2) { width:180px; height:180px; right:160px; bottom:-60px; background:rgba(255,255,255,.04); }
.hero-bg-shapes span:nth-child(3) { width:80px; height:80px; right:80px; top:40px; background:rgba(255,255,255,.08); }
.hero-tag {
    display:inline-flex; align-items:center; gap:.5rem;
    background:rgba(255,255,255,.15); backdrop-filter:blur(8px);
    border:1px solid rgba(255,255,255,.25); border-radius:var(--radius-pill);
    padding:5px 14px; font-size:.78rem; font-weight:600;
    letter-spacing:.8px; text-transform:uppercase; margin-bottom:1.25rem;
}
.hero h1 { font-size:clamp(2rem,5vw,3.2rem); font-weight:800; line-height:1.1; letter-spacing:-1.5px; margin-bottom:.75rem; }
.hero p { font-size:1.05rem; font-weight:300; color:rgba(255,255,255,.72); max-width:560px; line-height:1.65; }
.hero-meta { display:flex; flex-wrap:wrap; gap:.75rem; margin-top:2rem; }
.hero-chip {
    display:inline-flex; align-items:center; gap:.4rem;
    background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.2);
    border-radius:var(--radius-pill); padding:5px 14px; font-size:.82rem; font-weight:500;
}

.card-glass {
    background:var(--card); border:1px solid var(--border);
    border-radius:var(--radius-xl); box-shadow:var(--shadow-md);
    padding:2rem 2.25rem; margin-bottom:1.5rem; transition:box-shadow .25s;
}
.card-glass:hover { box-shadow:var(--shadow-lg); }
.card-section-label { display:flex; align-items:center; gap:.75rem; margin-bottom:1.25rem; }
.card-section-label .icon-wrap {
    width:44px; height:44px; border-radius:var(--radius-md);
    display:flex; align-items:center; justify-content:center;
    font-size:1.15rem; flex-shrink:0;
}
.icon-indigo { background:var(--brand-light); color:var(--brand); }
.icon-amber  { background:var(--accent-light); color:#b45309; }
.icon-green  { background:var(--green-light);  color:var(--green-dark); }
.card-section-label h4 { font-size:1.1rem; font-weight:700; color:var(--ink); margin:0; }
.card-section-label small { font-size:.8rem; color:var(--ink-soft); display:block; margin-top:1px; }

/* TAB */
.ori-tabs { display:flex; gap:0; border-bottom:2px solid var(--border); margin-bottom:1.5rem; overflow-x:auto; }
.ori-tab-btn {
    display:inline-flex; align-items:center; gap:.45rem;
    padding:.65rem 1.25rem; font-size:.85rem; font-weight:600;
    color:var(--ink-soft); background:transparent; border:none;
    border-bottom:2px solid transparent; margin-bottom:-2px;
    cursor:pointer; font-family:'Poppins',sans-serif; transition:.2s; white-space:nowrap;
}
.ori-tab-btn:hover { color:var(--green); }
.ori-tab-btn.active { color:var(--green); border-bottom-color:var(--green); }
.ori-tab-btn .tab-badge {
    background:var(--green); color:#fff;
    font-size:.65rem; font-weight:800; padding:1px 6px;
    border-radius:999px; line-height:1.4;
}
.ori-tab-btn.pending-tab .tab-badge { background:var(--accent); color:#92400e; }
.ori-tab-pane { display:none; }
.ori-tab-pane.active { display:block; }

/* KELOMPOK */
.kelompok-card {
    background:linear-gradient(135deg,#f0fdf4,#dcfce7);
    border:1px solid rgba(5,150,105,.2); border-radius:var(--radius-lg); padding:1rem;
}
.kelompok-name {
    font-size:1rem; font-weight:800; color:var(--green-dark);
    text-align:center; padding:.6rem; background:#fff;
    border-radius:var(--radius-md); margin-bottom:.75rem;
    border:1px solid rgba(5,150,105,.15);
}
.member-row { display:flex; flex-wrap:wrap; gap:.4rem; }
.member-chip {
    display:inline-flex; align-items:center; gap:.4rem;
    padding:.4rem .75rem; border-radius:var(--radius-sm);
    background:#fff; border:1px solid var(--border); font-size:.82rem;
}
.member-avatar {
    width:22px; height:22px; border-radius:50%; flex-shrink:0;
    background:var(--green); color:#fff;
    display:flex; align-items:center; justify-content:center;
    font-size:.6rem; font-weight:700;
}

/* STEPS */
.steps-list { display:flex; flex-direction:column; gap:.6rem; }
.step-item {
    display:flex; align-items:flex-start; gap:.75rem;
    padding:.85rem 1rem; border-radius:var(--radius-md);
    border:1.5px solid var(--border); background:#fff;
    transition:border-color .2s,background .2s; cursor:pointer;
}
.step-item:hover { border-color:var(--green); background:#f0fdf4; }
.step-item.checked { border-color:var(--green); background:#f0fdf4; }
.step-num {
    width:28px; height:28px; border-radius:50%; flex-shrink:0;
    background:var(--green-light); color:var(--green-dark);
    display:flex; align-items:center; justify-content:center;
    font-size:.72rem; font-weight:800; margin-top:1px; transition:.2s;
}
.step-item.checked .step-num { background:var(--green); color:#fff; }
.step-item input[type=checkbox] { display:none; }
.step-label { font-size:.86rem; line-height:1.6; color:var(--ink-mid); }
.step-label strong { color:var(--ink); }
.step-label code { background:#e0f2f1; color:#065f46; padding:1px 6px; border-radius:5px; font-size:.8rem; }

/* TABLE */
.table-wrap { border-radius:var(--radius-lg); overflow:hidden; border:1px solid var(--border); overflow-x:auto; }
.table-custom { width:100%; border-collapse:collapse; min-width:560px; }
.table-custom thead tr { background:var(--green); }
.table-custom thead th {
    padding:.8rem 1rem; color:#fff;
    font-family:'Poppins',sans-serif; font-size:.78rem;
    font-weight:700; letter-spacing:.5px; text-transform:uppercase; text-align:left;
}
.table-custom tbody tr { border-bottom:1px solid var(--border); background:var(--card); transition:background .15s; }
.table-custom tbody tr:last-child { border-bottom:none; }
.table-custom tbody tr:hover { background:#f0fdf4; }
.table-custom tbody td { padding:.8rem 1rem; font-size:.85rem; color:var(--ink-mid); vertical-align:top; }
.table-custom tbody td:first-child { font-weight:700; color:var(--green-dark); text-align:center; }

.badge-pill { display:inline-flex; align-items:center; gap:.3rem; padding:3px 12px; border-radius:var(--radius-pill); font-size:.75rem; font-weight:700; }
.badge-success { background:#d1fae5; color:#065f46; }
.badge-warning { background:#fef3c7; color:#92400e; }
.btn-sm-pill { display:inline-flex; align-items:center; gap:.35rem; padding:5px 14px; border-radius:var(--radius-pill); font-size:.8rem; font-weight:600; text-decoration:none; transition:.2s; cursor:pointer; border:none; }
.btn-dark-pill { background:var(--ink); color:#fff; }
.btn-dark-pill:hover { background:#1e293b; color:#fff; }
.btn-green-pill { background:#d1fae5; color:#065f46; }
.btn-green-pill:hover { background:#a7f3d0; }

/* FORM */
.step-form-wrap {
    background:#f0fdf4; border:2px dashed rgba(5,150,105,.3);
    border-radius:var(--radius-lg); padding:1.5rem; transition:border-color .2s;
}
.step-form-wrap:focus-within { border-color:var(--green); }
.input-url {
    width:100%; padding:.8rem 1rem; font-size:.9rem;
    border:1.5px solid var(--border); border-radius:var(--radius-md);
    background:var(--card); color:var(--ink); outline:none; transition:.2s;
    font-family:'Poppins',sans-serif;
}
.input-url:focus { border-color:var(--green); box-shadow:0 0 0 3px rgba(5,150,105,.12); }
.input-url::placeholder { color:var(--ink-soft); }

.btn-lanjut {
    display:inline-flex; align-items:center; gap:.6rem;
    background:linear-gradient(135deg,var(--green),#10b981);
    color:#fff; border:none; padding:.75rem 1.75rem;
    border-radius:var(--radius-pill); font-weight:700;
    font-size:.9rem; cursor:pointer; font-family:'Poppins',sans-serif;
    box-shadow:var(--shadow-green); transition:.2s; text-decoration:none;
}
.btn-lanjut:hover { transform:translateY(-2px); box-shadow:0 12px 32px rgba(5,150,105,.35); color:#fff; }
.btn-simpan {
    display:inline-flex; align-items:center; gap:.5rem;
    background:var(--green); color:#fff; border:none;
    padding:.7rem 1.5rem; border-radius:var(--radius-pill);
    font-weight:700; font-size:.88rem; cursor:pointer;
    font-family:'Poppins',sans-serif; transition:.2s;
}
.btn-simpan:hover { background:var(--green-dark); }
.btn-back {
    display:inline-flex; align-items:center; gap:.6rem;
    border:2px solid var(--border); color:var(--ink-mid);
    background:var(--card); padding:.7rem 1.5rem;
    border-radius:var(--radius-pill); font-weight:600;
    font-size:.88rem; text-decoration:none; transition:.2s; cursor:pointer;
    font-family:'Poppins',sans-serif;
}
.btn-back:hover { border-color:var(--ink-mid); color:var(--ink); }

.info-alert {
    background:#eff6ff; border:1px solid #bfdbfe; border-radius:var(--radius-md);
    padding:.8rem 1rem; font-size:.84rem; color:#1e40af;
    display:flex; align-items:flex-start; gap:.6rem; margin-bottom:1rem;
}
.info-alert-green {
    background:#f0fdf4; border:1px solid #bbf7d0; border-radius:var(--radius-md);
    padding:.8rem 1rem; font-size:.84rem; color:var(--green-dark);
    display:flex; align-items:flex-start; gap:.6rem; margin-bottom:1rem;
}
.flash-alert {
    display:flex; align-items:center; gap:.75rem;
    background:#d1fae5; border:1px solid #6ee7b7;
    border-radius:var(--radius-md); padding:.9rem 1.1rem;
    margin-bottom:1.5rem; font-size:.9rem; color:#065f46; font-weight:500;
}
.flash-alert button { margin-left:auto; background:none; border:none; cursor:pointer; color:#065f46; font-size:1rem; opacity:.6; }

.stats-row { display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:1.5rem; }
.stat-card { background:var(--card); border:1px solid var(--border); border-radius:var(--radius-lg); padding:1.5rem; text-align:center; box-shadow:var(--shadow-sm); }
.stat-card .stat-label { font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.8px; color:var(--ink-soft); margin-bottom:.4rem; }
.stat-card .stat-val { font-size:2.4rem; font-weight:800; line-height:1; }
.stat-card.total .stat-val { color:var(--ink); }
.stat-card.done .stat-val  { color:var(--success); }
.stat-card.undone .stat-val{ color:var(--danger); }
.stat-card.done   { border-bottom:3px solid var(--success); }
.stat-card.undone { border-bottom:3px solid var(--danger); }

.progress-dot { display:inline-flex; align-items:center; gap:.4rem; padding:5px 14px; border-radius:var(--radius-pill); font-size:.78rem; font-weight:700; }
.dot-active { background:#d1fae5; color:#065f46; }
.dot-dot { width:7px; height:7px; border-radius:50%; background:currentColor; animation:blink 1.4s ease-in-out infinite; }
@keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }

.floating-alert-wrapper { position:fixed; top:90px; left:50%; transform:translateX(-50%); z-index:9999; width:90%; max-width:450px; animation:slideDown .4s cubic-bezier(.68,-.55,.265,1.55); }
.floating-alert { background:#fff; border-left:5px solid #f59e0b; border-radius:12px; box-shadow:0 15px 30px rgba(0,0,0,.15); display:flex; align-items:center; padding:1rem; gap:1rem; }
.alert-icon { background:#fef3c7; color:#f59e0b; width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0; }
.alert-content { flex-grow:1; }
.alert-content strong { display:block; font-size:.9rem; color:#1e293b; }
.alert-content p { margin:0; font-size:.82rem; color:#64748b; line-height:1.4; }
.alert-close { background:none; border:none; color:#cbd5e1; cursor:pointer; font-size:1rem; padding:5px; }
@keyframes slideDown { from{opacity:0;transform:translate(-50%,-20px)} to{opacity:1;transform:translate(-50%,0)} }

@media(max-width:640px) {
    .hero { padding:2rem 1.5rem; }
    .hero h1 { font-size:2rem; }
    .stats-row { grid-template-columns:1fr 1fr; }
    .stats-row .stat-card:first-child { grid-column:1/-1; }
    .card-glass { padding:1.25rem; }
}
</style>

<div class="ori-wrap">

    @if(session('success'))
    <div class="flash-alert" role="alert">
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
            <a href="{{ route('pbl.kelompok.index') }}"><i class="fas fa-users me-1"></i>Kelompok</a>
            <span class="sep">/</span>
            <a href="{{ route('pbl.orientasi') }}"><i class="fas fa-search me-1"></i>Sintaks 1</a>
            <span class="sep">/</span>
            <span class="current">Sintaks 2 · Organisasi Belajar</span>
        </div>
    </div>

    {{-- HERO --}}
    @if(Auth::user()->role == 'guru' || Auth::user()->role == 'admin')
    <div class="hero teacher">
    @else
    <div class="hero student">
    @endif
        <div class="hero-bg-shapes"><span></span><span></span><span></span></div>
        <div class="hero-tag"><i class="fas fa-circle-dot" style="font-size:.65rem;"></i> Sintaks PBL 2 dari 5</div>

        @if(Auth::user()->role == 'guru' || Auth::user()->role == 'admin')
        <h1>Monitoring<br>Organisasi Belajar</h1>
        <p>Pantau progres data cleaning yang dilakukan oleh setiap kelompok.</p>
        <div class="hero-meta">
            <div class="hero-chip"><i class="fas fa-chalkboard-teacher"></i> Panel Guru</div>
            <div class="hero-chip"><i class="fas fa-layer-group"></i> Semua Kelompok</div>
            <div class="hero-chip"><i class="fas fa-clock"></i> Pertemuan 1–2</div>
            <a href="{{ route('pbl.kelompok.index') }}" class="hero-chip" style="text-decoration:none;background:rgba(255,255,255,.22);border-color:rgba(255,255,255,.4);font-weight:600;">
                <i class="fas fa-users"></i> Kelola Kelompok <i class="fas fa-arrow-right" style="font-size:.7rem;"></i>
            </a>
        </div>
        @else
        <h1>Organisasi<br>Belajar</h1>
        <p>Pahami peran timmu, lakukan data cleaning, lalu kumpulkan hasil spreadsheet bersih kelompokmu.</p>
        <div class="hero-meta">
            <div class="hero-chip"><i class="fas fa-clock"></i> Pertemuan 1–2</div>
            <div class="hero-chip"><i class="fas fa-users"></i> Kerja Kelompok</div>
            <div class="hero-chip"><i class="fas fa-table"></i> Google Spreadsheet</div>
            @if(isset($myProgress) && $myProgress)
            <div class="progress-dot dot-active"><span class="dot-dot"></span> Spreadsheet Sudah Dikumpulkan</div>
            @endif
        </div>
        @endif
    </div>

    {{-- ══════════ TAMPILAN GURU ══════════ --}}
    @if(Auth::user()->role == 'guru' || Auth::user()->role == 'admin')

    <div class="stats-row">
        <div class="stat-card total"><div class="stat-label">Total Kelompok</div><div class="stat-val">{{ $totalKelompok }}</div></div>
        <div class="stat-card done"><div class="stat-label">Sudah Submit</div><div class="stat-val">{{ $sudahSubmit }}</div></div>
        <div class="stat-card undone"><div class="stat-label">Belum Submit</div><div class="stat-val">{{ $belumSubmit }}</div></div>
    </div>

    <div style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:1px solid #bbf7d0;border-radius:var(--radius-lg);padding:1rem 1.5rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
        <div style="flex:1;min-width:180px;">
            <p style="font-weight:700;font-size:.9rem;color:var(--green-dark);margin:0 0 .2rem;"><i class="fas fa-users me-2"></i>Pembagian Kelompok</p>
            <p style="font-size:.82rem;color:var(--green);margin:0;">Lihat atau kelola daftar kelompok dan anggotanya.</p>
        </div>
        <a href="{{ route('pbl.kelompok.index') }}" style="display:inline-flex;align-items:center;gap:.5rem;background:var(--green);color:#fff;text-decoration:none;padding:.6rem 1.4rem;border-radius:var(--radius-pill);font-size:.85rem;font-weight:600;white-space:nowrap;">
            <i class="fas fa-users"></i> Kelola Kelompok <i class="fas fa-arrow-right" style="font-size:.72rem;"></i>
        </a>
    </div>

    <div class="card-glass">
        <div class="card-section-label">
            <div class="icon-wrap icon-green"><i class="fas fa-list-check"></i></div>
            <div><h4>Daftar Pengumpulan Data Bersih</h4><small>Klik "Preview" untuk melihat detail tiap kelompok</small></div>
        </div>
        <div class="table-wrap">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th style="width:40px;">#</th>
                        <th>Kelompok</th>
                        <th>Link Spreadsheet</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($groups as $i => $g)
                    @php
                        $check = DB::table('pbl_progress')
                            ->where('tahapan','organisasi')
                            ->where('id_kelompok', $g->id_kelompok)
                            ->first();
                    @endphp
                    <tr>
                        <td style="text-align:center;color:var(--ink-soft);font-size:.82rem;">{{ $i + 1 }}</td>
                        <td><span style="font-weight:700;color:var(--green-dark);">{{ $g->nama_kelompok }}</span></td>
                        <td>
                            @if($check && $check->file_url)
                                <a href="{{ $check->file_url }}" target="_blank" class="btn-sm-pill btn-green-pill">
                                    <i class="fas fa-external-link-alt"></i> Lihat Spreadsheet
                                </a>
                            @else
                                <span style="color:var(--ink-soft);font-size:.85rem;font-style:italic;">Belum dikumpulkan</span>
                            @endif
                        </td>
                        <td>
                            @if($check && $check->file_url)
                                <span class="badge-pill badge-success"><i class="fas fa-circle-check" style="font-size:.65rem;"></i> Selesai</span>
                            @else
                                <span class="badge-pill badge-warning"><i class="fas fa-clock" style="font-size:.65rem;"></i> Menunggu</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('pbl.monitoring.detail', $g->id_kelompok) }}?tahap=organisasi" class="btn-sm-pill btn-dark-pill">
                                Preview <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;padding:1.5rem;color:var(--ink-soft);font-style:italic;">
                        <i class="fas fa-inbox me-2"></i>Belum ada kelompok.
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ══════════ TAMPILAN SISWA (2 TAB) ══════════ --}}
    @else

    {{-- TAB NAV --}}
    <div class="ori-tabs" id="oriTabs">
        <button class="ori-tab-btn active" onclick="switchOriTab('kelompok',this)">
            <i class="fas fa-users"></i> Info Kelompok
        </button>
        <button class="ori-tab-btn {{ isset($myProgress) && $myProgress ? '' : 'pending-tab' }}"
                onclick="switchOriTab('cleaning',this)">
            <i class="fas fa-broom"></i> Cleaning & Kumpulkan
            @if(isset($myProgress) && $myProgress)
                <span class="tab-badge"><i class="fas fa-check"></i></span>
            @else
                <span class="tab-badge">!</span>
            @endif
        </button>
    </div>

    {{-- ── TAB 1: INFO KELOMPOK ── --}}
    <div class="ori-tab-pane active" id="pane-kelompok">
        <div class="card-glass">
            <div class="card-section-label">
                <div class="icon-wrap icon-green"><i class="fas fa-users"></i></div>
                <div><h4>Informasi Kelompok</h4><small>Pastikan pembagian peran sudah disepakati sebelum memulai</small></div>
            </div>

            @if($myGroup)
            <div class="kelompok-card">
                <div class="kelompok-name">{{ $myGroup->nama_kelompok }}</div>
                <p style="font-size:.78rem;font-weight:700;color:var(--green-dark);margin-bottom:.5rem;text-transform:uppercase;letter-spacing:.5px;">
                    <i class="fas fa-user-group me-1"></i> Anggota:
                </p>
                <div class="member-row">
                    @foreach($members as $m)
                    <div class="member-chip">
                        <div class="member-avatar">{{ strtoupper(substr($m->nama_lengkap, 0, 1)) }}</div>
                        <span style="font-weight:500;">{{ $m->nama_lengkap }}</span>
                        @if($m->peran)
                        <span style="font-size:.72rem;color:var(--green);font-weight:600;">· {{ $m->peran }}</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            <div style="margin-top:1rem;">
                <p style="font-size:.82rem;font-weight:700;color:var(--ink);margin-bottom:.6rem;">
                    <i class="fas fa-list-check me-1" style="color:var(--green);"></i> Tugas Tiap Peran di Sintaks 2:
                </p>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:.5rem;">
                    @php $tugasPeran = [
                        ['Data Collector','Unduh hasil Google Form ke Spreadsheet & buat sheet backup'],
                        ['Data Cleaner','Identifikasi masalah data & lakukan proses cleaning sistematis'],
                        ['Data Analyst','Verifikasi dataset bersih & siapkan kolom untuk analisis'],
                        ['Data Visualizer','Cek format data yang akan divisualisasikan nanti'],
                        ['Reporter','Dokumentasikan semua masalah dan proses cleaning di tabel'],
                    ]; @endphp
                    @foreach($tugasPeran as $tp)
                    <div style="padding:.6rem .85rem;border-radius:var(--radius-sm);background:#f0fdf4;border:1px solid rgba(5,150,105,.12);">
                        <div style="font-size:.72rem;font-weight:800;color:var(--green);margin-bottom:.2rem;">{{ $tp[0] }}</div>
                        <div style="font-size:.78rem;color:var(--ink-mid);line-height:1.4;">{{ $tp[1] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            @else
            <div style="background:#fee2e2;border:1px solid #fca5a5;border-radius:var(--radius-md);padding:.9rem 1.1rem;font-size:.88rem;color:#991b1b;display:flex;align-items:center;gap:.6rem;">
                <i class="fas fa-circle-exclamation"></i>
                <span>Kamu belum terdaftar dalam kelompok. Hubungi guru untuk pendaftaran kelompok.</span>
            </div>
            @endif

            <div style="margin-top:1.25rem;display:flex;justify-content:flex-end;">
                <button class="btn-lanjut" onclick="switchOriTab('cleaning', document.querySelectorAll('.ori-tab-btn')[1])">
                    Mulai Cleaning <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- ── TAB 2: CLEANING + DOKUMENTASI + KUMPULKAN ── --}}
    <div class="ori-tab-pane" id="pane-cleaning">
        <div class="card-glass">

            {{-- BAGIAN 1: LANGKAH CLEANING --}}
            <div class="card-section-label">
                <div class="icon-wrap icon-green"><i class="fas fa-broom"></i></div>
                <div><h4>Langkah Data Cleaning</h4><small>Kerjakan berurutan di Google Spreadsheet — tandai setelah selesai</small></div>
            </div>

            <div class="info-alert-green">
                <i class="fas fa-circle-info" style="flex-shrink:0;margin-top:1px;"></i>
                <div>Kerjakan di Google Spreadsheet yang berisi hasil survei dari Sintaks 1. Tandai tiap langkah setelah selesai dikerjakan.</div>
            </div>

            @php $steps = [
                ['c1','fa-copy','BACKUP Data Asli','Klik kanan tab sheet → <strong>Duplicate</strong>. Rename menjadi <strong>"Sheet Data Asli"</strong>. Jangan pernah edit sheet backup ini.'],
                ['c2','fa-magnifying-glass','IDENTIFIKASI Masalah','Gunakan <strong>filter</strong> untuk temukan sel kosong. Tandai baris bermasalah warna merah. Catat di tabel dokumentasi di bawah.'],
                ['c3','fa-trash-can','HAPUS DUPLIKAT','Masuk ke <strong>Data → Data Cleanup → Remove Duplicates</strong>. Pilih semua kolom sebagai acuan.'],
                ['c4','fa-text-slash','STANDARISASI Format','Seragamkan teks dengan <code>=PROPER()</code>. Samakan format tanggal. Pastikan kolom numerik bebas teks.'],
                ['c5','fa-band-aid','TANGANI Missing Value','Isi kosong numerik dengan <strong>=AVERAGE()</strong>, kolom kategori dengan <strong>nilai modus</strong> (terbanyak).'],
                ['c6','fa-circle-check','VERIFIKASI Dataset','Jalankan ulang filter. Pastikan tidak ada baris kosong, duplikat, atau format tidak konsisten.'],
            ]; @endphp

            <div class="steps-list" id="stepsList">
                @foreach($steps as $idx => $step)
                <label class="step-item {{ $myProgress ? 'checked' : '' }}" for="{{ $step[0] }}">
                    <div class="step-num">{{ $idx + 1 }}</div>
                    <input class="step-check" type="checkbox" id="{{ $step[0] }}" {{ $myProgress ? 'checked' : '' }}>
                    <div class="step-label">
                        <strong>{{ $step[2] }}:</strong> {!! $step[3] !!}
                    </div>
                </label>
                @endforeach
            </div>

            {{-- PEMISAH --}}
            <hr style="border:0;border-top:1px dashed var(--border);margin:1.75rem 0;">

            {{-- BAGIAN 2: TABEL DOKUMENTASI --}}
            <div class="card-section-label">
                <div class="icon-wrap icon-amber"><i class="fas fa-table-list"></i></div>
                <div>
                    <h4>Tabel Dokumentasi Masalah Data</h4>
                    <small>Referensi masalah umum — catat masalah aktual kelompokmu di Google Spreadsheet</small>
                </div>
            </div>

            <div style="background:var(--accent-light);border:1px solid #fde68a;border-radius:var(--radius-md);padding:.8rem 1rem;font-size:.84rem;color:#92400e;margin-bottom:1rem;display:flex;align-items:flex-start;gap:.5rem;">
                <i class="fas fa-triangle-exclamation" style="flex-shrink:0;margin-top:1px;"></i>
                <div>Tabel ini adalah <strong>contoh referensi</strong>. Catat masalah aktual yang ditemukan kelompokmu langsung di Google Spreadsheet (buat sheet baru bernama "Dokumentasi Cleaning").</div>
            </div>

            <div class="table-wrap">
                <table class="table-custom" style="font-size:.83rem;">
                    <thead>
                        <tr>
                            <th style="width:36px;">No</th>
                            <th>Jenis Masalah</th>
                            <th>Kolom Terdampak</th>
                            <th style="width:70px;">Jumlah</th>
                            <th>Teknik Penanganan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $contohMasalah = [
                            ['Duplikat data','Seluruh baris','...','Remove Duplicates via Data → Data Cleanup'],
                            ['Missing value (sel kosong)','Kolom jam_belajar, kelas','...','Rata-rata (numerik) atau modus (kategori)'],
                            ['Format teks tidak konsisten','Kolom nama, kelas','...','=PROPER() untuk standarisasi'],
                            ['Format tanggal tidak seragam','Kolom tanggal_isi','...','Format ulang ke DD/MM/YYYY'],
                            ['Nilai outlier','Kolom jam_belajar','...','Tandai & diskusikan apakah dihapus/dikoreksi'],
                        ]; @endphp
                        @foreach($contohMasalah as $i => $m)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td style="font-weight:500;color:var(--ink);">{{ $m[0] }}</td>
                            <td>{{ $m[1] }}</td>
                            <td style="text-align:center;font-weight:700;color:var(--ink-soft);">{{ $m[2] }}</td>
                            <td>{{ $m[3] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- PEMISAH --}}
            <hr style="border:0;border-top:1px dashed var(--border);margin:1.75rem 0;">

            {{-- BAGIAN 3: KUMPULKAN LINK --}}
            <div class="card-section-label">
                <div class="icon-wrap icon-green"><i class="fas fa-table"></i></div>
                <div><h4>Kumpulkan Link Spreadsheet</h4><small>Tempel link Google Spreadsheet setelah semua langkah cleaning selesai</small></div>
            </div>

            <div class="info-alert">
                <i class="fas fa-lightbulb" style="flex-shrink:0;margin-top:1px;"></i>
                <div>Pastikan Spreadsheet diset ke <strong>"Anyone with the link can view"</strong> agar Guru bisa memeriksa data bersihmu. Klik <em>Share</em> → ubah akses.</div>
            </div>

            <form action="{{ url('/pbl/organisasi/store') }}" method="POST">
                @csrf
                <div class="step-form-wrap">
                    <label style="font-size:.85rem;font-weight:700;color:var(--green-dark);display:block;margin-bottom:.6rem;">
                        <i class="fas fa-link me-1"></i> Link Google Spreadsheet (Data Bersih):
                    </label>
                    <div style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:center;">
                        <input
                            type="url"
                            name="file_url"
                            class="input-url"
                            placeholder="https://docs.google.com/spreadsheets/d/..."
                            value="{{ $myProgress->file_url ?? '' }}"
                            required
                            style="flex:1;min-width:240px;"
                        >
                        <button type="submit" class="btn-simpan">
                            <i class="fas fa-save"></i> Simpan Progres
                        </button>
                    </div>
                    @if(isset($myProgress->file_url) && $myProgress->file_url)
                    <div style="margin-top:.75rem;font-size:.82rem;color:var(--green-dark);display:flex;align-items:center;gap:.4rem;">
                        <i class="fas fa-circle-check"></i>
                        <span>Spreadsheet sudah tersimpan. Kamu bisa update link jika diperlukan.</span>
                    </div>
                    @endif
                </div>
            </form>

            {{-- NAVIGASI --}}
            @if(isset($myProgress->file_url) && $myProgress->file_url)
            <div style="margin-top:1.5rem;padding-top:1.25rem;border-top:1px dashed var(--border);display:flex;justify-content:space-between;align-items:center;">
                <button class="btn-back" onclick="switchOriTab('kelompok', document.querySelectorAll('.ori-tab-btn')[0])">
                    <i class="fas fa-arrow-left"></i> Kembali
                </button>
                <a href="{{ route('pbl.penyelidikan') }}" class="btn-lanjut">
                    Lanjut ke Sintaks 3 · Penyelidikan <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            @else
            <div style="margin-top:1.25rem;padding-top:1rem;border-top:1px dashed var(--border);display:flex;justify-content:space-between;align-items:center;">
                <button class="btn-back" onclick="switchOriTab('kelompok', document.querySelectorAll('.ori-tab-btn')[0])">
                    <i class="fas fa-arrow-left"></i> Kembali
                </button>
                <span style="font-size:.84rem;color:var(--ink-soft);font-style:italic;">
                    <i class="fas fa-lock me-1"></i> Simpan link dulu untuk lanjut.
                </span>
            </div>
            @endif

        </div>
    </div>

    <script>
    function switchOriTab(name, btn) {
        document.querySelectorAll('.ori-tab-pane').forEach(function(p){ p.classList.remove('active'); });
        document.querySelectorAll('.ori-tab-btn').forEach(function(b){ b.classList.remove('active'); });
        document.getElementById('pane-' + name).classList.add('active');
        btn.classList.add('active');
        window.scrollTo({ top: document.getElementById('oriTabs').offsetTop - 80, behavior:'smooth' });
    }

    document.querySelectorAll('.step-item').forEach(function(label) {
        label.addEventListener('click', function() {
            var cb = this.querySelector('input[type=checkbox]');
            setTimeout(function() {
                label.classList.toggle('checked', cb.checked);
            }, 0);
        });
    });

    @if(session('success'))
    window.addEventListener('DOMContentLoaded', function() {
        switchOriTab('cleaning', document.querySelectorAll('.ori-tab-btn')[1]);
    });
    @endif
    </script>

    @endif
</div>

@endsection