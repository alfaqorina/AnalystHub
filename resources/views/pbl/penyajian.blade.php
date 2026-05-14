@extends('layouts.app')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
    --brand:#4f46e5;--brand-dark:#3730a3;--brand-light:#eef2ff;
    --violet:#7c3aed;--violet-light:#ede9fe;
    --green:#059669;--green-mid:#10b981;--green-light:#d1fae5;--green-dark:#065f46;--green-soft:#f0fdf4;
    --blue:#1e40af;--blue-light:#dbeafe;--blue-soft:#eff6ff;
    --orange:#f97316;--orange-light:#fff7ed;
    --accent:#f59e0b;--accent-light:#fef3c7;
    --success:#10b981;--danger:#ef4444;
    --ink:#0f172a;--ink-mid:#475569;--ink-soft:#94a3b8;
    --surface:#f8fafc;--card:#ffffff;--border:#e2e8f0;
    --teacher-bg:#0f172a;--teacher-mid:#1e293b;
    --radius-xl:28px;--radius-lg:20px;--radius-md:14px;--radius-sm:10px;--radius-pill:999px;
    --shadow-sm:0 1px 3px rgba(0,0,0,.06);--shadow-md:0 4px 16px rgba(0,0,0,.08);
    --shadow-lg:0 12px 40px rgba(0,0,0,.10);--shadow-green:0 8px 32px rgba(5,150,105,.22);
}
body{background:var(--surface);font-family:'Poppins',sans-serif;color:var(--ink);min-height:100vh;}
h1,h2,h3,h4,h5,h6{font-family:'Poppins',sans-serif;}
.ori-wrap{max-width:1080px;margin:0 auto;padding:2.5rem 1.5rem 5rem;}

/* BREADCRUMB */
.breadcrumb-pill{display:inline-flex;align-items:center;gap:.5rem;background:var(--card);
    border:1px solid var(--border);border-radius:var(--radius-pill);padding:7px 18px;
    font-size:.82rem;color:var(--ink-mid);box-shadow:var(--shadow-sm);}
.breadcrumb-pill a{color:var(--ink-mid);text-decoration:none;}
.breadcrumb-pill a:hover{color:var(--green);}
.breadcrumb-pill .sep{color:var(--ink-soft);}
.breadcrumb-pill .current{color:var(--green);font-weight:600;}

