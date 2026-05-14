@extends('layouts.app')

@section('title', 'Python Data Lab')

@section('content')

{{-- CodeMirror CSS --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/theme/dracula.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ─── BASE ──────────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --brand:        #4f46e5;
    --brand-dark:   #3730a3;
    --brand-light:  #eef2ff;
    --brand-glow:   rgba(79,70,229,.2);
    --violet:       #7c3aed;
    --ink:          #0f172a;
    --ink-mid:      #475569;
    --ink-soft:     #94a3b8;
    --surface:      #f8fafc;
    --card:         #ffffff;
    --border:       #e2e8f0;
    --success:      #10b981;
    --danger:       #ef4444;
    --green:        #059669;
    --green-light:  #d1fae5;
    --orange:       #f97316;

    /* Terminal dark palette */
    --terminal-bg:  #0d1117;
    --terminal-bar: #161b22;
    --terminal-txt: #4ade80;
    --terminal-err: #f87171;
    --terminal-inf: #60a5fa;

    --radius-xl:   28px;
    --radius-lg:   20px;
    --radius-md:   14px;
    --radius-sm:   10px;
    --radius-pill: 999px;

    --shadow-sm:  0 1px 3px rgba(0,0,0,.06);
    --shadow-md:  0 4px 16px rgba(0,0,0,.08);
    --shadow-lg:  0 12px 40px rgba(0,0,0,.12);
    --shadow-brand: 0 8px 32px rgba(79,70,229,.25);
}

body { background: var(--surface); font-family: 'Poppins', sans-serif; color: var(--ink); }
h1,h2,h3,h4,h5,h6 { font-family: 'Poppins', sans-serif; }

/* ─── LAYOUT ────────────────────────────────────────────── */
.compiler-wrap { max-width: 1400px; margin: 0 auto; padding: 2rem 1.5rem 4rem; }

/* ─── HERO ─────────────────────────────────────────────── */
.compiler-hero {
    position: relative; overflow: hidden;
    border-radius: var(--radius-xl); padding: 2.25rem 2.75rem;
    margin-bottom: 1.75rem; color: #fff;
    background: linear-gradient(135deg, #0d1117 0%, #1e1b4b 45%, #312e81 100%);
    border: 1px solid rgba(79,70,229,.3);
}
.compiler-hero-shapes { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
.compiler-hero-shapes span { position: absolute; border-radius: 50%; background: rgba(79,70,229,.12); }
.compiler-hero-shapes span:nth-child(1) { width: 280px; height: 280px; right: -50px; top: -80px; }
.compiler-hero-shapes span:nth-child(2) { width: 150px; height: 150px; right: 200px; bottom: -50px; background: rgba(124,58,237,.1); }
.compiler-hero-shapes span:nth-child(3) { width: 60px;  height: 60px;  right: 100px; top: 20px;  background: rgba(255,255,255,.06); }

.hero-inner { position: relative; z-index: 1; display: flex; align-items: center; gap: 1.25rem; }
.hero-py-icon {
    width: 60px; height: 60px; border-radius: var(--radius-md); flex-shrink: 0;
    background: rgba(255,255,255,.1); backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.15);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem;
}
.hero-tag {
    display: inline-flex; align-items: center; gap: .4rem;
    background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
    border-radius: var(--radius-pill); padding: 3px 12px;
    font-size: .7rem; font-weight: 700; letter-spacing: .8px;
    text-transform: uppercase; margin-bottom: .4rem; color: rgba(255,255,255,.8);
}
.compiler-hero h1 { font-size: clamp(1.4rem,3vw,2rem); font-weight: 800; letter-spacing: -.5px; margin-bottom: .25rem; }
.compiler-hero p  { font-size: .88rem; color: rgba(255,255,255,.6); font-weight: 300; margin: 0; }
.hero-badges { display: flex; gap: .5rem; margin-top: .875rem; flex-wrap: wrap; }
.hero-badge {
    display: inline-flex; align-items: center; gap: .35rem;
    background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.15);
    border-radius: var(--radius-pill); padding: 3px 12px;
    font-size: .73rem; font-weight: 500; color: rgba(255,255,255,.75);
}

/* ─── EDITOR PANEL ──────────────────────────────────────── */
.editor-panel {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-xl); overflow: hidden;
    box-shadow: var(--shadow-md); height: 100%;
    display: flex; flex-direction: column;
}

