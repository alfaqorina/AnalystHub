@extends('layouts.app')

@section('content')

{{-- Fonts & Icons --}}
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ─── RESET & BASE ─────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --brand:        #4f46e5;
    --brand-dark:   #3730a3;
    --brand-light:  #eef2ff;
    --brand-glow:   rgba(79,70,229,.18);
    --violet:       #7c3aed;
    --violet-light: #ede9fe;
    --success:      #10b981;
    --danger:       #ef4444;
    --accent:       #f59e0b;
    --accent-light: #fef3c7;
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
.breadcrumb-pill a:hover { color: var(--brand); }
.breadcrumb-pill .sep { color: var(--ink-soft); }
.breadcrumb-pill .current { color: var(--brand); font-weight: 600; }

.hero {
    position: relative; overflow: hidden;
    border-radius: var(--radius-xl); padding: 3.5rem;
    margin: 1.5rem 0 2.5rem; color: #fff;
    background: linear-gradient(135deg, #3730a3 0%, #4f46e5 55%, #7c3aed 100%);
}
.hero-bg-shapes { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
.hero-bg-shapes span { position: absolute; border-radius: 50%; background: rgba(255,255,255,.06); }
.hero-bg-shapes span:nth-child(1) { width: 320px; height: 320px; right: -60px; top: -80px; }
.hero-bg-shapes span:nth-child(2) { width: 180px; height: 180px; right: 160px; bottom: -60px; background: rgba(255,255,255,.04); }
.hero-bg-shapes span:nth-child(3) { width: 80px; height: 80px; right: 80px; top: 40px; background: rgba(255,255,255,.08); }
.hero-tag {
    display: inline-flex; align-items: center; gap: .5rem;
    background: rgba(255,255,255,.15); backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.25); border-radius: var(--radius-pill);
    padding: 5px 14px; font-size: .78rem; font-weight: 600;
    letter-spacing: .8px; text-transform: uppercase; margin-bottom: 1.25rem;
}
.hero h1 { font-size: clamp(2rem, 5vw, 3.2rem); font-weight: 800; line-height: 1.1; letter-spacing: -1.5px; margin-bottom: .75rem; }
.hero p { font-size: 1.05rem; font-weight: 300; color: rgba(255,255,255,.72); max-width: 560px; line-height: 1.65; }
.hero-meta { display: flex; flex-wrap: wrap; gap: .75rem; margin-top: 2rem; }
.hero-chip {
    display: inline-flex; align-items: center; gap: .4rem;
    background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.2);
    border-radius: var(--radius-pill); padding: 5px 14px; font-size: .82rem; font-weight: 500;
}

.card-glass {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-xl); box-shadow: var(--shadow-md);
    padding: 2rem 2.25rem; margin-bottom: 1.5rem; transition: box-shadow .25s;
}
.card-glass:hover { box-shadow: var(--shadow-lg); }
.card-section-label { display: flex; align-items: center; gap: .75rem; margin-bottom: 1.5rem; }
.card-section-label .icon-wrap {
    width: 44px; height: 44px; border-radius: var(--radius-md);
    display: flex; align-items: center; justify-content: center; font-size: 1.15rem; flex-shrink: 0;
}
.icon-indigo { background: var(--brand-light); color: var(--brand); }
.icon-violet { background: var(--violet-light); color: var(--violet); }
.icon-amber  { background: var(--accent-light); color: #b45309; }
.card-section-label h4 { font-size: 1.15rem; font-weight: 700; color: var(--ink); margin: 0; }
.card-section-label small { font-size: .8rem; color: var(--ink-soft); display: block; margin-top: 1px; }

.role-grid { display: grid; grid-template-columns: repeat(5,1fr); gap: .875rem; margin-bottom: 2rem; }
.role-card {
    display: flex; flex-direction: column; align-items: center; gap: .5rem;
    padding: 1.25rem 1rem; border-radius: var(--radius-lg);
    border: 1px solid var(--border); background: var(--card);
    text-align: center; transition: transform .25s, box-shadow .25s, border-color .25s; box-shadow: var(--shadow-sm);
}
.role-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); border-color: var(--brand); }
.role-icon {
    width: 48px; height: 48px; border-radius: var(--radius-md);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.15rem; background: var(--brand-light); color: var(--brand); margin-bottom: .25rem;
}
.role-name { font-size: .85rem; font-weight: 700; color: var(--ink); }
.role-desc { font-size: .76rem; color: var(--ink-soft); line-height: 1.5; }

