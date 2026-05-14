@extends('layouts.app')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --brand:       #4f46e5;
    --brand-dark:  #3730a3;
    --brand-light: #eef2ff;
    --violet:      #7c3aed;
    --success:     #10b981;
    --accent:      #f59e0b;
    --accent-light:#fef3c7;
    --ink:         #0f172a;
    --ink-mid:     #475569;
    --ink-soft:    #94a3b8;
    --surface:     #f8fafc;
    --card:        #ffffff;
    --border:      #e2e8f0;
    --radius-xl:   28px;
    --radius-lg:   20px;
    --radius-md:   14px;
    --radius-pill: 999px;
    --shadow-sm:   0 1px 3px rgba(0,0,0,.06);
    --shadow-md:   0 4px 16px rgba(0,0,0,.08);
    --shadow-lg:   0 12px 40px rgba(0,0,0,.10);
    --shadow-brand:0 8px 32px rgba(79,70,229,.22);
}

body { background: var(--surface); font-family: 'Poppins', sans-serif; color: var(--ink); }

.tp-wrap { max-width: 1080px; margin: 0 auto; padding: 2.5rem 1.5rem 5rem; }

/* ── BREADCRUMB ── */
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

/* ── HERO ── */
.hero {
    position: relative; overflow: hidden;
    border-radius: var(--radius-xl); padding: 3.5rem;
    margin: 1.5rem 0 2.5rem; color: #fff;
    background: linear-gradient(135deg, #1e1b4b 0%, #4f46e5 55%, #7c3aed 100%);
}
.hero-bg-shapes { position: absolute; inset: 0; pointer-events: none; }
.hero-bg-shapes span { position: absolute; border-radius: 50%; background: rgba(255,255,255,.06); }
.hero-bg-shapes span:nth-child(1) { width: 340px; height: 340px; right: -80px; top: -100px; }
.hero-bg-shapes span:nth-child(2) { width: 200px; height: 200px; right: 180px; bottom: -80px; background: rgba(255,255,255,.04); }
.hero-bg-shapes span:nth-child(3) { width: 90px; height: 90px; right: 100px; top: 50px; background: rgba(255,255,255,.08); }

.hero-tag {
    display: inline-flex; align-items: center; gap: .5rem;
    background: rgba(255,255,255,.15); backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.25); border-radius: var(--radius-pill);
    padding: 5px 14px; font-size: .75rem; font-weight: 600;
    letter-spacing: 1px; text-transform: uppercase; margin-bottom: 1.25rem;
}
.hero h1 {
    font-size: clamp(1.8rem, 4vw, 2.8rem); font-weight: 800;
    line-height: 1.15; letter-spacing: -1px; margin-bottom: .75rem;
}
.hero p { font-size: .95rem; font-weight: 300; color: rgba(255,255,255,.75); max-width: 580px; line-height: 1.7; }
.hero-chips { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: 1.75rem; }
.hero-chip {
    display: inline-flex; align-items: center; gap: .4rem;
    background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.2);
    border-radius: var(--radius-pill); padding: 5px 14px; font-size: .8rem; font-weight: 500;
}