.panel-header {
    display: flex; justify-content: space-between; align-items: center;
    padding: .875rem 1.25rem;
    background: var(--terminal-bar); border-bottom: 1px solid rgba(255,255,255,.06);
    flex-shrink: 0;
}
.panel-header-left { display: flex; align-items: center; gap: .75rem; }
.panel-dot-group { display: flex; gap: .35rem; }
.panel-dot { width: 12px; height: 12px; border-radius: 50%; }
.dot-red    { background: #ff5f57; }
.dot-yellow { background: #febc2e; }
.dot-green  { background: #28c840; }
.panel-title { font-size: .82rem; font-weight: 600; color: rgba(255,255,255,.7); display: flex; align-items: center; gap: .4rem; }
.panel-title i { color: var(--brand-light); opacity: .7; }

.panel-actions { display: flex; gap: .5rem; align-items: center; }

.btn-reset {
    display: inline-flex; align-items: center; gap: .35rem;
    background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12);
    color: rgba(255,255,255,.65); padding: .4rem .9rem;
    border-radius: var(--radius-pill); font-size: .78rem; font-weight: 600;
    font-family: 'Poppins', sans-serif; cursor: pointer; transition: .2s;
}
.btn-reset:hover { background: rgba(255,255,255,.12); color: #fff; }

.btn-run {
    display: inline-flex; align-items: center; gap: .4rem;
    background: linear-gradient(135deg, var(--green) 0%, var(--success) 100%);
    color: #fff; border: none; padding: .45rem 1.1rem;
    border-radius: var(--radius-pill); font-size: .82rem; font-weight: 700;
    font-family: 'Poppins', sans-serif; cursor: pointer; transition: .2s;
    box-shadow: 0 4px 14px rgba(5,150,105,.3);
}
.btn-run:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(5,150,105,.4); }
.btn-run:active { transform: translateY(0); }

/* ─── CODEMIRROR OVERRIDES ──────────────────────────────── */
.CodeMirror {
    height: 460px !important;
    border-radius: 0 !important;
    font-family: 'JetBrains Mono', monospace !important;
    font-size: 13.5px !important;
    border: none !important;
    background: var(--terminal-bg) !important;
    flex: 1;
}
.CodeMirror-scroll { min-height: 460px; }
.CodeMirror-gutters { background: #0d1117 !important; border-right: 1px solid rgba(255,255,255,.06) !important; }
.CodeMirror-linenumber { color: rgba(255,255,255,.2) !important; }

/* ─── OUTPUT PANEL ──────────────────────────────────────── */
.output-panel {
    background: var(--terminal-bg); /* Ubah ke hitam agar tidak ada space putih */
    border: 1px solid var(--border);
    border-radius: var(--radius-xl); 
    overflow: hidden;
    box-shadow: var(--shadow-md);
    height: 100%;
    display: flex;
    flex-direction: column;
}

/* Tab content harus memenuhi sisa tinggi panel */
.tab-content {
    position: relative; /* Ini adalah 'pagar' agar loading tidak lari ke luar */
    flex: 1;
    display: flex;
    flex-direction: column;
    background: var(--terminal-bg);
    overflow: hidden; /* Memotong elemen yang keluar jalur */
}
.tab-btn {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .75rem 1rem; font-size: .8rem; font-weight: 600;
    color: rgba(255,255,255,.45); background: none; border: none;
    cursor: pointer; font-family: 'Poppins', sans-serif;
    border-bottom: 2px solid transparent; transition: .2s;
    position: relative;
}
.tab-btn.active { color: #fff; border-bottom-color: var(--brand); }
.tab-btn:hover  { color: rgba(255,255,255,.8); }
.tab-btn i { font-size: .75rem; }

/* Terminal output */
#output {
    height: 420px; /* Tinggi tetap agar tidak mendorong layout */
    background: var(--terminal-bg);
    color: var(--terminal-txt);
    font-family: 'JetBrains Mono', monospace;
    padding: 1.1rem 1.25rem;
    overflow-y: auto;
    white-space: pre-wrap;
    font-size: 0.82rem;
    line-height: 1.7;
    /* Hilangkan flex: 1; agar tinggi konsisten 420px */
}

/* Pastikan tab grafik juga hitam agar tidak jomplang saat transisi */
#pills-graph {
    background: var(--terminal-bg);
    height: 420px;
}
#output::-webkit-scrollbar { width: 5px; }
#output::-webkit-scrollbar-track { background: transparent; }
#output::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); border-radius: 10px; }
.output-error { color: var(--terminal-err); }
.output-info  { color: var(--terminal-inf); }

/* Console footer */
.console-footer {
    display: flex; justify-content: space-between; align-items: center;
    padding: .6rem 1.1rem;
    background: var(--terminal-bar); border-top: 1px solid rgba(255,255,255,.06);
    flex-shrink: 0;
}
.console-status { font-size: .72rem; color: rgba(255,255,255,.35); font-family: 'JetBrains Mono', monospace; }
.btn-clear {
    display: inline-flex; align-items: center; gap: .3rem;
    background: rgba(239,68,68,.12); border: 1px solid rgba(239,68,68,.2);
    color: #f87171; padding: .3rem .8rem; border-radius: var(--radius-pill);
    font-size: .72rem; font-weight: 600; cursor: pointer;
    font-family: 'Poppins', sans-serif; transition: .2s;
}
.btn-clear:hover { background: rgba(239,68,68,.2); }

/* Graph tab */
#plot-output {
    background: #f8fafc; height: 420px; overflow: auto;
    display: flex; align-items: center; justify-content: center;
}
.plot-placeholder {
    text-align: center; color: var(--ink-soft);
}
.plot-placeholder i   { font-size: 2.5rem; opacity: .2; display: block; margin-bottom: .75rem; }
.plot-placeholder span { font-size: .85rem; }

/* Loading overlay */
#loading {
    display: none; 
    position: absolute;
    /* Gunakan koordinat 0 untuk mengunci di dalam induk */
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    width: 100%;
    height: 100%;
    
    z-index: 50; /* Pastikan di bawah navbar jika navbar Anda z-indexnya > 50 */
    background: rgba(13, 17, 23, 0.85);
    backdrop-filter: blur(4px);
    
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    
    /* Tambahan agar tidak bocor ke pojok tajam */
    border-radius: inherit; 
}
.loading-spinner {
    width: 36px; 
    height: 36px; 
    /* Gunakan warna brand yang solid untuk bagian atas */
    border: 3px solid rgba(79, 70, 229, 0.2);
    border-top-color: #4f46e5; /* Sesuaikan dengan variabel --brand kamu */
    border-radius: 50%;
    animation: spin 0.7s linear infinite;
}