.group-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-xl); box-shadow: var(--shadow-md);
    padding: 1.75rem; margin-bottom: 1.25rem; transition: box-shadow .25s;
}
.group-card:hover { box-shadow: var(--shadow-lg); }
.group-header {
    display: flex; justify-content: space-between; align-items: center;
    flex-wrap: wrap; gap: .75rem; margin-bottom: 1.5rem;
    padding-bottom: 1.25rem; border-bottom: 1px solid var(--border);
}
.group-meta { display: flex; align-items: center; gap: .875rem; }
.group-icon-wrap {
    width: 48px; height: 48px; border-radius: var(--radius-md); flex-shrink: 0;
    background: var(--brand-light); color: var(--brand);
    display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
}
.group-name { font-size: 1.05rem; font-weight: 700; color: var(--ink); margin: 0; }
.group-id   { font-size: .78rem; color: var(--ink-soft); margin-top: 2px; }
.group-actions { display: flex; align-items: center; gap: .6rem; flex-wrap: wrap; }

.member-grid { display: grid; grid-template-columns: repeat(5,1fr); gap: .75rem; }
.member-tile {
    display: flex; flex-direction: column; align-items: center; gap: .5rem;
    padding: 1rem .75rem; border-radius: var(--radius-lg);
    background: var(--surface); border: 1px solid var(--border);
    text-align: center; transition: border-color .2s, box-shadow .2s;
}
.member-tile:hover { border-color: var(--brand); box-shadow: var(--shadow-sm); }
.avatar-circle {
    width: 48px; height: 48px; border-radius: var(--radius-md);
    background: var(--brand-light); color: var(--brand);
    display: flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 1rem; border: 2px solid #fff; box-shadow: var(--shadow-sm); flex-shrink: 0;
}
.member-name { font-size: .78rem; font-weight: 600; color: var(--ink); line-height: 1.4; word-break: break-word; }
.member-role { font-size: .66rem; font-weight: 700; color: var(--brand); text-transform: uppercase; letter-spacing: .5px; }

/* ─── SLOT JOIN ─── */
.slot-form { display: flex; flex-direction: column; gap: .4rem; }
.slot-select {
    width: 100%; padding: .4rem .5rem; font-size: .72rem;
    border: 1.5px solid var(--border); border-radius: var(--radius-sm);
    font-family: 'Poppins', sans-serif; color: var(--ink);
    background: #fff; outline: none; cursor: pointer;
    transition: border-color .2s;
}
.slot-select:focus { border-color: var(--brand); }
.slot-join {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: .35rem; padding: .75rem .5rem;
    border-radius: var(--radius-lg);
    border: 2px dashed var(--border); background: #fafafa;
    cursor: pointer; transition: .2s; text-align: center; width: 100%;
    font-family: 'Poppins', sans-serif;
}
.slot-join:hover { border-color: var(--brand); background: var(--brand-light); }
.slot-join:hover .slot-label { color: var(--brand); }
.slot-join:hover .slot-icon { color: var(--brand); }
.slot-icon { font-size: 1rem; color: var(--ink-soft); transition: color .2s; }
.slot-label { font-size: .62rem; font-weight: 700; color: var(--ink-soft); text-transform: uppercase; letter-spacing: .5px; transition: color .2s; }
.slot-empty {
    display: flex; align-items: center; justify-content: center;
    padding: 1rem .75rem; border-radius: var(--radius-lg);
    border: 2px dashed var(--border); background: #fafafa; min-height: 110px;
}
.slot-empty-label { font-size: .65rem; font-weight: 700; color: var(--ink-soft); text-transform: uppercase; opacity: .4; }

