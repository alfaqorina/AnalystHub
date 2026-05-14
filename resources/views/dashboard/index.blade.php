@extends('layouts.app')

@section('title', 'Home & Dashboard')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ─── BASE ──────────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
    --brand:        #4f46e5;
    --brand-dark:   #3730a3;
    --brand-light:  #eef2ff;
    --brand-glow:   rgba(79,70,229,.18);
    --violet:       #7c3aed;
    --green:        #059669;
    --green-light:  #d1fae5;
    --green-dark:   #065f46;
    --blue:         #1e40af;
    --blue-light:   #dbeafe;
    --orange:       #f97316;
    --orange-light: #fff7ed;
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
    --radius-xl:    28px;
    --radius-lg:    20px;
    --radius-md:    14px;
    --radius-sm:    10px;
    --radius-pill:  999px;
    --shadow-sm:    0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
    --shadow-md:    0 4px 16px rgba(0,0,0,.08), 0 1px 4px rgba(0,0,0,.04);
    --shadow-lg:    0 12px 40px rgba(0,0,0,.10), 0 2px 8px rgba(0,0,0,.06);
    --shadow-brand: 0 8px 32px rgba(79,70,229,.22);
}
body { background: var(--surface); font-family: 'Poppins', sans-serif; color: var(--ink); }
h1,h2,h3,h4,h5,h6 { font-family: 'Poppins', sans-serif; }

/* ─── LAYOUT ────────────────────────────────────────────── */
.dash-wrap { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem 5rem; }

/* ══════════════════════════════════════════════════════════
   GUEST VIEW
══════════════════════════════════════════════════════════ */
.guest-bg {
    min-height: 100vh; display: flex; align-items: center; justify-content: center;
    background: var(--surface); position: relative; overflow: hidden;
}
.blob { position: absolute; border-radius: 50%; filter: blur(80px); z-index: 0; opacity: .5; animation: blobFloat 10s infinite alternate; }
.blob-1 { width: 320px; height: 320px; background: var(--brand); top: -60px; left: -60px; }
.blob-2 { width: 400px; height: 400px; background: var(--violet); bottom: -100px; right: -100px; animation-delay: -5s; }
@keyframes blobFloat { from { transform: translate(0,0); } to { transform: translate(30px, 50px); } }

.guest-card {
    width: 100%; max-width: 460px; padding: 3rem 2.5rem; z-index: 10; position: relative;
    background: rgba(255,255,255,.72); backdrop-filter: blur(24px);
    border: 1.5px solid rgba(255,255,255,.85);
    border-radius: var(--radius-xl); box-shadow: 0 20px 60px rgba(79,70,229,.15);
    text-align: center;
}
.guest-icon {
    width: 72px; height: 72px; background: var(--brand-light); border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem; color: var(--brand); margin: 0 auto 1.5rem;
}
.btn-guest-primary {
    display: flex; align-items: center; justify-content: center; gap: .5rem;
    background: linear-gradient(135deg, var(--brand) 0%, var(--violet) 100%);
    color: #fff; border: none; padding: .875rem; border-radius: var(--radius-pill);
    font-weight: 700; font-size: .95rem; font-family: 'Poppins', sans-serif;
    box-shadow: var(--shadow-brand); cursor: pointer; text-decoration: none;
    transition: .2s; width: 100%;
}
.btn-guest-primary:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(79,70,229,.3); color: #fff; }
.btn-guest-outline {
    display: flex; align-items: center; justify-content: center; gap: .5rem;
    border: 2px solid var(--brand); color: var(--brand); background: transparent;
    padding: .875rem; border-radius: var(--radius-pill);
    font-weight: 700; font-size: .95rem; font-family: 'Poppins', sans-serif;
    cursor: pointer; text-decoration: none; transition: .2s; width: 100%;
}
.btn-guest-outline:hover { background: var(--brand-light); color: var(--brand-dark); }

/* ══════════════════════════════════════════════════════════
   SHARED HERO
══════════════════════════════════════════════════════════ */
.hero-banner {
    border-radius: 0 0 var(--radius-xl) var(--radius-xl);
    padding: 3rem 2rem 5.5rem; margin-bottom: -3.5rem;
    position: relative; overflow: hidden; color: #fff;
}
.hero-banner.student { background: linear-gradient(135deg, var(--brand-dark) 0%, var(--brand) 55%, var(--violet) 100%); }
.hero-banner.teacher { background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #1e3a8a 100%); }

.hero-shape {
    position: absolute; border-radius: 50%; background: rgba(255,255,255,.08);
    pointer-events: none;
}
.hero-shape-1 { width: 350px; height: 350px; top: -100px; right: -60px; }
.hero-shape-2 { width: 200px; height: 200px; bottom: 20px; left: 8%; background: rgba(255,255,255,.05); }

.hero-banner-inner { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; display: flex; align-items: center; gap: 2rem; flex-wrap: wrap; }
.hero-text { flex: 1; min-width: 260px; }
.hero-tag {
    display: inline-flex; align-items: center; gap: .5rem;
    background: rgba(255,255,255,.15); backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.25); border-radius: var(--radius-pill);
    padding: 5px 14px; font-size: .78rem; font-weight: 600;
    letter-spacing: .8px; text-transform: uppercase; margin-bottom: 1rem;
}
.hero-banner h1 { font-size: clamp(1.6rem, 4vw, 2.4rem); font-weight: 800; letter-spacing: -1px; margin-bottom: .5rem; }
.hero-banner p  { font-size: .95rem; color: rgba(255,255,255,.75); font-weight: 300; line-height: 1.65; }