@keyframes spin { 
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); } 
}

.loading-text { 
    font-size: 0.82rem; 
    color: rgba(255, 255, 255, 0.7); 
    font-family: 'JetBrains Mono', 'Courier New', monospace; 
    letter-spacing: 0.5px;
}
/* ─── SIDEBAR ───────────────────────────────────────────── */
.sidebar-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--radius-xl); padding: 1.5rem;
    box-shadow: var(--shadow-sm); margin-bottom: 1rem;
}
.sidebar-title {
    font-size: .72rem; font-weight: 800; text-transform: uppercase;
    letter-spacing: .8px; color: var(--ink-soft); margin-bottom: 1rem;
    display: flex; align-items: center; gap: .4rem;
}

/* Upload area */
.upload-area {
    border: 2px dashed var(--border); border-radius: var(--radius-md);
    padding: 1.25rem; text-align: center; cursor: pointer;
    transition: .2s; position: relative; overflow: hidden;
    background: var(--surface);
}
.upload-area:hover { border-color: var(--brand); background: var(--brand-light); }
.upload-area label {
    display: flex; flex-direction: column; align-items: center; gap: .4rem;
    cursor: pointer; width: 100%;
}
.upload-area input[type="file"] {
    position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%;
}
.upload-icon { font-size: 1.4rem; color: var(--brand); }
.upload-label { font-size: .82rem; font-weight: 600; color: var(--ink-mid); }
.upload-sub   { font-size: .72rem; color: var(--ink-soft); }

/* Snippet buttons */
.snippet-btn {
    display: flex; align-items: center; gap: .6rem;
    width: 100%; background: var(--surface); border: 1px solid var(--border);
    border-radius: var(--radius-sm); padding: .6rem .875rem;
    font-size: .8rem; font-weight: 600; color: var(--ink-mid);
    cursor: pointer; font-family: 'Poppins', sans-serif; transition: .2s;
    text-align: left; margin-bottom: .4rem;
}
.snippet-btn:hover { border-color: var(--brand); color: var(--brand); background: var(--brand-light); }
.snippet-btn:last-child { margin-bottom: 0; }
.snippet-icon { width: 28px; height: 28px; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: .75rem; flex-shrink: 0; }

