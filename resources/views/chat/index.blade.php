@extends('layouts.app')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ─── BASE ──────────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
    --brand:       #4f46e5;
    --brand-dark:  #3730a3;
    --brand-light: #eef2ff;
    --brand-glow:  rgba(79,70,229,.18);
    --violet:      #7c3aed;
    --ink:         #0f172a;
    --ink-mid:     #475569;
    --ink-soft:    #94a3b8;
    --surface:     #f8fafc;
    --card:        #ffffff;
    --border:      #e2e8f0;
    --success:     #10b981;
    --radius-xl:   28px;
    --radius-lg:   20px;
    --radius-md:   14px;
    --radius-pill: 999px;
    --shadow-md:   0 4px 16px rgba(0,0,0,.08);
    --shadow-lg:   0 12px 40px rgba(0,0,0,.12);
    --shadow-brand:0 8px 32px rgba(79,70,229,.22);
}
body { background: var(--surface); font-family: 'Poppins', sans-serif; color: var(--ink); }

/* ─── PAGE WRAP ─────────────────────────────────────────── */
.chat-page {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    padding: 1.5rem 1.5rem 2.5rem;
    max-width: 1000px;
    margin: 0 auto;
}

/* ─── BACK BUTTON ───────────────────────────────────────── */
.btn-back {
    display: inline-flex; align-items: center; gap: .45rem;
    border: 1.5px solid var(--border); color: var(--ink-mid);
    background: var(--card); padding: .5rem 1.25rem;
    border-radius: var(--radius-pill); font-size: .82rem; font-weight: 600;
    text-decoration: none; transition: .2s; margin-bottom: 1.25rem;
    font-family: 'Poppins', sans-serif; box-shadow: 0 1px 3px rgba(0,0,0,.05);
}
.btn-back:hover { border-color: var(--brand); color: var(--brand); background: var(--brand-light); }

/* ─── CHAT CARD ─────────────────────────────────────────── */
.chat-card {
    flex: 1;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    min-height: 78vh;
}

/* ─── HEADER ────────────────────────────────────────────── */
.chat-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1.1rem 1.75rem;
    background: linear-gradient(135deg, var(--brand-dark) 0%, var(--brand) 55%, var(--violet) 100%);
    position: relative; overflow: hidden; flex-shrink: 0;
}
.chat-header::before {
    content: ''; position: absolute; width: 220px; height: 220px;
    background: rgba(255,255,255,.06); border-radius: 50%;
    right: -50px; top: -80px; pointer-events: none;
}
.chat-header::after {
    content: ''; position: absolute; width: 100px; height: 100px;
    background: rgba(255,255,255,.05); border-radius: 50%;
    right: 120px; bottom: -40px; pointer-events: none;
}
.chat-header-left { display: flex; align-items: center; gap: .875rem; z-index: 1; }
.bot-avatar-header {
    width: 46px; height: 46px; border-radius: var(--radius-md);
    background: rgba(255,255,255,.18); backdrop-filter: blur(8px);
    border: 1.5px solid rgba(255,255,255,.25);
    display: flex; align-items: center; justify-content: center;
    overflow: hidden; flex-shrink: 0;
}
.bot-avatar-header img { width: 100%; height: 100%; object-fit: cover; }
.header-info h5 {
    font-size: .98rem; font-weight: 700; color: #fff; margin: 0 0 2px;
    font-family: 'Poppins', sans-serif;
}
.header-info .status-line {
    display: flex; align-items: center; gap: .35rem;
    font-size: .72rem; color: rgba(255,255,255,.72);
}
.status-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: var(--success);
    box-shadow: 0 0 0 2px rgba(16,185,129,.3);
    animation: statusPulse 2s infinite;
}
@keyframes statusPulse {
    0%,100% { box-shadow: 0 0 0 2px rgba(16,185,129,.3); }
    50%      { box-shadow: 0 0 0 5px rgba(16,185,129,.1); }
}
.header-badge {
    z-index: 1;
    background: rgba(255,255,255,.15); backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.2); border-radius: var(--radius-pill);
    padding: 4px 14px; font-size: .72rem; font-weight: 700;
    color: rgba(255,255,255,.85); letter-spacing: .5px; text-transform: uppercase;
    display: flex; align-items: center; gap: .35rem;
}

/* ─── CHATBOX ───────────────────────────────────────────── */
#chatbox {
    flex: 1;
    overflow-y: auto;
    padding: 1.75rem;
    background: #f1f5f9;
    background-image:
        radial-gradient(rgba(79,70,229,.08) 1px, transparent 1px);
    background-size: 24px 24px;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}