.badge-pill {
    display: inline-flex; align-items: center; gap: .3rem;
    padding: 4px 12px; border-radius: var(--radius-pill); font-size: .75rem; font-weight: 700;
}
.badge-success { background: #d1fae5; color: #065f46; }
.badge-warning { background: #fef3c7; color: #92400e; }
.badge-indigo  { background: var(--brand-light); color: var(--brand); }

.btn-brand {
    display: inline-flex; align-items: center; gap: .5rem;
    background: linear-gradient(135deg, var(--brand) 0%, var(--violet) 100%);
    color: #fff; border: none; padding: .75rem 1.75rem;
    border-radius: var(--radius-pill); font-weight: 700; font-size: .9rem;
    font-family: 'Poppins', sans-serif; box-shadow: var(--shadow-brand); cursor: pointer; transition: .2s; text-decoration: none;
}
.btn-brand:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(79,70,229,.3); color: #fff; }
.btn-validate {
    display: inline-flex; align-items: center; gap: .4rem;
    background: var(--ink); color: #fff; border: none;
    padding: 5px 14px; border-radius: var(--radius-pill);
    font-size: .8rem; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif; transition: .2s;
}
.btn-validate:hover { background: #1e293b; }

.section-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: .75rem; margin-bottom: 1.5rem; }
.section-title { font-size: 1.3rem; font-weight: 800; color: var(--ink); margin: 0; }
.section-sub   { font-size: .83rem; color: var(--ink-soft); margin: 2px 0 0; }

.empty-state { text-align: center; padding: 4rem 2rem; border: 2px dashed var(--border); border-radius: var(--radius-xl); background: var(--card); }
.empty-state i { font-size: 3rem; color: var(--ink-soft); opacity: .3; margin-bottom: 1rem; display: block; }
.empty-state h5 { font-weight: 700; color: var(--ink-mid); margin-bottom: .4rem; }
.empty-state p  { font-size: .88rem; color: var(--ink-soft); }

.flash-alert {
    display: flex; align-items: center; gap: .75rem;
    background: #d1fae5; border: 1px solid #6ee7b7;
    border-radius: var(--radius-md); padding: .9rem 1.1rem;
    margin-bottom: 1.5rem; font-size: .9rem; color: #065f46; font-weight: 500;
}
.flash-alert button { margin-left: auto; background: none; border: none; cursor: pointer; color: #065f46; font-size: 1rem; opacity: .6; }

.flash-error {
    display: flex; align-items: center; gap: .75rem;
    background: #fee2e2; border: 1px solid #fca5a5;
    border-radius: var(--radius-md); padding: .9rem 1.1rem;
    margin-bottom: 1.5rem; font-size: .9rem; color: #991b1b; font-weight: 500;
}
.flash-error button { margin-left: auto; background: none; border: none; cursor: pointer; color: #991b1b; font-size: 1rem; opacity: .6; }

.modal-content { border: none; border-radius: var(--radius-xl) !important; box-shadow: 0 24px 64px rgba(0,0,0,.16); font-family: 'Poppins', sans-serif; }
.modal-header { border-bottom: 1px solid var(--border) !important; padding: 1.75rem 2rem 1.25rem !important; }
.modal-body   { padding: 1.5rem 2rem !important; overflow-y: auto; max-height: 65vh; }
.modal-footer { border-top: 1px solid var(--border) !important; padding: 1.25rem 2rem 1.75rem !important; }
.input-modal {
    width: 100%; padding: .8rem 1rem; font-size: .93rem;
    border: 1.5px solid var(--border); border-radius: var(--radius-md);
    background: #f8fafc; color: var(--ink); outline: none; transition: .2s; font-family: 'Poppins', sans-serif;
}
.input-modal:focus { border-color: var(--brand); box-shadow: 0 0 0 3px var(--brand-glow); background: #fff; }
.input-modal::placeholder { color: var(--ink-soft); }
.table-modal { width: 100%; border-collapse: collapse; font-size: .86rem; }
.table-modal thead tr { background: #f1f5f9; }
.table-modal thead th {
    padding: .75rem 1rem; font-size: .72rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: .7px; color: var(--ink-soft);
    text-align: center; border-bottom: 1px solid var(--border);
}
.table-modal thead th:first-child { text-align: left; }
.table-modal tbody tr { border-bottom: 1px solid var(--border); transition: background .15s; }
.table-modal tbody tr:last-child { border-bottom: none; }
.table-modal tbody tr:hover { background: var(--brand-light); }
.table-modal tbody tr.row-taken { opacity: .45; pointer-events: none; }
.table-modal td { padding: .75rem 1rem; vertical-align: middle; text-align: center; }
.table-modal td:first-child { text-align: left; }
.modal-avatar { width: 32px; height: 32px; border-radius: 9px; background: var(--brand-light); color: var(--brand); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .76rem; flex-shrink: 0; }
.role-radio-styled { width: 17px; height: 17px; accent-color: var(--brand); cursor: pointer; }
.btn-modal-cancel {
    display: inline-flex; align-items: center; gap: .4rem;
    border: 1.5px solid var(--border); color: var(--ink-mid);
    background: var(--card); padding: .65rem 1.5rem;
    border-radius: var(--radius-pill); font-weight: 600; font-size: .9rem; cursor: pointer; transition: .2s; font-family: 'Poppins', sans-serif;
}
.btn-modal-cancel:hover { border-color: var(--ink-mid); color: var(--ink); }

@media(max-width: 768px) {
    .hero { padding: 2rem 1.5rem; }
    .hero h1 { font-size: 2rem; letter-spacing: -1px; }
    .role-grid { grid-template-columns: repeat(3,1fr); }
    .member-grid { grid-template-columns: repeat(3,1fr); }
    .card-glass { padding: 1.25rem; }
}
@media(max-width: 480px) {
    .role-grid { grid-template-columns: repeat(2,1fr); }
    .member-grid { grid-template-columns: repeat(2,1fr); }
}
</style>

<div class="ori-wrap">

    {{-- Flash Success --}}
    @if(session('success'))
    <div class="flash-alert">
        <i class="fas fa-check-circle"></i>
        <span><strong>Berhasil!</strong> {{ session('success') }}</span>
        <button onclick="this.parentElement.remove()">×</button>
    </div>
    @endif

    {{-- Flash Error --}}
    @if(session('error'))
    <div class="flash-error">
        <i class="fas fa-circle-xmark"></i>
        <span><strong>Gagal!</strong> {{ session('error') }}</span>
        <button onclick="this.parentElement.remove()">×</button>
    </div>
    @endif

    {{-- Breadcrumb --}}
    <div class="mb-4">
        <div class="breadcrumb-pill">
            <a href="{{ route('pbl.index') }}"><i class="fas fa-map me-1"></i>Sintaks Problem Based Learning</a>
            <span class="sep">/</span>
            <span class="current">Pembagian Kelompok</span>
        </div>
    </div>

    {{-- ═══ HERO ═══ --}}
    <div class="hero">
        <div class="hero-bg-shapes"><span></span><span></span><span></span></div>
        <div class="hero-tag">
            <i class="fas fa-users" style="font-size:.65rem;"></i>
            Formasi Kelompok
        </div>
        <h1>Bentuk Kelompok<br>Terbaikmu</h1>
        <p>Pilih rekan tim dan tentukan peranmu. Kolaborasi yang solid adalah kunci utama suksesnya analisis data!</p>
        <div class="hero-meta">
            <div class="hero-chip"><i class="fas fa-users"></i> Maks. 5 Anggota per Kelompok</div>
            <div class="hero-chip"><i class="fas fa-star"></i> 5 Peran Tersedia</div>
            <div class="hero-chip"><i class="fas fa-shield-check"></i> Dibuat oleh Guru</div>
        </div>
    </div>

    {{-- ═══ PANDUAN PERAN ═══ --}}
    <div class="card-glass">
        <div class="card-section-label">
            <div class="icon-wrap icon-violet"><i class="fas fa-id-badge"></i></div>
            <div>
                <h4>Panduan Pembagian Peran</h4>
                <small>Setiap kelompok wajib mengisi kelima peran di bawah ini</small>
            </div>
        </div>
        @php
        $roles = [
            ['icon' => 'fa-crown',      'color' => '#f59e0b', 'bg' => '#fef3c7', 'name' => 'Data Collector',  'desc' => 'Merancang instrumen survei, mengelola penyebaran, dan mengumpulkan data mentah.'],
            ['icon' => 'fa-database',   'color' => '#3b82f6', 'bg' => '#dbeafe', 'name' => 'Data Cleaner',   'desc' => 'Memperbaiki data yang rusak/duplikat dan memastikan data siap diolah secara sistematis.'],
            ['icon' => 'fa-brain',      'color' => '#8b5cf6', 'bg' => '#ede9fe', 'name' => 'Data Analyst',     'desc' => 'Mengolah data dengan rumus spreadsheet serta melakukan sorting dan filtering pola data.'],
            ['icon' => 'fa-chart-pie',  'color' => '#10b981', 'bg' => '#d1fae5', 'name' => 'Visualizer',       'desc' => 'Mentransformasi data menjadi grafik dan menulis interpretasi hasil analisis yang tepat.'],
            ['icon' => 'fa-file-lines', 'color' => '#ef4444', 'bg' => '#fee2e2', 'name' => 'Reporter',         'desc' => 'Menyusun laporan mini analisis secara lengkap dan menyiapkan materi presentasi tim.'],
        ];
        @endphp
        <div class="role-grid">
            @foreach($roles as $r)
            <div class="role-card">
                <div class="role-icon" style="background:{{ $r['bg'] }};color:{{ $r['color'] }};">
                    <i class="fas {{ $r['icon'] }}"></i>
                </div>
                <div class="role-name">{{ $r['name'] }}</div>
                <div class="role-desc">{{ $r['desc'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ═══ DAFTAR KELOMPOK ═══ --}}
    <div class="section-header">
        <div>
            <h3 class="section-title">Daftar Kelompok</h3>
            <p class="section-sub">
                @if(Auth::user()->role == 'siswa')
                    Pilih kelompok dan peranmu untuk bergabung.
                @else
                    Kelola kelompok dan anggota di sini.
                @endif
            </p>
        </div>
        @if(Auth::user()->role == 'guru' || Auth::user()->role == 'admin')
        <button class="btn-brand" data-bs-toggle="modal" data-bs-target="#modalCreate">
            <i class="fas fa-plus-circle"></i> Buat Kelompok
        </button>
        @endif
    </div>

    {{-- ═══ MY GROUP BANNER (siswa yang sudah join) ═══ --}}
    @if($myGroup && Auth::user()->role == 'siswa')
    <div style="background:linear-gradient(135deg,#eef2ff,#ede9fe);border:1px solid #c7d2fe;border-radius:var(--radius-lg);padding:1rem 1.5rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
        <div style="width:40px;height:40px;border-radius:var(--radius-md);background:var(--brand);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;">
            <i class="fas fa-user-check"></i>
        </div>
        <div style="flex:1;">
            <p style="font-weight:700;font-size:.9rem;color:#3730a3;margin:0 0 .1rem;">Kamu sudah tergabung dalam kelompok</p>
            <p style="font-size:.82rem;color:#6366f1;margin:0;">
                <strong>{{ $myGroup->nama_kelompok }}</strong> &middot; Peranmu: <strong>{{ $myGroup->peran ?? 'Anggota' }}</strong>
            </p>
        </div>
    </div>
    @endif

    {{-- Group Cards --}}
    @forelse($groups as $group)
    <div class="group-card">

        {{-- Header Kelompok --}}
        <div class="group-header">
            <div class="group-meta">
                <div class="group-icon-wrap"><i class="fas fa-user-group"></i></div>
                <div>
                    <div class="group-name">{{ $group['name'] ?? 'Kelompok' }}</div>
                </div>
            </div>
            <div class="group-actions">
                {{-- Badge jumlah anggota --}}
                <span class="badge-pill badge-indigo">
                    <i class="fas fa-users" style="font-size:.65rem;"></i>
                    {{ count($group['members']) }} / 5
                </span>

                {{-- Badge Status --}}
                @if(in_array(($group['status'] ?? 'pending'), ['approved','aktif']))
                    <span class="badge-pill badge-success">
                        <i class="fas fa-circle-check" style="font-size:.65rem;"></i> Tervalidasi
                    </span>
                @else
                    <span class="badge-pill badge-warning">
                        <i class="fas fa-clock" style="font-size:.65rem;"></i> Menunggu Validasi
                    </span>
                @endif

                {{-- Tombol Validasi (Guru) --}}
                @if(Auth::user()->role == 'guru' && in_array(($group['status'] ?? 'pending'), ['pending']))
                <form action="{{ route('pbl.kelompok.validate') }}" method="POST" style="margin:0;">
                    @csrf
                    <input type="hidden" name="id_kelompok" value="{{ $group['id'] }}">
                    <button type="submit" class="btn-validate">
                        <i class="fas fa-check"></i> Validasi
                    </button>
                </form>
                @endif
            </div>
        </div>

        {{-- Member Grid --}}
        <div class="member-grid">

            {{-- Anggota yang ada --}}
            @foreach($group['members'] as $member)
            @php
                $words    = explode(' ', $member['name']);
                $initials = strtoupper(substr($words[0],0,1) . (isset($words[1]) ? substr($words[1],0,1) : ''));
            @endphp
            <div class="member-tile">
                <div class="avatar-circle">{{ $initials }}</div>
                <div class="member-name">{{ $member['name'] }}</div>
                <div class="member-role">{{ $member['role_label'] ?? 'Anggota' }}</div>
            </div>
            @endforeach

            {{-- Slot kosong --}}
            @php
                $remaining  = 5 - count($group['members']);
                $takenRoles = collect($group['members'])->pluck('role_label')->toArray();
                $allRoles   = ['Data Collector','Data Cleaner','Data Analyst','Visualizer','Reporter'];
            @endphp
            @for($i = 0; $i < $remaining; $i++)
            <div>
                @if(!$myGroup && Auth::user()->role == 'siswa')
                {{-- Form join dengan dropdown peran --}}
                <form action="{{ route('pbl.kelompok.join') }}" method="POST" class="slot-form">
                    @csrf
                    <input type="hidden" name="group_id" value="{{ $group['id'] }}">
                    <select name="role_label" required class="slot-select">
                        <option value="" disabled selected>Pilih peran...</option>
                        @foreach($allRoles as $r)
                        <option value="{{ $r }}" {{ in_array($r, $takenRoles) ? 'disabled' : '' }}>
                            {{ $r }}{{ in_array($r, $takenRoles) ? ' ✗' : '' }}
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="slot-join">
                        <i class="fas fa-plus-circle slot-icon"></i>
                        <span class="slot-label">Gabung</span>
                    </button>
                </form>
                @else
                <div class="slot-empty">
                    <span class="slot-empty-label">Kosong</span>
                </div>
                @endif
            </div>
            @endfor

        </div>
    </div>
    @empty
    <div class="empty-state">
        <i class="fas fa-users-slash"></i>
        <h5>Belum ada kelompok yang terbentuk</h5>
        <p>Guru perlu membuat kelompok terlebih dahulu sebelum siswa dapat bergabung.</p>
    </div>
    @endforelse

</div>

{{-- ═══ MODAL BUAT KELOMPOK (Guru) ═══ --}}
<div class="modal fade" id="modalCreate" tabindex="-1" aria-labelledby="modalCreateLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form action="{{ route('pbl.kelompok.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <div style="display:flex;align-items:center;gap:.875rem;">
                        <div style="width:42px;height:42px;border-radius:var(--radius-md);background:var(--brand-light);color:var(--brand);display:flex;align-items:center;justify-content:center;font-size:1.05rem;flex-shrink:0;">
                            <i class="fas fa-users-gear"></i>
                        </div>
                        <div>
                            <h4 id="modalCreateLabel" style="font-size:1.15rem;font-weight:700;margin:0;color:var(--ink);">Buat Kelompok Baru</h4>
                            <p style="font-size:.8rem;color:var(--ink-soft);margin:2px 0 0;">Cukup isi nama kelompok — siswa akan bergabung sendiri</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div style="margin-bottom:1.5rem;">
                        <label style="font-size:.82rem;font-weight:700;color:var(--ink);display:block;margin-bottom:.5rem;">
                            <i class="fas fa-signature me-1" style="color:var(--brand);"></i> Nama Kelompok
                        </label>
                        <input type="text" name="group_name" class="input-modal"
                               placeholder="Contoh: Kelompok 1" required>
                    </div>
                    <div style="background:var(--brand-light);border:1px solid rgba(79,70,229,.15);border-radius:var(--radius-md);padding:.85rem 1.1rem;font-size:.84rem;color:var(--brand-dark);display:flex;align-items:flex-start;gap:.6rem;">
                        <i class="fas fa-circle-info" style="flex-shrink:0;margin-top:1px;"></i>
                        <div>Setelah kelompok dibuat, siswa dapat langsung bergabung dan memilih peran mereka sendiri dari halaman ini.</div>
                    </div>
                </div>

                <div class="modal-footer" style="justify-content:space-between;">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                        <i class="fas fa-xmark"></i> Batal
                    </button>
                    <button type="submit" class="btn-brand">
                        <i class="fas fa-save me-1"></i> Buat Kelompok
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Konfirmasi sebelum join
    document.querySelectorAll('.slot-form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const select = form.querySelector('select[name="role_label"]');
            if (!select.value) {
                e.preventDefault();
                alert('Pilih peran terlebih dahulu sebelum bergabung!');
                return;
            }
        });
    });
});
</script>
@endpush