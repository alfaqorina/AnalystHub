@extends('layouts.app')

@section('content')

@if(session('warning'))
<div class="floating-alert-wrapper">
    <div class="floating-alert">
        <div class="alert-icon">
            <i class="fas fa-exclamation-circle"></i>
        </div>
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
    --brand-glow:   rgba(79, 70, 229, 0.18);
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

    --shadow-sm:  0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
    --shadow-md:  0 4px 16px rgba(0,0,0,.08), 0 1px 4px rgba(0,0,0,.04);
    --shadow-lg:  0 12px 40px rgba(0,0,0,.10), 0 2px 8px rgba(0,0,0,.06);
    --shadow-brand: 0 8px 32px rgba(79,70,229,.22);
}

body {
    background: var(--surface);
    font-family: 'Poppins', sans-serif;
    color: var(--ink);
    min-height: 100vh;
}

h1,h2,h3,h4,h5,h6 { font-family: 'Poppins', sans-serif; }

/* ─── LAYOUT ───────────────────────────────────────────── */
.ori-wrap { max-width: 1080px; margin: 0 auto; padding: 2.5rem 1.5rem 5rem; }

/* ─── BREADCRUMB ───────────────────────────────────────── */
.breadcrumb-pill {
    display: inline-flex; align-items: center; gap: .5rem;
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-pill); padding: 7px 18px;
    font-size: .82rem; color: var(--ink-mid);
    box-shadow: var(--shadow-sm);
}
.breadcrumb-pill a { color: var(--ink-mid); text-decoration: none; }
.breadcrumb-pill a:hover { color: var(--brand); }
.breadcrumb-pill .sep { color: var(--ink-soft); }
.breadcrumb-pill .current { color: var(--brand); font-weight: 600; }

/* ─── HERO ─────────────────────────────────────────────── */
.hero {
    position: relative; overflow: hidden;
    border-radius: var(--radius-xl); padding: 3.5rem;
    margin: 1.5rem 0 2.5rem; color: #fff;
}
.hero.student { background: linear-gradient(135deg, #4338ca 0%, #6d28d9 60%, #7c3aed 100%); }
.hero.teacher { background: linear-gradient(135deg, var(--teacher-bg) 0%, var(--teacher-mid) 100%); }

.hero-bg-shapes { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
.hero-bg-shapes span {
    position: absolute; border-radius: 50%;
    background: rgba(255,255,255,.06);
}
.hero-bg-shapes span:nth-child(1) { width: 320px; height: 320px; right: -60px; top: -80px; }
.hero-bg-shapes span:nth-child(2) { width: 180px; height: 180px; right: 160px; bottom: -60px; background: rgba(255,255,255,.04); }
.hero-bg-shapes span:nth-child(3) { width: 80px;  height: 80px;  right: 80px;  top: 40px;  background: rgba(255,255,255,.08); }

.hero-tag {
    display: inline-flex; align-items: center; gap: .5rem;
    background: rgba(255,255,255,.15); backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.25);
    border-radius: var(--radius-pill); padding: 5px 14px;
    font-size: .78rem; font-weight: 600; letter-spacing: .8px; text-transform: uppercase;
    margin-bottom: 1.25rem;
}

.hero h1 {
    font-size: clamp(2rem, 5vw, 3.2rem);
    font-weight: 800; line-height: 1.1;
    letter-spacing: -1.5px; margin-bottom: .75rem;
}

.hero p {
    font-size: 1.05rem; font-weight: 300;
    color: rgba(255,255,255,.72); max-width: 560px; line-height: 1.65;
}

.hero-meta {
    display: flex; flex-wrap: wrap; gap: .75rem; margin-top: 2rem;
}
.hero-chip {
    display: inline-flex; align-items: center; gap: .4rem;
    background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.2);
    border-radius: var(--radius-pill); padding: 5px 14px;
    font-size: .82rem; font-weight: 500;
}

/* ─── CARDS ────────────────────────────────────────────── */
.card-glass {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-xl); box-shadow: var(--shadow-md);
    padding: 2rem 2.25rem; margin-bottom: 1.5rem;
    transition: box-shadow .25s;
}
.card-glass:hover { box-shadow: var(--shadow-lg); }

