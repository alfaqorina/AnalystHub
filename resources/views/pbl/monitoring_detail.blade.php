@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@300;500;700;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body { background: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
.glass-card { background: white; border-radius: 20px; border: 1px solid rgba(0,0,0,0.06); box-shadow: 0 2px 12px rgba(0,0,0,0.05); }

/* ─── TABS ─── */
.tahap-nav { display: flex; gap: 4px; background: #f1f5f9; border-radius: 14px; padding: 4px; margin-bottom: 1.5rem; flex-wrap: wrap; }
.tahap-tab { padding: 8px 16px; border-radius: 10px; font-size: 0.8rem; font-weight: 700; color: #64748b; cursor: pointer; border: none; background: none; transition: 0.2s; white-space: nowrap; display: inline-flex; align-items: center; gap: 5px; }
.tahap-tab:hover { background: white; color: #374151; }
.tahap-tab.active { background: white; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
.tahap-tab.active.t1 { color: #4f46e5; }
.tahap-tab.active.t2 { color: #059669; }
.tahap-tab.active.t3 { color: #1e40af; }
.tahap-tab.active.t4 { color: #059669; }
.tahap-tab.active.t5 { color: #7c3aed; }

.tab-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
.tab-dot.done { background: #10b981; }
.tab-dot.pending { background: #f59e0b; }
.tab-dot.empty { background: #cbd5e1; }

.tahap-content { display: none; }
.tahap-content.active { display: block; }

/* ─── ANSWER CARDS ─── */
.answer-card { background: #f8fafc; border-radius: 12px; padding: 12px 16px; margin-bottom: 10px; border-left: 3px solid #e2e8f0; }
.answer-card.filled { border-left-color: #10b981; }
.answer-card.empty  { border-left-color: #f59e0b; }
.answer-q { font-size: 0.72rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }
.answer-a { font-size: 0.875rem; color: #1e293b; line-height: 1.6; }
.answer-empty { font-size: 0.82rem; color: #f59e0b; font-style: italic; }

/* ─── TABLE ─── */
.table-preview { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
.table-preview th { background: #f1f5f9; padding: 8px 12px; font-weight: 700; color: #475569; text-align: left; border-bottom: 2px solid #e2e8f0; }
.table-preview td { padding: 8px 12px; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
.table-preview tr:last-child td { border-bottom: none; }
.table-preview tr:hover td { background: #f8fafc; }

/* ─── CODE ─── */
.code-preview { font-family: 'JetBrains Mono', monospace; font-size: 0.78rem; background: #0f172a; color: #e2e8f0; border-radius: 10px; padding: 12px 16px; margin-top: 6px; line-height: 1.6; overflow-x: auto; white-space: pre; }
.empty-code { background: #1e293b; color: #475569; font-style: italic; white-space: normal; }

/* ─── SECTION BLOCKS ─── */
.section-divider { height: 1px; background: linear-gradient(to right, transparent, #e2e8f0, transparent); margin: 1.5rem 0; }
.badge-tahap { font-size: 0.68rem; padding: 3px 10px; border-radius: 8px; font-weight: 700; }
.section-label { font-size: 0.72rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 0.75rem; display: flex; align-items: center; gap: .4rem; }

/* ─── INFO ALERT ─── */
.info-note { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 10px 14px; font-size: 0.82rem; color: #1e40af; margin-bottom: 1rem; display: flex; gap: .5rem; align-items: flex-start; }
.warn-note { background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 10px 14px; font-size: 0.82rem; color: #92400e; margin-bottom: 1rem; display: flex; gap: .5rem; align-items: flex-start; }

/* ─── PERAN KELOMPOK ─── */
.peran-chips { display: flex; flex-wrap: wrap; gap: .4rem; margin-bottom: .75rem; }
.peran-chip { background: #ede9fe; color: #5b21b6; font-size: .72rem; font-weight: 700; padding: 3px 10px; border-radius: 8px; }

/* ─── INTERPRETASI ─── */
.interp-step { border-radius: 12px; padding: 1rem 1.25rem; margin-bottom: 10px; }
.interp-step-1 { background: #eff6ff; border-left: 4px solid #3b82f6; }
.interp-step-2 { background: #fff7ed; border-left: 4px solid #f97316; }
.interp-step-3 { background: #f0fdf4; border-left: 4px solid #10b981; }
.interp-label { font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; }

/* ─── REFLEKSI ─── */
.refleksi-card { background: #fffbeb; border: 1px solid #fde68a; border-radius: 14px; padding: 14px 16px; margin-bottom: 10px; }
.refleksi-card .r-q { font-size: 0.78rem; font-weight: 700; color: #92400e; margin-bottom: 6px; display: flex; align-items: center; gap: .4rem; }
.refleksi-card .r-a { font-size: 0.875rem; color: #451a03; line-height: 1.6; }

/* ─── PENILAIAN GURU ─── */
.nilai-box { background: linear-gradient(135deg, #ede9fe, #ddd6fe); border: 1px solid #c4b5fd; border-radius: 14px; padding: 1.25rem; text-align: center; }
.nilai-angka { font-size: 3rem; font-weight: 800; color: #5b21b6; line-height: 1; }

/* ─── FILE UPLOAD PREVIEW ─── */
.file-preview { background: #f0fdf4; border: 1px solid #6ee7b7; border-radius: 10px; padding: 10px 14px; font-size: .82rem; color: #065f46; display: flex; align-items: center; gap: .5rem; }
.file-preview a { color: #065f46; font-weight: 700; text-decoration: none; }
.file-preview a:hover { text-decoration: underline; }

/* ─── SUB SECTION HEADING ─── */
.sub-section { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px 14px; margin-bottom: .75rem; }
.sub-section-title { font-size: .78rem; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 0; }

/* ─── STEP INDICATOR (Python) ─── */
.python-task { border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; margin-bottom: .75rem; }
.python-task-header { background: #0f172a; padding: 8px 14px; display: flex; align-items: center; gap: .5rem; }
.python-task-num { width: 22px; height: 22px; border-radius: 50%; background: #4f46e5; color: #fff; font-size: .68rem; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.python-task-title { font-size: .8rem; font-weight: 600; color: #e2e8f0; }

/* ─── STATUS BADGES ─── */
.status-done { background: #d1fae5; color: #065f46; font-size: .7rem; font-weight: 700; padding: 2px 9px; border-radius: 6px; }
.status-pending { background: #fef3c7; color: #92400e; font-size: .7rem; font-weight: 700; padding: 2px 9px; border-radius: 6px; }
</style>

<div class="container py-5">
    <div class="mb-4 d-flex align-items-center gap-3 flex-wrap">
        <a href="javascript:history.back()" class="btn btn-light btn-sm rounded-pill border px-3">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
        <h5 class="mb-0 fw-bold text-dark">Detail Pembelajaran PBL — Kelompok</h5>
    </div>

    @php $tahap = request()->query('tahap', 'orientasi'); @endphp

    <div class="row g-4">

        {{-- ══════════ SIDEBAR ══════════ --}}
        <div class="col-lg-3">
            <div class="glass-card p-4 mb-4">
                <h6 class="text-muted small fw-bold text-uppercase mb-3">Info Kelompok</h6>
                <h4 class="fw-bold mb-1" style="color:#4f46e5;">{{ $kelompok->nama_kelompok }}</h4>
                <p class="small text-muted mb-3">#{{ $kelompok->id_kelompok }}</p>
                <hr>
                <label class="small text-muted fw-bold d-block mb-2">Anggota & Peran:</label>
                @php
                    $roleLabels = ['Data Collector','Data Cleaner','Data Analyst','Data Visualizer','Reporter'];
                    $roleColors = ['#4f46e5','#059669','#1e40af','#d97706','#7c3aed'];
                @endphp
                @foreach($anggota as $idx => $s)
                <div class="d-flex align-items-center mb-2 p-2 rounded-3 bg-light">
                    <div style="width:30px;height:30px;border-radius:50%;background:{{ $roleColors[$idx] ?? '#64748b' }};color:#fff;display:flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:800;flex-shrink:0;margin-right:.5rem;">
                        {{ strtoupper(substr($s->nama_lengkap,0,1)) }}
                    </div>
                    <div>
                        <div class="fw-semibold small">{{ $s->nama_lengkap }}</div>
                        <div style="font-size:0.65rem; color:{{ $roleColors[$idx] ?? '#64748b' }}; font-weight:700;">{{ $roleLabels[$idx] ?? 'Anggota' }}</div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Ringkasan status per tahap --}}
            <div class="glass-card p-4 mb-4">
                <h6 class="text-muted small fw-bold text-uppercase mb-3">Status Sintaks PBL</h6>
                @php
                $statusTahap = [
                    ['label'=>'Sintaks 1 — Orientasi',    'key'=>'orientasi',   'color'=>'#4f46e5', 'icon'=>'fa-search'],
                    ['label'=>'Sintaks 2 — Organisasi',   'key'=>'organisasi',  'color'=>'#059669', 'icon'=>'fa-broom'],
                    ['label'=>'Sintaks 3 — Penyelidikan', 'key'=>'penyelidikan','color'=>'#1e40af', 'icon'=>'fa-calculator'],
                    ['label'=>'Sintaks 4 — Penyajian',    'key'=>'penyajian',   'color'=>'#059669', 'icon'=>'fa-chart-pie'],
                    ['label'=>'Sintaks 5 — Evaluasi',     'key'=>'evaluasi',    'color'=>'#7c3aed', 'icon'=>'fa-graduation-cap'],
                ];
                @endphp
                @foreach($statusTahap as $st)
                @php
                    $stCheck = DB::table('pbl_progress')->where('tahapan', $st['key'])
                        ->whereIn('id_user', function($q) use ($kelompok) {
                            $q->select('id_siswa')->from('anggota_kelompok')->where('id_kelompok', $kelompok->id_kelompok);
                        })->first();
                @endphp
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small d-flex align-items-center gap-1">
                        <i class="fas {{ $st['icon'] }}" style="color:{{ $st['color'] }};font-size:.7rem;"></i>
                        {{ $st['label'] }}
                    </span>
                    @if($stCheck)
                        <span class="status-done">✓ Ada</span>
                    @else
                        <span class="status-pending">Kosong</span>
                    @endif
                </div>
                @endforeach
            </div>

            {{-- Skor Akhir --}}
            <div class="glass-card p-4">
                @if(isset($kelompok->score) && $kelompok->score > 0)
                <h6 class="text-muted small fw-bold text-uppercase mb-3">Penilaian Guru</h6>
                <div class="nilai-box">
                    <div class="nilai-angka">{{ $kelompok->score }}</div>
                    <div class="small text-muted mt-1">dari 100</div>
                </div>
                @if($kelompok->catatan_guru)
                <div class="answer-card filled mt-3">
                    <div class="answer-q">Catatan Guru</div>
                    <div class="answer-a">{{ $kelompok->catatan_guru }}</div>
                </div>
                @endif
                @else
                <div class="text-center py-2">
                    <i class="fas fa-hourglass-half text-muted mb-2" style="font-size:1.5rem;"></i>
                    <div class="small text-muted">Belum ada penilaian dari guru</div>
                </div>
                @endif
            </div>
        </div>

        {{-- ══════════ KONTEN UTAMA ══════════ --}}
        <div class="col-lg-9">
            <div class="glass-card p-4">

                {{-- Tab Navigator --}}
                <div class="tahap-nav">
                    @php
                        $tabs = [
                            ['key'=>'orientasi',   'label'=>'Sintaks 1: Orientasi',    'class'=>'t1', 'icon'=>'fa-search'],
                            ['key'=>'organisasi',  'label'=>'Sintaks 2: Organisasi',   'class'=>'t2', 'icon'=>'fa-broom'],
                            ['key'=>'penyelidikan','label'=>'Sintaks 3: Penyelidikan', 'class'=>'t3', 'icon'=>'fa-calculator'],
                            ['key'=>'penyajian',   'label'=>'Sintaks 4: Penyajian',    'class'=>'t4', 'icon'=>'fa-chart-pie'],
                            ['key'=>'evaluasi',    'label'=>'Sintaks 5: Evaluasi',     'class'=>'t5', 'icon'=>'fa-graduation-cap'],
                        ];
                    @endphp
                    @foreach($tabs as $tab)
                    @php
                        $tabCheck = DB::table('pbl_progress')->where('tahapan', $tab['key'])
                            ->whereIn('id_user', function($q) use ($kelompok) {
                                $q->select('id_siswa')->from('anggota_kelompok')->where('id_kelompok', $kelompok->id_kelompok);
                            })->first();
                    @endphp
                    <button class="tahap-tab {{ $tab['class'] }} {{ $tahap == $tab['key'] ? 'active' : '' }}"
                            onclick="switchTab('{{ $tab['key'] }}')">
                        <span class="tab-dot {{ $tabCheck ? 'done' : 'empty' }}"></span>
                        <i class="fas {{ $tab['icon'] }}"></i> {{ $tab['label'] }}
                    </button>
                    @endforeach
                </div>

                {{-- ════════════════════════════════════════════
                     TAB 1 · ORIENTASI MASALAH
                     Yang dikerjakan siswa:
                     - Membaca studi kasus
                     - Membuat Google Form (min. 8 pertanyaan)
                     - Mengumpulkan link Google Form
                ════════════════════════════════════════════ --}}
                <div id="tab-orientasi" class="tahap-content {{ $tahap == 'orientasi' ? 'active' : '' }}">
                    @php
                        $memberId = $anggota->first()->id_user ?? null;
                        $oriProg  = DB::table('pbl_progress')->where('id_user', $memberId)->where('tahapan','orientasi')->first();
                    @endphp

                    <h5 class="fw-bold mb-1">
                        <span class="badge-tahap badge bg-primary bg-opacity-10 text-primary me-2">Sintaks 1</span>
                        Orientasi Masalah
                    </h5>
                    <p class="small text-muted mb-4">Siswa memahami konteks masalah dan merancang instrumen pengumpulan data berbentuk Google Form.</p>

                    {{-- ── 1A: Link Google Form ── --}}
                    <div class="section-label"><i class="fab fa-google"></i> Pengumpulan Google Form</div>
                    <div class="answer-card {{ $oriProg && $oriProg->jawaban_1 ? 'filled' : 'empty' }}">
                        <div class="answer-q">Link Google Form yang Dikumpulkan</div>
                        @if($oriProg && $oriProg->jawaban_1)
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <a href="{{ $oriProg->jawaban_1 }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-3">
                                    <i class="fas fa-external-link-alt me-1"></i> Buka Google Form
                                </a>
                                <span class="status-done"><i class="fas fa-circle-check me-1"></i>Sudah dikumpulkan</span>
                            </div>
                            <div class="mt-2" style="font-size:.75rem;color:#64748b;word-break:break-all;">{{ $oriProg->jawaban_1 }}</div>
                        @else
                            <div class="answer-empty"><i class="fas fa-clock me-1"></i>Belum mengumpulkan link Google Form</div>
                        @endif
                    </div>

                    <div class="section-divider"></div>

                    {{-- ── 1B: Ringkasan Form ── --}}
                    <div class="info-note">
                        <i class="fas fa-info-circle mt-1 flex-shrink-0"></i>
                        <div>Siswa diwajibkan membuat Google Form dengan <strong>minimal 8 pertanyaan</strong> (5 pertanyaan wajib + 3 pertanyaan kreatif) yang mencakup kebiasaan belajar dan minat peserta didik SMKN 1 Sarirejo.</div>
                    </div>

                    <div class="section-label"><i class="fas fa-list-check"></i> Checklist 5 Pertanyaan Wajib (Referensi)</div>
                    @php
                        $pertanyaanWajib = [
                            ['Kelas berapa kamu sekarang?', 'Short Answer', 'Pengelompokan data berdasarkan kelas'],
                            ['Berapa jam kamu belajar per hari di luar sekolah?', 'Short Answer', 'Data numerik rata-rata jam belajar'],
                            ['Mata pelajaran apa yang paling sulit bagimu?', 'Multiple Choice', 'Frekuensi mapel yang dianggap sulit'],
                            ['Metode belajar apa yang paling kamu sukai?', 'Checkboxes', 'Preferensi gaya belajar siswa'],
                            ['Seberapa puas kamu dengan pembelajaran saat ini? (1–5)', 'Linear Scale', 'Tingkat kepuasan skala untuk grafik batang'],
                        ];
                        $typeColors = ['Short Answer'=>'#1e40af','Multiple Choice'=>'#065f46','Checkboxes'=>'#5b21b6','Linear Scale'=>'#92400e'];
                        $typeBg = ['Short Answer'=>'#dbeafe','Multiple Choice'=>'#d1fae5','Checkboxes'=>'#ede9fe','Linear Scale'=>'#fef3c7'];
                    @endphp
                    <div class="table-responsive">
                        <table class="table-preview">
                            <thead>
                                <tr>
                                    <th style="width:32px;">#</th>
                                    <th>Pertanyaan</th>
                                    <th style="width:130px;">Jenis</th>
                                    <th>Tujuan Analisis</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pertanyaanWajib as $i => $p)
                                <tr style="background:#fefce8;">
                                    <td class="fw-bold text-center" style="color:#4f46e5;">{{ $i+1 }}</td>
                                    <td class="fw-semibold">{{ $p[0] }}</td>
                                    <td>
                                        <span style="background:{{ $typeBg[$p[1]] ?? '#f1f5f9' }};color:{{ $typeColors[$p[1]] ?? '#475569' }};font-size:.7rem;font-weight:700;padding:2px 8px;border-radius:6px;">{{ $p[1] }}</span>
                                    </td>
                                    <td class="text-muted">{{ $p[2] }}</td>
                                </tr>
                                @endforeach
                                <tr>
                                    <td class="fw-bold text-center text-muted">6–8</td>
                                    <td class="text-muted fst-italic" colspan="3">Pertanyaan kreatif tambahan dari kelompok (tidak ditampilkan, ada di Google Form)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ════════════════════════════════════════════
                     TAB 2 · ORGANISASI BELAJAR
                     Yang dikerjakan siswa:
                     - Melihat info kelompok & peran
                     - 6 langkah data cleaning di Spreadsheet
                     - Mengisi tabel dokumentasi masalah
                     - Mengumpulkan link Spreadsheet data bersih
                ════════════════════════════════════════════ --}}
                <div id="tab-organisasi" class="tahap-content {{ $tahap == 'organisasi' ? 'active' : '' }}">
                    @php
                        $orgProg = DB::table('pbl_progress')->where('tahapan','organisasi')
                            ->whereIn('id_user', function($q) use ($kelompok) {
                                $q->select('id_siswa')->from('anggota_kelompok')->where('id_kelompok', $kelompok->id_kelompok);
                            })->first();
                    @endphp

                    <h5 class="fw-bold mb-1">
                        <span class="badge-tahap badge bg-success bg-opacity-10 text-success me-2">Sintaks 2</span>
                        Organisasi Belajar
                    </h5>
                    <p class="small text-muted mb-4">Siswa memahami peran tim, melakukan data cleaning pada Spreadsheet, dan mengumpulkan link dataset bersih.</p>

                    {{-- ── 2A: Link Spreadsheet ── --}}
                    <div class="section-label"><i class="fas fa-table"></i> Hasil Data Cleaning</div>
                    <div class="answer-card {{ $orgProg && $orgProg->jawaban_1 ? 'filled' : 'empty' }}">
                        <div class="answer-q">Link Google Spreadsheet (Data Bersih)</div>
                        @if($orgProg && $orgProg->jawaban_1)
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <a href="{{ $orgProg->jawaban_1 }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-3">
                                    <i class="fas fa-external-link-alt me-1"></i> Buka Spreadsheet
                                </a>
                                <span class="status-done"><i class="fas fa-circle-check me-1"></i>Sudah dikumpulkan</span>
                            </div>
                            <div class="mt-2" style="font-size:.75rem;color:#64748b;word-break:break-all;">{{ $orgProg->jawaban_1 }}</div>
                        @else
                            <div class="answer-empty"><i class="fas fa-clock me-1"></i>Belum mengumpulkan link spreadsheet</div>
                        @endif
                    </div>

                    <div class="section-divider"></div>

                    {{-- ── 2B: Tabel Dokumentasi Masalah Data ── --}}
                    <div class="info-note">
                        <i class="fas fa-info-circle mt-1 flex-shrink-0"></i>
                        <div>Siswa mengikuti <strong>6 langkah data cleaning</strong> (Backup → Identifikasi → Hapus Duplikat → Standarisasi Format → Tangani Missing Value → Verifikasi) dan mendokumentasikan masalah yang ditemukan ke dalam tabel di bawah ini <em>langsung di Google Spreadsheet kelompok</em>.</div>
                    </div>

                    <div class="section-label"><i class="fas fa-bug"></i> Tabel Dokumentasi Masalah Data (Referensi Contoh)</div>
                    <div class="warn-note">
                        <i class="fas fa-triangle-exclamation mt-1 flex-shrink-0"></i>
                        <div>Tabel di bawah adalah <strong>contoh referensi</strong>. Dokumentasi aktual kelompok ada langsung di sheet bernama <em>"Dokumentasi Cleaning"</em> dalam Spreadsheet yang dikumpulkan.</div>
                    </div>
                    <div class="table-responsive mb-3">
                        <table class="table-preview">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Jenis Masalah</th>
                                    <th>Kolom Terdampak</th>
                                    <th>Jumlah</th>
                                    <th>Teknik Penanganan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $contohMasalah = [
                                        ['Duplikat data','Seluruh baris','...','Remove Duplicates via Data → Data Cleanup'],
                                        ['Missing value (sel kosong)','Kolom jam_belajar, kelas','...','Rata-rata (numerik) atau modus (kategori)'],
                                        ['Format teks tidak konsisten','Kolom nama, kelas','...','=PROPER() untuk standarisasi'],
                                        ['Format tanggal tidak seragam','Kolom tanggal_isi','...','Format ulang ke DD/MM/YYYY'],
                                        ['Nilai outlier','Kolom jam_belajar','...','Tandai & diskusikan apakah dihapus/dikoreksi'],
                                    ];
                                @endphp
                                @foreach($contohMasalah as $i => $row)
                                <tr>
                                    <td class="fw-bold text-center text-muted">{{ $i+1 }}</td>
                                    <td class="fw-semibold">{{ $row[0] }}</td>
                                    <td class="text-muted small">{{ $row[1] }}</td>
                                    <td class="text-center" style="color:#f59e0b;font-weight:700;">{{ $row[2] }}</td>
                                    <td class="small">{{ $row[3] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- ── 2C: Peran Kelompok ── --}}
                    <div class="section-divider"></div>
                    <div class="section-label"><i class="fas fa-users"></i> Tugas Tiap Peran di Sintaks 2</div>
                    @php
                        $peranOrg = [
                            'Data Collector'  => 'Unduh hasil Google Form ke Spreadsheet & buat sheet backup',
                            'Data Cleaner'    => 'Identifikasi masalah data & lakukan proses cleaning sistematis',
                            'Data Analyst'    => 'Verifikasi dataset bersih & siapkan kolom untuk analisis',
                            'Data Visualizer' => 'Cek format data yang akan divisualisasikan nanti',
                            'Reporter'        => 'Dokumentasikan semua masalah dan proses cleaning di tabel',
                        ];
                    @endphp
                    <div class="row g-2">
                        @foreach($peranOrg as $peran => $tugas)
                        <div class="col-md-6">
                            <div class="sub-section">
                                <div style="font-size:.72rem;font-weight:800;color:#059669;margin-bottom:.2rem;">{{ $peran }}</div>
                                <div class="small text-muted">{{ $tugas }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- ════════════════════════════════════════════
                     TAB 3 · PENYELIDIKAN
                     Yang dikerjakan siswa:
                     - Tab 1: Analisis Spreadsheet — 7 rumus (hasil & interpretasi diisi di Spreadsheet, link dikumpulkan)
                     - Tab 2: Python Dasar — 5 tugas (Variabel, Kondisi, List, Loop for, Filter) di mini compiler
                     - Tab 3: Kumpulkan link Spreadsheet hasil analisis lengkap
                ════════════════════════════════════════════ --}}
                <div id="tab-penyelidikan" class="tahap-content {{ $tahap == 'penyelidikan' ? 'active' : '' }}">
                    @php
                        $penyProg = DB::table('pbl_progress')->where('tahapan','penyelidikan')
                            ->whereIn('id_user', function($q) use ($kelompok) {
                                $q->select('id_siswa')->from('anggota_kelompok')->where('id_kelompok', $kelompok->id_kelompok);
                            })->first();
                    @endphp

                    <h5 class="fw-bold mb-1">
                        <span class="badge-tahap badge bg-primary bg-opacity-10 text-primary me-2">Sintaks 3</span>
                        Penyelidikan
                    </h5>
                    <p class="small text-muted mb-4">Siswa menganalisis data dengan 7 rumus Spreadsheet dan mengerjakan 5 tugas Python dasar di mini compiler.</p>

                    {{-- ── 3A: Link Spreadsheet Hasil Analisis ── --}}
                    <div class="section-label"><i class="fas fa-table"></i> Spreadsheet Hasil Analisis Lengkap</div>
                    <div class="answer-card {{ $penyProg && $penyProg->jawaban_1 ? 'filled' : 'empty' }}">
                        <div class="answer-q">Link Spreadsheet (sudah berisi 7 rumus analisis + hasil + interpretasi)</div>
                        @if($penyProg && $penyProg->jawaban_1)
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <a href="{{ $penyProg->jawaban_1 }}" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3">
                                    <i class="fas fa-external-link-alt me-1"></i> Buka Spreadsheet Analisis
                                </a>
                                <span class="status-done"><i class="fas fa-circle-check me-1"></i>Sudah dikumpulkan</span>
                            </div>
                            <div class="mt-2" style="font-size:.75rem;color:#64748b;word-break:break-all;">{{ $penyProg->jawaban_1 }}</div>
                        @else
                            <div class="answer-empty"><i class="fas fa-clock me-1"></i>Belum mengumpulkan link spreadsheet analisis</div>
                        @endif
                    </div>

                    <div class="section-divider"></div>

                    {{-- ── 3B: 7 Rumus Spreadsheet ── --}}
                    <div class="info-note">
                        <i class="fas fa-info-circle mt-1 flex-shrink-0"></i>
                        <div>Siswa menerapkan <strong>7 rumus analisis</strong> pada dataset bersih dari Sintaks 2, lalu mencatat hasil dan interpretasi di Spreadsheet kelompok. Peran utama: <strong>Data Analyst</strong>.</div>
                    </div>
                    <div class="section-label"><i class="fas fa-calculator"></i> 7 Rumus Analisis Spreadsheet (Referensi)</div>
                    @php
                        $rumusRef = [
                            ['=COUNTA(B2:B100)',         'Hitung total responden yang mengisi survei'],
                            ['=AVERAGE(C2:C100)',        'Rata-rata jam belajar per hari'],
                            ['=MAX(C2:C100)',            'Jam belajar tertinggi (paling rajin)'],
                            ['=MIN(C2:C100)',            'Jam belajar terendah dalam dataset'],
                            ['=COUNTIF(D2:D100,"X")',   'Jumlah siswa per kelas tertentu'],
                            ['=COUNTIF(D2:D100,"X")',   'Mapel tersulit yang paling banyak dipilih'],
                            ['=IF(C2>=2,"Cukup","Kurang")', 'Kategorikan: Cukup belajar (≥2 jam) atau Kurang'],
                        ];
                    @endphp
                    <div class="table-responsive mb-3">
                        <table class="table-preview">
                            <thead>
                                <tr>
                                    <th style="width:32px;">#</th>
                                    <th style="width:200px;">Rumus</th>
                                    <th>Tujuan Analisis</th>
                                    <th style="width:90px;">Hasil</th>
                                    <th>Interpretasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rumusRef as $i => $r)
                                <tr>
                                    <td class="fw-bold text-center text-muted">{{ $i+1 }}</td>
                                    <td><code style="font-size:.72rem;color:#1e40af;background:#eff6ff;padding:2px 6px;border-radius:5px;">{{ $r[0] }}</code></td>
                                    <td class="text-muted small">{{ $r[1] }}</td>
                                    <td style="color:#94a3b8;font-style:italic;font-size:.78rem;">Di Spreadsheet</td>
                                    <td style="color:#94a3b8;font-style:italic;font-size:.78rem;">Di Spreadsheet</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="section-divider"></div>

                    {{-- ── 3C: Python Dasar (5 tugas) ── --}}
                    <div class="info-note">
                        <i class="fas fa-info-circle mt-1 flex-shrink-0"></i>
                        <div>Semua anggota kelompok mengerjakan <strong>5 tugas Python dasar</strong> langsung di mini compiler yang tersedia. Kode dikerjakan dan dijalankan di halaman web — output ditampilkan langsung.</div>
                    </div>
                    <div class="section-label"><i class="fab fa-python"></i> 5 Tugas Python Dasar (Mini Compiler)</div>

                    @php
                        $pythonTugas = [
                            ['Variabel & Tipe Data',    'Simpan data survei ke variabel Python. Buat variabel total_responden, rata_jam_belajar, mapel_tersulit. Cetak semua dengan format yang rapi.'],
                            ['Kondisi (if/elif/else)',   'Buat program yang mengkategorikan: ≥3 jam = "Rajin", 1–2 jam = "Cukup", <1 jam = "Kurang".'],
                            ['List (Daftar Data)',       'Simpan data jam belajar 10 responden dalam list, hitung total dan rata-rata tanpa fungsi bawaan.'],
                            ['Loop (for)',              'Tampilkan semua data responden dengan format: "Responden ke-N: X jam".'],
                            ['Filter Nilai',           'Filter siswa yang belajar ≥2 jam ("Cukup") vs <2 jam ("Kurang") ke dalam dua list terpisah.'],
                        ];
                        $pythonColors = ['#4f46e5','#059669','#1e40af','#d97706','#7c3aed'];
                    @endphp

                    @foreach($pythonTugas as $i => $t)
                    <div class="python-task">
                        <div class="python-task-header">
                            <div class="python-task-num" style="background:{{ $pythonColors[$i] }};">{{ $i+1 }}</div>
                            <div class="python-task-title">{{ $t[0] }}</div>
                        </div>
                        <div style="padding:10px 14px;background:#f8fafc;border-top:1px solid #e2e8f0;">
                            <div class="small text-muted mb-2"><i class="fas fa-pen-to-square me-1"></i>{{ $t[1] }}</div>
                            @if($penyProg && !empty($penyProg->{'python_kode_'.($i+1)}))
                                <div class="code-preview">{{ $penyProg->{'python_kode_'.($i+1)} }}</div>
                                @if(!empty($penyProg->{'python_output_'.($i+1)}))
                                <div class="mt-2" style="background:#0f172a;border-radius:8px;padding:8px 14px;">
                                    <div style="font-size:.65rem;color:#475569;font-weight:700;margin-bottom:4px;"><i class="fas fa-terminal me-1"></i>OUTPUT</div>
                                    <div style="font-family:'JetBrains Mono',monospace;font-size:.75rem;color:#34d399;">{{ $penyProg->{'python_output_'.($i+1)} }}</div>
                                </div>
                                @endif
                            @else
                                <div class="code-preview empty-code"><i class="fas fa-code me-1"></i> Belum dikerjakan</div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- ════════════════════════════════════════════
                     TAB 4 · PENYAJIAN
                     Yang dikerjakan siswa:
                     - Tab 1: Visualisasi — 1 grafik di Spreadsheet, upload foto screenshot + metadata grafik
                     - Tab 2: Interpretasi — Kerangka 3 langkah (APA → POLA → MAKNA)
                     - Tab 3: Upload Laporan Mini dalam format PDF
                ════════════════════════════════════════════ --}}
                <div id="tab-penyajian" class="tahap-content {{ $tahap == 'penyajian' ? 'active' : '' }}">
                    @php
                        $sajProg = DB::table('pbl_progress')->where('tahapan','penyajian')
                            ->whereIn('id_user', function($q) use ($kelompok) {
                                $q->select('id_siswa')->from('anggota_kelompok')->where('id_kelompok', $kelompok->id_kelompok);
                            })->first();
                    @endphp

                    <h5 class="fw-bold mb-1">
                        <span class="badge-tahap badge bg-success bg-opacity-10 text-success me-2">Sintaks 4</span>
                        Visualisasi &amp; Penyajian Hasil
                    </h5>
                    <p class="small text-muted mb-4">Siswa membuat 1 grafik, menginterpretasikan data dengan kerangka 3 langkah, dan mengupload laporan mini dalam format PDF.</p>

                    {{-- ── 4A: Visualisasi Grafik ── --}}
                    <div class="section-label"><i class="fas fa-chart-bar"></i> Tab 1 · Visualisasi Data & Upload Foto Grafik</div>
                    <div class="info-note">
                        <i class="fas fa-info-circle mt-1 flex-shrink-0"></i>
                        <div>Siswa membuat <strong>1 grafik</strong> di Google Spreadsheet, mengambil screenshot, lalu mengupload foto grafik beserta metadata (judul, jenis, sumbu X/Y, temuan utama).</div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <div class="answer-card {{ $sajProg && $sajProg->viz_judul ? 'filled' : 'empty' }}">
                                <div class="answer-q">Judul Grafik</div>
                                <div class="answer-a">{{ $sajProg->viz_judul ?? '—' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="answer-card {{ $sajProg && $sajProg->viz_jenis ? 'filled' : 'empty' }}">
                                <div class="answer-q">Jenis Grafik</div>
                                <div class="answer-a">
                                    @if($sajProg && $sajProg->viz_jenis)
                                        @php
                                            $jenisIcon = ['Bar Chart'=>'fa-chart-bar','Pie Chart'=>'fa-chart-pie','Line Chart'=>'fa-chart-line','Scatter'=>'fa-circle-dot'];
                                            $jenisColor = ['Bar Chart'=>'#1e40af','Pie Chart'=>'#b45309','Line Chart'=>'#065f46','Scatter'=>'#6d28d9'];
                                        @endphp
                                        <span style="background:#f1f5f9;padding:3px 10px;border-radius:8px;font-size:.8rem;font-weight:700;color:{{ $jenisColor[$sajProg->viz_jenis] ?? '#475569' }};">
                                            <i class="fas {{ $jenisIcon[$sajProg->viz_jenis] ?? 'fa-chart-bar' }} me-1"></i>{{ $sajProg->viz_jenis }}
                                        </span>
                                    @else
                                        —
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="answer-card {{ $sajProg && $sajProg->viz_sumbu_x ? 'filled' : 'empty' }}">
                                <div class="answer-q">Sumbu X</div>
                                <div class="answer-a">{{ $sajProg->viz_sumbu_x ?? '—' }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="answer-card {{ $sajProg && $sajProg->viz_sumbu_y ? 'filled' : 'empty' }}">
                                <div class="answer-q">Sumbu Y</div>
                                <div class="answer-a">{{ $sajProg->viz_sumbu_y ?? '—' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="answer-card {{ $sajProg && $sajProg->viz_temuan ? 'filled' : 'empty' }}">
                        <div class="answer-q">Temuan Utama dari Grafik</div>
                        <div class="answer-a">{{ $sajProg->viz_temuan ?? '—' }}</div>
                    </div>

                    {{-- Foto Grafik --}}
                    <div class="mt-2">
                        @if($sajProg && $sajProg->viz_foto_grafik)
                            <div class="section-label mt-3"><i class="fas fa-image"></i> Screenshot Grafik yang Diupload</div>
                            <div style="border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;max-width:480px;">
                                <img src="{{ asset('storage/'.$sajProg->viz_foto_grafik) }}" alt="Grafik Kelompok" style="width:100%;display:block;">
                            </div>
                        @else
                            <div class="answer-card empty mt-2">
                                <div class="answer-q">Screenshot Grafik</div>
                                <div class="answer-empty"><i class="fas fa-image me-1"></i>Belum mengupload foto grafik</div>
                            </div>
                        @endif
                    </div>

                    <div class="section-divider"></div>

                    {{-- ── 4B: Interpretasi 3 Langkah ── --}}
                    <div class="section-label"><i class="fas fa-magnifying-glass-chart"></i> Tab 2 · Interpretasi Data — Kerangka 3 Langkah</div>
                    <div class="info-note">
                        <i class="fas fa-info-circle mt-1 flex-shrink-0"></i>
                        <div>Siswa menggunakan kerangka <strong>APA → POLA → MAKNA</strong> dan wajib menyertakan angka spesifik dari data kelompok.</div>
                    </div>

                    <div class="interp-step interp-step-1">
                        <div class="interp-label" style="color:#1e40af;"><i class="fas fa-eye me-1"></i>1 · APA yang Ditampilkan? — Deskripsi Objektif</div>
                        <div class="small text-muted mb-1" style="font-size:.72rem;">Deskripsikan secara objektif apa yang terlihat di grafik. Sebutkan angka dan persentase konkret.</div>
                        <div class="answer-a">{{ $sajProg->interpretasi_apa ?? '—' }}</div>
                    </div>
                    <div class="interp-step interp-step-2">
                        <div class="interp-label" style="color:#c2410c;"><i class="fas fa-chart-line me-1"></i>2 · POLA apa yang Terlihat? — Identifikasi Tren</div>
                        <div class="small text-muted mb-1" style="font-size:.72rem;">Identifikasi tren, pola berulang, atau anomali. Bandingkan antar kategori.</div>
                        <div class="answer-a">{{ $sajProg->interpretasi_pola ?? '—' }}</div>
                    </div>
                    <div class="interp-step interp-step-3">
                        <div class="interp-label" style="color:#059669;"><i class="fas fa-lightbulb me-1"></i>3 · APA MAKNANYA? — Rekomendasi untuk OSIS</div>
                        <div class="small text-muted mb-1" style="font-size:.72rem;">Jelaskan makna temuan dan berikan 1–2 rekomendasi konkret untuk OSIS.</div>
                        <div class="answer-a">{{ $sajProg->interpretasi_makna ?? '—' }}</div>
                    </div>

                    <div class="section-divider"></div>

                    {{-- ── 4C: Upload Laporan PDF ── --}}
                    <div class="section-label"><i class="fas fa-file-pdf"></i> Tab 3 · Upload Laporan Mini (Format PDF)</div>
                    <div class="warn-note">
                        <i class="fas fa-triangle-exclamation mt-1 flex-shrink-0"></i>
                        <div>Laporan <strong>hanya diterima dalam format PDF</strong>. Format DOC, DOCX, PPT, atau gambar tidak akan diterima sistem. Ukuran maksimal 10 MB.</div>
                    </div>

                    @if($sajProg && $sajProg->file_laporan)
                        <div class="file-preview">
                            <i class="fas fa-file-pdf" style="font-size:1.4rem;color:#ef4444;flex-shrink:0;"></i>
                            <div>
                                <div class="fw-bold" style="font-size:.85rem;">Laporan PDF berhasil diupload</div>
                                <a href="{{ asset('storage/'.$sajProg->file_laporan) }}" target="_blank">
                                    <i class="fas fa-eye me-1"></i> Lihat PDF
                                </a>
                            </div>
                            <span class="status-done ms-auto">✓ Sudah diupload</span>
                        </div>
                    @else
                        <div class="answer-card empty">
                            <div class="answer-q">File Laporan Mini PDF</div>
                            <div class="answer-empty"><i class="fas fa-file-pdf me-1"></i>Belum mengupload laporan PDF</div>
                        </div>
                    @endif
                </div>

                {{-- ════════════════════════════════════════════
                     TAB 5 · EVALUASI & REFLEKSI
                     Yang dikerjakan siswa:
                     - Tab 1: Upload file presentasi (PDF/PPT)
                     - Tab 2: Refleksi Kelompok (2 pertanyaan)
                     - Tab 3: Penilaian dari Guru (diisi guru)
                ════════════════════════════════════════════ --}}
                <div id="tab-evaluasi" class="tahap-content {{ $tahap == 'evaluasi' ? 'active' : '' }}">
                    @php
                        $evalProg = DB::table('pbl_progress')->where('tahapan','evaluasi')
                            ->whereIn('id_user', function($q) use ($kelompok) {
                                $q->select('id_siswa')->from('anggota_kelompok')->where('id_kelompok', $kelompok->id_kelompok);
                            })->first();
                    @endphp

                    <h5 class="fw-bold mb-1">
                        <span class="badge-tahap me-2" style="background:#ede9fe;color:#7c3aed;font-size:.68rem;padding:3px 10px;border-radius:8px;font-weight:700;">Sintaks 5</span>
                        Evaluasi &amp; Refleksi
                    </h5>
                    <p class="small text-muted mb-4">Siswa mengevaluasi proses pemecahan masalah, merefleksikan pengalaman belajar, dan menerima penilaian dari guru.</p>

                    {{-- ── 5A: Upload File Presentasi ── --}}
                    <div class="section-label"><i class="fas fa-file-powerpoint"></i> Tab 1 · Upload File Presentasi</div>
                    <div class="info-note">
                        <i class="fas fa-info-circle mt-1 flex-shrink-0"></i>
                        <div>Siswa mengupload <strong>slide presentasi (PDF atau PPT/PPTX)</strong> sebelum sesi presentasi dimulai. Maksimal 10 MB.</div>
                    </div>

                    @if($evalProg && $evalProg->file_url)
                        <div class="file-preview mb-3">
                            <i class="fas fa-file-powerpoint" style="font-size:1.4rem;color:#7c3aed;flex-shrink:0;"></i>
                            <div>
                                <div class="fw-bold" style="font-size:.85rem;">File Presentasi berhasil diupload</div>
                                <a href="{{ asset('storage/'.$evalProg->file_url) }}" target="_blank">
                                    <i class="fas fa-eye me-1"></i> Lihat File Presentasi
                                </a>
                            </div>
                            <span class="status-done ms-auto">✓ Sudah diupload</span>
                        </div>
                    @else
                        <div class="answer-card empty mb-3">
                            <div class="answer-q">File Presentasi (PDF / PPT)</div>
                            <div class="answer-empty"><i class="fas fa-file-powerpoint me-1"></i>Belum mengupload file presentasi</div>
                        </div>
                    @endif

                    <div class="section-divider"></div>

                    {{-- ── 5B: Refleksi Kelompok (2 pertanyaan) ── --}}
                    <div class="section-label"><i class="fas fa-rotate-right"></i> Tab 2 · Refleksi Kelompok</div>
                    <div class="info-note">
                        <i class="fas fa-info-circle mt-1 flex-shrink-0"></i>
                        <div>Siswa menjawab <strong>2 pertanyaan refleksi</strong> dengan jujur berdasarkan pengalaman nyata kelompok selama mengerjakan proyek.</div>
                    </div>

                    <div class="refleksi-card">
                        <div class="r-q">
                            <i class="fas fa-star" style="color:#d97706;"></i>
                            Apa yang kamu pelajari dari proyek analisis data ini?
                        </div>
                        @if($evalProg && $evalProg->refleksi_1)
                            <div class="r-a">{{ $evalProg->refleksi_1 }}</div>
                        @else
                            <div class="answer-empty">Belum diisi</div>
                        @endif
                    </div>

                    <div class="refleksi-card">
                        <div class="r-q">
                            <i class="fas fa-triangle-exclamation" style="color:#f59e0b;"></i>
                            Apa yang terasa paling sulit selama mengerjakan proyek ini?
                        </div>
                        @if($evalProg && $evalProg->refleksi_2)
                            <div class="r-a">{{ $evalProg->refleksi_2 }}</div>
                        @else
                            <div class="answer-empty">Belum diisi</div>
                        @endif
                    </div>

                    <div class="section-divider"></div>

                    {{-- ── 5C: Penilaian Guru ── --}}
                    <div class="section-label"><i class="fas fa-star"></i> Tab 3 · Penilaian dari Guru</div>
                    <div class="info-note">
                        <i class="fas fa-info-circle mt-1 flex-shrink-0"></i>
                        <div>Guru mengisi skor dan catatan umpan balik setelah sesi presentasi kelompok selesai dilakukan.</div>
                    </div>

                    @if(isset($kelompok->score) && $kelompok->score > 0)
                        <div class="row g-3 align-items-start">
                            <div class="col-md-4">
                                <div class="nilai-box">
                                    <div style="font-size:.72rem;font-weight:800;color:#7c3aed;letter-spacing:.5px;text-transform:uppercase;margin-bottom:.4rem;">Skor Akhir</div>
                                    <div class="nilai-angka">{{ $kelompok->score }}</div>
                                    <div class="small text-muted mt-1">dari 100</div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                @if($kelompok->catatan_guru)
                                <div class="refleksi-card" style="background:#f0fdf4;border-color:#6ee7b7;">
                                    <div class="r-q" style="color:#065f46;">
                                        <i class="fas fa-comment-dots" style="color:#059669;"></i>
                                        Catatan Umpan Balik Guru
                                    </div>
                                    <div class="r-a" style="color:#1a3327;">{{ $kelompok->catatan_guru }}</div>
                                </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div style="text-align:center;padding:2rem;background:#f8fafc;border-radius:14px;border:1px dashed #e2e8f0;">
                            <i class="fas fa-hourglass-half text-muted mb-2" style="font-size:1.8rem;"></i>
                            <div class="fw-semibold text-muted mb-1">Penilaian belum tersedia</div>
                            <div class="small text-muted">Guru akan mengisi skor dan catatan setelah sesi presentasi selesai dilakukan.</div>
                        </div>
                    @endif

                </div>
                {{-- ── END TABS ── --}}

            </div>
        </div>
    </div>
</div>

<script>
function switchTab(tahap) {
    document.querySelectorAll('.tahap-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.tahap-tab').forEach(el => el.classList.remove('active'));
    document.getElementById('tab-' + tahap).classList.add('active');
    event.currentTarget.classList.add('active');
    history.replaceState(null, '', '?tahap=' + tahap);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
@endsection