/* Leaderboard panel di hero (shared) */
.hero-lb-panel {
    background: rgba(255,255,255,.12); backdrop-filter: blur(14px);
    border: 1px solid rgba(255,255,255,.2); border-radius: var(--radius-lg);
    padding: 1.25rem 1.5rem; min-width: 280px; max-width: 340px;
    flex-shrink: 0;
}
.hero-lb-title { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; }
.hero-lb-title h6 { font-weight: 700; font-size: .95rem; color: #fff; margin: 0; }
.hero-lb-badge { background: var(--accent); color: #fff; padding: 2px 10px; border-radius: var(--radius-pill); font-size: .68rem; font-weight: 800; letter-spacing: .5px; }
.hero-lb-item { display: flex; align-items: center; gap: .75rem; padding: .5rem .6rem; border-radius: var(--radius-sm); background: rgba(255,255,255,.07); margin-bottom: .45rem; transition: .2s; }
.hero-lb-item:hover { background: rgba(255,255,255,.14); }
.hero-lb-rank { width: 28px; text-align: center; font-size: .92rem; flex-shrink: 0; }
.hero-lb-name { flex: 1; font-size: .83rem; font-weight: 600; color: #fff; }
.hero-lb-score { background: rgba(255,255,255,.9); color: var(--brand); font-size: .75rem; font-weight: 800; padding: 2px 10px; border-radius: var(--radius-pill); }

/* ══════════════════════════════════════════════════════════
   SHARED NAV CARDS
══════════════════════════════════════════════════════════ */
.nav-grid { display: grid; grid-template-columns: repeat(6,1fr); gap: 1rem; margin-bottom: 2rem; }
.nav-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-xl); padding: 1.5rem 1rem;
    text-align: center; text-decoration: none; color: var(--ink);
    transition: transform .25s, box-shadow .25s, border-color .25s;
    box-shadow: var(--shadow-sm); position: relative; overflow: hidden;
    display: flex; flex-direction: column; align-items: center; gap: .5rem;
}
.nav-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-lg); color: var(--ink); }
.nav-icon {
    width: 60px; height: 60px; border-radius: var(--radius-md);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; margin-bottom: .25rem;
    transition: transform .25s;
}
.nav-card:hover .nav-icon { transform: scale(1.1); }
.nav-card h6 { font-weight: 700; font-size: .9rem; margin: 0; }
.nav-card small { color: var(--ink-soft); font-size: .76rem; }
.nav-card .floating-badge {
    position: absolute; top: 10px; right: 10px;
    font-size: .65rem; font-weight: 800; padding: 3px 8px;
    border-radius: var(--radius-pill); color: #fff;
    animation: pulseBadge 2s infinite;
}
@keyframes pulseBadge { 0%,100%{transform:scale(1)} 50%{transform:scale(1.1)} }