.card-section-label {
    display: flex; align-items: center; gap: .75rem; margin-bottom: 1.5rem;
}
.card-section-label .icon-wrap {
    width: 44px; height: 44px; border-radius: var(--radius-md);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.15rem; flex-shrink: 0;
}
.icon-indigo { background: var(--brand-light); color: var(--brand); }
.icon-amber  { background: var(--accent-light); color: #b45309; }
.icon-green  { background: #d1fae5; color: #065f46; }
.icon-slate  { background: #f1f5f9; color: #475569; }
.icon-red    { background: #fee2e2; color: #991b1b; }
.icon-purple { background: #ede9fe; color: #6d28d9; }

.card-section-label h4 {
    font-size: 1.15rem; font-weight: 700; color: var(--ink); margin: 0;
}
.card-section-label small {
    font-size: .8rem; color: var(--ink-soft); display: block; margin-top: 1px;
}

/* ─── STATS (GURU) ─────────────────────────────────────── */
.stats-row { display: grid; grid-template-columns: repeat(3,1fr); gap: 1rem; margin-bottom: 1.5rem; }
.stat-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-lg); padding: 1.5rem;
    text-align: center; box-shadow: var(--shadow-sm);
}
.stat-card .stat-label {
    font-size: .72rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .8px; color: var(--ink-soft); margin-bottom: .4rem;
}
.stat-card .stat-val {
    font-family: 'Poppins', sans-serif;
    font-size: 2.4rem; font-weight: 800; line-height: 1;
}
.stat-card.total  .stat-val { color: var(--ink); }
.stat-card.done   .stat-val { color: var(--success); }
.stat-card.undone .stat-val { color: var(--danger); }
.stat-card.done   { border-bottom: 3px solid var(--success); }
.stat-card.undone { border-bottom: 3px solid var(--danger); }

/* ─── TABLE ────────────────────────────────────────────── */
.table-wrap { border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border); }
.table-custom { width: 100%; border-collapse: collapse; }
.table-custom thead tr { background: var(--brand); }
.teacher .table-custom thead tr { background: #1e40af; }
.table-custom thead th {
    padding: .9rem 1rem; color: #fff;
    font-family: 'Poppins', sans-serif; font-size: .8rem;
    font-weight: 700; letter-spacing: .5px; text-transform: uppercase;
    text-align: left;
}
.table-custom tbody tr {
    border-bottom: 1px solid var(--border);
    background: var(--card); transition: background .15s;
}
.table-custom tbody tr:last-child { border-bottom: none; }
.table-custom tbody tr:hover { background: #f8fafc; }
.table-custom tbody td {
    padding: .9rem 1rem; font-size: .9rem; color: var(--ink);
    vertical-align: middle;
}
.table-custom tfoot td {
    padding: 1.2rem; text-align: center;
    color: var(--ink-soft); font-size: .9rem; background: #f8fafc;
}

.badge-pill {
    display: inline-flex; align-items: center; gap: .3rem;
    padding: 3px 12px; border-radius: var(--radius-pill);
    font-size: .75rem; font-weight: 700; letter-spacing: .3px;
}
.badge-success { background: #d1fae5; color: #065f46; }
.badge-warning { background: #fef3c7; color: #92400e; }
.badge-info    { background: #dbeafe; color: #1e40af; }
.badge-muted   { background: #f1f5f9; color: #475569; }

.btn-sm-pill {
    display: inline-flex; align-items: center; gap: .35rem;
    padding: 5px 14px; border-radius: var(--radius-pill);
    font-size: .8rem; font-weight: 600; text-decoration: none;
    transition: .2s; cursor: pointer; border: none;
}
.btn-dark-pill { background: var(--ink); color: #fff; }
.btn-dark-pill:hover { background: #1e293b; color: #fff; }
.btn-green-pill { background: #d1fae5; color: #065f46; }
.btn-green-pill:hover { background: #a7f3d0; color: #065f46; }

/* ─── TUJUAN ────────────────────────────────────────────── */
.tujuan-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: .875rem;
}
.tujuan-item {
    display: flex; align-items: flex-start; gap: .75rem;
    padding: .9rem 1rem; border-radius: var(--radius-md);
    background: var(--brand-light); border: 1px solid rgba(79,70,229,.12);
}
.tujuan-item .t-num {
    width: 26px; height: 26px; border-radius: 50%; flex-shrink: 0;
    background: var(--brand); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: .72rem; font-weight: 800; font-family: 'Syne', sans-serif;
    margin-top: 1px;
}
.tujuan-item p { font-size: .88rem; line-height: 1.55; color: var(--ink); margin: 0; }

/* ─── STUDI KASUS ──────────────────────────────────────── */
.quote-block {
    background: linear-gradient(135deg, #f8faff 0%, #eef2ff 100%);
    border: 1px solid rgba(79,70,229,.18);
    border-left: 5px solid var(--brand);
    border-radius: var(--radius-lg); padding: 1.5rem;
    margin-bottom: 1.25rem;
}
.quote-block h6 { color: var(--brand); font-weight: 700; margin-bottom: .75rem; font-size: .9rem; }
.quote-block ul { margin: 0; padding-left: 1.25rem; }
.quote-block li { font-size: .9rem; color: var(--ink-mid); line-height: 1.7; }

.peran-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: .75rem; margin-top: 1rem; }
.peran-card {
    border-radius: var(--radius-md); padding: .9rem 1rem;
    border: 1px solid var(--border); background: #fff;
}
.peran-card .peran-title { font-size: .78rem; font-weight: 700; color: var(--brand); font-family: 'Syne', sans-serif; margin-bottom: .3rem; }
.peran-card .peran-desc { font-size: .8rem; color: var(--ink-mid); line-height: 1.5; }

/* ─── TABEL PERTANYAAN ──────────────────────────────────── */
.tabel-header-note {
    background: var(--accent-light); border: 1px solid #fde68a;
    border-radius: var(--radius-md); padding: .9rem 1.1rem;
    font-size: .87rem; color: #92400e; margin-bottom: 1.25rem;
    display: flex; align-items: flex-start; gap: .6rem;
}
.pertanyaan-table thead th { background: var(--brand); color: #fff; }
.pertanyaan-table .row-wajib td { background: #fef9ec; }
.pertanyaan-table td { vertical-align: top; font-size: .85rem; }
.pertanyaan-table .p-tag {
    display: inline-block; padding: 2px 8px; border-radius: 6px;
    font-size: .72rem; font-weight: 700;
}
.p-tag-short { background: #dbeafe; color: #1e40af; }
.p-tag-multi { background: #d1fae5; color: #065f46; }
.p-tag-check { background: #ede9fe; color: #5b21b6; }
.p-tag-scale { background: #fef3c7; color: #92400e; }
.p-required { color: var(--danger); font-weight: 700; font-size: .75rem; }

/* ─── STEP FORM ────────────────────────────────────────── */
.step-form-wrap {
    background: #f8fafc; border: 2px dashed var(--border);
    border-radius: var(--radius-lg); padding: 1.75rem;
    transition: border-color .2s;
}
.step-form-wrap:focus-within { border-color: var(--brand); background: #fafbff; }

.input-url {
    width: 100%; padding: .875rem 1.1rem;
    font-size: .95rem; border: 1.5px solid var(--border);
    border-radius: var(--radius-md); background: var(--card);
    color: var(--ink); outline: none; transition: .2s;
    font-family: 'DM Sans', sans-serif;
}
.input-url:focus { border-color: var(--brand); box-shadow: 0 0 0 3px var(--brand-glow); }
.input-url::placeholder { color: var(--ink-soft); }

.btn-submit {
    display: inline-flex; align-items: center; gap: .6rem;
    background: linear-gradient(135deg, var(--brand) 0%, #7c3aed 100%);
    color: #fff; border: none; padding: .875rem 2rem;
    border-radius: var(--radius-pill); font-weight: 700;
    font-size: .95rem; font-family: 'Syne', sans-serif;
    box-shadow: var(--shadow-brand); cursor: pointer;
    transition: transform .2s, box-shadow .2s;
}
.btn-submit:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(79,70,229,.3); }

.btn-next {
    display: inline-flex; align-items: center; gap: .6rem;
    border: 2px solid var(--brand); color: var(--brand);
    background: transparent; padding: .8rem 2rem;
    border-radius: var(--radius-pill); font-weight: 700;
    font-size: .95rem; text-decoration: none; transition: .2s;
}
.btn-next:hover { background: var(--brand); color: #fff; }

.info-alert {
    background: #eff6ff; border: 1px solid #bfdbfe;
    border-radius: var(--radius-md); padding: .85rem 1.1rem;
    font-size: .86rem; color: #1e40af;
    display: flex; align-items: flex-start; gap: .6rem; margin-bottom: 1.25rem;
}

/* ─── PROGRESS BADGE ────────────────────────────────────── */
.progress-dot {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: 5px 14px; border-radius: var(--radius-pill);
    font-size: .78rem; font-weight: 700;
}
.dot-active { background: #d1fae5; color: #065f46; }
.dot-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; animation: blink 1.4s ease-in-out infinite; }
@keyframes blink { 0%,100%{opacity:1} 50%{opacity:.3} }

/* ─── ALERT ─────────────────────────────────────────────── */
.flash-alert {
    display: flex; align-items: center; gap: .75rem;
    background: #d1fae5; border: 1px solid #6ee7b7;
    border-radius: var(--radius-md); padding: .9rem 1.1rem;
    margin-bottom: 1.5rem; font-size: .9rem; color: #065f46; font-weight: 500;
}
.flash-alert button {
    margin-left: auto; background: none; border: none; cursor: pointer;
    color: #065f46; font-size: 1rem; opacity: .6;
}
.flash-alert button:hover { opacity: 1; }

/* ─── FLOATING ALERT ─────────────────────────────────────── */
.floating-alert-wrapper {
    position: fixed; top: 90px; left: 50%; transform: translateX(-50%);
    z-index: 9999; width: 90%; max-width: 450px;
    animation: slideDown .4s cubic-bezier(.68,-.55,.265,1.55);
}
.floating-alert {
    background: #fff; border-left: 5px solid #f59e0b; border-radius: 12px;
    box-shadow: 0 15px 30px rgba(0,0,0,.15);
    display: flex; align-items: center; padding: 1rem; gap: 1rem;
}
.alert-icon { background: #fef3c7; color: #f59e0b; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
.alert-content { flex-grow: 1; }
.alert-content strong { display: block; font-size: .9rem; color: #1e293b; }
.alert-content p { margin: 0; font-size: .82rem; color: #64748b; line-height: 1.4; }
.alert-close { background: none; border: none; color: #cbd5e1; cursor: pointer; font-size: 1rem; padding: 5px; }
.alert-close:hover { color: #64748b; }
@keyframes slideDown { from{opacity:0;transform:translate(-50%,-20px)} to{opacity:1;transform:translate(-50%,0)} }

/* ─── RESPONSIVE ────────────────────────────────────────── */
@media(max-width: 640px) {
    .hero { padding: 2rem 1.5rem; }
    .hero h1 { font-size: 2rem; letter-spacing: -1px; }
    .stats-row { grid-template-columns: 1fr 1fr; }
    .stats-row .stat-card:first-child { grid-column: 1/-1; }
    .card-glass { padding: 1.25rem; }
    .tujuan-grid { grid-template-columns: 1fr; }
    .peran-grid { grid-template-columns: 1fr 1fr; }
}

/* ═══════════════════════════════════════════════════════════
   MODAL EDIT KONTEN GURU
═══════════════════════════════════════════════════════════ */
.modal-overlay {
    position: fixed; inset: 0; z-index: 10000;
    background: rgba(15,23,42,.55); backdrop-filter: blur(6px);
    display: flex; align-items: center; justify-content: center;
    padding: 1rem;
    opacity: 0; pointer-events: none;
    transition: opacity .25s;
}
.modal-overlay.open { opacity: 1; pointer-events: all; }

.modal-box {
    background: var(--card); border-radius: var(--radius-xl);
    box-shadow: 0 32px 80px rgba(0,0,0,.22), 0 4px 16px rgba(0,0,0,.1);
    width: 100%; max-width: 680px; max-height: 90vh;
    overflow-y: auto; padding: 0;
    transform: translateY(24px) scale(.97);
    transition: transform .28s cubic-bezier(.34,1.56,.64,1);
}
.modal-overlay.open .modal-box { transform: translateY(0) scale(1); }

.modal-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1.5rem 2rem; border-bottom: 1px solid var(--border);
    position: sticky; top: 0; background: var(--card); z-index: 2;
    border-radius: var(--radius-xl) var(--radius-xl) 0 0;
}
.modal-header h5 {
    font-size: 1.05rem; font-weight: 700; color: var(--ink);
    display: flex; align-items: center; gap: .6rem; margin: 0;
}
.modal-header h5 .modal-icon {
    width: 36px; height: 36px; border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: .95rem;
}
.modal-close {
    width: 36px; height: 36px; border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    background: #f1f5f9; border: none; cursor: pointer; color: var(--ink-mid);
    font-size: 1rem; transition: .2s;
}
.modal-close:hover { background: #fee2e2; color: var(--danger); }

.modal-body { padding: 1.75rem 2rem; }

.form-group { margin-bottom: 1.25rem; }
.form-label {
    display: block; font-size: .82rem; font-weight: 700;
    color: var(--ink-mid); margin-bottom: .45rem; letter-spacing: .3px;
    text-transform: uppercase;
}
.form-label span { font-weight: 400; text-transform: none; color: var(--danger); margin-left: 2px; }

.form-input, .form-textarea {
    width: 100%; padding: .8rem 1rem;
    font-size: .92rem; font-family: 'Poppins', sans-serif;
    border: 1.5px solid var(--border); border-radius: var(--radius-md);
    background: var(--card); color: var(--ink); outline: none; transition: .2s;
    resize: vertical;
}
.form-input:focus, .form-textarea:focus {
    border-color: var(--brand); box-shadow: 0 0 0 3px var(--brand-glow);
}
.form-input::placeholder, .form-textarea::placeholder { color: var(--ink-soft); }
.form-textarea { min-height: 90px; line-height: 1.6; }

/* Dynamic list untuk poin studi kasus */
.poin-list { display: flex; flex-direction: column; gap: .5rem; margin-bottom: .6rem; }
.poin-row {
    display: flex; align-items: center; gap: .5rem;
}
.poin-row .form-input { margin: 0; }
.btn-remove-poin {
    width: 34px; height: 34px; flex-shrink: 0;
    border-radius: var(--radius-sm); background: #fee2e2;
    border: none; color: #991b1b; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: .85rem; transition: .2s;
}
.btn-remove-poin:hover { background: #fecaca; }
.btn-add-poin {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: 5px 14px; border-radius: var(--radius-pill);
    background: var(--brand-light); color: var(--brand);
    border: 1.5px dashed rgba(79,70,229,.35);
    font-size: .8rem; font-weight: 600; cursor: pointer;
    transition: .2s; font-family: 'Poppins', sans-serif;
}
.btn-add-poin:hover { background: var(--brand); color: #fff; border-style: solid; }

.modal-footer {
    display: flex; align-items: center; justify-content: flex-end; gap: .75rem;
    padding: 1.25rem 2rem; border-top: 1px solid var(--border);
    background: #f8fafc; border-radius: 0 0 var(--radius-xl) var(--radius-xl);
}
.btn-cancel {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .65rem 1.4rem; border-radius: var(--radius-pill);
    background: #f1f5f9; border: 1px solid var(--border);
    color: var(--ink-mid); font-size: .88rem; font-weight: 600;
    cursor: pointer; font-family: 'Poppins', sans-serif; transition: .2s;
}
.btn-cancel:hover { background: #e2e8f0; color: var(--ink); }
.btn-save-modal {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .65rem 1.6rem; border-radius: var(--radius-pill);
    background: linear-gradient(135deg, var(--brand), #7c3aed);
    color: #fff; border: none; font-size: .88rem; font-weight: 700;
    cursor: pointer; font-family: 'Poppins', sans-serif;
    box-shadow: var(--shadow-brand); transition: .2s;
}
.btn-save-modal:hover { transform: translateY(-1px); box-shadow: 0 10px 28px rgba(79,70,229,.35); }
.btn-save-modal:disabled { opacity: .6; cursor: not-allowed; transform: none; }

/* Inline edit badge — tombol kecil di samping judul/konten */
.edit-trigger {
    display: inline-flex; align-items: center; gap: .35rem;
    padding: 4px 12px; border-radius: var(--radius-pill);
    background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.3);
    color: rgba(255,255,255,.85); font-size: .75rem; font-weight: 600;
    cursor: pointer; transition: .2s; vertical-align: middle;
    margin-left: .5rem; font-family: 'Poppins', sans-serif;
}
.edit-trigger:hover { background: rgba(255,255,255,.3); color: #fff; }

/* Edit trigger pada kartu putih */
.edit-trigger-card {
    display: inline-flex; align-items: center; gap: .35rem;
    padding: 5px 14px; border-radius: var(--radius-pill);
    background: var(--brand-light); border: 1px solid rgba(79,70,229,.2);
    color: var(--brand); font-size: .8rem; font-weight: 600;
    cursor: pointer; transition: .2s; font-family: 'Poppins', sans-serif;
}
.edit-trigger-card:hover { background: var(--brand); color: #fff; }

/* Guru content preview dalam card */
.guru-kasus-preview {
    background: linear-gradient(135deg,#f0f4ff,#eef2ff);
    border: 1px solid rgba(79,70,229,.15);
    border-radius: var(--radius-lg); padding: 1.5rem;
    margin-bottom: 1rem;
}
.guru-kasus-preview .kasus-judul {
    font-size: 1rem; font-weight: 700; color: var(--ink); margin-bottom: .4rem;
}
.guru-kasus-preview .kasus-deskripsi {
    font-size: .88rem; color: var(--ink-mid); line-height: 1.7; margin-bottom: 1rem;
}
.guru-kasus-preview .kasus-poin-list {
    list-style: none; padding: 0; margin: 0;
    display: flex; flex-direction: column; gap: .4rem;
}
.guru-kasus-preview .kasus-poin-list li {
    display: flex; align-items: flex-start; gap: .5rem;
    font-size: .87rem; color: var(--ink-mid); line-height: 1.6;
}
.guru-kasus-preview .kasus-poin-list li::before {
    content: '✦'; color: var(--brand); flex-shrink: 0; font-size: .7rem; margin-top: 3px;
}

/* Spinner */
.spinner { width: 16px; height: 16px; border: 2px solid rgba(255,255,255,.4); border-top-color: #fff; border-radius: 50%; animation: spin .6s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }

/* Toast notif */
.toast-notif {
    position: fixed; bottom: 1.5rem; right: 1.5rem; z-index: 99999;
    background: #1e293b; color: #fff; border-radius: var(--radius-md);
    padding: .85rem 1.25rem; font-size: .86rem; font-weight: 500;
    display: flex; align-items: center; gap: .6rem;
    box-shadow: 0 12px 32px rgba(0,0,0,.22);
    transform: translateY(20px); opacity: 0; pointer-events: none;
    transition: .3s; max-width: 340px;
}
.toast-notif.show { transform: translateY(0); opacity: 1; }
.toast-notif.toast-success { background: #065f46; }
.toast-notif.toast-error   { background: #991b1b; }
</style>

<div class="ori-wrap">

    {{-- Flash Success --}}
    @if(session('success'))
    <div class="flash-alert" role="alert">
        <i class="fas fa-check-circle"></i>
        <span><strong>Berhasil!</strong> {{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" aria-label="Tutup">×</button>
    </div>
    @endif

    {{-- Breadcrumb --}}
    <div class="mb-4">
        <div class="breadcrumb-pill">
            <a href="{{ route('pbl.index') }}"><i class="fas fa-map me-1"></i>PBL</a>
            <span class="sep">/</span>
            <a href="{{ route('pbl.kelompok.index') }}"><i class="fas fa-users me-1"></i>Kelompok</a>
            <span class="sep">/</span>
            <span class="current">Sintaks 1 · Orientasi Masalah</span>
        </div>
    </div>

    {{-- ═══════════ HERO ═══════════ --}}
    @if(Auth::user()->role == 'guru' || Auth::user()->role == 'admin')
    <div class="hero teacher" id="heroSection">
    @else
    <div class="hero student">
    @endif
        <div class="hero-bg-shapes">
            <span></span><span></span><span></span>
        </div>
        <div class="hero-tag">
            <i class="fas fa-circle-dot" style="font-size:.65rem;"></i>
            Sintaks PBL 1 dari 5
        </div>
        @if(Auth::user()->role == 'guru' || Auth::user()->role == 'admin')
        {{-- ── HERO GURU: Judul bisa diedit ── --}}
        <h1 id="heroJudul">
            {{ $kontentOrientasi->judul ?? 'Monitoring<br>Orientasi Masalah' }}
            <button class="edit-trigger" onclick="openModal('judul')" title="Edit Judul">
                <i class="fas fa-pen"></i> Edit
            </button>
        </h1>
        <p id="heroSubjudul">{{ $kontentOrientasi->subjudul ?? 'Pantau progres instrumen pengumpulan data yang dirancang oleh setiap kelompok.' }}</p>
        <div class="hero-meta">
            <div class="hero-chip"><i class="fas fa-chalkboard-teacher"></i> Panel Guru</div>
            <div class="hero-chip"><i class="fas fa-layer-group"></i> Semua Kelompok</div>
            <div class="hero-chip"><i class="fas fa-clock"></i> Pertemuan 1</div>
            <a href="{{ route('pbl.kelompok.index') }}" class="hero-chip" style="text-decoration:none;background:rgba(255,255,255,.22);border-color:rgba(255,255,255,.4);font-weight:600;">
                <i class="fas fa-users"></i> Lihat Pembagian Kelompok <i class="fas fa-arrow-right" style="font-size:.7rem;"></i>
            </a>
        </div>
        @else
        <h1>Orientasi<br>Masalah</h1>
        <p>Siswa memahami konteks masalah yang akan diselesaikan dan termotivasi untuk mencari solusi terbaik. &amp; terstruktur.</p>
        <div class="hero-meta">
            <div class="hero-chip"><i class="fas fa-clock"></i> Pertemuan 1 · 3 JP</div>
            <div class="hero-chip"><i class="fas fa-users"></i> Kerja Kelompok</div>
            <div class="hero-chip"><i class="fab fa-google"></i> Google Form</div>
            @if(isset($progress) && $progress)
            <div class="progress-dot dot-active"><span class="dot-dot"></span> Form Sudah Dikumpulkan</div>
            @endif
        </div>
        @endif
    </div>

    {{-- ═══════════════════════════════════════════════ --}}
    {{--  TAMPILAN GURU / ADMIN                          --}}
    {{-- ═══════════════════════════════════════════════ --}}
    @if(Auth::user()->role == 'guru' || Auth::user()->role == 'admin')

    {{-- Statistik --}}
    <div class="stats-row">
        <div class="stat-card total">
            <div class="stat-label">Total Kelompok</div>
            <div class="stat-val">{{ $groups->count() }}</div>
        </div>
        <div class="stat-card done">
            <div class="stat-label">Sudah Submit</div>
            <div class="stat-val">{{ $groups->where('status_penyajian','selesai')->count() }}</div>
        </div>
        <div class="stat-card undone">
            <div class="stat-label">Belum Submit</div>
            <div class="stat-val">{{ $groups->where('status_penyajian','!=','selesai')->count() }}</div>
        </div>
    </div>

    {{-- Shortcut Kelompok --}}
    <div style="background:linear-gradient(135deg,#eef2ff,#ede9fe);border:1px solid #c7d2fe;border-radius:var(--radius-lg);padding:1rem 1.5rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
        <div style="flex:1;min-width:180px;">
            <p style="font-weight:700;font-size:.9rem;color:#3730a3;margin:0 0 .2rem;"><i class="fas fa-users me-2"></i>Pembagian Kelompok</p>
            <p style="font-size:.82rem;color:#6366f1;margin:0;">Lihat atau kelola daftar kelompok dan anggotanya di sini.</p>
        </div>
        <a href="{{ route('pbl.kelompok.index') }}" style="display:inline-flex;align-items:center;gap:.5rem;background:#4f46e5;color:#fff;text-decoration:none;padding:.6rem 1.4rem;border-radius:var(--radius-pill);font-size:.85rem;font-weight:600;white-space:nowrap;transition:.2s;" onmouseover="this.style.background='#3730a3'" onmouseout="this.style.background='#4f46e5'">
            <i class="fas fa-users"></i> Kelola Kelompok <i class="fas fa-arrow-right" style="font-size:.72rem;"></i>
        </a>
    </div>

    {{-- ══════════════════════════════════════════
         CARD EDIT STUDI KASUS (GURU)
    ══════════════════════════════════════════ --}}
    <div class="card-glass" id="studiKasusCard">
        <div class="card-section-label">
            <div class="icon-wrap icon-amber"><i class="fas fa-landmark"></i></div>
            <div style="flex:1;">
                <h4>Studi Kasus yang Ditampilkan ke Siswa</h4>
                <small>Konten ini akan muncul di tab "Studi Kasus" pada tampilan siswa</small>
            </div>
            <button class="edit-trigger-card" onclick="openModal('kasus')" style="margin-left:auto;flex-shrink:0;">
                <i class="fas fa-pen"></i> Edit Studi Kasus
            </button>
        </div>

        {{-- Preview konten saat ini --}}
        <div class="guru-kasus-preview">
            <div class="kasus-judul" id="previewJudulKasus">
                {{ $kontentOrientasi->judul_kasus ?? 'Studi Kasus · OSIS SMKN 1 Sarirejo' }}
            </div>
            <div class="kasus-deskripsi" id="previewDeskripsiKasus">
                {{ $kontentOrientasi->deskripsi_kasus ?? 'OSIS SMKN 1 Sarirejo ingin mengetahui kebiasaan belajar dan minat peserta didik untuk merencanakan program bimbingan belajar yang efektif. Kalian diminta menjadi tim analis data untuk mengumpulkan, membersihkan, menganalisis, dan menyajikan data tersebut.' }}
            </div>
            <div style="font-size:.78rem;font-weight:700;color:var(--brand);letter-spacing:.5px;text-transform:uppercase;margin-bottom:.6rem;">
                <i class="fas fa-database me-1"></i> Data Wajib Dikumpulkan:
            </div>
            <ul class="kasus-poin-list" id="previewPoinList">
        @php
            $defaultPoin = [
                'Berapa jam siswa belajar per hari',
                'Mata pelajaran yang paling sulit',
                'Metode belajar yang disukai (Visual / Audio / Kinestetik)',
                'Tingkat kepuasan pembelajaran (skala 1–5)',
            ];
            $poinList = !empty($kontentOrientasi->poin_kasus)
                ? (is_array($kontentOrientasi->poin_kasus) 
                    ? $kontentOrientasi->poin_kasus 
                    : json_decode($kontentOrientasi->poin_kasus, true))
                : $defaultPoin;
        @endphp
        @foreach($poinList as $poin)
        <li>{{ $poin }}</li>
        @endforeach
            </ul>
        </div>

        <div style="display:flex;align-items:center;gap:.5rem;font-size:.8rem;color:var(--ink-soft);">
            <i class="fas fa-info-circle"></i>
            Terakhir diperbarui: <strong>{{ isset($kontentOrientasi->updated_at) ? $kontentOrientasi->updated_at->format('d M Y, H:i') : 'Belum pernah diubah' }}</strong>
        </div>
    </div>

    {{-- Tabel Monitoring --}}
    <div class="card-glass teacher">
        <div class="card-section-label">
            <div class="icon-wrap icon-indigo"><i class="fas fa-list-check"></i></div>
            <div>
                <h4>Daftar Pengumpulan Google Form</h4>
                <small>Klik Preview untuk melihat detail instrumen tiap kelompok</small>
            </div>
        </div>

        <div class="table-wrap">
            <table class="table-custom teacher">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kelompok</th>
                        <th>Anggota</th>
                        <th>Link Google Form</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($groups as $i => $group)
                    @php
                        $firstMember = $group->members->first();
                        $memberId    = $firstMember ? $firstMember->id_user : null;
                        $groupLink   = null;
                        if ($memberId) {
                            $groupLink = DB::table('pbl_progress')
                                ->where('id_user', $memberId)
                                ->where('tahapan', 'orientasi')
                                ->value('jawaban_1');
                        }
                    @endphp
                        <tr>
                            <td style="color:var(--ink-soft);font-size:.82rem;text-align:center;">{{ $i + 1 }}</td>
                            <td>
                                <span style="font-weight:700;color:var(--brand);">
                                    {{ $group->nama_kelompok }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-pill badge-info">
                                    <i class="fas fa-user" style="font-size:.65rem;"></i>
                                    {{ $group->members->count() }} Orang
                                </span>
                            </td>
                            <td>
                                @if($groupLink)
                                    <a href="{{ $groupLink }}" target="_blank" class="btn-sm-pill btn-green-pill">
                                        <i class="fas fa-external-link-alt"></i> Lihat Form
                                    </a>
                                @else
                                    <span style="color:var(--ink-soft);font-size:.85rem;font-style:italic;">Belum dikumpulkan</span>
                                @endif
                            </td>
                            <td>
                                @if($groupLink)
                                    <span class="badge-pill badge-success"><i class="fas fa-circle-check" style="font-size:.65rem;"></i> Terisi</span>
                                @else
                                    <span class="badge-pill badge-warning"><i class="fas fa-clock" style="font-size:.65rem;"></i> Menunggu</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('pbl.monitoring.detail', $group->id_kelompok) }}?tahap=orientasi"
                                class="btn-sm-pill btn-dark-pill">
                                    Preview <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:1.5rem;color:var(--ink-soft);font-style:italic;">
                                <i class="fas fa-inbox me-2"></i>Belum ada kelompok yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         MODAL EDIT JUDUL
    ═══════════════════════════════════════════ --}}
    <div class="modal-overlay" id="modalJudul" role="dialog" aria-modal="true" aria-labelledby="modalJudulTitle">
        <div class="modal-box">
            <div class="modal-header">
                <h5 id="modalJudulTitle">
                    <span class="modal-icon icon-indigo icon-wrap"><i class="fas fa-heading"></i></span>
                    Edit Judul Halaman
                </h5>
                <button class="modal-close" onclick="closeModal('judul')" aria-label="Tutup"><i class="fas fa-times"></i></button>
            </div>
            <form id="formEditJudul">
                @csrf
                <div class="modal-body">
                    <div class="info-alert" style="margin-bottom:1.25rem;">
                        <i class="fas fa-info-circle" style="flex-shrink:0;margin-top:1px;"></i>
                        <div>Judul dan subjudul di bawah ini akan ditampilkan pada bagian <strong>hero</strong> halaman untuk guru.</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="inputJudul">Judul Utama <span>*</span></label>
                        <input
                            type="text"
                            id="inputJudul"
                            name="judul"
                            class="form-input"
                            placeholder="cth: Monitoring Orientasi Masalah"
                            value="{{ $kontentOrientasi->judul ?? 'Monitoring Orientasi Masalah' }}"
                            required
                            maxlength="120"
                        >
                        <div style="font-size:.75rem;color:var(--ink-soft);margin-top:.35rem;"><span id="charJudul">0</span>/120 karakter</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="inputSubjudul">Subjudul / Deskripsi Hero</label>
                        <textarea
                            id="inputSubjudul"
                            name="subjudul"
                            class="form-textarea"
                            placeholder="cth: Pantau progres instrumen pengumpulan data yang dirancang oleh setiap kelompok."
                            maxlength="300"
                            rows="3"
                        >{{ $kontentOrientasi->subjudul ?? 'Pantau progres instrumen pengumpulan data yang dirancang oleh setiap kelompok.' }}</textarea>
                        <div style="font-size:.75rem;color:var(--ink-soft);margin-top:.35rem;"><span id="charSubjudul">0</span>/300 karakter</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('judul')">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn-save-modal" id="btnSaveJudul">
                        <i class="fas fa-save"></i> Simpan Judul
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         MODAL EDIT STUDI KASUS
    ═══════════════════════════════════════════ --}}
    <div class="modal-overlay" id="modalKasus" role="dialog" aria-modal="true" aria-labelledby="modalKasusTitle">
        <div class="modal-box">
            <div class="modal-header">
                <h5 id="modalKasusTitle">
                    <span class="modal-icon icon-amber icon-wrap"><i class="fas fa-landmark"></i></span>
                    Edit Studi Kasus
                </h5>
                <button class="modal-close" onclick="closeModal('kasus')" aria-label="Tutup"><i class="fas fa-times"></i></button>
            </div>
            <form id="formEditKasus">
                @csrf
                <div class="modal-body">
                    <div class="info-alert" style="margin-bottom:1.25rem;">
                        <i class="fas fa-info-circle" style="flex-shrink:0;margin-top:1px;"></i>
                        <div>Konten ini akan tampil di tab <strong>"Studi Kasus"</strong> pada halaman siswa. Pastikan deskripsi jelas dan data yang diminta relevan.</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="inputJudulKasus">Judul Studi Kasus <span>*</span></label>
                        <input
                            type="text"
                            id="inputJudulKasus"
                            name="judul_kasus"
                            class="form-input"
                            placeholder="cth: Studi Kasus · OSIS SMKN 1 Sarirejo"
                            value="{{ $kontentOrientasi->judul_kasus ?? 'Studi Kasus · OSIS SMKN 1 Sarirejo' }}"
                            required
                            maxlength="150"
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="inputDeskripsiKasus">Narasi / Deskripsi Kasus <span>*</span></label>
                        <textarea
                            id="inputDeskripsiKasus"
                            name="deskripsi_kasus"
                            class="form-textarea"
                            placeholder="Tulis konteks masalah yang harus diselesaikan siswa..."
                            required
                            maxlength="800"
                            rows="5"
                        >{{ $kontentOrientasi->deskripsi_kasus ?? 'OSIS SMKN 1 Sarirejo ingin mengetahui kebiasaan belajar dan minat peserta didik untuk merencanakan program bimbingan belajar yang efektif. Kalian diminta menjadi tim analis data untuk mengumpulkan, membersihkan, menganalisis, dan menyajikan data tersebut.' }}</textarea>
                        <div style="font-size:.75rem;color:var(--ink-soft);margin-top:.35rem;"><span id="charDeskripsi">0</span>/800 karakter</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Poin Data Wajib Dikumpulkan <span>*</span></label>
                        <div class="poin-list" id="poinListContainer">
                            {{-- Poin diisi via JS dari data yang ada --}}
                        </div>
                        <button type="button" class="btn-add-poin" onclick="addPoinRow()">
                            <i class="fas fa-plus"></i> Tambah Poin
                        </button>
                        <div style="font-size:.75rem;color:var(--ink-soft);margin-top:.4rem;">Minimal 1 poin wajib diisi.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('kasus')">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn-save-modal" id="btnSaveKasus">
                        <i class="fas fa-save"></i> Simpan Studi Kasus
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         TOAST NOTIF
    ═══════════════════════════════════════════ --}}
    <div class="toast-notif" id="toastNotif">
        <i class="fas fa-check-circle"></i>
        <span id="toastMsg">Perubahan berhasil disimpan!</span>
    </div>

{{-- ── JS GURU ── --}}
@php
    $defaultPoinKasus = [
        'Berapa jam siswa belajar per hari',
        'Mata pelajaran yang paling sulit',
        'Metode belajar yang disukai (Visual / Audio / Kinestetik)',
        'Tingkat kepuasan pembelajaran (skala 1-5)',
    ];
    $poinKasus = isset($kontentOrientasi->poin_kasus)
        ? (is_array($kontentOrientasi->poin_kasus)
            ? $kontentOrientasi->poin_kasus
            : json_decode($kontentOrientasi->poin_kasus, true))
        : $defaultPoinKasus;
    $poinKasus = $poinKasus ?: $defaultPoinKasus;
@endphp

<script>
let currentKonten = {
    judul:           @json($kontentOrientasi->judul ?? 'Monitoring Orientasi Masalah'),
    subjudul:        @json($kontentOrientasi->subjudul ?? 'Pantau progres instrumen pengumpulan data yang dirancang oleh setiap kelompok.'),
    judul_kasus:     @json($kontentOrientasi->judul_kasus ?? 'Studi Kasus · OSIS SMKN 1 Sarirejo'),
    deskripsi_kasus: @json($kontentOrientasi->deskripsi_kasus ?? 'OSIS SMKN 1 Sarirejo ingin mengetahui kebiasaan belajar dan minat peserta didik untuk merencanakan program bimbingan belajar yang efektif.'),
    poin_kasus:      @json($poinKasus),
};
    // ─── Modal open/close ────────────────────────────
    function openModal(type) {
        if (type === 'judul') {
            document.getElementById('inputJudul').value    = currentKonten.judul;
            document.getElementById('inputSubjudul').value = currentKonten.subjudul;
            updateCharCount('inputJudul',    'charJudul');
            updateCharCount('inputSubjudul', 'charSubjudul');
            document.getElementById('modalJudul').classList.add('open');
            document.getElementById('inputJudul').focus();
        } else if (type === 'kasus') {
            document.getElementById('inputJudulKasus').value     = currentKonten.judul_kasus;
            document.getElementById('inputDeskripsiKasus').value = currentKonten.deskripsi_kasus;
            updateCharCount('inputDeskripsiKasus','charDeskripsi');
            renderPoinList(currentKonten.poin_kasus);
            document.getElementById('modalKasus').classList.add('open');
            document.getElementById('inputJudulKasus').focus();
        }
        document.body.style.overflow = 'hidden';
    }

    function closeModal(type) {
        document.getElementById('modal' + (type === 'judul' ? 'Judul' : 'Kasus')).classList.remove('open');
        document.body.style.overflow = '';
    }

    // Tutup modal dengan klik overlay
    ['modalJudul','modalKasus'].forEach(function(id) {
        document.getElementById(id).addEventListener('click', function(e) {
            if (e.target === this) closeModal(id === 'modalJudul' ? 'judul' : 'kasus');
        });
    });

    // Tutup modal dengan ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal('judul');
            closeModal('kasus');
        }
    });

    // ─── Char counter ────────────────────────────────
    function updateCharCount(inputId, counterId) {
        var el = document.getElementById(inputId);
        if (el) document.getElementById(counterId).textContent = el.value.length;
    }
    ['inputJudul','inputSubjudul','inputDeskripsiKasus'].forEach(function(id) {
        var el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('input', function() {
            var map = { inputJudul: 'charJudul', inputSubjudul: 'charSubjudul', inputDeskripsiKasus: 'charDeskripsi' };
            updateCharCount(id, map[id]);
        });
    });

    // ─── Poin list ───────────────────────────────────
    function renderPoinList(poinArr) {
        var container = document.getElementById('poinListContainer');
        container.innerHTML = '';
        (poinArr || []).forEach(function(p) { addPoinRow(p); });
    }

    function addPoinRow(val) {
        var container = document.getElementById('poinListContainer');
        var div = document.createElement('div');
        div.className = 'poin-row';
        div.innerHTML =
            '<input type="text" class="form-input poin-input" placeholder="Tulis poin data yang wajib dikumpulkan..." value="' +
            escapeHtml(val || '') + '" maxlength="200">' +
            '<button type="button" class="btn-remove-poin" onclick="removePoinRow(this)" title="Hapus poin"><i class="fas fa-trash-alt"></i></button>';
        container.appendChild(div);
        div.querySelector('input').focus();
    }

    function removePoinRow(btn) {
        var container = document.getElementById('poinListContainer');
        if (container.querySelectorAll('.poin-row').length <= 1) {
            showToast('Minimal harus ada 1 poin data!', 'error');
            return;
        }
        btn.closest('.poin-row').remove();
    }

    function escapeHtml(str) {
        return str.replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    }

    // ─── Toast ───────────────────────────────────────
    function showToast(msg, type) {
        var t = document.getElementById('toastNotif');
        t.querySelector('#toastMsg').textContent = msg;
        t.className = 'toast-notif ' + (type === 'error' ? 'toast-error' : 'toast-success') + ' show';
        setTimeout(function() { t.classList.remove('show'); }, 3000);
    }

    // ─── Form submit: JUDUL ──────────────────────────
    document.getElementById('formEditJudul').addEventListener('submit', function(e) {
        e.preventDefault();
        var btn   = document.getElementById('btnSaveJudul');
        var judul = document.getElementById('inputJudul').value.trim();
        var sub   = document.getElementById('inputSubjudul').value.trim();
        if (!judul) { showToast('Judul tidak boleh kosong!', 'error'); return; }

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner"></span> Menyimpan...';

        fetch('{{ route("pbl.orientasi.updateKonten") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ type: 'judul', judul: judul, subjudul: sub })
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) {
                currentKonten.judul    = judul;
                currentKonten.subjudul = sub;
                // Update hero tampilan langsung
                var heroJudul = document.getElementById('heroJudul');
                // Preserve edit button
                var editBtn = heroJudul.querySelector('.edit-trigger');
                heroJudul.childNodes[0].textContent = judul + ' ';
                document.getElementById('heroSubjudul').textContent = sub;
                closeModal('judul');
                showToast('Judul berhasil diperbarui!', 'success');
            } else {
                showToast(data.message || 'Gagal menyimpan. Coba lagi.', 'error');
            }
        })
        .catch(function() { showToast('Terjadi kesalahan koneksi.', 'error'); })
        .finally(function() {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save"></i> Simpan Judul';
        });
    });

    // ─── Form submit: STUDI KASUS ────────────────────
    document.getElementById('formEditKasus').addEventListener('submit', function(e) {
        e.preventDefault();
        var btn        = document.getElementById('btnSaveKasus');
        var judulKasus = document.getElementById('inputJudulKasus').value.trim();
        var deskripsi  = document.getElementById('inputDeskripsiKasus').value.trim();
        var poinInputs = document.querySelectorAll('#poinListContainer .poin-input');
        var poinArr    = [];
        poinInputs.forEach(function(inp) {
            var v = inp.value.trim();
            if (v) poinArr.push(v);
        });

        if (!judulKasus) { showToast('Judul studi kasus tidak boleh kosong!', 'error'); return; }
        if (!deskripsi)  { showToast('Deskripsi kasus tidak boleh kosong!', 'error');  return; }
        if (poinArr.length === 0) { showToast('Minimal harus ada 1 poin data!', 'error'); return; }

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner"></span> Menyimpan...';

        fetch('{{ route("pbl.orientasi.updateKonten") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                type:            'kasus',
                judul_kasus:     judulKasus,
                deskripsi_kasus: deskripsi,
                poin_kasus:      poinArr
            })
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) {
                currentKonten.judul_kasus     = judulKasus;
                currentKonten.deskripsi_kasus = deskripsi;
                currentKonten.poin_kasus      = poinArr;

                // Update preview card
                document.getElementById('previewJudulKasus').textContent    = judulKasus;
                document.getElementById('previewDeskripsiKasus').textContent = deskripsi;
                var ul = document.getElementById('previewPoinList');
                ul.innerHTML = '';
                poinArr.forEach(function(p) {
                    var li = document.createElement('li');
                    li.textContent = p;
                    ul.appendChild(li);
                });

                closeModal('kasus');
                showToast('Studi kasus berhasil diperbarui!', 'success');
            } else {
                showToast(data.message || 'Gagal menyimpan. Coba lagi.', 'error');
            }
        })
        .catch(function() { showToast('Terjadi kesalahan koneksi.', 'error'); })
        .finally(function() {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save"></i> Simpan Studi Kasus';
        });
    });
    </script>

    {{-- ═══════════════════════════════════════════════ --}}
    {{--  TAMPILAN SISWA (TAB LAYOUT)                    --}}
    {{-- ═══════════════════════════════════════════════ --}}
    @else

    <style>
    /* ─── TAB NAV ─── */
    .ori-tabs { display:flex; gap:0; border-bottom:2px solid var(--border); margin-bottom:1.5rem; }
    .ori-tab-btn {
        display:inline-flex; align-items:center; gap:.45rem;
        padding:.65rem 1.25rem; font-size:.85rem; font-weight:600;
        color:var(--ink-soft); background:transparent; border:none;
        border-bottom:2px solid transparent; margin-bottom:-2px;
        cursor:pointer; font-family:'Poppins',sans-serif; transition:.2s;
        white-space:nowrap;
    }
    .ori-tab-btn:hover { color:var(--brand); }
    .ori-tab-btn.active { color:var(--brand); border-bottom-color:var(--brand); }
    .ori-tab-btn .tab-badge {
        background:var(--brand); color:#fff;
        font-size:.65rem; font-weight:800; padding:1px 6px;
        border-radius:999px; line-height:1.4;
    }
    .ori-tab-btn.done-tab .tab-badge { background:var(--success); }

    /* ─── TAB PANE ─── */
    .ori-tab-pane { display:none; }
    .ori-tab-pane.active { display:block; }

    /* ─── COMPACT INFO BLOCKS ─── */
    .compact-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(260px,1fr)); gap:.75rem; }
    .compact-item {
        display:flex; align-items:flex-start; gap:.6rem;
        padding:.75rem .9rem; border-radius:var(--radius-md);
        background:var(--brand-light); border:1px solid rgba(79,70,229,.1);
        font-size:.84rem; color:var(--ink); line-height:1.5;
    }
    .compact-item .c-num {
        width:22px; height:22px; border-radius:50%; flex-shrink:0;
        background:var(--brand); color:#fff;
        display:flex; align-items:center; justify-content:center;
        font-size:.65rem; font-weight:800; margin-top:1px;
    }
    .peran-row { display:flex; flex-wrap:wrap; gap:.5rem; }
    .peran-chip {
        display:inline-flex; flex-direction:column;
        padding:.55rem .85rem; border-radius:var(--radius-md);
        background:#fff; border:1px solid var(--border);
        font-size:.78rem; min-width:140px;
    }
    .peran-chip strong { color:var(--brand); font-weight:700; font-size:.75rem; margin-bottom:.15rem; }
    .peran-chip span { color:var(--ink-mid); font-size:.75rem; line-height:1.4; }

    /* ─── TOMBOL LANJUT ─── */
    .btn-lanjut {
        display:inline-flex; align-items:center; gap:.6rem;
        background:linear-gradient(135deg,var(--brand),#7c3aed);
        color:#fff; border:none; padding:.8rem 2rem;
        border-radius:var(--radius-pill); font-weight:700;
        font-size:.95rem; cursor:pointer; font-family:'Poppins',sans-serif;
        box-shadow:var(--shadow-brand); transition:.2s; text-decoration:none;
    }
    .btn-lanjut:hover { transform:translateY(-2px); box-shadow:0 12px 32px rgba(79,70,229,.35); color:#fff; }
    .btn-simpan-ori {
        display:inline-flex; align-items:center; gap:.5rem;
        background:var(--brand); color:#fff; border:none;
        padding:.7rem 1.5rem; border-radius:var(--radius-pill);
        font-weight:700; font-size:.9rem; cursor:pointer;
        font-family:'Poppins',sans-serif; transition:.2s;
    }
    .btn-simpan-ori:hover { background:var(--brand-dark); }
    </style>

    {{-- ── TAB NAV ── --}}
    <div class="ori-tabs" id="oriTabs">
        <button class="ori-tab-btn" onclick="switchOriTab('kasus',this)">
            <i class="fas fa-landmark"></i> Studi Kasus
        </button>
    <button class="ori-tab-btn {{ isset($progress->jawaban_1) && $progress->jawaban_1 ? 'done-tab' : '' }}"
            id="tabKumpul" onclick="switchOriTab('panduan',this)">
        <i class="fab fa-google"></i> Panduan & Kumpulkan
        @if(isset($progress->jawaban_1) && $progress->jawaban_1)
            <span class="tab-badge"><i class="fas fa-check"></i></span>
        @else
            <span class="tab-badge">!</span>
        @endif
    </button>
    </div>

    {{-- ── TAB 1: STUDI KASUS ── --}}
    <div class="ori-tab-pane active" id="pane-kasus">
        <div class="card-glass">
            <div class="card-section-label">
                <div class="icon-wrap icon-amber"><i class="fas fa-landmark"></i></div>
                <div>
                    <h4>{{ $kontentOrientasi->judul_kasus ?? 'Studi Kasus · OSIS SMKN 1 Sarirejo' }}</h4>
                    <small>Baca dengan seksama sebelum merancang instrumen</small>
                </div>
            </div>

            <p style="color:var(--ink-mid);line-height:1.75;margin-bottom:1rem;font-size:.9rem;">
                {!! nl2br(e($kontentOrientasi->deskripsi_kasus ?? 'OSIS SMKN 1 Sarirejo ingin mengetahui kebiasaan belajar dan minat peserta didik untuk merencanakan program bimbingan belajar yang efektif. Kalian diminta menjadi tim analis data untuk mengumpulkan, membersihkan, menganalisis, dan menyajikan data tersebut.')) !!}
            </p>

            <div class="quote-block" style="margin-bottom:1rem;">
                <h6><i class="fas fa-database me-2"></i>Data Wajib Dikumpulkan:</h6>
                <ul>
                    @php
                        $defaultPoin = ['Berapa jam siswa belajar per hari','Mata pelajaran yang paling sulit','Metode belajar yang disukai (Visual / Audio / Kinestetik)','Tingkat kepuasan pembelajaran (skala 1–5)'];
                        $poinSiswa = isset($kontentOrientasi->poin_kasus)
                            ? (is_array($kontentOrientasi->poin_kasus)
                                ? $kontentOrientasi->poin_kasus
                                : json_decode($kontentOrientasi->poin_kasus, true))
                            : $defaultPoin;
                        $poinSiswa = $poinSiswa ?: $defaultPoin;
                    @endphp
                    @foreach($poinSiswa as $poin)
                    <li>{{ $poin }}</li>
                    @endforeach
                </ul>
            </div>

            <div style="margin-top:.875rem;">
                <a href="{{ route('pbl.kelompok.index') }}"
                style="display:inline-flex;align-items:center;gap:.5rem;
                        background:var(--brand-light);color:var(--brand);
                        border:1px solid rgba(79,70,229,.2);
                        padding:.5rem 1.1rem;border-radius:var(--radius-pill);
                        font-size:.82rem;font-weight:600;text-decoration:none;transition:.2s;"
                onmouseover="this.style.background='var(--brand)';this.style.color='#fff';"
                onmouseout="this.style.background='var(--brand-light)';this.style.color='var(--brand)';">
                    <i class="fas fa-users"></i> Lihat Kelompokmu
                    <i class="fas fa-arrow-right" style="font-size:.7rem;"></i>
                </a>
            </div>
            <div style="margin-top:1.25rem;display:flex;justify-content:flex-end;">
                <button class="btn-lanjut" onclick="switchOriTab('panduan', document.querySelectorAll('.ori-tab-btn')[1])">
                    Berikutnya <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- ── TAB 2: PANDUAN & KUMPULKAN ── --}}
    <div class="ori-tab-pane" id="pane-panduan">
        <div class="card-glass">
            <div class="card-section-label">
                <div class="icon-wrap icon-indigo"><i class="fas fa-table-list"></i></div>
                <div><h4>Panduan & Pengumpulan Data</h4><small>Buat Google Form dengan minimal 8 pertanyaan — 5 pertanyaan wajib sudah disediakan sebagai contoh, tambahkan minimal 3 pertanyaan kreatifmu sendiri sesuai topik survei.</small></div>
            </div>

            <div class="tabel-header-note" style="margin-bottom:1rem;">
                <i class="fas fa-triangle-exclamation" style="margin-top:2px;flex-shrink:0;"></i>
                <div>Baris <strong style="color:#b45309;">kuning</strong> = 5 pertanyaan wajib. Tambahkan minimal 3 pertanyaan kreatif lagi.</div>
            </div>

            <div class="table-wrap" style="overflow-x:auto;">
                <table class="table-custom pertanyaan-table" style="font-size:.82rem;min-width:640px;">
                    <thead>
                        <tr>
                            <th style="width:36px;">No</th>
                            <th>Pertanyaan</th>
                            <th style="width:130px;">Jenis</th>
                            <th>Alasan</th>
                            <th style="width:70px;">Wajib?</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $pertanyaanWajib = [
                            ['Kelas berapa kamu sekarang?','Short Answer','Untuk mengelompokkan data berdasarkan kelas.'],
                            ['Berapa jam kamu belajar per hari di luar sekolah?','Short Answer','Data angka untuk dihitung rata-rata dan maksimumnya.'],
                            ['Mata pelajaran apa yang paling sulit bagimu?','Multiple Choice','Data pilihan untuk dihitung frekuensinya.'],
                            ['Metode belajar apa yang paling kamu sukai?','Checkboxes','Mengetahui preferensi gaya belajar siswa.'],
                            ['Seberapa puas kamu dengan pembelajaran saat ini? (1–5)','Linear Scale','Data skala untuk dibuat grafik batang.'],
                        ]; @endphp
                        @foreach($pertanyaanWajib as $i => $p)
                        <tr class="row-wajib">
                            <td style="font-weight:700;text-align:center;color:var(--brand);">{{ $i + 1 }}</td>
                            <td style="font-weight:500;">{{ $p[0] }}</td>
                            <td>@php $typeMap=['Short Answer'=>'p-tag-short','Multiple Choice'=>'p-tag-multi','Checkboxes'=>'p-tag-check','Linear Scale'=>'p-tag-scale']; @endphp
                                <span class="p-tag {{ $typeMap[$p[1]] ?? 'p-tag-short' }}">{{ $p[1] }}</span></td>
                            <td style="color:var(--ink-mid);">{{ $p[2] }}</td>
                            <td style="text-align:center;"><span class="p-required">★</span></td>
                        </tr>
                        @endforeach
                        @for($j = 6; $j <= 8; $j++)
                        <tr>
                            <td style="font-weight:700;text-align:center;color:var(--ink-soft);">{{ $j }}</td>
                            <td style="color:var(--ink-soft);font-style:italic;">Tambahkan pertanyaan sendiri…</td>
                            <td><span class="p-tag p-tag-multi">Pilih Jenis</span></td>
                            <td style="color:var(--ink-soft);font-style:italic;">Tulis alasan…</td>
                            <td style="text-align:center;color:var(--ink-soft);font-size:.75rem;">Opsional</td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            <div style="display:flex;flex-wrap:wrap;gap:.4rem;margin-top:.75rem;align-items:center;">
                <span style="font-size:.75rem;color:var(--ink-soft);font-weight:600;">Keterangan:</span>
                <span class="p-tag p-tag-short">Short Answer</span>
                <span class="p-tag p-tag-multi">Multiple Choice</span>
                <span class="p-tag p-tag-check">Checkboxes</span>
                <span class="p-tag p-tag-scale">Linear Scale</span>
            </div>

            <hr style="border:0;border-top:1px dashed var(--border);margin:1.75rem 0;">

            <div class="card-section-label">
                <div class="icon-wrap icon-green"><i class="fab fa-google"></i></div>
                <div><h4>Kumpulkan Link Google Form</h4><small>Tempel link Google Form kelompokmu setelah selesai dibuat</small></div>
            </div>

            <div class="info-alert">
                <i class="fas fa-lightbulb" style="flex-shrink:0;margin-top:1px;"></i>
                <div>Pastikan Google Form sudah diset ke <strong>"Anyone with the link can view"</strong> agar Guru bisa membukanya.</div>
            </div>

            <form action="{{ url('/pbl/orientasi/store') }}" method="POST" id="formOriStore">
                @csrf
                <div style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:center;">
                    <input
                        type="url"
                        name="link_gform"
                        id="input-url"
                        class="input-url"
                        placeholder="https://docs.google.com/forms/d/..."
                        value="{{ $progress->jawaban_1 ?? '' }}"
                        required
                    >
                    <button type="submit" class="btn-simpan-ori">
                        <i class="fas fa-save"></i> Simpan Progres
                    </button>
                </div>

                @if(isset($progress->jawaban_1) && $progress->jawaban_1)
                <div style="margin-top:.75rem;font-size:.83rem;color:var(--success);display:flex;align-items:center;gap:.4rem;">
                    <i class="fas fa-circle-check"></i>
                    <span>Link tersimpan. Kamu tetap bisa mengubahnya jika diperlukan.</span>
                </div>
                @endif
            </form>

            @if(isset($progress->jawaban_1) && $progress->jawaban_1)
            <div style="margin-top:1.5rem;padding-top:1.25rem;border-top:1px dashed var(--border);display:flex;justify-content:flex-end;">
                <form action="{{ route('pbl.check-orientasi') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-lanjut">
                        Lanjut ke Sintaks 2 · Organisasi <i class="fas fa-arrow-right"></i>
                    </button>
                </form>
            </div>
            @else
            <div style="margin-top:1.5rem;padding-top:1.25rem;border-top:1px dashed var(--border);text-align:right;font-size:.84rem;color:var(--ink-soft);font-style:italic;">
                <i class="fas fa-lock me-1"></i> Tombol lanjut muncul setelah kamu <strong>Simpan Progres</strong>.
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
        window.scrollTo({ top: document.getElementById('oriTabs').offsetTop - 80, behavior: 'smooth' });
    }

    @if(session('success'))
    window.addEventListener('DOMContentLoaded', function() {
        switchOriTab('panduan', document.querySelectorAll('.ori-tab-btn')[1]);
    });
    @endif
    </script>

    @endif {{-- end role check --}}
</div>

@endsection