#chatbox::-webkit-scrollbar { width: 5px; }
#chatbox::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
#chatbox::-webkit-scrollbar-track { background: transparent; }

/* ─── MESSAGE WRAPPER ───────────────────────────────────── */
.message-wrapper {
    display: flex;
    align-items: flex-end;
    gap: .6rem;
    max-width: 78%;
    animation: msgFadeIn .3s ease;
}
@keyframes msgFadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}

.msg-avatar {
    width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: .78rem; font-weight: 700;
}

/* User messages */
.message-wrapper.user {
    align-self: flex-end;
    flex-direction: row-reverse;
}
.message-wrapper.user .msg-avatar {
    background: linear-gradient(135deg, var(--brand-dark), var(--violet));
    color: #fff;
}
.message-wrapper.user .bubble {
    background: linear-gradient(135deg, var(--brand) 0%, var(--violet) 100%);
    color: #fff;
    border-bottom-right-radius: 4px;
    box-shadow: 0 4px 14px rgba(79,70,229,.25);
}

/* Bot messages */
.message-wrapper.bot {
    align-self: flex-start;
}
.message-wrapper.bot .msg-avatar {
    background: linear-gradient(135deg, var(--brand-dark), var(--brand));
    color: #fff;
}
.message-wrapper.bot .bubble {
    background: var(--card);
    color: var(--ink);
    border: 1px solid var(--border);
    border-bottom-left-radius: 4px;
    box-shadow: var(--shadow-md);
}

/* Bubble */
.bubble {
    padding: .75rem 1.1rem;
    border-radius: 18px;
    font-size: .88rem;
    line-height: 1.65;
    word-wrap: break-word;
    max-width: 100%;
}

/* ─── TYPING INDICATOR ──────────────────────────────────── */
.typing-indicator {
    display: flex; align-items: center; gap: .5rem;
    font-size: .78rem; color: var(--ink-soft);
    font-style: italic; margin-left: 44px;
}
.typing-dots { display: flex; gap: 3px; }
.typing-dots span {
    width: 6px; height: 6px; border-radius: 50%; background: var(--ink-soft);
    animation: typingBounce .9s ease-in-out infinite;
}
.typing-dots span:nth-child(2) { animation-delay: .15s; }
.typing-dots span:nth-child(3) { animation-delay: .3s; }
@keyframes typingBounce {
    0%,60%,100% { transform: translateY(0); }
    30%          { transform: translateY(-5px); }
}

/* ─── CHAT FOOTER ───────────────────────────────────────── */
.chat-footer {
    padding: 1rem 1.5rem;
    background: var(--card);
    border-top: 1px solid var(--border);
    flex-shrink: 0;
}
.input-row { display: flex; align-items: center; gap: .75rem; }
.input-custom {
    flex: 1;
    border: 1.5px solid var(--border); border-radius: var(--radius-pill);
    padding: .75rem 1.25rem; font-size: .9rem;
    background: var(--surface); color: var(--ink);
    font-family: 'Poppins', sans-serif; outline: none; transition: .2s;
}
.input-custom:focus {
    border-color: var(--brand);
    box-shadow: 0 0 0 3px var(--brand-glow);
    background: var(--card);
}
.input-custom::placeholder { color: var(--ink-soft); }
.btn-send-custom {
    width: 46px; height: 46px; border-radius: 50%; flex-shrink: 0;
    background: linear-gradient(135deg, var(--brand) 0%, var(--violet) 100%);
    color: #fff; border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: .9rem;
    box-shadow: var(--shadow-brand); transition: .2s;
}
.btn-send-custom:hover { transform: scale(1.08); box-shadow: 0 10px 24px rgba(79,70,229,.35); }
.btn-send-custom:active { transform: scale(.97); }
.footer-hint {
    text-align: center; font-size: .72rem; color: var(--ink-soft);
    margin-top: .5rem;
}

/* ─── RESPONSIVE ────────────────────────────────────────── */
@media(max-width:640px) {
    .chat-page { padding: 1rem .875rem 2rem; }
    .message-wrapper { max-width: 90%; }
    .chat-header { padding: .9rem 1.25rem; }
    #chatbox { padding: 1.1rem; }
}
</style>

<div class="chat-page">

    {{-- Tombol Kembali --}}
    <a href="{{ url('/dashboard') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
    </a>

    <div class="chat-card">

        {{-- ═══ HEADER ═══ --}}
        <div class="chat-header">
            <div class="chat-header-left">
                <div class="bot-avatar-header">
                    <img src="{{ asset('assets/img/robot.png') }}" alt="AI Assistant">
                </div>
                <div class="header-info">
                    <h5>Asisten AnalystHub</h5>
                    <div class="status-line">
                        <span class="status-dot"></span>
                        Online &amp; Siap Membantu
                    </div>
                </div>
            </div>
            <div class="header-badge">
                <i class="fas fa-robot" style="font-size:.65rem;"></i> AI Powered
            </div>
        </div>

        {{-- ═══ CHATBOX ═══ --}}
        <div id="chatbox">
            {{-- Pesan akan masuk di sini via JS --}}
        </div>

        {{-- ═══ FOOTER INPUT ═══ --}}
        <div class="chat-footer">
            <div class="input-row">
                <input type="text" id="userInput" class="input-custom"
                       placeholder="Ketik pertanyaanmu di sini..."
                       onkeypress="checkEnter(event)">
                <button class="btn-send-custom" onclick="sendMessage()" title="Kirim">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
            <div class="footer-hint">
                <i class="fas fa-lock" style="font-size:.65rem;margin-right:3px;"></i>
                Percakapan tersimpan otomatis · Tekan Enter untuk kirim
            </div>
        </div>

    </div>
</div>

{{-- ═══ SCRIPT — TIDAK DIUBAH ═══ --}}
<script>
    const chatBox = document.getElementById('chatbox');
    const userInput = document.getElementById('userInput');

    // --- 1. LOAD HISTORY ---
    window.onload = async function() {
        try {
            // MENGGUNAKAN ROUTE LARAVEL
            const response = await fetch("{{ route('chat.history') }}");
            const history = await response.json();
            
            if (history.length === 0) {
                addMessage("Halo! Saya Asisten AI AnalystHub. 🤖<br>Ada materi yang belum dipahami hari ini?", 'bot');
            } else {
                history.forEach(chat => {
                    addMessage(chat.message, chat.sender);
                });
            }
            scrollToBottom();
        } catch (error) {
            console.error("Error history", error);
            // Fallback jika error (misal database kosong/belum setup)
            addMessage("Halo! Saya Asisten AI AnalystHub. 🤖<br>Ada materi yang belum dipahami hari ini?", 'bot');
        }
    };

    // --- 2. SEND MESSAGE ---
    function checkEnter(event) { if (event.key === "Enter") sendMessage(); }

    async function sendMessage() {
        const text = userInput.value.trim();
        if (!text) return;

        // Tampilkan User Message
        addMessage(text, 'user');
        userInput.value = '';
        scrollToBottom();

        // Tampilkan Loading
        const loadingId = 'loading-' + Date.now();
        const loadingDiv = document.createElement('div');
        loadingDiv.id = loadingId;
        loadingDiv.className = 'typing-indicator';
        loadingDiv.innerHTML = '<div class="typing-dots"><span></span><span></span><span></span></div><span>Sedang mengetik...</span>';
        chatBox.appendChild(loadingDiv);
        scrollToBottom();

        try {
            // KIRIM KE API LARAVEL
            const response = await fetch("{{ route('chat.send') }}", { 
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    // WAJIB: CSRF TOKEN UNTUK KEAMANAN LARAVEL
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ message: text })
            });
            const data = await response.json();
            
            document.getElementById(loadingId).remove();
            
            if (data.reply) {
                addMessage(data.reply, 'bot');
            } else {
                addMessage("Maaf, sistem sedang sibuk.", 'bot');
            }
        } catch (error) {
            if(document.getElementById(loadingId)) document.getElementById(loadingId).remove();
            addMessage("Gagal terhubung ke server.", 'bot');
            console.error(error);
        }
        scrollToBottom();
    }

    // --- HELPER FUNCTIONS (Sama seperti sebelumnya) ---
    function addMessage(text, sender) {
        const wrapper = document.createElement('div');
        wrapper.classList.add('message-wrapper', sender);
        const iconClass = sender === 'user' ? 'fa-user' : 'fa-robot';
        
        let formattedText = text.replace(/\n/g, '<br>');
        formattedText = formattedText.replace(/\*\*(.*?)\*\*/g, '<b>$1</b>');

        wrapper.innerHTML = `
            <div class="msg-avatar">
                <i class="fas ${iconClass}"></i>
            </div>
            <div class="bubble">
                ${formattedText}
            </div>
        `;
        chatBox.appendChild(wrapper);
    }

    function scrollToBottom() { 
        chatBox.scrollTop = chatBox.scrollHeight; 
    }
</script>

@endsection