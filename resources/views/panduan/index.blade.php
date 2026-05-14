@extends('layouts.app')

@section('content')
<style>
    .hover-effect {
        transition: 0.3s;
        border: none;
        border-radius: 12px;
        background: white;
    }
    
    .hover-effect:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; 
    }

    .icon-wrapper {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }
</style>

<div class="container my-5">
    {{-- Judul Halaman --}}
    <div class="text-center mb-5">
        <h2 class="fw-bold">
            <i class="fas fa-map-signs text-warning me-2"></i>
            {{ $pageTitle ?? 'Panduan Belajar' }}
        </h2>
        <p class="lead text-muted">Ikuti langkah-langkah berikut untuk menguasai Data Engineering melalui pemecahan masalah nyata (PBL).</p>
    </div>

    <div class="row g-4">
        {{-- CARD 1: Akun & Akses --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm hover-effect">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary text-white icon-wrapper me-3">
                            <i class="fas fa-user-check fa-lg"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-0">1. Akun & Akses</h5>
                    </div>
                    <p class="card-text text-muted">
                        Lengkapi profil Anda untuk mencatat progres belajar. Pastikan data diri sudah benar agar sistem dapat memberikan rekomendasi yang tepat.
                    </p>
                    <a href="{{ route('profil') }}" class="btn btn-outline-primary btn-sm stretched-link">Pengaturan Profil</a>
                </div>
            </div>
        </div>

        {{-- CARD 2: Eksplorasi Materi --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm hover-effect">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success text-white icon-wrapper me-3">
                            <i class="fas fa-lightbulb fa-lg"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-0">2. Eksplorasi Materi</h5>
                    </div>
                    <p class="card-text text-muted">
                        Pahami konsep dasar seperti <strong>Python, SQL,</strong> dan <strong>Arsitektur Data</strong> sebagai fondasi sebelum menyelesaikan kasus.
                    </p>
                    <a href="{{ route('materi.index') }}" class="btn btn-outline-success btn-sm stretched-link">Buka Materi</a>
                </div>
            </div>
        </div>

        {{-- CARD 3: Validasi Pemahaman --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm hover-effect">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-warning text-white icon-wrapper me-3">
                            <i class="fas fa-clipboard-check fa-lg"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-0">3. Validasi Pemahaman</h5>
                    </div>
                    <p class="card-text text-muted">
                        Uji sejauh mana pemahaman Anda melalui kuis interaktif dan evaluasi sebelum melangkah ke analisis masalah yang lebih kompleks.
                    </p>
                    <a href="{{ route('quiz.index') }}" class="btn btn-outline-warning btn-sm stretched-link">Mulai Kuis</a>
                </div>
            </div>
        </div>

        {{-- CARD 4: Pemecahan Masalah --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm hover-effect">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-info text-white icon-wrapper me-3">
                            <i class="fas fa-puzzle-piece fa-lg"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-0">4. Pemecahan Masalah</h5>
                    </div>
                    <p class="card-text text-muted">
                        Hadapi skenario masalah nyata. Analisis hambatan yang ada dan temukan solusi teknis yang paling efisien untuk menyelesaikannya.
                    </p>
                    <a href="{{ route('pbl.index') }}" class="btn btn-outline-info btn-sm stretched-link">Lihat Studi Kasus</a>
                </div>
            </div>
        </div>

        {{-- CARD 5: Ruang Kolaborasi --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm hover-effect">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-secondary text-white icon-wrapper me-3">
                            <i class="fas fa-users fa-lg"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-0">5. Ruang Kolaborasi</h5>
                    </div>
                    <p class="card-text text-muted">
                        Diskusikan hambatan teknis atau temuan menarik saat menganalisis kasus bersama rekan belajar dan instruktur di forum.
                    </p>
                    <a href="{{ route('forum.index') }}" class="btn btn-outline-secondary btn-sm stretched-link">Masuk Forum</a>
                </div>
            </div>
        </div>

        {{-- CARD 6: Bantuan Teknis --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm hover-effect bg-light border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-danger text-white icon-wrapper me-3">
                            <i class="fas fa-headset fa-lg"></i>
                        </div>
                        <h5 class="card-title fw-bold mb-0">6. Bantuan Teknis</h5>
                    </div>
                    <ul class="text-muted small mb-0 ps-3">
                        <li>Gunakan compiler internal untuk menguji kode.</li>
                        <li>Gunakan AI Chat untuk membantu membedah logika masalah yang sulit.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Info Alert PBL --}}
    <div class="alert alert-info mt-5 shadow-sm border-0">
        <div class="d-flex align-items-start">
            <div class="me-3 mt-1">
                <i class="fas fa-info-circle fa-2x"></i>
            </div>
            <div>
                <h5 class="alert-heading fw-bold">Konsep Belajar PBL</h5>
                <p class="mb-0">
                    Dalam <strong>Problem-Based Learning (PBL)</strong>, fokus utama Anda adalah proses berpikir kritis untuk memecahkan sebuah tantangan teknis. Anda tidak hanya membuat sesuatu, tetapi belajar memahami <em>mengapa</em> dan <em>bagaimana</em> sebuah solusi data diimplementasikan untuk menjawab sebuah permasalahan.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection