// assets/js/chatbot.js

// 1. Tangkap Elemen
const chatBox = document.getElementById('chatbox');
const userInput = document.getElementById('userInput');

// 2. Fungsi agar bisa tekan Enter
function checkEnter(event) {
    if (event.key === "Enter") {
        sendMessage();
    }
}

// 3. Fungsi Utama Kirim Pesan
async function sendMessage() {
    const text = userInput.value.trim();

    // Validasi: Jangan kirim kalau kosong
    if (!text) return;

    // A. Tampilkan Pesan User di Layar
    addMessage(text, 'user');
    userInput.value = ''; // Kosongkan input
    scrollToBottom();

    // B. Tampilkan Indikator Loading
    const loadingId = 'loading-' + Date.now();
    const loadingDiv = document.createElement('div');
    loadingDiv.className = 'typing';
    loadingDiv.id = loadingId;
    loadingDiv.innerText = 'Sedang mengetik...';
    chatBox.appendChild(loadingDiv);
    scrollToBottom();

    try {
        // C. Kirim ke Backend (api_chat.php)
        // Pastikan path 'api_chat.php' sesuai dengan lokasi file kamu
        // Jika file js ini ada di assets/js, mungkin perlu naik folder: '../../api_chat.php'
        // Tapi jika dipanggil dari file php utama, cukup 'api_chat.php' atau '/api_chat.php'
        
        const response = await fetch('api_chat.php', { 
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ message: text })
        });

        const data = await response.json();

        // D. Hapus Loading & Tampilkan Jawaban Bot
        document.getElementById(loadingId).remove();
        
        if (data.reply) {
            addMessage(data.reply, 'bot');
        } else {
            addMessage("Maaf, terjadi kesalahan format data.", 'bot');
        }

    } catch (error) {
        // Error Handling
        if(document.getElementById(loadingId)) document.getElementById(loadingId).remove();
        console.error('Error:', error);
        addMessage("Maaf, server sedang sibuk atau koneksi terputus.", 'bot');
    }
    
    scrollToBottom();
}

// 4. Helper: Menambah Bubble Chat ke HTML
function addMessage(text, sender) {
    const div = document.createElement('div');
    div.classList.add('message', sender);
    
    // Mengubah baris baru (\n) menjadi <br> agar rapi
    div.innerHTML = text.replace(/\n/g, '<br>');
    
    chatBox.appendChild(div);
}

// 5. Helper: Auto Scroll ke Bawah
function scrollToBottom() {
    chatBox.scrollTop = chatBox.scrollHeight;
}