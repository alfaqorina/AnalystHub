@extends('layouts.app')

@section('title', 'Materi Pembelajaran')

@php
    $role = Auth::user()->role;
@endphp

@section('content')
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

body { background: var(--surface); font-family: 'Poppins', sans-serif; color: var(--ink); }
h1,h2,h3,h4,h5,h6 { font-family: 'Poppins', sans-serif; }

/* ─── LAYOUT ───────────────────────────────────────────── */
.materi-wrap { max-width: 1200px; margin: 0 auto; padding: 2.5rem 1.5rem 5rem; }

/* ─── HERO BANNER ───────────────────────────────────────── */
.hero-materi {
    position: relative; overflow: hidden;
    border-radius: var(--radius-xl); padding: 3rem 3.5rem;
    margin-bottom: 2.5rem; color: #fff;
    background: linear-gradient(135deg, var(--brand-dark) 0%, var(--brand) 55%, var(--violet) 100%);
}
.hero-materi .hero-bg-shapes { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
.hero-materi .hero-bg-shapes span { position: absolute; border-radius: 50%; background: rgba(255,255,255,.06); }
.hero-materi .hero-bg-shapes span:nth-child(1) { width: 300px; height: 300px; right: -40px; top: -80px; }
.hero-materi .hero-bg-shapes span:nth-child(2) { width: 160px; height: 160px; right: 180px; bottom: -50px; background: rgba(255,255,255,.04); }
.hero-materi .hero-bg-shapes span:nth-child(3) { width: 70px;  height: 70px;  right: 90px;  top: 30px;  background: rgba(255,255,255,.08); }

.hero-materi-tag {
    display: inline-flex; align-items: center; gap: .5rem;
    background: rgba(255,255,255,.15); backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.25); border-radius: var(--radius-pill);
    padding: 5px 14px; font-size: .78rem; font-weight: 600;
    letter-spacing: .8px; text-transform: uppercase; margin-bottom: 1rem;
}
.hero-materi h1 {
    font-size: clamp(1.8rem, 4vw, 2.8rem); font-weight: 800;
    line-height: 1.15; letter-spacing: -1.5px; margin-bottom: .6rem;
}
.hero-materi p { font-size: 1rem; font-weight: 300; color: rgba(255,255,255,.72); max-width: 500px; line-height: 1.65; }
.hero-materi-meta { display: flex; flex-wrap: wrap; gap: .75rem; margin-top: 1.75rem; align-items: center; }
.hero-chip {
    display: inline-flex; align-items: center; gap: .4rem;
    background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.2);
    border-radius: var(--radius-pill); padding: 5px 14px;
    font-size: .82rem; font-weight: 500;
}

/* ─── SECTION HEADER ────────────────────────────────────── */
.section-header {
    display: flex; justify-content: space-between; align-items: center;
    flex-wrap: wrap; gap: .75rem; margin-bottom: 1.75rem;
}
.section-title { font-size: 1.25rem; font-weight: 800; color: var(--ink); margin: 0; }
.section-sub   { font-size: .83rem; color: var(--ink-soft); margin: 2px 0 0; }

/* ─── TOMBOL TAMBAH ─────────────────────────────────────── */
.btn-brand {
    display: inline-flex; align-items: center; gap: .5rem;
    background: linear-gradient(135deg, var(--brand) 0%, var(--violet) 100%);
    color: #fff; border: none; padding: .7rem 1.6rem;
    border-radius: var(--radius-pill); font-weight: 700;
    font-size: .88rem; font-family: 'Poppins', sans-serif;
    box-shadow: var(--shadow-brand); cursor: pointer; transition: .2s;
    text-decoration: none;
}
.btn-brand:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(79,70,229,.3); color: #fff; }

/* ─── CARD MATERI ───────────────────────────────────────── */
.materi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 1.25rem;
}

.card-material {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
    display: flex;
    flex-direction: column;
    transition: transform .25s, box-shadow .25s, border-color .25s;
}
.card-material:hover {
    transform: translateY(-7px);
    box-shadow: var(--shadow-lg);
    border-color: rgba(79,70,229,.25);
}

