<div class="modal fade" id="quizModal{{ $quizId }}" tabindex="-1" aria-labelledby="quizModalLabel" aria-hidden="true" data-bs-backdrop="static" style="z-index: 9999;">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
        <div class="modal-header bg-primary text-white shadow-sm d-flex align-items-center justify-content-between px-4">
            <h5 class="modal-title fw-bold m-0">
                <i class="fas fa-edit me-2"></i> Lembar Kerja Kuis
            </h5>
            
            <div class="timer-wrapper bg-white text-dark px-4 py-2 rounded-pill shadow-sm d-flex align-items-center ms-auto me-4">
                <i class="fas fa-clock text-danger me-2"></i>
                <span class="fw-bold" id="timer-display-{{ $quizId }}">
                    {{-- Tampilan Awal --}}
                    @php
                        $menit = $durasiKuis ?? 60;
                        $jam = floor($menit / 60);
                        $sisaMenit = $menit % 60;
                        echo sprintf('%02d:%02d:00', $jam, $sisaMenit);
                    @endphp
                </span>
            </div>

            <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
            
            <div class="modal-body bg-light p-0 text-start">
                <form id="formKuis{{ $quizId }}" action="{{ route('quiz.submit') }}" method="POST">
                    @csrf
                    <input type="hidden" name="quiz_id" value="{{ $quizId }}">

                    <div class="container-fluid py-4">
                        <div class="row g-4 justify-content-center">
                            
                            <div class="col-lg-8">
                                @foreach($questions as $index => $q)
                                    <div class="card shadow-sm border-0 rounded-4 mb-4 question-step-{{ $quizId }}" 
                                         id="q-{{ $quizId }}-{{ $index + 1 }}" 
                                         style="{{ $index == 0 ? '' : 'display:none;' }}">
                                        
                                        <div class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
                                            <span class="badge bg-primary px-3 rounded-pill">Pertanyaan {{ $index + 1 }} dari {{ count($questions) }}</span>
                                            
                                            <div class="form-check form-switch">
                                                <input class="form-check-input shadow-none" type="checkbox" role="switch" 
                                                       id="ragu-{{ $quizId }}-{{ $index + 1 }}"
                                                       onchange="toggleRagu('{{ $quizId }}', {{ $index + 1 }})">
                                                <label class="form-check-label small fw-bold text-warning" for="ragu-{{ $quizId }}-{{ $index + 1 }}">Ragu-Ragu</label>
                                            </div>
                                        </div>

                                        <div class="card-body p-4 pt-0">
                                            @if($q->gambar)
                                                <div class="mb-4 bg-white p-2 rounded shadow-sm border text-center">
                                                    <small class="text-muted d-block mb-1"><i class="fas fa-search-plus"></i> Klik gambar untuk zoom</small>
                                                    <img src="{{ asset('storage/' . $q->gambar) }}" class="img-fluid rounded zoomable" style="max-height: 300px; cursor: zoom-in;">
                                                </div>
                                            @endif
                                            
                                            <h4 class="mb-4 text-dark fw-bold lh-base text-start">{{ $q->pertanyaan }}</h4>
                                            
                                            <div class="options-list">
                                                @if($q->tipe == 'pg')
                                                    @foreach(['a', 'b', 'c', 'd', 'e'] as $opt)
                                                        <div class="mb-3">
                                                            <input type="radio" class="btn-check" 
                                                                   name="jawaban[{{ $q->id_soal }}]" 
                                                                   id="opt-{{ $q->id_soal }}-{{ $opt }}" 
                                                                   value="{{ $opt }}"
                                                                   onchange="markNavDone('{{ $quizId }}', {{ $index + 1 }})">
                                                            <label class="btn btn-outline-primary text-start w-100 p-3 rounded-3 border d-flex align-items-center bg-white shadow-sm" 
                                                                   for="opt-{{ $q->id_soal }}-{{ $opt }}">
                                                                <span class="badge bg-light text-primary border me-3 text-uppercase">{{ $opt }}</span>
                                                                <span class="text-dark">{{ $q->{'opsi_'.$opt} }}</span>
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <textarea name="jawaban[{{ $q->id_soal }}]" class="form-control rounded-4 shadow-sm" rows="6" 
                                                              placeholder="Ketik jawaban lengkap Anda di sini..."
                                                              oninput="checkEssayInput(this, '{{ $quizId }}', {{ $index + 1 }})"></textarea>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="card-footer bg-white p-4 d-flex justify-content-between border-top-0">
                                            <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" 
                                                    onclick="moveStep('{{ $quizId }}', {{ $index }})" 
                                                    {{ $index == 0 ? 'disabled' : '' }}>
                                                <i class="fas fa-arrow-left me-2"></i> Sebelumnya
                                            </button>

                                            @if($index < count($questions) - 1)
                                                <button type="button" class="btn btn-primary px-5 rounded-pill shadow" 
                                                        onclick="moveStep('{{ $quizId }}', {{ $index + 2 }})">
                                                    Berikutnya <i class="fas fa-arrow-right ms-2"></i>
                                                </button>
                                            @else
                                                <button type="submit" onclick="stopTimerManually(); return true;" class="btn btn-success px-5 rounded-pill shadow fw-bold">
                                                    Kirim Semua Jawaban <i class="fas fa-paper-plane ms-2"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="col-lg-3">
                                <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px;">
                                    <div class="card-header bg-white fw-bold py-3 text-center border-0">Navigasi Soal</div>
                                    <div class="card-body p-3">
                                        <div class="row g-2">
                                            @foreach($questions as $index => $q)
                                                <div class="col-3">
                                                    <button type="button" 
                                                            id="navbtn-{{ $quizId }}-{{ $index + 1 }}"
                                                            class="btn btn-sm btn-outline-secondary w-100 py-2 btn-nav-{{ $quizId }} {{ $index == 0 ? 'active-nav' : '' }}" 
                                                            onclick="moveStep('{{ $quizId }}', {{ $index + 1 }})">
                                                        {{ $index + 1 }}
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/medium-zoom/dist/medium-zoom.min.js"></script>