/* Tips */
.tip-item {
    display: flex; align-items: flex-start; gap: .6rem;
    font-size: .78rem; color: var(--ink-mid); line-height: 1.5;
    padding: .4rem 0; border-bottom: 1px solid var(--border);
}
.tip-item:last-child { border-bottom: none; padding-bottom: 0; }
.tip-item code {
    font-family: 'JetBrains Mono', monospace; font-size: .72rem;
    background: var(--brand-light); color: var(--brand);
    padding: 1px 5px; border-radius: 4px;
}

/* ─── MAIN GRID ─────────────────────────────────────────── */
.compiler-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 220px;
    gap: 1rem;
    align-items: start;
}

/* ─── RESPONSIVE ────────────────────────────────────────── */
@media(max-width:1024px) { .compiler-grid { grid-template-columns: 1fr 1fr; } .compiler-sidebar { display: none; } }
@media(max-width:640px)  { .compiler-grid { grid-template-columns: 1fr; } }
</style>

<div class="compiler-wrap">

    {{-- ═══ HERO ═══ --}}
    <div class="compiler-hero">
        <div class="compiler-hero-shapes"><span></span><span></span><span></span></div>
        <div class="hero-inner">
            <div class="hero-py-icon"><i class="fab fa-python"></i></div>
            <div>
                <div class="hero-tag"><i class="fas fa-flask" style="font-size:.6rem;"></i> Beta</div>
                <h1>Python Data Lab</h1>
                <p>Jalankan analisis data Python langsung di browser — tanpa install!</p>
                <div class="hero-badges">
                    <span class="hero-badge"><i class="fas fa-bolt"></i> Pyodide Engine</span>
                    <span class="hero-badge"><i class="fas fa-table"></i> Pandas & Matplotlib</span>
                    <span class="hero-badge"><i class="fas fa-chart-bar"></i> Real-time Output</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ COMPILER GRID ═══ --}}
    <div class="compiler-grid">

        {{-- EDITOR PANEL --}}
        <div class="editor-panel">
            <div class="panel-header">
                <div class="panel-header-left">
                    <div class="panel-dot-group">
                        <div class="panel-dot dot-red"></div>
                        <div class="panel-dot dot-yellow"></div>
                        <div class="panel-dot dot-green"></div>
                    </div>
                    <div class="panel-title"><i class="fab fa-python"></i> editor.py</div>
                </div>
                <div class="panel-actions">
                    <button class="btn-reset" onclick="resetCode()"><i class="fas fa-undo"></i> Reset</button>
                    <button id="run-btn" class="btn-run"><i class="fas fa-play"></i> Run</button>
                </div>
            </div>

            {{-- PENTING: Textarea harus rapat kiri agar Python tidak error Indentation --}}
<textarea id="code-editor">import pandas as pd
import matplotlib.pyplot as plt

# Data Contoh
data = {'Bulan': ['Jan', 'Feb', 'Mar', 'Apr', 'Mei'],
        'Penjualan': [150, 200, 180, 220, 250]}

df = pd.DataFrame(data)

# Tampilkan Data
print("--- Data Penjualan ---")
print(df)