.icon-materi   { background: #eef2ff; color: var(--brand); }
.icon-quiz     { background: #f3e8ff; color: #7c3aed; }
.icon-pbl      { background: #e0f7fa; color: #0891b2; }
.icon-forum    { background: #fce4ec; color: #e91e63; }
.icon-ai       { background: var(--green-light); color: var(--green); }
.icon-compiler { background: var(--orange-light); color: var(--orange); }

/* ══════════════════════════════════════════════════════════
   STAT CARDS (SHARED STYLE, DIFFERENT CONTENT)
══════════════════════════════════════════════════════════ */
.stats-section-label { font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; color: var(--ink-soft); margin-bottom: 1rem; display: flex; align-items: center; gap: .5rem; }
.stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 1rem; margin-bottom: 1.5rem; }
.stat-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-lg); padding: 1.4rem 1.5rem;
    box-shadow: var(--shadow-sm); display: flex;
    justify-content: space-between; align-items: center;
    transition: transform .25s, box-shadow .25s;
}
.stat-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); }
.stat-label { font-size: .68rem; font-weight: 700; text-transform: uppercase; letter-spacing: .8px; color: var(--ink-soft); margin-bottom: .3rem; }
.stat-val   { font-size: 2.1rem; font-weight: 800; line-height: 1; font-family: 'Poppins', sans-serif; color: var(--ink); }
.stat-icon  { width: 44px; height: 44px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0; }
.si-brand  { background: var(--brand-light); color: var(--brand); }
.si-green  { background: var(--green-light);  color: var(--green); }
.si-amber  { background: var(--accent-light); color: #b45309; }
.si-blue   { background: var(--blue-light);   color: var(--blue); }
.si-red    { background: #fee2e2; color: #991b1b; }
.si-violet { background: #ede9fe; color: var(--violet); }

/* ══════════════════════════════════════════════════════════
   CARD GLASS
══════════════════════════════════════════════════════════ */
.card-glass {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-xl); box-shadow: var(--shadow-md);
    padding: 1.75rem 2rem; transition: box-shadow .25s;
}
.card-glass:hover { box-shadow: var(--shadow-lg); }
.card-head { display: flex; align-items: center; gap: .75rem; margin-bottom: 1.5rem; }
.card-head .ch-icon { width: 40px; height: 40px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
.card-head h5 { font-size: 1rem; font-weight: 700; color: var(--ink); margin: 0; }
.card-head small { font-size: .78rem; color: var(--ink-soft); display: block; margin-top: 1px; }

/* ══════════════════════════════════════════════════════════
   SISWA — PROGRESS RING
══════════════════════════════════════════════════════════ */
.progress-ring-wrap {
    display: flex; flex-direction: column; align-items: center; gap: .5rem;
    padding: .75rem;
}
.ring-label { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: var(--ink-soft); }
.ring-val   { font-size: 1.5rem; font-weight: 800; color: var(--brand); line-height: 1; }
.ring-sub   { font-size: .72rem; color: var(--ink-soft); }

/* ══════════════════════════════════════════════════════════
   SISWA — TIMELINE PBL PROGRESS
══════════════════════════════════════════════════════════ */
.pbl-progress-list { display: flex; flex-direction: column; gap: .6rem; }
.pbl-prog-item {
    display: flex; align-items: center; gap: .875rem;
    padding: .7rem 1rem; border-radius: var(--radius-md);
    background: var(--surface); border: 1px solid var(--border);
    transition: border-color .2s;
}
.pbl-prog-item:hover { border-color: var(--brand); }
.pbl-prog-step {
    width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: .72rem; font-weight: 800;
}
.step-done    { background: var(--green-light); color: var(--green-dark); }
.step-active  { background: linear-gradient(135deg, var(--brand), var(--violet)); color: #fff; animation: pulseBadge 2s infinite; }
.step-locked  { background: #f1f5f9; color: var(--ink-soft); }
.pbl-prog-name { flex: 1; font-size: .86rem; font-weight: 600; }
.pbl-prog-status { font-size: .72rem; font-weight: 700; padding: 2px 10px; border-radius: var(--radius-pill); }
.st-done   { background: var(--green-light); color: var(--green-dark); }
.st-active { background: var(--brand-light); color: var(--brand); }
.st-locked { background: #f1f5f9; color: var(--ink-soft); }

/* ══════════════════════════════════════════════════════════
   GURU — MONITORING TABLE
══════════════════════════════════════════════════════════ */
.table-wrap { border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border); }
.dash-table { width: 100%; border-collapse: collapse; }
.dash-table thead tr { background: var(--brand); }
.dash-table thead th { padding: .8rem 1rem; color: #fff; font-family: 'Poppins', sans-serif; font-size: .76rem; font-weight: 700; letter-spacing: .4px; text-align: left; }
.dash-table thead th.center { text-align: center; }
.dash-table tbody tr { border-bottom: 1px solid var(--border); background: var(--card); transition: background .15s; }
.dash-table tbody tr:last-child { border-bottom: none; }
.dash-table tbody tr:hover { background: var(--brand-light); }
.dash-table td { padding: .8rem 1rem; font-size: .86rem; vertical-align: middle; }
.dash-table td.center { text-align: center; }

.badge-pill {
    display: inline-flex; align-items: center; gap: .3rem;
    padding: 3px 10px; border-radius: var(--radius-pill);
    font-size: .72rem; font-weight: 700;
}
.bp-success { background: var(--green-light); color: var(--green-dark); }
.bp-warning { background: var(--accent-light); color: #92400e; }
.bp-danger  { background: #fee2e2; color: #991b1b; }
.bp-info    { background: var(--blue-light); color: var(--blue); }
.bp-muted   { background: #f1f5f9; color: var(--ink-soft); }

/* ══════════════════════════════════════════════════════════
   GURU — QUICK ACTION CARDS
══════════════════════════════════════════════════════════ */
.quick-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 1rem; margin-bottom: 1.5rem; }
.quick-card {
    display: flex; align-items: center; gap: 1rem;
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-lg); padding: 1.1rem 1.25rem;
    text-decoration: none; color: var(--ink);
    transition: transform .2s, box-shadow .2s, border-color .2s;
    box-shadow: var(--shadow-sm);
}
.quick-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); border-color: rgba(79,70,229,.25); color: var(--ink); }
.quick-card-icon { width: 44px; height: 44px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0; }
.quick-card-title { font-size: .88rem; font-weight: 700; margin-bottom: 1px; }
.quick-card-sub   { font-size: .75rem; color: var(--ink-soft); }

/* ══════════════════════════════════════════════════════════
   ABOUT SECTION
══════════════════════════════════════════════════════════ */
.about-section {
    background: linear-gradient(135deg, var(--brand-light) 0%, #ede9fe 100%);
    border: 1px solid rgba(79,70,229,.15); border-radius: var(--radius-xl);
    padding: 2rem 2.5rem; margin-top: 1.5rem; position: relative; overflow: hidden;
}
.about-section::before {
    content: '\f19d'; font-family: 'Font Awesome 6 Free'; font-weight: 900;
    position: absolute; right: -20px; bottom: -20px;
    font-size: 8rem; color: var(--brand); opacity: .04; pointer-events: none;
    transform: rotate(-15deg);
}
.about-section h5 { font-size: 1rem; font-weight: 700; color: var(--brand); margin-bottom: 1rem; }
.about-section p  { font-size: .88rem; color: var(--ink-mid); line-height: 1.75; margin-bottom: .875rem; }
.about-section p:last-child { margin-bottom: 0; }

/* ─── RESPONSIVE ────────────────────────────────────────── */
@media(max-width:992px) { .nav-grid { grid-template-columns: repeat(3,1fr); } .stats-grid { grid-template-columns: repeat(2,1fr); } .quick-grid { grid-template-columns: 1fr 1fr; } }
@media(max-width:640px) { .nav-grid { grid-template-columns: repeat(2,1fr); } .hero-banner { padding: 2rem 1.5rem 4.5rem; } .hero-lb-panel { max-width: 100%; } .quick-grid { grid-template-columns: 1fr; } }
</style>

{{-- ════════════════════════════════════════
     GUEST VIEW
════════════════════════════════════════ --}}
@if(!Auth::check())
<div class="guest-bg">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="guest-card">
        <div class="guest-icon"><i class="fas fa-lock"></i></div>
        <h2 style="font-weight:800;font-size:1.5rem;color:var(--ink);margin-bottom:.6rem;">Ups! Kamu belum Login 🔒</h2>
        <p style="font-size:.95rem;color:var(--ink-mid);line-height:1.65;margin-bottom:2rem;">
            Akses dashboard PBL, materi, dan fitur AI Assistant dikunci.<br>Login dulu biar bisa akses semuanya!
        </p>
        <div style="display:flex;flex-direction:column;gap:.75rem;">
            <a href="{{ route('login') }}" class="btn-guest-primary"><i class="fas fa-sign-in-alt"></i> Login Sekarang</a>
            <a href="{{ route('register') }}" class="btn-guest-outline">Daftar Akun Baru</a>
        </div>
        <div style="margin-top:1.75rem;padding-top:1.25rem;border-top:1px solid var(--border);font-size:.78rem;color:var(--ink-soft);">
            AnalystHub &copy; 2026
        </div>
    </div>
</div>

@else

@php $userRole = $user->role ?? 'siswa'; @endphp

{{-- ════════════════════════════════════════
     SHARED HERO BANNER
════════════════════════════════════════ --}}
<div class="hero-banner {{ in_array($userRole, ['guru','admin']) ? 'teacher' : 'student' }}">
    <div class="hero-shape hero-shape-1"></div>
    <div class="hero-shape hero-shape-2"></div>
    <div class="hero-banner-inner">
        <div class="hero-text">
            <div class="hero-tag">
                <i class="fas fa-bolt" style="font-size:.65rem;color:var(--accent);"></i>
                Platform PBL · Analisis Data TKJ
            </div>
            <p style="font-size:1.05rem;color:rgba(255,255,255,.8);font-weight:300;margin-bottom:.35rem;">
                Halo, {{ $user->nama_lengkap ?? 'User' }}! 👋
            </p>
            <h1>Selamat Datang<br>di AnalystHub</h1>
            <p style="margin-top:.5rem;">
                @if(in_array($userRole, ['guru','admin']))
                    Pantau progres siswa, kelola konten pembelajaran, dan validasi kelompok dari sini.
                @else
                    Tingkatkan kompetensi Analisis Data melalui studi kasus nyata berbasis PBL.
                @endif
            </p>
        </div>

        {{-- Leaderboard --}}
        <div class="hero-lb-panel">
            <div class="hero-lb-title">
                <h6><i class="fas fa-trophy" style="color:var(--accent);margin-right:.4rem;"></i>Top Analyst</h6>
                <span class="hero-lb-badge">RANKING</span>
            </div>
            @if(isset($topSiswa) && $topSiswa->count() > 0)
                @foreach($topSiswa as $key => $siswa)
                <div class="hero-lb-item">
                    <div class="hero-lb-rank">{{ $key < 3 ? ['🥇','🥈','🥉'][$key] : '#'.($key+1) }}</div>
                    <div class="hero-lb-name">{{ Str::limit($siswa->nama_lengkap, 16) }}</div>
                    <span class="hero-lb-score">{{ $siswa->total_skor ?? 0 }}</span>
                </div>
                @endforeach
            @else
            <div style="text-align:center;padding:1.5rem 0;">
                <i class="fas fa-user-clock" style="color:rgba(255,255,255,.35);font-size:1.5rem;display:block;margin-bottom:.5rem;"></i>
                <p style="color:rgba(255,255,255,.45);font-size:.82rem;margin:0;">Belum ada skor masuk.</p>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════
     SHARED NAV MENU
════════════════════════════════════════ --}}
<div class="dash-wrap" style="padding-top:5.5rem;">

    <div class="nav-grid">
        <a href="{{ route('materi.index') }}" class="nav-card">
            <div class="nav-icon icon-materi"><i class="fas fa-book-open"></i></div>
            <h6>Materi</h6><small>Modul Belajar</small>
        </a>
        <a href="{{ route('quiz.index') }}" class="nav-card">
            <div class="nav-icon icon-quiz"><i class="fas fa-map-marked-alt"></i></div>
            <h6>Kuis</h6><small>Kerjakan Pretest & Posttest</small>
        </a>
        <a href="{{ route('pbl.index') }}" class="nav-card">
            <div class="nav-icon icon-pbl"><i class="fas fa-puzzle-piece"></i></div>
            <h6>PBL</h6><small>Studi Kasus</small>
        </a>
        <a href="{{ route('forum.index') }}" class="nav-card">
            <div class="nav-icon icon-forum"><i class="fas fa-comments"></i></div>
            <h6>Forum</h6><small>Diskusi Kelas</small>
        </a>
        <a href="{{ route('chat') }}" class="nav-card">
            <span class="floating-badge" style="background:var(--success);">NEW</span>
            <div class="nav-icon icon-ai"><i class="fas fa-robot"></i></div>
            <h6>AI Assistant</h6><small>Tanya Jawab</small>
        </a>
        <a href="{{ route('compiler') }}" class="nav-card">
            <span class="floating-badge" style="background:var(--accent);">BETA</span>
            <div class="nav-icon icon-compiler"><i class="fas fa-code"></i></div>
            <h6>Mini Compiler</h6><small>Live Coding</small>
        </a>
    </div>

{{-- ════════════════════════════════════════════════════════
     GURU / ADMIN DASHBOARD
════════════════════════════════════════════════════════ --}}
@if(in_array($userRole, ['guru', 'admin']))

    {{-- Stats Ringkas Guru --}}
    <div class="stats-section-label"><i class="fas fa-chart-bar"></i> Statistik Platform</div>
    <div class="stats-grid">
        <div class="stat-card">
            <div><div class="stat-label">Total Siswa</div><div class="stat-val">{{ $totalSiswa ?? '—' }}</div></div>
            <div class="stat-icon si-brand"><i class="fas fa-users"></i></div>
        </div>
        <div class="stat-card">
            <div><div class="stat-label">Kelompok Aktif</div><div class="stat-val">{{ $totalKelompok ?? '—' }}</div></div>
            <div class="stat-icon si-violet"><i class="fas fa-user-group"></i></div>
        </div>
        <div class="stat-card">
            <div><div class="stat-label">Sudah Submit PBL</div><div class="stat-val" style="color:var(--success);">{{ $kelompokSubmit ?? '—' }}</div></div>
            <div class="stat-icon si-green"><i class="fas fa-clipboard-check"></i></div>
        </div>
        <div class="stat-card">
            <div><div class="stat-label">Belum Submit</div><div class="stat-val" style="color:var(--danger);">{{ $kelompokBelumSubmit ?? '—' }}</div></div>
            <div class="stat-icon si-red"><i class="fas fa-hourglass-half"></i></div>
        </div>
    </div>

    {{-- Quick Actions Guru --}}
    <div class="stats-section-label" style="margin-top:1.75rem;"><i class="fas fa-bolt"></i> Aksi Cepat</div>
    <div class="quick-grid">
        <a href="{{ route('pbl.kelompok.index') }}" class="quick-card">
            <div class="quick-card-icon" style="background:#ede9fe;color:var(--violet);"><i class="fas fa-users-gear"></i></div>
            <div><div class="quick-card-title">Kelola Kelompok</div><div class="quick-card-sub">Validasi & Pembagian Peran</div></div>
        </a>
        <a href="{{ route('quiz.index') }}" class="quick-card">
            <div class="quick-card-icon" style="background:var(--accent-light);color:#b45309;"><i class="fas fa-file-invoice"></i></div>
            <div><div class="quick-card-title">Rekap Nilai</div><div class="quick-card-sub">Pre-Test & Post-Test</div></div>
        </a>
    </div>

    {{-- Tabel Progress PBL per Kelompok --}}
<div style="margin-top:1.5rem;">
        <div class="stats-section-label"><i class="fas fa-table-list"></i> Progress PBL per Kelompok</div>
        <div class="card-glass" style="padding:1.5rem;">
            <div class="table-wrap">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kelompok</th>
                            <th class="center">Sintaks 1</th>
                            <th class="center">Sintaks 2</th>
                            <th class="center">Sintaks 3</th>
                            <th class="center">Sintaks 4</th>
                            <th class="center">Sintaks 5</th>
                            <th class="center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($groups ?? [] as $i => $g)
                    @php
                        // Ambil semua id_siswa di kelompok ini
                        $anggotaIds = DB::table('anggota_kelompok')
                            ->where('id_kelompok', $g->id_kelompok)
                            ->pluck('id_siswa');

                        // Sintaks 1 - cek jawaban_1 (bukan file_url)
                        $p1 = DB::table('pbl_progress')
                            ->where('tahapan', 'orientasi')
                            ->whereIn('id_user', $anggotaIds)
                            ->whereNotNull('jawaban_1')
                            ->exists();

                        // Sintaks 2 - cek file_url
                        $p2 = DB::table('pbl_progress')
                            ->where('tahapan', 'organisasi')
                            ->whereIn('id_user', $anggotaIds)
                            ->whereNotNull('file_url')
                            ->exists();

                        // Sintaks 3 - cek file_url
                        $p3 = DB::table('pbl_progress')
                            ->where('tahapan', 'penyelidikan')
                            ->whereIn('id_user', $anggotaIds)
                            ->whereNotNull('file_url')
                            ->exists();

                        // Sintaks 4 - cek file_url
                        $p4 = DB::table('pbl_progress')
                            ->where('tahapan', 'penyajian')
                            ->whereIn('id_user', $anggotaIds)
                            ->whereNotNull('file_url')
                            ->exists();

                        // Sintaks 5 - cek file_url
                        $p5 = DB::table('pbl_progress')
                            ->where('tahapan', 'evaluasi')
                            ->whereIn('id_user', $anggotaIds)
                            ->whereNotNull('file_url')
                            ->exists();

                        $allDone = $p1 && $p2 && $p3 && $p4 && $p5;
                    @endphp
                        <tr>
                            <td style="color:var(--ink-soft);font-size:.8rem;">{{ $i+1 }}</td>
                            <td style="font-weight:700;color:var(--brand);">{{ $g->nama_kelompok }}</td>
                            <td class="center"><span class="badge-pill {{ $p1 ? 'bp-success' : 'bp-muted' }}"><i class="fas fa-{{ $p1 ? 'check' : 'minus' }}" style="font-size:.6rem;"></i> {{ $p1 ? 'Selesai' : 'Belum' }}</span></td>
                            <td class="center"><span class="badge-pill {{ $p2 ? 'bp-success' : 'bp-muted' }}"><i class="fas fa-{{ $p2 ? 'check' : 'minus' }}" style="font-size:.6rem;"></i> {{ $p2 ? 'Selesai' : 'Belum' }}</span></td>
                            <td class="center"><span class="badge-pill {{ $p3 ? 'bp-success' : 'bp-muted' }}"><i class="fas fa-{{ $p3 ? 'check' : 'minus' }}" style="font-size:.6rem;"></i> {{ $p3 ? 'Selesai' : 'Belum' }}</span></td>
                            <td class="center"><span class="badge-pill {{ $p4 ? 'bp-success' : 'bp-muted' }}"><i class="fas fa-{{ $p4 ? 'check' : 'minus' }}" style="font-size:.6rem;"></i> {{ $p4 ? 'Selesai' : 'Belum' }}</span></td>
                            <td class="center"><span class="badge-pill {{ $p5 ? 'bp-success' : 'bp-muted' }}"><i class="fas fa-{{ $p5 ? 'check' : 'minus' }}" style="font-size:.6rem;"></i> {{ $p5 ? 'Selesai' : 'Belum' }}</span></td>
                            <td class="center">
                                @if($allDone)
                                    <span class="badge-pill bp-success"><i class="fas fa-star" style="font-size:.6rem;"></i> Lengkap</span>
                                @elseif($p1 || $p2 || $p3 || $p4)
                                    <span class="badge-pill bp-warning"><i class="fas fa-spinner" style="font-size:.6rem;"></i> Proses</span>
                                @else
                                    <span class="badge-pill bp-danger"><i class="fas fa-xmark" style="font-size:.6rem;"></i> Belum Mulai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" style="text-align:center;padding:2rem;color:var(--ink-soft);font-style:italic;"><i class="fas fa-inbox me-2"></i>Belum ada kelompok terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

{{-- ════════════════════════════════════════════════════════
     SISWA DASHBOARD
════════════════════════════════════════════════════════ --}}
@else

    {{-- Stat Cards Siswa --}}
    <div class="stats-section-label"><i class="fas fa-chart-bar"></i> Statistik Belajarmu</div>
    <div class="stats-grid">
        <div class="stat-card">
            <div><div class="stat-label">Kuis Selesai</div><div class="stat-val">{{ $completedTasks }}</div></div>
            <div class="stat-icon si-brand"><i class="fas fa-clipboard-check"></i></div>
        </div>
        <div class="stat-card">
            <div><div class="stat-label">Rata-rata Nilai</div><div class="stat-val" style="color:var(--success);">{{ $avgScore }}</div></div>
            <div class="stat-icon si-green"><i class="fas fa-star"></i></div>
        </div>
        <div class="stat-card">
            <div><div class="stat-label">Pending</div><div class="stat-val" style="color:var(--accent);">{{ $pendingTasks }}</div></div>
            <div class="stat-icon si-amber"><i class="fas fa-hourglass-half"></i></div>
        </div>
        <div class="stat-card">
            <div><div class="stat-label">Rank Kelas</div><div class="stat-val" style="color:var(--blue);">{{ $rank }}</div></div>
            <div class="stat-icon si-blue"><i class="fas fa-trophy"></i></div>
        </div>
    </div>

    {{-- Grafik + Target Misi --}}
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:1.25rem;margin-bottom:1.5rem;">
        <div class="card-glass">
            <div class="card-head">
                <div class="ch-icon si-brand"><i class="fas fa-chart-line"></i></div>
                <div><h5>Progres Akademik</h5><small>Grafik perkembangan nilai kuis</small></div>
            </div>
            <div style="height:280px;"><canvas id="mainChart"></canvas></div>
        </div>
        <div class="card-glass" style="text-align:center;">
            <div class="card-head" style="justify-content:center;">
                <div class="ch-icon si-violet"><i class="fas fa-bullseye"></i></div>
                <div><h5>Target Misi</h5><small>Kuis selesai vs total</small></div>
            </div>
            <div style="height:200px;position:relative;display:flex;justify-content:center;">
                <canvas id="pieChart"></canvas>
                <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-65%);text-align:center;">
                    <div style="font-size:1.1rem;font-weight:800;color:var(--brand);">{{ $completedTasks > 0 ? 'On Fire!' : 'Start!' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Progress PBL Siswa --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.5rem;">

        {{-- Progress Sintaks PBL --}}
        <div class="card-glass">
            <div class="card-head">
                <div class="ch-icon" style="background:#e0f7fa;color:#0891b2;"><i class="fas fa-puzzle-piece"></i></div>
                <div><h5>Progress PBL</h5><small>Status penyelesaian tiap sintaks</small></div>
            </div>
            @php
                $sintaksList = [
                    ['label' => 'Sintaks 1 · Orientasi Masalah',      'route' => 'pbl.orientasi',    'key' => 'orientasi'],
                    ['label' => 'Sintaks 2 · Organisasi & Cleaning',   'route' => 'pbl.organisasi',   'key' => 'organisasi'],
                    ['label' => 'Sintaks 3 · Penyelidikan & Analisis', 'route' => 'pbl.penyelidikan', 'key' => 'penyelidikan'],
                    ['label' => 'Sintaks 4 · Penyajian & Laporan',     'route' => 'pbl.penyajian',    'key' => 'penyajian'],
                    ['label' => 'Sintaks 5 · Evaluasi & Refleksi',     'route' => 'pbl.evaluasi',     'key' => 'evaluasi'],
                ];
                $prevDone = true;
            @endphp
            <div class="pbl-progress-list">
                @foreach($sintaksList as $idx => $s)
                @php
                    $isDone   = isset($pblProgress[$s['key']]) && $pblProgress[$s['key']];
                    $isActive = !$isDone && $prevDone;
                    $isLocked = !$isDone && !$prevDone;
                    $prevDone = $isDone;
                @endphp
                <a href="{{ route($s['route']) }}" style="text-decoration:none;color:inherit;">
                    <div class="pbl-prog-item">
                        <div class="pbl-prog-step {{ $isDone ? 'step-done' : ($isActive ? 'step-active' : 'step-locked') }}">
                            <i class="fas {{ $isDone ? 'fa-check' : ($isActive ? 'fa-play' : 'fa-lock') }}" style="font-size:.65rem;"></i>
                        </div>
                        <div class="pbl-prog-name" style="{{ $isLocked ? 'color:var(--ink-soft);' : '' }}">{{ $s['label'] }}</div>
                        <span class="pbl-prog-status {{ $isDone ? 'st-done' : ($isActive ? 'st-active' : 'st-locked') }}">
                            {{ $isDone ? 'Selesai' : ($isActive ? 'Aktif' : 'Terkunci') }}
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        {{-- Progress Ring + Motivasi --}}
        <div class="card-glass" style="display:flex;flex-direction:column;gap:1rem;">
            <div class="card-head">
                <div class="ch-icon si-green"><i class="fas fa-fire-flame-curved"></i></div>
                <div><h5>Progress Belajar</h5><small>Persentase keseluruhan</small></div>
            </div>
            <div style="text-align:center;padding:1rem 0;">
                <div style="font-size:3.5rem;font-weight:800;color:var(--brand);line-height:1;">{{ round(min(100,$progress ?? 0)) }}<span style="font-size:1.5rem;">%</span></div>
                <div style="font-size:.8rem;color:var(--ink-soft);font-weight:600;margin-top:.4rem;text-transform:uppercase;letter-spacing:.8px;">Total Progress</div>
                <div style="background:var(--surface);border-radius:var(--radius-pill);height:10px;margin:1rem auto;max-width:200px;overflow:hidden;">
                    <div style="background:linear-gradient(135deg,var(--brand),var(--violet));height:100%;width:{{ min(100,$progress ?? 0) }}%;border-radius:var(--radius-pill);transition:width .8s ease;"></div>
                </div>
            </div>
            <div style="background:linear-gradient(135deg,var(--brand-light),#ede9fe);border-radius:var(--radius-md);padding:1rem;text-align:center;">
                <p style="font-size:.82rem;color:var(--ink-mid);line-height:1.6;margin:0;">
                    @if(($progress ?? 0) >= 80)
                        🔥 Luar biasa! Kamu hampir menyelesaikan semua misi!
                    @elseif(($progress ?? 0) >= 50)
                        💪 Setengah jalan! Terus semangat mengerjakan misi berikutnya.
                    @elseif(($progress ?? 0) > 0)
                        🚀 Awal yang bagus! Lanjutkan progresmu ya.
                    @else
                        ✨ Mulai perjalanan analisis datamu sekarang!
                    @endif
                </p>
            </div>
        </div>
    </div>

@endif

    {{-- About Section (shared) --}}
    <div class="about-section">
        <h5><i class="fas fa-rocket me-2"></i>Tentang AnalystHub</h5>
        <p>AnalystHub merupakan platform pembelajaran interaktif berbasis <strong>Problem Based Learning (PBL)</strong> yang dirancang khusus untuk siswa jurusan Teknik Komputer dan Jaringan (TKJ). Platform ini dikembangkan untuk membantu peserta didik memahami konsep analisis data secara lebih kontekstual, sistematis, dan aplikatif sesuai dengan kebutuhan dunia industri digital saat ini.</p>
        <p>Melalui pendekatan berbasis masalah, AnalystHub menghadirkan berbagai studi kasus nyata yang mendorong siswa untuk berpikir kritis, memecahkan masalah, serta mengembangkan keterampilan analisis data secara mandiri maupun kolaboratif.</p>
        <p>Dengan dukungan fitur interaktif dan integrasi teknologi digital, AnalystHub diharapkan dapat meningkatkan kompetensi siswa sebagai calon <em>Associate Data Analyst</em> yang siap menghadapi tantangan di era industri 4.0.</p>
    </div>

</div>{{-- end dash-wrap --}}
@endif

@endsection

{{-- ════ SCRIPTS — TIDAK DIUBAH ════ --}}
@section('scripts')
@if(Auth::check())
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Konfigurasi Font & Warna Global
    Chart.defaults.font.family = 'Poppins, sans-serif';
    Chart.defaults.color = '#94a3b8';

    // 1. Line Chart (Progres Akademik Berdasarkan Skor)
    const ctx = document.getElementById('mainChart');
    if (ctx) {
        const ctxContext = ctx.getContext('2d');
        let gradient = ctxContext.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(79, 70, 229, 0.3)');
        gradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

        const labels = {!! json_encode($chartLabels ?? []) !!};
        const dataNilai = {!! json_encode($chartData ?? []) !!};

        new Chart(ctxContext, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Skor Kuis',
                    data: dataNilai,
                    borderColor: '#4f46e5',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#4f46e5',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { backgroundColor: '#1e293b', padding: 12, displayColors: false }
                },
                scales: {
                    y: { beginAtZero: true, max: 100, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // 2. Pie Chart (Target Misi - Selesai vs Belum)
    const ctxPie = document.getElementById('pieChart');
    if (ctxPie) {
        const completed = {{ $completedTasks ?? 0 }};
        const pending   = {{ $pendingTasks ?? 0 }};
        const chartPieData = (completed === 0 && pending === 0) ? [0, 1] : [completed, pending];

        new Chart(ctxPie.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Selesai', 'Belum Dikerjakan'],
                datasets: [{
                    data: chartPieData,
                    backgroundColor: ['#4f46e5', '#f1f5f9'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '80%',
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, padding: 16, font: { size: 11 } } }
                }
            }
        });
    }
</script>
@endif
@endsection