/* ─── THUMBNAIL ─────────────────────────────────────────── */
.banner-wrapper {
    width: 100%;
    height: 175px;
    position: relative;
    overflow: hidden;
    background: var(--brand-light);
    flex-shrink: 0;
}
.banner-wrapper img {
    width: 100%;
    height: 175px;
    object-fit: cover;
    display: block;
    transition: transform .4s ease;
}
.card-material:hover .banner-wrapper img { transform: scale(1.05); }

.banner-overlay {
    position: absolute;
    top: 10px; left: 10px;
    z-index: 5;
}
.topik-badge {
    display: inline-flex; align-items: center; gap: .3rem;
    background: rgba(15,23,42,.65); backdrop-filter: blur(8px);
    color: #fff; padding: 4px 12px; border-radius: var(--radius-pill);
    font-size: .72rem; font-weight: 700; letter-spacing: .3px;
    border: 1px solid rgba(255,255,255,.15);
}

/* ─── CARD BODY ─────────────────────────────────────────── */
.card-body-inner {
    padding: 1.1rem 1.25rem 1.25rem;
    display: flex; flex-direction: column; flex: 1;
}

.card-icon-wrap {
    width: 34px; height: 34px; border-radius: var(--radius-sm);
    background: var(--brand-light); color: var(--brand);
    display: flex; align-items: center; justify-content: center;
    font-size: .85rem; flex-shrink: 0;
}
.card-title-row {
    display: flex; align-items: center; gap: .6rem; margin-bottom: .6rem;
}
.card-judul {
    font-size: .92rem; font-weight: 700; color: var(--ink);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    flex: 1;
}
.card-desc {
    font-size: .8rem; color: var(--ink-soft); line-height: 1.6;
    flex: 1; margin-bottom: 1rem;
    display: -webkit-box; -webkit-line-clamp: 2;
    -webkit-box-orient: vertical; overflow: hidden;
}

/* ─── CARD ACTIONS ──────────────────────────────────────── */
.card-actions { display: flex; gap: .5rem; align-items: center; }

.btn-lihat {
    flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: .4rem;
    background: linear-gradient(135deg, var(--brand) 0%, var(--violet) 100%);
    color: #fff; border: none; padding: .55rem 1rem;
    border-radius: var(--radius-pill); font-weight: 700;
    font-size: .82rem; font-family: 'Poppins', sans-serif;
    cursor: pointer; transition: .2s;
}
.btn-lihat:hover { opacity: .9; transform: translateY(-1px); }