# Plot Grafik
plt.figure(figsize=(6, 4))
plt.bar(df['Bulan'], df['Penjualan'], color='skyblue')
plt.title('Grafik Penjualan Bulanan')
plt.xlabel('Bulan')
plt.ylabel('Juta Rupiah')
plt.show()</textarea>
        </div>

        {{-- OUTPUT PANEL --}}
        <div class="output-panel">
            <div class="output-tabs" id="pills-tab" role="tablist">
                <button class="tab-btn active" id="pills-console-tab"
                        data-bs-toggle="pill" data-bs-target="#pills-console" type="button">
                    <i class="fas fa-terminal"></i> Console
                </button>
                <button class="tab-btn" id="pills-graph-tab"
                        data-bs-toggle="pill" data-bs-target="#pills-graph" type="button">
                    <i class="fas fa-chart-bar"></i> Grafik
                </button>
            </div>

            <div class="tab-content flex-1 position-relative" id="pills-tabContent">

                {{-- Loading overlay --}}
                <div id="loading" style="display:none; flex-direction: column; align-items: center; justify-content: center; height: 100%; min-height: 100px; text-align: center;">
                    <div class="loading-spinner"></div>
                    <div class="loading-text" style="margin-top: 10px;">Memproses Python...</div>
                </div>

                {{-- Console Tab --}}
                <div class="tab-pane fade show active" id="pills-console">
                    <div id="output">&gt; Menunggu eksekusi...</div>
                    <div class="console-footer">
                        <span class="console-status" id="console-status">● READY</span>
                        <button class="btn-clear" onclick="clearOutput()"><i class="fas fa-trash-alt"></i> Clear</button>
                    </div>
                </div>

                {{-- Graph Tab --}}
                <div class="tab-pane fade" id="pills-graph">
                    <div id="plot-output">
                        <div class="plot-placeholder">
                            <i class="fas fa-chart-area"></i>
                            <span>Grafik akan muncul di sini setelah Run</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- SIDEBAR --}}
        <div class="compiler-sidebar">

            {{-- Snippets --}}
            <div class="sidebar-card">
                <div class="sidebar-title"><i class="fas fa-code"></i> Snippet Cepat</div>
                <button class="snippet-btn" onclick="insertSnippet('print_df')">
                    <div class="snippet-icon" style="background:#dbeafe;color:#1e40af;"><i class="fas fa-table"></i></div>
                    DataFrame
                </button>
                <button class="snippet-btn" onclick="insertSnippet('bar_chart')">
                    <div class="snippet-icon" style="background:#d1fae5;color:#065f46;"><i class="fas fa-chart-bar"></i></div>
                    Bar Chart
                </button>
                <button class="snippet-btn" onclick="insertSnippet('line_chart')">
                    <div class="snippet-icon" style="background:#ede9fe;color:#5b21b6;"><i class="fas fa-chart-line"></i></div>
                    Line Chart
                </button>
                <button class="snippet-btn" onclick="insertSnippet('describe')">
                    <div class="snippet-icon" style="background:#fef3c7;color:#92400e;"><i class="fas fa-info-circle"></i></div>
                    Describe
                </button>
            </div>

            {{-- Tips --}}
            <div class="sidebar-card">
                <div class="sidebar-title"><i class="fas fa-lightbulb"></i> Tips</div>
                <div class="tip-item"><i class="fas fa-circle" style="font-size:.4rem;margin-top:.4rem;color:var(--brand);flex-shrink:0;"></i> Gunakan <code>print()</code> untuk output teks</div>
                <div class="tip-item"><i class="fas fa-circle" style="font-size:.4rem;margin-top:.4rem;color:var(--brand);flex-shrink:0;"></i> <code>plt.show()</code> otomatis tampil di tab Grafik</div>
                <div class="tip-item"><i class="fas fa-circle" style="font-size:.4rem;margin-top:.4rem;color:var(--brand);flex-shrink:0;"></i> Upload CSV lalu klik Run untuk analisis instan</div>
                <div class="tip-item"><i class="fas fa-circle" style="font-size:.4rem;margin-top:.4rem;color:var(--brand);flex-shrink:0;"></i> Loading pertama ~10 detik untuk load Pyodide</div>
            </div>

        </div>
    </div>
</div>

@endsection

@section('scripts')
{{-- ═══ SEMUA SCRIPT DI BAWAH INI TIDAK DIUBAH SAMA SEKALI ═══ --}}
<script src="https://cdn.jsdelivr.net/pyodide/v0.27.0/full/pyodide.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/python/python.min.js"></script>

<script>
    // --- SETUP CODEMIRROR ---
    var editor = CodeMirror.fromTextArea(document.getElementById("code-editor"), {
        mode: "python", theme: "dracula", lineNumbers: true, autoCloseBrackets: true, indentUnit: 4
    });
    editor.setSize("100%", "450px");

    // --- SETUP PYODIDE ---
    let pyodide;
    const outputElement = document.getElementById("output");
    const plotOutput = document.getElementById("plot-output");
    document.getElementById('loading').style.display = 'flex';

    async function main() {
        outputElement.innerHTML += "\n<span class='output-info'>> Memuat Pyodide & Pandas...</span>";
        try {
            pyodide = await loadPyodide();
            await pyodide.loadPackage(["pandas", "matplotlib"]);
            outputElement.innerHTML += "\n<span class='output-info'>> Siap! Environment aktif.</span>";
        } catch (err) {
            outputElement.innerHTML += `\n<span class='output-error'>> Gagal load: ${err}</span>`;
        }
    }
    main();