/* ── CARD ── */
.card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-xl); box-shadow: var(--shadow-md);
    padding: 2rem 2.25rem; margin-bottom: 1.5rem;
}
.card-label { display: flex; align-items: center; gap: .75rem; margin-bottom: 1.5rem; }
.card-label .icon-wrap {
    width: 44px; height: 44px; border-radius: var(--radius-md);
    display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;
}
.icon-indigo { background: var(--brand-light); color: var(--brand); }
.icon-amber  { background: var(--accent-light); color: #b45309; }
.icon-green  { background: #d1fae5; color: #065f46; }
.icon-violet { background: #ede9fe; color: #7c3aed; }
.icon-slate  { background: #f1f5f9; color: #475569; }
.icon-rose   { background: #fee2e2; color: #dc2626; }

.card-label h4 { font-size: 1.1rem; font-weight: 700; color: var(--ink); margin: 0; }
.card-label small { font-size: .78rem; color: var(--ink-soft); display: block; margin-top: 2px; }

/* ── CP BLOCK ── */
.cp-block {
    background: linear-gradient(135deg, #f8faff 0%, #eef2ff 100%);
    border: 1px solid rgba(79,70,229,.15);
    border-left: 5px solid var(--brand);
    border-radius: var(--radius-lg); padding: 1.5rem 1.75rem;
}
.cp-block .cp-label {
    font-size: .7rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: 1px; color: var(--brand); margin-bottom: .75rem;
    display: flex; align-items: center; gap: .4rem;
}
.cp-block p { font-size: .9rem; color: var(--ink-mid); line-height: 1.8; }
.cp-block strong { color: var(--ink); }

.skkni-badge {
    display: inline-flex; align-items: center; gap: .5rem;
    background: var(--accent-light); border: 1px solid #fde68a;
    border-radius: var(--radius-pill); padding: 5px 14px;
    font-size: .75rem; font-weight: 700; color: #92400e; margin-top: 1rem;
}

/* ── PERTEMUAN TIMELINE ── */
.pertemuan-list { display: flex; flex-direction: column; gap: 1rem; }
.pertemuan-item {
    display: flex; gap: 1.25rem; align-items: flex-start;
    padding: 1.25rem 1.5rem; border-radius: var(--radius-lg);
    border: 1px solid var(--border); background: #fafbff;
    transition: box-shadow .2s, border-color .2s;
}
.pertemuan-item:hover { box-shadow: var(--shadow-md); border-color: rgba(79,70,229,.2); }

.pertemuan-num {
    width: 44px; height: 44px; border-radius: var(--radius-md);
    background: var(--brand); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: .8rem; font-weight: 800; flex-shrink: 0; letter-spacing: .5px;
}
.pertemuan-body { flex: 1; }
.pertemuan-topik {
    font-size: .88rem; font-weight: 700; color: var(--ink); margin-bottom: .35rem;
    display: flex; align-items: center; gap: .5rem; flex-wrap: wrap;
}
.pertemuan-topik .jp-badge {
    font-size: .68rem; font-weight: 600; background: var(--brand-light);
    color: var(--brand); padding: 2px 9px; border-radius: var(--radius-pill);
}
.pertemuan-tujuan { font-size: .83rem; color: var(--ink-mid); line-height: 1.65; }
.pertemuan-tools {
    display: flex; flex-wrap: wrap; gap: .35rem; margin-top: .6rem;
}
.tool-chip {
    display: inline-flex; align-items: center; gap: .3rem;
    font-size: .68rem; font-weight: 600; padding: 2px 9px;
    border-radius: var(--radius-pill); border: 1px solid var(--border);
    background: #fff; color: var(--ink-mid);
}
.tool-chip i { font-size: .6rem; color: var(--brand); }

/* ── KOMPETENSI GRID ── */
.kompetensi-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px,1fr)); gap: .875rem; }
.kompetensi-card {
    padding: 1.1rem 1.25rem; border-radius: var(--radius-lg);
    border: 1px solid var(--border); background: var(--card);
    display: flex; align-items: flex-start; gap: .75rem;
    transition: transform .2s, box-shadow .2s;
}
.kompetensi-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
.kompetensi-icon {
    width: 38px; height: 38px; border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: .95rem; flex-shrink: 0;
}
.kompetensi-card h6 { font-size: .83rem; font-weight: 700; color: var(--ink); margin: 0 0 .2rem; }
.kompetensi-card p  { font-size: .75rem; color: var(--ink-soft); line-height: 1.5; margin: 0; }

/* ── KKO ── */
.kko-wrap { display: flex; flex-wrap: wrap; gap: .5rem; }
.kko-pill {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .45rem 1rem; border-radius: var(--radius-pill);
    font-size: .8rem; font-weight: 600; border: 1px solid var(--border);
    background: var(--card); color: var(--ink-mid); transition: .2s;
}
.kko-pill:hover { background: var(--brand-light); border-color: var(--brand); color: var(--brand); }
.kko-pill .kko-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--brand); }

/* ── ASESMEN ── */
.asesmen-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.asesmen-card {
    padding: 1.25rem; border-radius: var(--radius-lg);
    border: 1px solid var(--border); background: var(--card);
}
.asesmen-card h6 { font-size: .82rem; font-weight: 700; color: var(--ink); margin-bottom: .75rem; display: flex; align-items: center; gap: .5rem; }
.asesmen-card ul { padding-left: 1.1rem; }
.asesmen-card li { font-size: .8rem; color: var(--ink-mid); line-height: 1.8; }

/* ── RESPONSIVE ── */
@media(max-width: 640px) {
    .hero { padding: 2rem 1.5rem; }
    .hero h1 { font-size: 1.7rem; }
    .card { padding: 1.25rem; }
    .pertemuan-item { flex-direction: column; gap: .75rem; }
    .asesmen-row { grid-template-columns: 1fr; }
    .kompetensi-grid { grid-template-columns: 1fr; }
}
</style>

<div class="tp-wrap">

    {{-- Breadcrumb --}}
    <div class="mb-4">
        <div class="breadcrumb-pill">
            <a href="{{ route('dashboard') }}"><i class="fas fa-home me-1"></i>Dashboard</a>
            <span class="sep">/</span>
            <span class="current">Tujuan Pembelajaran</span>
        </div>
    </div>

    {{-- ═══ HERO ═══ --}}
    <div class="hero">
        <div class="hero-bg-shapes"><span></span><span></span><span></span></div>
        <div class="hero-tag"><i class="fas fa-graduation-cap" style="font-size:.6rem;"></i> Tujuan Pembelajaran</div>
        <h1>Analisis Data<br>Informatika</h1>
        <p>Membangun kompetensi siklus analisis data secara menyeluruh sesuai standar industri, dari pengumpulan hingga visualisasi dan pelaporan.</p>
        <div class="hero-chips">
            <div class="hero-chip"><i class="fas fa-school"></i> SMKN 1 Sarirejo</div>
            <div class="hero-chip"><i class="fas fa-layer-group"></i> Fase E · Kelas X</div>
            <div class="hero-chip"><i class="fas fa-network-wired"></i> Program TKJ</div>
            <div class="hero-chip"><i class="fas fa-clock"></i> 3 Pertemuan · 9 JP</div>
            <div class="hero-chip"><i class="fas fa-flask"></i> Model PBL</div>
        </div>
    </div>

    {{-- ═══ CAPAIAN PEMBELAJARAN ═══ --}}
    <div class="card">
        <div class="card-label">
            <div class="icon-wrap icon-indigo"><i class="fas fa-bullseye"></i></div>
            <div>
                <h4>Capaian Pembelajaran (CP)</h4>
                <small>Kompetensi akhir yang dicapai pada Fase E</small>
            </div>
        </div>
        <div class="cp-block">
            <div class="cp-label"><i class="fas fa-quote-left"></i> Capaian Akhir Fase E</div>
            <p>
                Pada akhir Fase E, peserta didik mampu memahami <strong>siklus analisis data secara menyeluruh</strong>
                sesuai standar kompetensi <strong>Associate Data Analyst</strong>, mulai dari pengumpulan data
                menggunakan Google Form, pembersihan data <em>(data cleaning)</em>, pengolahan dan analisis data
                menggunakan Google Spreadsheet, hingga visualisasi dan interpretasi hasil analisis dalam bentuk
                <strong>laporan mini yang terstruktur</strong>. Peserta didik juga mampu menggunakan
                <strong>bahasa pemrograman Python dasar</strong> sebagai alat bantu analisis data.
            </p>
            <div class="skkni-badge">
                <i class="fas fa-certificate"></i>
                SKKNI No. 299 Tahun 2020 · Unit: Menelaah Data
            </div>
        </div>
    </div>

    {{-- ═══ TUJUAN PER PERTEMUAN ═══ --}}
    <div class="card">
        <div class="card-label">
            <div class="icon-wrap icon-violet"><i class="fas fa-list-check"></i></div>
            <div>
                <h4>Tujuan Pembelajaran per Pertemuan</h4>
                <small>Dijabarkan dalam 5 sintaks Problem Based Learning (PBL)</small>
            </div>
        </div>
        <div class="pertemuan-list">

            <div class="pertemuan-item">
                <div class="pertemuan-num">P1</div>
                <div class="pertemuan-body">
                    <div class="pertemuan-topik">
                        Pengenalan Data & Instrumen Survei
                        <span class="jp-badge">3 JP</span>
                        <span class="jp-badge" style="background:#ede9fe;color:#7c3aed;">Sintaks 1 & 2</span>
                    </div>
                    <div class="pertemuan-tujuan">
                        Peserta didik mampu memahami konsep data dan siklus analisis data, mengidentifikasi
                        permasalahan yang membutuhkan data, merancang pertanyaan survei yang tepat, serta
                        membuat Google Form sebagai instrumen pengumpulan data kelompok.
                    </div>
                    <div class="pertemuan-tools">
                        <span class="tool-chip"><i class="fab fa-google"></i> Google Form</span>
                        <span class="tool-chip"><i class="fas fa-users"></i> Kerja Kelompok</span>
                        <span class="tool-chip"><i class="fas fa-search"></i> Identifikasi Masalah</span>
                    </div>
                </div>
            </div>

            <div class="pertemuan-item">
                <div class="pertemuan-num" style="background:#0891b2;">P2</div>
                <div class="pertemuan-body">
                    <div class="pertemuan-topik">
                        Pengumpulan Data, Cleaning & Analisis
                        <span class="jp-badge" style="background:#e0f2fe;color:#0369a1;">3 JP</span>
                        <span class="jp-badge" style="background:#e0f2fe;color:#0369a1;">Sintaks 3</span>
                    </div>
                    <div class="pertemuan-tujuan">
                        Peserta didik mampu mengumpulkan data dari minimal 10 responden, melakukan data cleaning
                        (backup, identifikasi masalah, hapus duplikat, standarisasi, missing value), menggunakan
                        3 rumus Spreadsheet (COUNTA, AVERAGE, COUNTIF), serta menulis kode Python dasar
                        (variabel, list, kondisi sederhana).
                    </div>
                    <div class="pertemuan-tools">
                        <span class="tool-chip"><i class="fas fa-table"></i> Google Spreadsheet</span>
                        <span class="tool-chip"><i class="fab fa-python"></i> Python Dasar</span>
                        <span class="tool-chip"><i class="fas fa-broom"></i> Data Cleaning</span>
                    </div>
                </div>
            </div>

            <div class="pertemuan-item">
                <div class="pertemuan-num" style="background:#059669;">P3</div>
                <div class="pertemuan-body">
                    <div class="pertemuan-topik">
                        Visualisasi, Laporan & Presentasi
                        <span class="jp-badge" style="background:#d1fae5;color:#065f46;">3 JP</span>
                        <span class="jp-badge" style="background:#d1fae5;color:#065f46;">Sintaks 4 & 5</span>
                    </div>
                    <div class="pertemuan-tujuan">
                        Peserta didik mampu membuat 1 grafik dari hasil analisis (Bar/Pie/Line), menulis
                        interpretasi temuan dengan bahasa sendiri, menyusun Laporan Mini 4 komponen
                        (Judul, Temuan, Kesimpulan, Rekomendasi), serta mempresentasikan hasil kepada
                        kelompok lain dan merefleksikan proses belajar.
                    </div>
                    <div class="pertemuan-tools">
                        <span class="tool-chip"><i class="fas fa-chart-bar"></i> Visualisasi Data</span>
                        <span class="tool-chip"><i class="fas fa-file-lines"></i> Laporan Mini</span>
                        <span class="tool-chip"><i class="fas fa-person-chalkboard"></i> Presentasi</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ═══ ELEMEN KOMPETENSI ═══ --}}
    <div class="card">
        <div class="card-label">
            <div class="icon-wrap icon-amber"><i class="fas fa-star"></i></div>
            <div>
                <h4>Elemen Kompetensi</h4>
                <small>Kecakapan yang dibangun sepanjang pembelajaran</small>
            </div>
        </div>
        <div class="kompetensi-grid">

            <div class="kompetensi-card">
                <div class="kompetensi-icon" style="background:#dbeafe;color:#1d4ed8;"><i class="fas fa-database"></i></div>
                <div>
                    <h6>Literasi Data</h6>
                    <p>Memahami jenis, struktur, dan kualitas data dalam konteks nyata.</p>
                </div>
            </div>

            <div class="kompetensi-card">
                <div class="kompetensi-icon" style="background:#d1fae5;color:#065f46;"><i class="fas fa-broom"></i></div>
                <div>
                    <h6>Data Cleaning</h6>
                    <p>Mengidentifikasi dan menangani data duplikat, kosong, dan tidak konsisten.</p>
                </div>
            </div>

            <div class="kompetensi-card">
                <div class="kompetensi-icon" style="background:#ede9fe;color:#7c3aed;"><i class="fas fa-calculator"></i></div>
                <div>
                    <h6>Analisis Spreadsheet</h6>
                    <p>Menggunakan rumus COUNTA, AVERAGE, COUNTIF untuk mengolah data.</p>
                </div>
            </div>

            <div class="kompetensi-card">
                <div class="kompetensi-icon" style="background:#fef3c7;color:#b45309;"><i class="fab fa-python"></i></div>
                <div>
                    <h6>Python Dasar</h6>
                    <p>Menulis kode Python sederhana: variabel, list, dan kondisi.</p>
                </div>
            </div>

            <div class="kompetensi-card">
                <div class="kompetensi-icon" style="background:#fee2e2;color:#dc2626;"><i class="fas fa-chart-pie"></i></div>
                <div>
                    <h6>Visualisasi Data</h6>
                    <p>Membuat grafik yang tepat dan menginterpretasikan temuan secara mandiri.</p>
                </div>
            </div>

            <div class="kompetensi-card">
                <div class="kompetensi-icon" style="background:#f0fdf4;color:#15803d;"><i class="fas fa-users"></i></div>
                <div>
                    <h6>Kolaborasi Tim</h6>
                    <p>Bekerja dalam kelompok dengan peran yang jelas dan tanggung jawab masing-masing.</p>
                </div>
            </div>

            <div class="kompetensi-card">
                <div class="kompetensi-icon" style="background:#fdf4ff;color:#a21caf;"><i class="fas fa-brain"></i></div>
                <div>
                    <h6>Berpikir Kritis</h6>
                    <p>Merumuskan masalah, menarik kesimpulan, dan memberi rekomendasi berbasis data.</p>
                </div>
            </div>

            <div class="kompetensi-card">
                <div class="kompetensi-icon" style="background:#fff7ed;color:#c2410c;"><i class="fas fa-person-chalkboard"></i></div>
                <div>
                    <h6>Komunikasi Data</h6>
                    <p>Menyajikan hasil analisis secara lisan dan tertulis dengan bahasa yang jelas.</p>
                </div>
            </div>

        </div>
    </div>

    {{-- ═══ KATA KERJA OPERASIONAL ═══ --}}
    <div class="card">
        <div class="card-label">
            <div class="icon-wrap icon-green"><i class="fas fa-pen-to-square"></i></div>
            <div>
                <h4>Kata Kerja Operasional (KKO)</h4>
                <small>Digunakan dalam soal dan indikator penilaian</small>
            </div>
        </div>
        <div class="kko-wrap">
            @php $kkos = [
                ['Mengidentifikasi','C1'],['Menjelaskan','C2'],['Membedakan','C2'],
                ['Mengklasifikasikan','C2'],['Menerapkan','C3'],['Menggunakan','C3'],
                ['Melakukan','C3'],['Membuat','C3'],['Menganalisis','C4'],
                ['Membandingkan','C4'],['Mengevaluasi','C5'],['Merefleksikan','C5'],
                ['Menyajikan','C3'],['Menyimpulkan','C4'],['Merekomendasikan','C5'],
            ]; @endphp
            @foreach($kkos as $kko)
            <div class="kko-pill">
                <span class="kko-dot"></span>
                {{ $kko[0] }}
                <span style="font-size:.65rem;color:var(--brand);font-weight:700;">{{ $kko[1] }}</span>
            </div>
            @endforeach
        </div>
        <p style="font-size:.75rem;color:var(--ink-soft);margin-top:.875rem;">
            <i class="fas fa-circle-info me-1"></i>
            C1=Mengingat · C2=Memahami · C3=Menerapkan · C4=Menganalisis · C5=Mengevaluasi (Taksonomi Bloom)
        </p>
    </div>

    {{-- ═══ ASESMEN ═══ --}}
    <div class="card">
        <div class="card-label">
            <div class="icon-wrap icon-rose"><i class="fas fa-clipboard-check"></i></div>
            <div>
                <h4>Asesmen</h4>
                <small>Penilaian formatif dan sumatif</small>
            </div>
        </div>
        <div class="asesmen-row">
            <div class="asesmen-card">
                <h6 style="color:#059669;"><i class="fas fa-circle-check"></i> Formatif</h6>
                <ul>
                    <li>Observasi diskusi kelompok tiap pertemuan</li>
                    <li>Checklist progres kerja di AnalystHub</li>
                    <li>Kuis singkat per materi</li>
                    <li>Refleksi tertulis 2 pertanyaan</li>
                </ul>
            </div>
            <div class="asesmen-card">
                <h6 style="color:#dc2626;"><i class="fas fa-star"></i> Sumatif</h6>
                <ul>
                    <li>Google Form hasil survei (min. 10 responden)</li>
                    <li>Tabel data cleaning yang lengkap</li>
                    <li>1 grafik + interpretasi tertulis</li>
                    <li>Laporan Mini 4 komponen (PDF)</li>
                    <li>Presentasi antar kelompok (±5 menit)</li>
                </ul>
            </div>
        </div>
    </div>

</div>

@endsection