.btn-hapus {
    width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0;
    background: #fee2e2; color: #991b1b; border: none;
    display: flex; align-items: center; justify-content: center;
    font-size: .82rem; cursor: pointer; transition: .2s;
}
.btn-hapus:hover { background: var(--danger); color: #fff; }

/* ─── EMPTY STATE ───────────────────────────────────────── */
.empty-state {
    text-align: center; padding: 4.5rem 2rem;
    border: 2px dashed var(--border); border-radius: var(--radius-xl);
    background: var(--card); grid-column: 1/-1;
}
.empty-state i   { font-size: 2.8rem; color: var(--ink-soft); opacity: .2; display: block; margin-bottom: 1rem; }
.empty-state h5  { font-weight: 700; color: var(--ink-mid); margin-bottom: .3rem; }
.empty-state p   { font-size: .88rem; color: var(--ink-soft); }

/* ─── CTA LANJUT ────────────────────────────────────────── */
.cta-lanjut {
    text-align: center; margin-top: 3rem;
    padding: 2rem; background: var(--brand-light);
    border: 1px solid rgba(79,70,229,.15);
    border-radius: var(--radius-xl);
}
.btn-next-cta {
    display: inline-flex; align-items: center; gap: .6rem;
    background: linear-gradient(135deg, var(--brand) 0%, var(--violet) 100%);
    color: #fff; border: none; padding: .9rem 2.25rem;
    border-radius: var(--radius-pill); font-weight: 700;
    font-size: 1rem; font-family: 'Poppins', sans-serif;
    box-shadow: var(--shadow-brand); cursor: pointer; transition: .2s;
    text-decoration: none;
}
.btn-next-cta:hover { transform: translateY(-2px); box-shadow: 0 14px 36px rgba(79,70,229,.3); color: #fff; }

/* ─── MODAL ─────────────────────────────────────────────── */
.modal-content {
    border: none !important;
    border-radius: var(--radius-xl) !important;
    box-shadow: 0 24px 64px rgba(0,0,0,.15) !important;
    font-family: 'Poppins', sans-serif !important;
    overflow: hidden;
}
.modal-header {
    padding: 1.5rem 2rem !important;
    border-bottom: 1px solid var(--border) !important;
}
.modal-header.brand-header {
    background: linear-gradient(135deg, var(--brand-dark) 0%, var(--brand) 100%) !important;
    border-bottom: none !important;
}
.modal-header.dark-header {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
    border-bottom: none !important;
}
.modal-header .modal-title { font-size: 1.1rem; font-weight: 700; color: #fff; }
.modal-header .btn-close-white { filter: invert(1) brightness(2); }

.modal-body { padding: 1.75rem 2rem !important; background: var(--surface) !important; }
.modal-footer { border-top: 1px solid var(--border) !important; padding: 1.25rem 2rem !important; background: var(--card) !important; }

/* Modal form inputs */
.modal-form-label {
    font-size: .8rem; font-weight: 700; color: var(--ink);
    display: block; margin-bottom: .4rem;
}
.modal-form-label span { color: var(--ink-soft); font-weight: 400; }
.modal-input {
    width: 100%; padding: .75rem 1rem; font-size: .9rem;
    border: 1.5px solid var(--border); border-radius: var(--radius-md);
    background: var(--card); color: var(--ink); outline: none; transition: .2s;
    font-family: 'Poppins', sans-serif;
}
.modal-input:focus { border-color: var(--brand); box-shadow: 0 0 0 3px var(--brand-glow); }
.modal-input::placeholder { color: var(--ink-soft); }
.modal-input-file {
    width: 100%; padding: .65rem .9rem; font-size: .88rem;
    border: 1.5px dashed var(--border); border-radius: var(--radius-md);
    background: var(--surface); color: var(--ink); outline: none; transition: .2s;
    font-family: 'Poppins', sans-serif; cursor: pointer;
}
.modal-input-file:hover { border-color: var(--brand); background: var(--brand-light); }
.form-divider {
    border: none; border-top: 1px solid var(--border);
    margin: 1.25rem 0 1rem;
}
.form-section-label {
    font-size: .72rem; font-weight: 800; text-transform: uppercase;
    letter-spacing: .8px; color: var(--ink-soft); margin-bottom: 1rem;
}
.form-group-mb { margin-bottom: 1.1rem; }

/* Modal detail — deskripsi card */
.detail-desc-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-lg); padding: 1.5rem; margin-bottom: 1.25rem;
    box-shadow: var(--shadow-sm);
}
.detail-desc-card h4 { font-size: 1.05rem; font-weight: 700; margin-bottom: .6rem; color: var(--ink); }
.detail-desc-card p  { font-size: .9rem; color: var(--ink-mid); line-height: 1.7; text-align: justify; }

/* Modal detail — media sections */
.media-section { border-radius: var(--radius-lg); overflow: hidden; margin-bottom: 1.25rem; box-shadow: var(--shadow-md); }
.media-section-header {
    padding: .9rem 1.25rem; display: flex; align-items: center; gap: .75rem;
    font-weight: 700; font-size: .95rem;
}
.media-section-header.yt   { background: linear-gradient(135deg, #b91c1c 0%, #ef4444 100%); color: #fff; }
.media-section-header.flip { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #fff; }
.media-body { background: #000; }
.media-body .ratio { min-height: 400px; }
.media-body iframe { border-radius: 0; border: none; }

/* Modal scrollbar */
#detailMateriModal .modal-body::-webkit-scrollbar { width: 6px; }
#detailMateriModal .modal-body::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
#detailMateriModal .modal-body::-webkit-scrollbar-thumb:hover { background: var(--ink-soft); }

.btn-edit {
    width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0;
    background: #fef3c7; color: #92400e; border: none;
    display: flex; align-items: center; justify-content: center;
    font-size: .82rem; cursor: pointer; transition: .2s;
}
.btn-edit:hover { background: var(--accent); color: #fff; }

/* ─── RESPONSIVE ────────────────────────────────────────── */
@media(max-width:640px){
    .hero-materi { padding: 2rem 1.5rem; }
    .hero-materi h1 { font-size: 1.8rem; letter-spacing: -1px; }
    .materi-grid { grid-template-columns: 1fr 1fr; gap: .875rem; }
}
@media(max-width:420px){
    .materi-grid { grid-template-columns: 1fr; }
}
</style>

<div class="materi-wrap">

    {{-- ═══ HERO ═══ --}}
    <div class="hero-materi">
        <div class="hero-bg-shapes"><span></span><span></span><span></span></div>
        <div class="hero-materi-tag">
            <i class="fas fa-book-open" style="font-size:.65rem;"></i>
            E-Materi AnalystHub
        </div>
        <h1>Materi<br>Pembelajaran</h1>
        <p>Pelajari e-materi interaktif, tonton video panduan, dan baca e-modul PDF sesuai topikmu.</p>
        <div class="hero-materi-meta">
            <div class="hero-chip"><i class="fas fa-layer-group"></i> Multi-format</div>
            <div class="hero-chip"><i class="fab fa-youtube"></i> Video + Flipbook</div>
            <div class="hero-chip"><i class="fas fa-bolt"></i> Interaktif</div>
            @if($role === 'guru' || $role === 'admin')
            <button class="btn-brand" data-bs-toggle="modal" data-bs-target="#addModal" style="margin-left:.25rem;">
                <i class="fas fa-plus-circle"></i> Tambah Materi
            </button>
            @endif
        </div>
    </div>

    {{-- ═══ SECTION HEADER + GRID ═══ --}}
    <div class="section-header">
        <div>
            <h3 class="section-title">Semua Materi</h3>
            <p class="section-sub">Klik "Lihat Materi" untuk membuka video dan e-modul interaktif.</p>
        </div>
    </div>

    <div class="materi-grid">
        @forelse($materi as $m)
            @php
                if($m->thumbnail) {
                    $thumbUrl = asset('storage/' . $m->thumbnail);
                } else {
                    $thumbUrl = 'https://images.unsplash.com/photo-1454165833767-027ffea9e778?w=800&q=80';
                    if(Str::contains(strtolower($m->topik), 'python')) $thumbUrl = 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=800&q=80';
                }
            @endphp

            <div class="card-material">
                {{-- Thumbnail --}}
                <div class="banner-wrapper">
                    <div class="banner-overlay">
                        <span class="topik-badge"><i class="fas fa-tag" style="font-size:.6rem;"></i> {{ $m->topik }}</span>
                    </div>
                    <img src="{{ $thumbUrl }}" alt="{{ $m->judul }}">
                </div>

                {{-- Body --}}
                <div class="card-body-inner">
                    <div class="card-title-row">
                        <div class="card-icon-wrap"><i class="fas fa-layer-group"></i></div>
                        <div class="card-judul">{{ $m->judul }}</div>
                    </div>
                    <p class="card-desc">{{ $m->deskripsi }}</p>

                    <div class="card-actions">
                        {{-- FUNGSI JS TIDAK DIUBAH --}}
                        <button class="btn-lihat"
                            onclick="showMateriDetail(
                                '{{ $m->judul }}',
                                '{{ addslashes($m->deskripsi) }}',
                                '{{ $m->link_youtube }}',
                                '{{ $m->link_flipbook ?: ($m->konten ? asset('storage/'.$m->konten) : '') }}'
                            )">
                            <i class="fas fa-play-circle"></i> Lihat Materi
                        </button>

                        @if($role === 'guru' || $role === 'admin')
                        <button class="btn-edit" title="Edit Materi"
                            onclick="openEditModal(
                                {{ $m->id_materi }},
                                '{{ addslashes($m->judul) }}',
                                '{{ addslashes($m->topik) }}',
                                '{{ addslashes($m->deskripsi) }}',
                                '{{ $m->link_flipbook }}',
                                '{{ $m->link_youtube }}'
                            )">
                            <i class="fas fa-pen"></i>
                        </button>
                        <form action="{{ route('materi.destroy', $m->id_materi) }}" method="POST"
                            onsubmit="return confirm('Hapus materi ini?')" style="margin:0;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-hapus" title="Hapus Materi">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>

        @empty
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <h5>Belum ada materi tersedia</h5>
                <p>Guru belum menambahkan materi. Silakan hubungi gurumu.</p>
            </div>
        @endforelse
    </div>

    {{-- ═══ CTA LANJUT ═══ --}}
    <div class="cta-lanjut">
        <p style="font-size:.88rem;color:var(--ink-mid);margin-bottom:1rem;font-weight:500;">
            Sudah selesai membaca materi? Lanjutkan ke Sintaks 1 PBL!
        </p>
        <a href="{{ route('pbl.orientasi') }}" class="btn-next-cta">
            Lanjut ke Orientasi Masalah <i class="fas fa-arrow-right"></i>
        </a>
    </div>

</div>

{{-- ═══ MODAL TAMBAH MATERI ═══ --}}
@if($role === 'guru' || $role === 'admin')
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header brand-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i> Tambah Materi Baru</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('materi.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">

                    <div class="form-group-mb">
                        <label class="modal-form-label">Thumbnail <span>(Rasio 16:9 disarankan)</span></label>
                        <input type="file" name="thumbnail" class="modal-input-file" accept="image/*">
                    </div>

                    <div class="form-group-mb">
                        <label class="modal-form-label">Judul Materi</label>
                        <input type="text" name="judul" class="modal-input" placeholder="Contoh: Pengantar Analisis Data" required>
                    </div>

                    <div class="form-group-mb">
                        <label class="modal-form-label">Topik</label>
                        <input type="text" name="topik" class="modal-input" placeholder="Contoh: Python Dasar, Spreadsheet, dll." required>
                    </div>

                    <hr class="form-divider">
                    <div class="form-section-label"><i class="fas fa-box-open me-1"></i> Konten Pembelajaran</div>

                    <div class="form-group-mb">
                        <label class="modal-form-label">Upload PDF <span>(Opsional)</span></label>
                        <input type="file" name="file_pdf" class="modal-input-file" accept=".pdf">
                    </div>

                    <div class="form-group-mb">
                        <label class="modal-form-label">Link Flipbook / Heyzine <span>(Opsional)</span></label>
                        <input type="url" name="link_flipbook" class="modal-input" placeholder="https://heyzine.com/...">
                    </div>

                    <div class="form-group-mb">
                        <label class="modal-form-label">Link YouTube <span>(Opsional)</span></label>
                        <input type="url" name="link_youtube" class="modal-input" placeholder="https://www.youtube.com/watch?v=...">
                    </div>

                    <div class="form-group-mb" style="margin-bottom:0;">
                        <label class="modal-form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="modal-input" rows="3" style="resize:vertical;" placeholder="Deskripsi singkat isi materi..."></textarea>
                    </div>

                </div>
                <div class="modal-footer" style="justify-content:space-between;">
                    <button type="button" class="btn-brand" style="background:var(--card);color:var(--ink-mid);border:1.5px solid var(--border);box-shadow:none;" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn-brand">
                        <i class="fas fa-save"></i> Simpan Materi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
{{-- ═══ MODAL EDIT MATERI ═══ --}}
@if($role === 'guru' || $role === 'admin')
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header brand-header">
                <h5 class="modal-title"><i class="fas fa-pen me-2"></i> Edit Materi</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="form-edit-materi" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">

                    <div class="form-group-mb">
                        <label class="modal-form-label">Thumbnail Baru <span>(Kosongkan jika tidak diubah)</span></label>
                        <input type="file" name="thumbnail" class="modal-input-file" accept="image/*">
                    </div>

                    <div class="form-group-mb">
                        <label class="modal-form-label">Judul Materi</label>
                        <input type="text" name="judul" id="edit_judul" class="modal-input" required>
                    </div>

                    <div class="form-group-mb">
                        <label class="modal-form-label">Topik</label>
                        <input type="text" name="topik" id="edit_topik" class="modal-input" required>
                    </div>

                    <hr class="form-divider">
                    <div class="form-section-label"><i class="fas fa-box-open me-1"></i> Konten Pembelajaran</div>

                    <div class="form-group-mb">
                        <label class="modal-form-label">Upload PDF Baru <span>(Kosongkan jika tidak diubah)</span></label>
                        <input type="file" name="file_pdf" class="modal-input-file" accept=".pdf">
                    </div>

                    <div class="form-group-mb">
                        <label class="modal-form-label">Link Flipbook / Heyzine</label>
                        <input type="url" name="link_flipbook" id="edit_flipbook" class="modal-input" placeholder="https://heyzine.com/...">
                    </div>

                    <div class="form-group-mb">
                        <label class="modal-form-label">Link YouTube</label>
                        <input type="url" name="link_youtube" id="edit_youtube" class="modal-input" placeholder="https://www.youtube.com/watch?v=...">
                    </div>

                    <div class="form-group-mb" style="margin-bottom:0;">
                        <label class="modal-form-label">Deskripsi</label>
                        <textarea name="deskripsi" id="edit_deskripsi" class="modal-input" rows="3" style="resize:vertical;"></textarea>
                    </div>

                </div>
                <div class="modal-footer" style="justify-content:space-between;">
                    <button type="button" class="btn-brand" style="background:var(--card);color:var(--ink-mid);border:1.5px solid var(--border);box-shadow:none;" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn-brand">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- ═══ MODAL DETAIL MATERI ═══ --}}
<div class="modal fade" id="detailMateriModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="
        max-width: 80vw; width: 80vw;
        max-height: 85vh; margin: auto;
    ">
        <div class="modal-content" style="
            height: 85vh; border-radius: 20px !important;
            overflow: hidden; display: flex; flex-direction: column;
            box-shadow: 0 32px 80px rgba(0,0,0,.28);
        ">
            {{-- ── Header ── --}}
            <div style="
                background: linear-gradient(135deg,#0f172a 0%,#1e293b 100%);
                padding: .9rem 1.5rem; flex-shrink: 0;
                display: flex; align-items: center; justify-content: space-between; gap: 1rem;
            ">
                <div style="display:flex;align-items:center;gap:.75rem;min-width:0;flex:1;">
                    <div style="
                        width:36px;height:36px;border-radius:10px;flex-shrink:0;
                        background:rgba(79,70,229,.3);color:#818cf8;
                        display:flex;align-items:center;justify-content:center;font-size:.9rem;
                    "><i class="fas fa-book-open"></i></div>
                    <span id="detJudul" style="font-weight:700;color:#fff;font-size:1rem;
                        white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"></span>
                </div>
                {{-- Tab switcher (muncul kalau ada YT + Flipbook) --}}
                <div id="detTabBar" style="display:none;align-items:center;gap:.25rem;flex-shrink:0;">
                    <button id="tabBtnYT" onclick="switchTab('yt')" class="det-tab-btn">
                        <i class="fab fa-youtube me-1"></i>Video
                    </button>
                    <button id="tabBtnFlip" onclick="switchTab('flip')" class="det-tab-btn">
                        <i class="fas fa-book-reader me-1"></i>E-Modul / PDF
                    </button>
                </div>
                <div style="display:flex;align-items:center;gap:.5rem;flex-shrink:0;">
                    <button id="btnOpenTab" onclick="openInNewTab()" style="
                        display:inline-flex;align-items:center;gap:.4rem;
                        background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);
                        color:rgba(255,255,255,.8);padding:6px 13px;border-radius:999px;
                        font-size:.78rem;font-weight:600;cursor:pointer;font-family:'Poppins',sans-serif;transition:.2s;
                    "><i class="fas fa-external-link-alt"></i> Tab Baru</button>
                    <button class="btn-close btn-close-white" data-bs-dismiss="modal" style="flex-shrink:0;"></button>
                </div>
            </div>

            {{-- ── Body: sidebar kiri + konten kanan ── --}}
            <div style="flex:1;display:flex;overflow:hidden;min-height:0;">

                {{-- Sidebar Kiri --}}
                <div style="
                    width:260px;flex-shrink:0;
                    background:#f8fafc;border-right:1px solid #e2e8f0;
                    display:flex;flex-direction:column;overflow-y:auto;padding:1.25rem;gap:1rem;
                ">
                    {{-- Info materi --}}
                    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:1rem;">
                        <div style="font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.7px;color:#94a3b8;margin-bottom:.6rem;">
                            <i class="fas fa-info-circle me-1" style="color:#4f46e5;"></i> Info Materi
                        </div>
                        <div id="detTopikBadge" style="
                            display:inline-flex;align-items:center;gap:.3rem;
                            background:#eef2ff;color:#4f46e5;padding:4px 12px;
                            border-radius:999px;font-size:.75rem;font-weight:700;
                            margin-bottom:.75rem;
                        "><i class="fas fa-tag" style="font-size:.6rem;"></i><span id="detTopik"></span></div>
                        <div style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#94a3b8;margin-bottom:.4rem;">Deskripsi</div>
                        <p id="detDeskripsi" style="font-size:.83rem;color:#475569;line-height:1.65;margin:0;"></p>
                    </div>

                    {{-- Konten tersedia --}}
                    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:1rem;">
                        <div style="font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.7px;color:#94a3b8;margin-bottom:.75rem;">
                            <i class="fas fa-layer-group me-1" style="color:#4f46e5;"></i> Konten Tersedia
                        </div>
                        <div id="sidebarYTChip" style="display:none;align-items:center;gap:.5rem;padding:.5rem .75rem;border-radius:10px;background:#fee2e2;margin-bottom:.5rem;cursor:pointer;" onclick="switchTab('yt')">
                            <i class="fab fa-youtube" style="color:#dc2626;font-size:.9rem;"></i>
                            <span style="font-size:.8rem;font-weight:600;color:#991b1b;">Video YouTube</span>
                        </div>
                        <div id="sidebarFlipChip" style="display:none;align-items:center;gap:.5rem;padding:.5rem .75rem;border-radius:10px;background:#ede9fe;cursor:pointer;" onclick="switchTab('flip')">
                            <i class="fas fa-book-reader" style="color:#7c3aed;font-size:.9rem;"></i>
                            <span style="font-size:.8rem;font-weight:600;color:#5b21b6;">E-Modul / PDF</span>
                        </div>
                    </div>

                    {{-- Tips --}}
                    <div style="background:linear-gradient(135deg,#eef2ff,#ede9fe);border:1px solid rgba(79,70,229,.15);border-radius:14px;padding:1rem;">
                        <div style="font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.7px;color:#6366f1;margin-bottom:.5rem;">
                            <i class="fas fa-lightbulb me-1"></i> Tips
                        </div>
                        <p style="font-size:.78rem;color:#4338ca;line-height:1.6;margin:0;">
                            Klik <strong>Tab Baru</strong> di pojok kanan atas untuk membuka materi dalam jendela penuh.
                        </p>
                    </div>
                </div>

                {{-- Konten Utama Kanan --}}
                <div style="flex:1;display:flex;flex-direction:column;overflow:hidden;min-height:0;background:#000;">
                    <div id="sectionYoutube" style="flex:1;display:none;flex-direction:column;min-height:0;">
                        <iframe id="frameYoutube" src="" frameborder="0"
                            allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope;picture-in-picture;web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen
                            style="width:100%;flex:1;border:none;display:block;min-height:0;height:100%;"></iframe>
                    </div>
                    <div id="sectionFlipbook" style="flex:1;display:none;flex-direction:column;min-height:0;">
                        <iframe id="frameFlipbook" src="" allowfullscreen
                            style="width:100%;flex:1;border:none;display:block;min-height:0;height:100%;"></iframe>
                    </div>
                    {{-- Placeholder kalau tidak ada konten --}}
                    <div id="sectionEmpty" style="flex:1;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:.75rem;background:#f8fafc;">
                        <i class="fas fa-file-slash" style="font-size:2.5rem;color:#cbd5e1;"></i>
                        <p style="font-size:.88rem;color:#94a3b8;font-weight:500;margin:0;">Tidak ada konten video atau e-modul.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
.det-tab-btn {
    padding: 5px 14px; border-radius: 999px;
    border: 1px solid rgba(255,255,255,.2);
    background: transparent; color: rgba(255,255,255,.55);
    font-size: .78rem; font-weight: 600;
    cursor: pointer; font-family: 'Poppins', sans-serif; transition: .2s;
}
.det-tab-btn.active {
    background: rgba(79,70,229,.35); color: #fff;
    border-color: rgba(99,102,241,.6);
}
</style>

@endsection

@section('scripts')
<script>
var _currentYT = '', _currentFlip = '';

function showMateriDetail(judul, deskripsi, youtube, flipbook) {
    _currentYT   = (youtube  && youtube  !== 'null') ? youtube.trim()  : '';
    _currentFlip = (flipbook && flipbook !== 'null') ? flipbook.trim() : '';

    // Fix YouTube URL ke embed
    if (_currentYT.includes('watch?v=')) {
        _currentYT = 'https://www.youtube.com/embed/' + _currentYT.split('v=')[1].split('&')[0];
    } else if (_currentYT.includes('youtu.be/')) {
        _currentYT = 'https://www.youtube.com/embed/' + _currentYT.split('youtu.be/')[1].split('?')[0];
    }

    var hasYT   = _currentYT   !== '';
    var hasFlip = _currentFlip !== '';

    // Isi sidebar
    document.getElementById('detJudul').innerText    = judul;
    document.getElementById('detDeskripsi').innerText = deskripsi;

    // Tab bar header
    var tabBar = document.getElementById('detTabBar');
    tabBar.style.display = (hasYT && hasFlip) ? 'flex' : 'none';

    // Sidebar chips
    document.getElementById('sidebarYTChip').style.display   = hasYT   ? 'flex' : 'none';
    document.getElementById('sidebarFlipChip').style.display = hasFlip ? 'flex' : 'none';

    // Tampilkan konten
    if (hasYT)        switchTab('yt');
    else if (hasFlip) switchTab('flip');
    else {
        document.getElementById('sectionYoutube').style.display  = 'none';
        document.getElementById('sectionFlipbook').style.display = 'none';
        document.getElementById('sectionEmpty').style.display    = 'flex';
    }

    var myModal = new bootstrap.Modal(document.getElementById('detailMateriModal'));
    myModal.show();
}

function switchTab(tab) {
    var secYT    = document.getElementById('sectionYoutube');
    var secFlip  = document.getElementById('sectionEmpty') ;
    var secEmpty = document.getElementById('sectionEmpty');
    var btnYT    = document.getElementById('tabBtnYT');
    var btnFlip  = document.getElementById('tabBtnFlip');

    document.getElementById('sectionEmpty').style.display = 'none';

    if (tab === 'yt') {
        document.getElementById('sectionYoutube').style.display  = 'flex';
        document.getElementById('sectionFlipbook').style.display = 'none';
        document.getElementById('frameYoutube').src  = _currentYT;
        document.getElementById('frameFlipbook').src = '';
        if (btnYT)   { btnYT.classList.add('active');    }
        if (btnFlip) { btnFlip.classList.remove('active'); }
    } else {
        document.getElementById('sectionYoutube').style.display  = 'none';
        document.getElementById('sectionFlipbook').style.display = 'flex';
        document.getElementById('frameFlipbook').src = _currentFlip;
        document.getElementById('frameYoutube').src  = '';
        if (btnFlip) { btnFlip.classList.add('active');  }
        if (btnYT)   { btnYT.classList.remove('active'); }
    }
}

function openInNewTab() {
    var url = (_currentFlip !== '') ? _currentFlip : _currentYT;
    if (url) window.open(url, '_blank');
}

// Reset iframe saat modal ditutup
document.getElementById('detailMateriModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('frameYoutube').src  = '';
    document.getElementById('frameFlipbook').src = '';
});

// ─── Edit Modal ───
function openEditModal(id, judul, topik, deskripsi, flipbook, youtube) {
    document.getElementById('edit_judul').value     = judul;
    document.getElementById('edit_topik').value     = topik;
    document.getElementById('edit_deskripsi').value = deskripsi;
    document.getElementById('edit_flipbook').value  = (flipbook && flipbook !== 'null') ? flipbook : '';
    document.getElementById('edit_youtube').value   = (youtube  && youtube  !== 'null') ? youtube  : '';
    document.getElementById('form-edit-materi').action = '/materi/' + id;
    var modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
}
</script>
@endsection