// --- RUN CODE ---
    document.getElementById("run-btn").addEventListener("click", async () => {
        // 1. Pastikan Pyodide sudah siap
        if (!pyodide) { 
            alert("Tunggu sebentar, system sedang loading..."); 
            return; 
        }

        // 2. Definisikan variabel loader agar bisa dipanggil di 'finally'
        const loader = document.getElementById('loading');
        
        // 3. Tampilkan loading dengan flex (agar spinner di tengah)
        loader.style.display = "flex";
        
        let code = editor.getValue();
        
        // PENTING: String Python ini harus Rapat Kiri (Tanpa Spasi)
        let plotSetup = `
import matplotlib.pyplot as plt
import io, base64
def _save_plot():
    buf = io.BytesIO()
    plt.savefig(buf, format='png')
    buf.seek(0)
    return base64.b64encode(buf.read()).decode('utf-8')
plt.show = _save_plot
`;
        
        // Reset output sebelum run baru
        // outputElement.innerHTML = ""; 

        pyodide.setStdout({ 
            batched: (msg) => { 
                outputElement.innerHTML += `\n${msg}`; 
                outputElement.scrollTop = outputElement.scrollHeight; 
            } 
        });

        pyodide.setStderr({ 
            batched: (msg) => { 
                outputElement.innerHTML += `\n<span class='output-error'>${msg}</span>`; 
            } 
        });

        try {
            // Jalankan kode
            await pyodide.runPythonAsync(plotSetup + code);
            
            // Cek apakah ada grafik
            let plotData = pyodide.globals.get('_save_plot')();
            if (plotData) {
                plotOutput.innerHTML = `<img src="data:image/png;base64,${plotData}" class="img-fluid border rounded" />`;
                const triggerEl = document.querySelector('#pills-graph-tab');
                const tabInstance = new bootstrap.Tab(triggerEl);
                tabInstance.show();
            }
        } catch (err) {
            outputElement.innerHTML += `\n<span class='output-error'>Error: ${err}</span>`;
            // Scroll ke bawah jika ada error
            outputElement.scrollTop = outputElement.scrollHeight;
        } finally {
            // 4. Sembunyikan loading menggunakan variabel yang sudah didefinisikan
            loader.style.display = "none";
        }
    });

    // --- HANDLING UPLOAD & RESET (Sama seperti sebelumnya) ---
    function clearOutput() { outputElement.innerHTML = "<span class='output-info'>> Console cleared.</span>"; }
    function resetCode() { editor.setValue(`import pandas as pd\nimport matplotlib.pyplot as plt\n\n# Silakan coding di sini`); }
    
    // (Kode upload file biarkan sama seperti script Anda sebelumnya)
    document.getElementById('file-upload').addEventListener('change', async function(event) {
        const file = event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = async (e) => {
            const content = new Uint8Array(e.target.result);
            pyodide.FS.writeFile(file.name, content);
            outputElement.innerHTML += `\n<span class='output-info'>> Upload ${file.name} sukses.</span>`;
            let readCode = file.name.endsWith('.csv') ? `pd.read_csv("${file.name}")` : `pd.read_excel("${file.name}")`;
            editor.setValue(`# Membaca ${file.name}\nimport pandas as pd\nimport matplotlib.pyplot as plt\n\ndf = ${readCode}\nprint(df.head())`);
        };
        reader.readAsArrayBuffer(file);
    });

    // --- SNIPPET HELPER (Baru, tidak mengubah fungsi lama) ---
    function insertSnippet(type) {
        const snippets = {
            print_df: `import pandas as pd\n\ndata = {'Kolom1': [1,2,3], 'Kolom2': ['A','B','C']}\ndf = pd.DataFrame(data)\nprint(df)`,
            bar_chart: `import matplotlib.pyplot as plt\n\nlabels = ['A','B','C','D']\nvalues = [10, 25, 15, 30]\n\nplt.figure(figsize=(6,4))\nplt.bar(labels, values, color='#4f46e5')\nplt.title('Bar Chart')\nplt.tight_layout()\nplt.show()`,
            line_chart: `import matplotlib.pyplot as plt\n\nx = [1,2,3,4,5]\ny = [2,4,3,6,5]\n\nplt.figure(figsize=(6,4))\nplt.plot(x, y, marker='o', color='#059669', linewidth=2)\nplt.title('Line Chart')\nplt.tight_layout()\nplt.show()`,
            describe: `import pandas as pd\n\ndata = {'Nilai': [85,90,78,92,88,76,95]}\ndf = pd.DataFrame(data)\nprint(df.describe())`,
        };
        if (snippets[type]) editor.setValue(snippets[type]);
    }
</script>
@endsection