/* HERO */
.hero{position:relative;overflow:hidden;border-radius:var(--radius-xl);
    padding:3.5rem;margin:1.5rem 0 2.5rem;color:#fff;}
.hero.student{background:linear-gradient(135deg,#064e3b 0%,#059669 60%,#10b981 100%);}
.hero.teacher{background:linear-gradient(135deg,var(--teacher-bg) 0%,var(--teacher-mid) 100%);}
.hero-bg-shapes{position:absolute;inset:0;pointer-events:none;overflow:hidden;}
.hero-bg-shapes span{position:absolute;border-radius:50%;background:rgba(255,255,255,.06);}
.hero-bg-shapes span:nth-child(1){width:320px;height:320px;right:-60px;top:-80px;}
.hero-bg-shapes span:nth-child(2){width:180px;height:180px;right:160px;bottom:-60px;background:rgba(255,255,255,.04);}
.hero-bg-shapes span:nth-child(3){width:80px;height:80px;right:80px;top:40px;background:rgba(255,255,255,.08);}
.hero-tag{display:inline-flex;align-items:center;gap:.5rem;background:rgba(255,255,255,.15);
    backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.25);border-radius:var(--radius-pill);
    padding:5px 14px;font-size:.78rem;font-weight:600;letter-spacing:.8px;text-transform:uppercase;margin-bottom:1.25rem;}
.hero h1{font-size:clamp(2rem,5vw,3.2rem);font-weight:800;line-height:1.1;letter-spacing:-1.5px;margin-bottom:.75rem;}
.hero p{font-size:1.05rem;font-weight:300;color:rgba(255,255,255,.72);max-width:560px;line-height:1.65;}
.hero-meta{display:flex;flex-wrap:wrap;gap:.75rem;margin-top:2rem;}
.hero-chip{display:inline-flex;align-items:center;gap:.4rem;background:rgba(255,255,255,.12);
    border:1px solid rgba(255,255,255,.2);border-radius:var(--radius-pill);padding:5px 14px;font-size:.82rem;font-weight:500;}

/* TAB NAV */
.ori-tabs{display:flex;gap:0;border-bottom:2px solid var(--border);margin-bottom:1.5rem;overflow-x:auto;scrollbar-width:none;}
.ori-tabs::-webkit-scrollbar{display:none;}
.ori-tab-btn{display:inline-flex;align-items:center;gap:.45rem;padding:.65rem 1.25rem;
    font-size:.85rem;font-weight:600;color:var(--ink-soft);background:transparent;border:none;
    border-bottom:2px solid transparent;margin-bottom:-2px;cursor:pointer;
    font-family:'Poppins',sans-serif;transition:.2s;white-space:nowrap;flex-shrink:0;}
.ori-tab-btn:hover{color:var(--green);}
.ori-tab-btn.active{color:var(--green);border-bottom-color:var(--green);}
.ori-tab-btn .tab-badge{background:var(--green);color:#fff;font-size:.65rem;font-weight:800;
    padding:1px 6px;border-radius:999px;line-height:1.4;}
.ori-tab-btn.done-tab .tab-badge{background:var(--success);}
.ori-tab-btn .tab-badge.pending{background:var(--accent);color:#92400e;}
.ori-tab-pane{display:none;}
.ori-tab-pane.active{display:block;animation:fadeUp .25s ease;}
@keyframes fadeUp{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}

/* CARDS */
.card-glass{background:var(--card);border:1px solid var(--border);border-radius:var(--radius-xl);
    box-shadow:var(--shadow-md);padding:2rem 2.25rem;margin-bottom:1.5rem;transition:box-shadow .25s;}
.card-glass:hover{box-shadow:var(--shadow-lg);}
.card-section-label{display:flex;align-items:center;gap:.75rem;margin-bottom:1.25rem;}
.card-section-label .icon-wrap{width:44px;height:44px;border-radius:var(--radius-md);
    display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0;}
.icon-green{background:var(--green-light);color:var(--green-dark);}
.icon-blue{background:var(--blue-light);color:var(--blue);}
.icon-amber{background:var(--accent-light);color:#b45309;}
.card-section-label h4{font-size:1.1rem;font-weight:700;color:var(--ink);margin:0;}
.card-section-label small{font-size:.8rem;color:var(--ink-soft);display:block;margin-top:1px;}

/* LKPD BLOCK */
.lkpd-head{padding:1rem 1.5rem;color:#fff;border-radius:var(--radius-lg) var(--radius-lg) 0 0;
    display:flex;align-items:center;gap:.875rem;}
.lkpd-head.green{background:linear-gradient(135deg,#064e3b 0%,var(--green-mid) 100%);}
.lkpd-head.blue{background:linear-gradient(135deg,var(--blue) 0%,#3b82f6 100%);}
.lkpd-head.red{background:linear-gradient(135deg,#991b1b 0%,#ef4444 100%);}
.lkpd-head .head-icon{width:38px;height:38px;border-radius:var(--radius-sm);
    background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;
    font-size:1rem;flex-shrink:0;}
.head-tag{font-size:.66rem;opacity:.72;text-transform:uppercase;letter-spacing:1px;}
.lkpd-head h5{font-size:.92rem;font-weight:700;margin:2px 0 0;}
.lkpd-body{background:var(--card);border:1px solid var(--border);
    border-top:none;border-radius:0 0 var(--radius-lg) var(--radius-lg);padding:1.5rem;}

/* TABLE */
.table-wrap{border-radius:var(--radius-lg);overflow:hidden;border:1px solid var(--border);overflow-x:auto;}
.table-custom{width:100%;border-collapse:collapse;min-width:480px;}
.table-custom thead tr{background:linear-gradient(135deg,#064e3b,var(--green));}
.table-custom thead th{padding:.75rem 1rem;color:#fff;font-size:.76rem;font-weight:700;
    letter-spacing:.5px;text-transform:uppercase;text-align:left;}
.table-custom tbody tr{border-bottom:1px solid var(--border);background:var(--card);transition:.15s;}
.table-custom tbody tr:last-child{border-bottom:none;}
.table-custom tbody tr:hover{background:var(--green-soft);}
.table-custom tbody td{padding:.75rem 1rem;font-size:.85rem;color:var(--ink-mid);vertical-align:top;}
.inline-input{width:100%;border:none;background:transparent;font-family:'Poppins',sans-serif;
    font-size:.83rem;color:var(--ink);outline:none;padding:4px 2px;resize:none;line-height:1.5;}
.inline-input:focus{outline:1px solid var(--green);border-radius:4px;padding:4px;}

/* INTERPRETASI */
.interp-block{border-radius:var(--radius-md);padding:1rem 1.25rem;margin-bottom:.875rem;border:1.5px solid transparent;}
.interp-1{background:#eff6ff;border-color:#93c5fd;}
.interp-2{background:#fff7ed;border-color:#fdba74;}
.interp-3{background:var(--green-soft);border-color:#6ee7b7;}
.interp-label{font-size:.73rem;font-weight:800;text-transform:uppercase;letter-spacing:.7px;
    margin-bottom:.5rem;display:flex;align-items:center;gap:.4rem;}
.interp-1 .interp-label{color:var(--blue);}
.interp-2 .interp-label{color:#c2410c;}
.interp-3 .interp-label{color:var(--green-dark);}
.interp-num{display:inline-flex;align-items:center;justify-content:center;
    width:24px;height:24px;border-radius:50%;font-size:.72rem;font-weight:800;flex-shrink:0;}
.interp-1 .interp-num{background:var(--blue);color:#fff;}
.interp-2 .interp-num{background:#ea580c;color:#fff;}
.interp-3 .interp-num{background:var(--green);color:#fff;}

/* ── UPLOAD PDF ── */
.upload-pdf-zone {
    position: relative;
    border: 2.5px dashed rgba(5,150,105,.3);
    border-radius: var(--radius-lg);
    background: var(--green-soft);
    padding: 3rem 2rem;
    text-align: center;
    cursor: pointer;
    transition: all .2s ease;
    display: block;
}
.upload-pdf-zone:hover,
.upload-pdf-zone.drag-over {
    border-color: var(--green);
    background: #d1fae570;
    transform: translateY(-2px);
    box-shadow: var(--shadow-green);
}
.upload-pdf-zone input[type=file] {
    position: absolute; inset: 0; opacity: 0;
    cursor: pointer; width: 100%; height: 100%;
}
.upz-icon   { font-size: 3rem; color: var(--green); display: block; margin-bottom: .65rem; transition: transform .2s; }
.upload-pdf-zone:hover .upz-icon { transform: translateY(-4px); }
.upz-title  { font-size: 1rem; font-weight: 800; color: var(--green-dark); margin-bottom: .3rem; }
.upz-sub    { font-size: .8rem; color: var(--ink-soft); }
.upz-badge  {
    display: inline-flex; align-items: center; gap: .4rem;
    background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5;
    border-radius: var(--radius-pill); padding: 3px 12px;
    font-size: .73rem; font-weight: 700; margin-top: .6rem;
}

/* File selected state */
.file-selected-bar {
    display: flex; align-items: center; gap: .75rem;
    background: var(--green-light); border: 1.5px solid var(--green);
    border-radius: var(--radius-md); padding: .85rem 1rem; margin-top: .875rem;
}
.file-selected-bar .fsb-icon { font-size: 1.35rem; color: #ef4444; flex-shrink: 0; }
.file-selected-bar .fsb-info { flex: 1; }
.file-selected-bar .fsb-name { font-weight: 700; font-size: .87rem; color: var(--green-dark); }
.file-selected-bar .fsb-size { font-size: .73rem; color: var(--ink-soft); margin-top: 2px; }
.file-selected-bar .fsb-clear {
    background: none; border: none; cursor: pointer;
    color: var(--danger); font-size: 1rem; padding: 0; flex-shrink: 0;
    transition: transform .15s;
}
.file-selected-bar .fsb-clear:hover { transform: scale(1.2); }

/* Existing file badge */
.existing-file-card {
    display: flex; align-items: center; gap: .875rem;
    background: var(--green-soft); border: 1px solid #6ee7b7;
    border-radius: var(--radius-md); padding: .9rem 1.1rem; margin-top: 1rem;
}
.efc-icon  { font-size: 1.75rem; color: #ef4444; flex-shrink: 0; }
.efc-body  { flex: 1; }
.efc-title { font-weight: 700; font-size: .88rem; color: var(--green-dark); }
.efc-sub   { font-size: .75rem; color: var(--ink-soft); margin-top: 2px; }

/* FORM */
.input-lkpd{width:100%;padding:.75rem 1rem;font-size:.88rem;border:1.5px solid var(--border);
    border-radius:var(--radius-md);background:var(--card);color:var(--ink);outline:none;
    transition:.2s;font-family:'Poppins',sans-serif;resize:vertical;}
.input-lkpd:focus{border-color:var(--green);box-shadow:0 0 0 3px rgba(5,150,105,.1);}
.input-lkpd::placeholder{color:var(--ink-soft);}
.step-form-wrap{background:var(--green-soft);border:2px dashed rgba(5,150,105,.25);
    border-radius:var(--radius-lg);padding:1.5rem;transition:border-color .2s;}
.step-form-wrap:focus-within{border-color:var(--green);}

/* BUTTONS */
.btn-lanjut{display:inline-flex;align-items:center;gap:.6rem;
    background:linear-gradient(135deg,var(--green-dark),var(--green-mid));
    color:#fff;border:none;padding:.75rem 1.75rem;border-radius:var(--radius-pill);
    font-weight:700;font-size:.9rem;font-family:'Poppins',sans-serif;
    box-shadow:var(--shadow-green);cursor:pointer;transition:.2s;text-decoration:none;}
.btn-lanjut:hover{transform:translateY(-2px);box-shadow:0 12px 32px rgba(5,150,105,.3);color:#fff;}
.btn-lanjut.locked{background:var(--border);color:var(--ink-soft);pointer-events:none;box-shadow:none;}
.btn-lanjut:disabled{background:var(--border);color:var(--ink-soft);pointer-events:none;box-shadow:none;}
.btn-back{display:inline-flex;align-items:center;gap:.6rem;border:1.5px solid var(--border);
    color:var(--ink-mid);background:var(--card);padding:.7rem 1.5rem;
    border-radius:var(--radius-pill);font-weight:600;font-size:.88rem;
    text-decoration:none;transition:.2s;cursor:pointer;font-family:'Poppins',sans-serif;}
.btn-back:hover{border-color:var(--ink-mid);color:var(--ink);}
.nav-actions{display:flex;justify-content:space-between;align-items:center;
    flex-wrap:wrap;gap:.75rem;margin-top:1.25rem;padding-top:1.25rem;
    border-top:1px dashed var(--border);}

/* DOWNLOAD TEMPLATE */
.download-template{display:inline-flex;align-items:center;gap:.5rem;
    background:var(--accent-light);border:1px solid #fde68a;color:#92400e;
    border-radius:var(--radius-pill);padding:.55rem 1.25rem;
    font-size:.82rem;font-weight:700;text-decoration:none;transition:.2s;}
.download-template:hover{background:#fde68a;color:#78350f;}

/* TOAST */
.toast-container{position:fixed;top:80px;right:20px;z-index:9999;
    display:flex;flex-direction:column;gap:.5rem;pointer-events:none;}
.toast-alert{display:flex;align-items:flex-start;gap:10px;padding:12px 15px;
    border-radius:var(--radius-md);min-width:290px;max-width:390px;
    box-shadow:0 8px 30px rgba(0,0,0,.14);pointer-events:all;
    animation:toastIn .35s cubic-bezier(.34,1.56,.64,1);transition:all .3s ease;}
.toast-alert.hiding{opacity:0;transform:translateX(30px);}
@keyframes toastIn{from{opacity:0;transform:translateX(40px) scale(.95)}to{opacity:1;transform:translateX(0) scale(1)}}
.toast-success{background:#f0fdf4;border:1px solid #bbf7d0;}.toast-success .t-icon{color:#16a34a;}
.toast-error  {background:#fef2f2;border:1px solid #fecaca;}.toast-error   .t-icon{color:#dc2626;}
.toast-warning{background:#fffbeb;border:1px solid #fde68a;}.toast-warning .t-icon{color:#d97706;}
.toast-info   {background:#eff6ff;border:1px solid #bfdbfe;}.toast-info    .t-icon{color:#2563eb;}
.t-icon{font-size:1.05rem;flex-shrink:0;margin-top:1px;}
.t-body{flex:1;}
.t-title{font-weight:700;font-size:.82rem;color:var(--ink);}
.t-msg{font-size:.76rem;color:var(--ink-mid);margin-top:2px;line-height:1.4;}
.t-close{background:none;border:none;cursor:pointer;color:var(--ink-soft);font-size:.82rem;padding:0;flex-shrink:0;}

/* ALERTS */
.info-alert{background:var(--blue-soft);border:1px solid var(--blue-light);border-radius:var(--radius-md);
    padding:.8rem 1rem;font-size:.84rem;color:var(--blue);
    display:flex;align-items:flex-start;gap:.6rem;margin-bottom:1rem;}
.info-alert-red{background:#fef2f2;border:1px solid #fecaca;border-radius:var(--radius-md);
    padding:.8rem 1rem;font-size:.84rem;color:#991b1b;
    display:flex;align-items:flex-start;gap:.6rem;margin-bottom:1rem;}
.info-alert-yellow{background:var(--accent-light);border:1px solid #fde68a;border-radius:var(--radius-md);
    padding:.8rem 1rem;font-size:.84rem;color:#92400e;
    display:flex;align-items:flex-start;gap:.6rem;margin-bottom:1rem;}
.info-alert-green{background:var(--green-soft);border:1px solid #6ee7b7;border-radius:var(--radius-md);
    padding:.8rem 1rem;font-size:.84rem;color:var(--green-dark);
    display:flex;align-items:flex-start;gap:.6rem;}
.flash-alert{display:flex;align-items:center;gap:.75rem;background:var(--green-light);
    border:1px solid #6ee7b7;border-radius:var(--radius-md);padding:.9rem 1.1rem;
    margin-bottom:1.5rem;font-size:.9rem;color:var(--green-dark);font-weight:500;}
.flash-alert button{margin-left:auto;background:none;border:none;cursor:pointer;
    color:var(--green-dark);font-size:1rem;opacity:.6;}

/* STATS GURU */
.stats-row{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.5rem;}
.stat-card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);
    padding:1.5rem;text-align:center;box-shadow:var(--shadow-sm);}
.stat-card .stat-label{font-size:.72rem;font-weight:700;text-transform:uppercase;
    letter-spacing:.8px;color:var(--ink-soft);margin-bottom:.4rem;}
.stat-card .stat-val{font-size:2.4rem;font-weight:800;line-height:1;}
.stat-card.total .stat-val{color:var(--ink);}
.stat-card.done{border-bottom:3px solid var(--success);}.stat-card.done .stat-val{color:var(--success);}
.stat-card.undone{border-bottom:3px solid var(--danger);}.stat-card.undone .stat-val{color:var(--danger);}

/* BADGE */
.badge-pill{display:inline-flex;align-items:center;gap:.3rem;padding:3px 12px;
    border-radius:var(--radius-pill);font-size:.75rem;font-weight:700;}
.badge-success{background:var(--green-light);color:var(--green-dark);}
.badge-warning{background:var(--accent-light);color:#92400e;}
.badge-slate{background:#f1f5f9;color:var(--ink-mid);}
.btn-sm-pill{display:inline-flex;align-items:center;gap:.35rem;padding:5px 14px;
    border-radius:var(--radius-pill);font-size:.8rem;font-weight:600;
    text-decoration:none;transition:.2s;cursor:pointer;border:none;}
.btn-dark-pill{background:var(--ink);color:#fff;}.btn-dark-pill:hover{background:#1e293b;}
.btn-green-pill{background:var(--green-light);color:var(--green-dark);}
.btn-green-pill:hover{background:#a7f3d0;}

.progress-dot{display:inline-flex;align-items:center;gap:.4rem;padding:5px 14px;
    border-radius:var(--radius-pill);font-size:.78rem;font-weight:700;}
.dot-active{background:var(--green-light);color:var(--green-dark);}
.dot-dot{width:7px;height:7px;border-radius:50%;background:currentColor;animation:blink 1.4s ease-in-out infinite;}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}

@media(max-width:640px){
    .hero{padding:2rem 1.5rem;}.hero h1{font-size:2rem;}
    .stats-row{grid-template-columns:1fr 1fr;}.card-glass{padding:1.25rem;}
    .upload-pdf-zone{padding:2rem 1rem;}
}
</style>

{{-- Toast Container --}}
<div class="toast-container" id="toastContainer"></div>

<div class="ori-wrap">

@if(session('success'))
<div class="flash-alert" id="sessionFlash" role="alert">
    <i class="fas fa-check-circle"></i>
    <span><strong>Berhasil!</strong> {{ session('success') }}</span>
    <button onclick="this.parentElement.remove()">×</button>
</div>
@endif
@if(session('error'))
<div class="flash-alert" style="background:#fef2f2;border-color:#fecaca;color:#991b1b;" role="alert">
    <i class="fas fa-exclamation-circle"></i>
    <span>{{ session('error') }}</span>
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
        <a href="{{ route('pbl.organisasi') }}">Sintaks 2</a>
        <span class="sep">/</span>
        <a href="{{ route('pbl.penyelidikan') }}">Sintaks 3</a>
        <span class="sep">/</span>
        <span class="current">Sintaks 4 · Visualisasi & Laporan</span>
    </div>
</div>

{{-- HERO --}}
@php $isGuru = in_array(Auth::user()->role,['guru','admin']); @endphp
<div class="hero {{ $isGuru ? 'teacher' : 'student' }}">
    <div class="hero-bg-shapes"><span></span><span></span><span></span></div>
    <div class="hero-tag"><i class="fas fa-circle-dot" style="font-size:.65rem;"></i> Sintaks PBL 4 dari 5</div>
    @if($isGuru)
        <h1>Monitoring<br>Penyajian Hasil</h1>
        <p>Pantau visualisasi, interpretasi, dan laporan PDF yang dikumpulkan tiap kelompok.</p>
        <div class="hero-meta">
            <div class="hero-chip"><i class="fas fa-chalkboard-teacher"></i> Panel Guru</div>
            <div class="hero-chip"><i class="fas fa-layer-group"></i> Semua Kelompok</div>
            <div class="hero-chip"><i class="fas fa-clock"></i> Pertemuan 4</div>
        </div>
    @else
        <h1>Visualisasi &amp;<br>Penyajian Hasil</h1>
        <p>Siswa menyusun, mengembangkan, dan menyajikan hasil kerja kelompok secara sistematis dan terstruktur.</p>
        <div class="hero-meta">
            <div class="hero-chip"><i class="fas fa-chart-pie"></i> Visualisasi</div>
            <div class="hero-chip"><i class="fas fa-brain"></i> Interpretasi</div>
            <div class="hero-chip"><i class="fas fa-file-pdf"></i> Laporan PDF</div>
            @if(isset($myProgress) && $myProgress && !empty($myProgress->viz_judul))
            <div class="progress-dot dot-active"><span class="dot-dot"></span> Progress Tersimpan</div>
            @endif
        </div>
    @endif
</div>

{{-- ══════ GURU ══════ --}}
@if($isGuru)

<div class="stats-row">
    <div class="stat-card total"><div class="stat-label">Total Kelompok</div><div class="stat-val">{{ $totalKelompok }}</div></div>
    <div class="stat-card done"><div class="stat-label">Sudah Submit</div><div class="stat-val">{{ $sudahSubmit }}</div></div>
    <div class="stat-card undone"><div class="stat-label">Belum Submit</div><div class="stat-val">{{ $belumSubmit }}</div></div>
</div>

<div class="card-glass">
    <div class="card-section-label">
        <div class="icon-wrap icon-green"><i class="fas fa-list-check"></i></div>
        <div><h4>Progress Kelompok – Sintaks 4</h4><small>Pantau visualisasi, interpretasi, dan laporan PDF tiap kelompok</small></div>
    </div>
    <div class="table-wrap">
        <table class="table-custom">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th>Kelompok</th>
                    <th>Visualisasi</th>
                    <th>Interpretasi</th>
                    <th>Laporan PDF</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groups as $i => $group)
                @php
                    $anggotaIds = DB::table('anggota_kelompok')
                        ->where('id_kelompok', $group->id_kelompok)->pluck('id_siswa');
                    $p = DB::table('pbl_progress')
                        ->where('tahapan','penyajian')->whereIn('id_user', $anggotaIds)->first();
                @endphp
                <tr>
                    <td style="text-align:center;color:var(--ink-soft);font-size:.8rem;">{{ $i+1 }}</td>
                    <td><span style="font-weight:700;color:var(--green-dark);">{{ $group->nama_kelompok }}</span></td>
                    <td>
                        @if($p && !empty($p->viz_judul))
                            <span class="badge-pill badge-success"><i class="fas fa-circle-check" style="font-size:.65rem;"></i> Terisi</span>
                        @else
                            <span class="badge-pill badge-warning"><i class="fas fa-clock" style="font-size:.65rem;"></i> Belum</span>
                        @endif
                    </td>
                    <td>
                        @if($p && !empty($p->interpretasi_apa))
                            <span class="badge-pill badge-success"><i class="fas fa-circle-check" style="font-size:.65rem;"></i> Terisi</span>
                        @else
                            <span class="badge-pill badge-slate">Belum</span>
                        @endif
                    </td>
                    <td>
                        @if($p && !empty($p->file_laporan))
                            <a href="{{ Storage::url($p->file_laporan) }}" target="_blank" class="btn-sm-pill btn-green-pill">
                                <i class="fas fa-file-pdf me-1"></i> Lihat PDF
                            </a>
                        @else
                            <span class="badge-pill badge-slate">Belum</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('pbl.monitoring.detail', $group->id_kelompok) }}?tahap=penyajian"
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

{{-- ══════ SISWA — 3 TAB ══════ --}}
@else

<div class="info-alert-yellow">
    <i class="fas fa-bell" style="flex-shrink:0;margin-top:1px;"></i>
    <div><strong>Pengingat:</strong> Isi ketiga tab secara lengkap. Laporan <strong>wajib diupload dalam format PDF</strong> — format lain tidak diterima.</div>
</div>

{{-- TAB NAV --}}
<div class="ori-tabs" id="oriTabs">
    @php
        $tab1done = isset($myProgress) && $myProgress && !empty($myProgress->viz_judul);
        $tab2done = isset($myProgress) && $myProgress && !empty($myProgress->interpretasi_apa);
        $tab3done = isset($myProgress) && $myProgress && !empty($myProgress->file_laporan);
    @endphp
    <button class="ori-tab-btn active {{ $tab1done ? 'done-tab' : '' }}" onclick="switchOriTab(0,this)">
        <i class="fas fa-chart-pie"></i> Visualisasi
        <span class="tab-badge {{ $tab1done ? '' : 'pending' }}">
            @if($tab1done) <i class="fas fa-check"></i> @else 1 @endif
        </span>
    </button>
    <button class="ori-tab-btn {{ $tab2done ? 'done-tab' : '' }}" onclick="switchOriTab(1,this)">
        <i class="fas fa-brain"></i> Interpretasi
        <span class="tab-badge {{ $tab2done ? '' : 'pending' }}">
            @if($tab2done) <i class="fas fa-check"></i> @else 2 @endif
        </span>
    </button>
    <button class="ori-tab-btn {{ $tab3done ? 'done-tab' : '' }}" onclick="switchOriTab(2,this)">
        <i class="fas fa-file-pdf"></i> Upload Laporan
        <span class="tab-badge {{ $tab3done ? '' : 'pending' }}">
            @if($tab3done) <i class="fas fa-check"></i> @else 3 @endif
        </span>
    </button>
</div>

<form action="{{ url('/pbl/penyajian/store') }}" method="POST"
      enctype="multipart/form-data" id="penyajianForm">
@csrf

{{-- ══ TAB 1: VISUALISASI ══ --}}
<div class="ori-tab-pane active" id="pane-0">
    <div style="border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-sm);margin-bottom:1.25rem;">
        <div class="lkpd-head green">
            <div class="head-icon"><i class="fas fa-chart-bar"></i></div>
            <div><div class="head-tag">Sintaks 4 · Tab 1</div><h5>Visualisasi Data & Upload Foto Grafik</h5></div>
        </div>
        <div class="lkpd-body">

            <div class="info-alert">
                <i class="fas fa-lightbulb" style="flex-shrink:0;margin-top:1px;"></i>
                <div>Buat <strong>1 grafik</strong> di Google Spreadsheet → screenshot → upload foto di bawah. Pilih jenis grafik yang paling sesuai dengan data kelompokmu.</div>
            </div>

            {{-- Pilihan jenis grafik --}}
            <div style="display:flex;flex-wrap:wrap;gap:.5rem;margin-bottom:1.25rem;">
                @foreach([['📊','Bar Chart','Perbandingan'],['🥧','Pie Chart','Proporsi'],['📈','Line Chart','Tren'],['🔵','Scatter','Hubungan 2 variabel']] as $g)
                <div style="display:flex;align-items:center;gap:.4rem;padding:.35rem .75rem;background:var(--surface);border:1px solid var(--border);border-radius:8px;font-size:.75rem;">
                    <span>{{ $g[0] }}</span><strong>{{ $g[1] }}</strong><span style="color:var(--ink-soft);">· {{ $g[2] }}</span>
                </div>
                @endforeach
            </div>

            {{-- Form 1 grafik — layout vertikal --}}
            <div style="display:grid;gap:.75rem;margin-bottom:1.5rem;">

                <div style="display:grid;grid-template-columns:160px 1fr;gap:.5rem;align-items:center;padding:.7rem .9rem;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);">
                    <label style="font-size:.82rem;font-weight:600;color:var(--ink);">Judul Grafik</label>
                    <input type="text" name="viz_judul" class="input-lkpd" style="padding:.55rem .75rem;"
                           placeholder="Contoh: Distribusi Jam Belajar Siswa"
                           value="{{ old('viz_judul', $myProgress->viz_judul ?? '') }}">
                </div>

                <div style="display:grid;grid-template-columns:160px 1fr;gap:.5rem;align-items:center;padding:.7rem .9rem;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);">
                    <label style="font-size:.82rem;font-weight:600;color:var(--ink);">Jenis Grafik</label>
                    <select name="viz_jenis" class="input-lkpd" style="padding:.55rem .75rem;cursor:pointer;">
                        <option value="">— Pilih —</option>
                        @foreach(['Bar Chart','Pie Chart','Line Chart','Scatter Plot','Column Chart'] as $opt)
                        <option value="{{ $opt }}" {{ ($myProgress->viz_jenis ?? '') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="display:grid;grid-template-columns:160px 1fr;gap:.5rem;align-items:center;padding:.7rem .9rem;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);">
                    <label style="font-size:.82rem;font-weight:600;color:var(--ink);">Sumbu X</label>
                    <input type="text" name="viz_sumbu_x" class="input-lkpd" style="padding:.55rem .75rem;"
                           placeholder="Contoh: Kelas, Metode Belajar"
                           value="{{ old('viz_sumbu_x', $myProgress->viz_sumbu_x ?? '') }}">
                </div>

                <div style="display:grid;grid-template-columns:160px 1fr;gap:.5rem;align-items:center;padding:.7rem .9rem;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);">
                    <label style="font-size:.82rem;font-weight:600;color:var(--ink);">Sumbu Y</label>
                    <input type="text" name="viz_sumbu_y" class="input-lkpd" style="padding:.55rem .75rem;"
                           placeholder="Contoh: Jumlah Siswa, Skor"
                           value="{{ old('viz_sumbu_y', $myProgress->viz_sumbu_y ?? '') }}">
                </div>

                <div style="padding:.7rem .9rem;background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-md);">
                    <label style="font-size:.82rem;font-weight:600;color:var(--ink);display:block;margin-bottom:.4rem;">Temuan Utama</label>
                    <textarea name="viz_temuan" class="input-lkpd" rows="2"
                              placeholder="Apa pola atau angka paling menonjol yang terlihat di grafik ini?">{{ old('viz_temuan', $myProgress->viz_temuan ?? '') }}</textarea>
                </div>
            </div>

            {{-- Upload foto grafik --}}
            <div style="font-size:.82rem;font-weight:700;color:var(--ink);margin-bottom:.6rem;">
                <i class="fas fa-image me-1" style="color:var(--green);"></i> Upload Foto Screenshot Grafik
            </div>

            <label class="upload-pdf-zone" for="foto_grafik" id="uploadGrafikZone"
                   style="border-color:rgba(5,150,105,.3);background:var(--green-soft);">
                <input type="file" id="foto_grafik" name="foto_grafik"
                       accept="image/png,image/jpeg,image/jpg,image/webp"
                       onchange="handleGrafikSelect(this)">
                <i class="fas fa-image upz-icon" id="grafikIcon"></i>
                <div class="upz-title" id="grafikTitle">Klik atau seret foto grafik ke sini</div>
                <div class="upz-sub" id="grafikSub">PNG / JPG / WEBP · Maksimal 5 MB</div>
            </label>

            {{-- Preview foto terpilih --}}
            <div id="grafikBar" style="display:none;" class="file-selected-bar">
                <i class="fas fa-image fsb-icon" style="color:var(--green);"></i>
                <div class="fsb-info">
                    <div class="fsb-name" id="grafikName">—</div>
                    <div class="fsb-size" id="grafikSize">—</div>
                </div>
                <button type="button" class="fsb-clear" onclick="clearGrafik()">
                    <i class="fas fa-times-circle"></i>
                </button>
            </div>

            {{-- Preview gambar yang sudah tersimpan --}}
            @if(!empty($myProgress->viz_foto_grafik ?? ''))
            <div style="margin-top:1rem;background:var(--green-soft);border:1px solid #6ee7b7;border-radius:var(--radius-md);padding:.875rem;display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;">
                <img src="{{ Storage::url($myProgress->viz_foto_grafik) }}"
                     style="height:80px;border-radius:var(--radius-sm);object-fit:cover;border:1px solid var(--border);"
                     alt="Grafik tersimpan">
                <div style="flex:1;">
                    <div style="font-weight:700;font-size:.85rem;color:var(--green-dark);">Foto grafik sudah terupload</div>
                    <div style="font-size:.75rem;color:var(--ink-soft);">Pilih foto baru untuk mengganti</div>
                </div>
                <a href="{{ Storage::url($myProgress->viz_foto_grafik) }}" target="_blank"
                   class="btn-sm-pill btn-green-pill">
                    <i class="fas fa-eye"></i> Lihat
                </a>
            </div>
            @endif

        </div>
    </div>

    <div class="nav-actions">
        <a href="{{ route('pbl.penyelidikan') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Sintaks 3
        </a>
        <button type="button" class="btn-lanjut"
                onclick="switchOriTab(1,document.querySelectorAll('.ori-tab-btn')[1])">
            Lanjut ke Interpretasi <i class="fas fa-arrow-right"></i>
        </button>
    </div>
</div>

{{-- ══ TAB 2: INTERPRETASI ══ --}}
<div class="ori-tab-pane" id="pane-1">
    <div style="border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-sm);margin-bottom:1.25rem;">
        <div class="lkpd-head blue">
            <div class="head-icon"><i class="fas fa-brain"></i></div>
            <div><div class="head-tag">Sintaks 4 · Tab 2</div><h5>Apa Artinya Grafik Kamu?</h5></div>
        </div>
        <div class="lkpd-body">

            <div class="info-alert">
                <i class="fas fa-circle-info" style="flex-shrink:0;margin-top:1px;"></i>
                <div>Jawab 3 pertanyaan di bawah berdasarkan grafik yang sudah kamu buat. Pastikan selalu menyebut <strong>angka dari datamu</strong>, bukan jawaban umum.</div>
            </div>

            <div class="interp-block interp-1">
                <div class="interp-label"><span class="interp-num">1</span>Apa yang terlihat di grafik?</div>
                <p style="font-size:.77rem;color:var(--ink-soft);font-style:italic;margin-bottom:.6rem;">
                    Ceritakan isi grafik dengan angka yang jelas. Berapa jumlahnya? Berapa persennya?
                </p>
                <textarea name="interpretasi_apa" class="input-lkpd" rows="3"
                          placeholder="Contoh: Grafik batang menunjukkan bahwa 18 dari 40 siswa (45%) memilih belajar secara visual sebagai metode favorit mereka...">{{ old('interpretasi_apa', $myProgress->interpretasi_apa ?? '') }}</textarea>
            </div>

            <div class="interp-block interp-2">
                <div class="interp-label"><span class="interp-num">2</span>Ada pola apa di data kamu?</div>
                <p style="font-size:.77rem;color:var(--ink-soft);font-style:italic;margin-bottom:.6rem;">
                    Apakah ada kecenderungan tertentu? Misalnya, satu kategori jauh lebih banyak dari yang lain?
                </p>
                <textarea name="interpretasi_pola" class="input-lkpd" rows="3"
                          placeholder="Contoh: Siswa yang belajar lebih dari 2 jam per hari cenderung puas dengan pembelajaran — ada 25 dari 30 siswa di kategori ini yang memberi nilai kepuasan 4 atau 5...">{{ old('interpretasi_pola', $myProgress->interpretasi_pola ?? '') }}</textarea>
            </div>

            <div class="interp-block interp-3">
                <div class="interp-label"><span class="interp-num">3</span>Apa kesimpulan dan saranmu?</div>
                <p style="font-size:.77rem;color:var(--ink-soft);font-style:italic;margin-bottom:.6rem;">
                    Berdasarkan data di atas, apa yang bisa disimpulkan? Apa saran konkret yang bisa diberikan?
                </p>
                <textarea name="interpretasi_makna" class="input-lkpd" rows="3"
                          placeholder="Contoh: Data menunjukkan sebagian besar siswa lebih suka belajar visual. Saran: sekolah bisa memperbanyak penggunaan video dan infografis dalam pembelajaran...">{{ old('interpretasi_makna', $myProgress->interpretasi_makna ?? '') }}</textarea>
            </div>

        </div>
    </div>

    <div class="nav-actions">
        <button type="button" class="btn-back"
                onclick="switchOriTab(0,document.querySelectorAll('.ori-tab-btn')[0])">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        <button type="button" class="btn-lanjut"
                onclick="switchOriTab(2,document.querySelectorAll('.ori-tab-btn')[2])">
            Lanjut ke Upload Laporan <i class="fas fa-arrow-right"></i>
        </button>
    </div>
</div>

{{-- ══ TAB 3: UPLOAD LAPORAN ══ --}}
<div class="ori-tab-pane" id="pane-2">
    <div style="border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-sm);margin-bottom:1.25rem;">
        <div class="lkpd-head red">
            <div class="head-icon"><i class="fas fa-file-pdf"></i></div>
            <div>
                <div class="head-tag">Sintaks 4 · Tab 3 · Wajib PDF</div>
                <h5>Upload Laporan Mini Analisis Data</h5>
            </div>
        </div>
        <div class="lkpd-body">

            {{-- Download Template --}}
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;
                        background:var(--accent-light);border:1px solid #fde68a;
                        border-radius:var(--radius-md);padding:.875rem 1.1rem;margin-bottom:1.25rem;">
                <div>
                    <div style="font-weight:700;font-size:.88rem;color:#92400e;">
                        <i class="fas fa-file-word me-1"></i> Template Laporan Mini
                    </div>
                    <div style="font-size:.77rem;color:#b45309;margin-top:.15rem;">
                        Download → isi dengan data kelompok → export ke PDF → upload di bawah
                    </div>
                </div>
                <a href="{{ asset('assets/templates/Template_Laporan_Mini.docx') }}"
                   download class="download-template">
                    <i class="fas fa-download"></i> Download Template
                </a>
            </div>

            {{-- Aturan Format --}}
            <div class="info-alert-red">
                <i class="fas fa-circle-exclamation" style="flex-shrink:0;margin-top:1px;"></i>
                <div>
                    Laporan <strong>hanya diterima dalam format PDF</strong>.
                    Format DOC, DOCX, PPT, atau gambar tidak akan diterima sistem.
                    Ukuran maksimal <strong>10 MB</strong>.
                </div>
            </div>

            {{-- Upload Zone Utama --}}
            <label class="upload-pdf-zone" for="file_laporan" id="uploadZone">
                <input type="file" id="file_laporan" name="file_laporan"
                       accept="application/pdf,.pdf" onchange="handlePdfSelect(this)">
                <i class="fas fa-file-pdf upz-icon" id="upzIcon"></i>
                <div class="upz-title" id="upzTitle">Klik atau seret file PDF ke sini</div>
                <div class="upz-sub"   id="upzSub">Format: PDF saja · Maksimal 10 MB</div>
                <span class="upz-badge"><i class="fas fa-lock me-1"></i> Hanya PDF</span>
            </label>

            {{-- File terpilih --}}
            <div id="fileBar" style="display:none;" class="file-selected-bar">
                <i class="fas fa-file-pdf fsb-icon"></i>
                <div class="fsb-info">
                    <div class="fsb-name" id="fsbName">—</div>
                    <div class="fsb-size" id="fsbSize">—</div>
                </div>
                <button type="button" class="fsb-clear" onclick="clearPdf()" title="Hapus pilihan">
                    <i class="fas fa-times-circle"></i>
                </button>
            </div>

            {{-- File sudah tersimpan sebelumnya --}}
            @if(!empty($myProgress->file_laporan ?? ''))
            <div class="existing-file-card" id="existingFile">
                <i class="fas fa-file-pdf efc-icon"></i>
                <div class="efc-body">
                    <div class="efc-title">Laporan PDF sudah diupload</div>
                    <div class="efc-sub">Pilih file baru untuk mengganti laporan yang lama</div>
                </div>
                <a href="{{ Storage::url($myProgress->file_laporan) }}" target="_blank"
                   class="btn-sm-pill btn-green-pill">
                    <i class="fas fa-eye"></i> Lihat PDF
                </a>
            </div>
            @endif

            <hr style="border: 0; border-top: 1px dashed var(--border); margin: 1rem 0; opacity: 0.5;">
            {{-- Tombol Simpan --}}
            <div class="step-form-wrap">
                <div style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:center;justify-content:space-between;">
                    <div>
                        <div style="font-weight:700;font-size:.88rem;color:var(--green-dark);">
                            <i class="fas fa-save me-1"></i> Simpan Semua Progress Sintaks 4
                        </div>
                        <div style="font-size:.77rem;color:var(--ink-soft);margin-top:.15rem;">
                            Pastikan Tab 1 & 2 sudah terisi, lalu upload PDF dan klik Simpan
                        </div>
                    </div>
                    <button type="submit" class="btn-lanjut" id="btnSubmit">
                        <i class="fas fa-paper-plane"></i> Simpan & Submit
                    </button>
                </div>
                @if(isset($myProgress) && $myProgress && !empty($myProgress->file_laporan))
                <div class="info-alert-green" style="margin-top:.75rem;">
                    <i class="fas fa-circle-check"></i>
                    <span>Progress Sintaks 4 sudah tersimpan. Update kapan saja sebelum presentasi.</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="nav-actions">
        <button type="button" class="btn-back"
                onclick="switchOriTab(1,document.querySelectorAll('.ori-tab-btn')[1])">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>

        {{-- Tombol lanjut hanya muncul setelah simpan berhasil --}}
            @if(isset($myProgress) && $myProgress && !empty($myProgress->file_laporan))
            <a href="{{ route('pbl.evaluasi') }}" class="btn-lanjut">
                Lanjut ke Sintaks 5 · Evaluasi <i class="fas fa-arrow-right"></i>
            </a>
            @else
            <button class="btn-lanjut" disabled style="opacity:.5;cursor:not-allowed;">
                <i class="fas fa-lock me-1"></i> Upload file dulu untuk lanjut
            </button>
            @endif
    </div>
</div>

</form>
@endif

</div>{{-- end ori-wrap --}}

<script>
// ── TAB SWITCHER ──────────────────────────────────────
function switchOriTab(idx, btn) {
    document.querySelectorAll('.ori-tab-pane').forEach(function(p){ p.classList.remove('active'); });
    document.querySelectorAll('.ori-tab-btn').forEach(function(b){ b.classList.remove('active'); });
    document.getElementById('pane-' + idx).classList.add('active');
    if (btn) btn.classList.add('active');
    window.scrollTo({ top: document.getElementById('oriTabs').offsetTop - 80, behavior: 'smooth' });
}

// ── PDF FILE HANDLER ──────────────────────────────────
function handlePdfSelect(input) {
    var file = input.files && input.files[0];
    if (!file) { clearPdf(); return; }

    // Validasi tipe — cek ekstensi dan MIME
    var ext  = file.name.split('.').pop().toLowerCase();
    var mime = file.type;
    if (ext !== 'pdf' || mime !== 'application/pdf') {
        showToast('error', 'Format Tidak Valid!',
            'Hanya file PDF yang diterima. File ' + file.name + ' bukan PDF.', 5000);
        input.value = '';
        return;
    }

    // Validasi ukuran 10MB
    if (file.size > 10 * 1024 * 1024) {
        showToast('error', 'File Terlalu Besar!',
            'Ukuran file melebihi batas 10 MB (' + (file.size / 1024 / 1024).toFixed(1) + ' MB). Kompres PDF terlebih dahulu.', 6000);
        input.value = '';
        return;
    }

    // Update UI
    var sizeMB = (file.size / 1024 / 1024).toFixed(2);
    document.getElementById('fsbName').textContent = file.name;
    document.getElementById('fsbSize').textContent = sizeMB + ' MB';
    document.getElementById('fileBar').style.display = 'flex';

    // Ubah tampilan zona upload
    document.getElementById('upzIcon').className  = 'fas fa-check-circle upz-icon';
    document.getElementById('upzIcon').style.color = '#16a34a';
    document.getElementById('upzTitle').textContent = 'File PDF siap diupload ✓';
    document.getElementById('upzTitle').style.color = 'var(--green-dark)';
    document.getElementById('upzSub').textContent  = file.name;

    // Sembunyikan badge file lama
    var ef = document.getElementById('existingFile');
    if (ef) ef.style.display = 'none';

    showToast('success', 'File Terpilih!',
        file.name + ' (' + sizeMB + ' MB) siap diupload.');
}

function clearPdf() {
    var input = document.getElementById('file_laporan');
    if (input) input.value = '';
    document.getElementById('fileBar').style.display = 'none';
    document.getElementById('upzIcon').className  = 'fas fa-file-pdf upz-icon';
    document.getElementById('upzIcon').style.color = '';
    document.getElementById('upzTitle').textContent = 'Klik atau seret file PDF ke sini';
    document.getElementById('upzTitle').style.color = '';
    document.getElementById('upzSub').textContent   = 'Format: PDF saja · Maksimal 10 MB';
    var ef = document.getElementById('existingFile');
    if (ef) ef.style.display = 'flex';
}

function handleGrafikSelect(input) {
    const bar = document.getElementById('grafikBar');
    const name = document.getElementById('grafikName');
    const size = document.getElementById('grafikSize');
    const uploadZone = document.getElementById('uploadGrafikZone');
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // Validasi Ukuran (Maks 5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert("File terlalu besar! Maksimal 5MB.");
            input.value = "";
            return;
        }

        // --- PROSES PREVIEW ---
        const reader = new FileReader();
        reader.onload = function(e) {
            // 1. BUAT STYLE PEMBUNGKUS JADI CENTER (FLEXBOX)
            uploadZone.style.display = 'flex';
            uploadZone.style.flexDirection = 'column'; // Menyusun gambar dan teks secara vertikal
            uploadZone.style.alignItems = 'center';     // Rata tengah secara horizontal
            uploadZone.style.justifyContent = 'center'; // Rata tengah secara vertikal (jika zona tinggi)
            uploadZone.style.padding = '2rem';         // Memberi ruang napas
            uploadZone.style.textAlign = 'center';     // Memastikan teks di bawahnya juga center

            // 2. GANTI ISI DENGAN GAMBAR PREVIEW YANG SUDAH CENTER
            uploadZone.innerHTML = `
                <input type="file" id="foto_grafik" name="foto_grafik" 
                       accept="image/*" onchange="handleGrafikSelect(this)" style="display:none;">
                
                {{-- Pembungkus gambar agar bisa contain dengan rapi --}}
                <div style="width: 100%; max-width: 400px; display: flex; justify-content: center;">
                    <img src="${e.target.result}" style="max-height: 200px; max-width: 100%; border-radius: 8px; object-fit: contain; box-shadow: var(--shadow-md);">
                </div>

                {{-- Teks keterangan di bawah gambar --}}
                <div style="margin-top: 15px; font-size: 0.8rem; color: var(--green-dark); font-weight:bold;">
                    <i class="fas fa-sync me-1"></i> Klik gambar untuk mengganti foto
                </div>
            `;
        };
        reader.readAsDataURL(file);

        // Update keterangan bar di bawah (soal no 22.png)
        name.innerText = file.name;
        size.innerText = (file.size / 1024).toFixed(1) + " KB";
        bar.style.display = "flex"; 
    }
}

    function clearGrafik() {
        const uploadZone = document.getElementById('uploadGrafikZone');
        document.getElementById('foto_grafik').value = "";
        document.getElementById('grafikBar').style.display = "none";
        
        // Kembalikan tampilan ke default (icon PDF/Image)
        uploadZone.innerHTML = `
            <input type="file" id="foto_grafik" name="foto_grafik"
                   accept="image/*" onchange="handleGrafikSelect(this)">
            <i class="fas fa-image upz-icon"></i>
            <div class="upz-title">Klik atau seret foto grafik ke sini</div>
            <div class="upz-sub">PNG / JPG / WEBP · Maksimal 5 MB</div>
        `;
    }

// ── DRAG & DROP ───────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    var zone = document.getElementById('uploadZone');
    if (!zone) return;

    ['dragenter','dragover'].forEach(function(ev) {
        zone.addEventListener(ev, function(e) {
            e.preventDefault();
            zone.classList.add('drag-over');
        });
    });
    ['dragleave','drop'].forEach(function(ev) {
        zone.addEventListener(ev, function(e) {
            e.preventDefault();
            zone.classList.remove('drag-over');
        });
    });
    zone.addEventListener('drop', function(e) {
        var files = e.dataTransfer && e.dataTransfer.files;
        if (files && files.length) {
            var input = document.getElementById('file_laporan');
            try {
                var dt = new DataTransfer();
                dt.items.add(files[0]);
                input.files = dt.files;
                handlePdfSelect(input);
            } catch(err) {
                showToast('warning', 'Gunakan Tombol Pilih',
                    'Drag & drop tidak didukung browser ini. Klik area upload untuk memilih file.');
            }
        }
    });

    // Auto-close flash
    var sf = document.getElementById('sessionFlash');
    if (sf) setTimeout(function() {
        sf.style.transition = 'all .3s'; sf.style.opacity = '0';
        setTimeout(function(){ if(sf.parentElement) sf.remove(); }, 300);
    }, 4000);
});

// ── VALIDASI SEBELUM SUBMIT ───────────────────────────
var form = document.getElementById('penyajianForm');
if (form) {
    form.addEventListener('submit', function(e) {
        var input   = document.getElementById('file_laporan');
        var hasPrev = {{ !empty($myProgress->file_laporan ?? '') ? 'true' : 'false' }};
        var hasNew  = input && input.files && input.files.length > 0;

        if (!hasNew && !hasPrev) {
            e.preventDefault();
            showToast('warning', 'Laporan Belum Diupload',
                'Pilih file PDF laporan terlebih dahulu sebelum menyimpan.', 5000);
            switchOriTab(2, document.querySelectorAll('.ori-tab-btn')[2]);
            return;
        }

        // Loading state
        var btn = document.getElementById('btnSubmit');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengupload PDF...';
        }
    });
}

// ── TOAST SYSTEM ──────────────────────────────────────
function showToast(type, title, msg, duration) {
    duration = duration || 4000;
    var icons = {
        success: 'fas fa-check-circle',
        error:   'fas fa-exclamation-circle',
        warning: 'fas fa-triangle-exclamation',
        info:    'fas fa-circle-info',
    };
    var c = document.getElementById('toastContainer');
    if (!c) return;
    var t = document.createElement('div');
    t.className = 'toast-alert toast-' + type;
    t.innerHTML =
        '<i class="' + icons[type] + ' t-icon"></i>' +
        '<div class="t-body">' +
            '<div class="t-title">' + title + '</div>' +
            (msg ? '<div class="t-msg">' + msg + '</div>' : '') +
        '</div>' +
        '<button class="t-close" onclick="closeToast(this.parentElement)"><i class="fas fa-times"></i></button>';
    c.appendChild(t);
    var timer = setTimeout(function(){ closeToast(t); }, duration);
    t._timer = timer;
}
function closeToast(el) {
    if (!el) return;
    clearTimeout(el._timer);
    el.classList.add('hiding');
    setTimeout(function(){ if(el.parentElement) el.remove(); }, 300);
}

// Setelah simpan sukses → buka tab 3
@if(session('success'))
window.addEventListener('DOMContentLoaded', function() {
    switchOriTab(2, document.querySelectorAll('.ori-tab-btn')[2]);
    showToast('success', 'Berhasil Disimpan!', 'Progress Sintaks 4 berhasil disimpan.', 5000);
});
@endif
</script>

@endsection