<style>
    .active-nav { background-color: #4361ee !important; color: white !important; border-color: #4361ee !important; font-weight: bold; }
    .done-nav { background-color: #10b981 !important; color: white !important; border-color: #10b981 !important; }
    .ragu-nav { background-color: #f59e0b !important; color: white !important; border-color: #f59e0b !important; }
    .btn-check:checked + label { background-color: #eef2ff !important; border-color: #4361ee !important; border-width: 2px !important; }
    .text-start { text-align: left !important; }
    .medium-zoom-overlay { z-index: 10000 !important; }
    .medium-zoom-image--opened { z-index: 10001 !important; }
</style>

<script>
    // --- LOGIKA TIMER ---
    const menitSettingGuru = {{ $durasiKuis ?? 60 }}; 
    let detikTersisa = menitSettingGuru * 60;
    let mainInterval;
    let timerTelahBerjalan = false;

    document.addEventListener('DOMContentLoaded', function() {
        mediumZoom('.zoomable');
        
        const modalId = 'quizModal{{ $quizId }}';
        const modalEl = document.getElementById(modalId);
        
        // Timer baru akan jalan saat modal terbuka sempurna
        modalEl.addEventListener('shown.bs.modal', function () {
            if (!timerTelahBerjalan) {
                mulaiHitungMundur('{{ $quizId }}');
                timerTelahBerjalan = true;
            }
        });
    });

    function mulaiHitungMundur(quizId) {
        const display = document.getElementById(`timer-display-${quizId}`);
        
        mainInterval = setInterval(function () {
            let h = Math.floor(detikTersisa / 3600);
            let m = Math.floor((detikTersisa % 3600) / 60);
            let s = detikTersisa % 60;

            display.textContent = 
                String(h).padStart(2, '0') + ":" + 
                String(m).padStart(2, '0') + ":" + 
                String(s).padStart(2, '0');

            if (detikTersisa <= 0) {
                clearInterval(mainInterval);
                alert('Waktu habis! Jawaban Anda akan dikirim otomatis.');
                document.getElementById(`formKuis${quizId}`).submit();
            } else {
                detikTersisa--;
            }
        }, 1000);
    }

    function stopTimerManually() {
        clearInterval(mainInterval);
    }

    // --- FUNGSI NAVIGASI & STATUS ---
    function moveStep(quizId, targetStep) {
        document.querySelectorAll(`.question-step-${quizId}`).forEach(el => el.style.display = 'none');
        const nextSoal = document.getElementById(`q-${quizId}-${targetStep}`);
        if(nextSoal) nextSoal.style.display = 'block';
        
        document.querySelectorAll(`.btn-nav-${quizId}`).forEach(btn => btn.classList.remove('active-nav'));
        const navBtn = document.getElementById(`navbtn-${quizId}-${targetStep}`);
        if(navBtn) navBtn.classList.add('active-nav');
    }

    function markNavDone(quizId, stepNumber) {
        const btn = document.getElementById(`navbtn-${quizId}-${stepNumber}`);
        const checkboxRagu = document.getElementById(`ragu-${quizId}-${stepNumber}`);
        if (!checkboxRagu.checked) {
            btn.classList.add('done-nav');
            btn.classList.remove('ragu-nav');
        }
    }

    function toggleRagu(quizId, stepNumber) {
        const btn = document.getElementById(`navbtn-${quizId}-${stepNumber}`);
        const checkboxRagu = document.getElementById(`ragu-${quizId}-${stepNumber}`);
        if (checkboxRagu.checked) {
            btn.classList.add('ragu-nav');
            btn.classList.remove('done-nav');
        } else {
            btn.classList.remove('ragu-nav');
            const questionDiv = document.getElementById(`q-${quizId}-${stepNumber}`);
            const hasValue = questionDiv.querySelector('input:checked') || 
                             (questionDiv.querySelector('textarea') && questionDiv.querySelector('textarea').value.trim() !== "");
            if (hasValue) btn.classList.add('done-nav');
        }
    }

    function checkEssayInput(textarea, quizId, stepNumber) {
        if (textarea.value.trim().length > 0) {
            markNavDone(quizId, stepNumber);
        } else {
            document.getElementById(`navbtn-${quizId}-${stepNumber}`).classList.remove('done-nav');
        }
    }
</script>