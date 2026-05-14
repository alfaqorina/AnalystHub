@extends('layouts.app')

@section('title', 'Profil & Akun')

@section('content')
<div class="container my-5">
    <h2 class="mb-4 text-center fw-bold text-dark">Profil Pengguna</h2>

    {{-- Notifikasi Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row justify-content-center">
        
        {{-- LOGIKA: GUEST (BELUM LOGIN) --}}
        @guest
        <div class="col-lg-5 col-md-8">
            <div class="card mt-2 shadow-lg border-0">
                <div class="card-body p-4">
                    
                    {{-- FORM LOGIN --}}
                    <h4 class="text-center mb-4 fw-bold">Masuk Akun</h4>
                    <form method="POST" action="{{ route('auth.login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required placeholder="Contoh: guru@smkn1.sch.id">
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Masuk</button>
                    </form>
                    
                    <hr class="my-5">
                    
                    {{-- FORM REGISTER --}}
                    <h5 class="text-center mb-3 fw-bold">Belum punya akun? Daftar</h5>
                    <form method="POST" action="{{ route('auth.register') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            {{-- PERBAIKAN: name disesuaikan menjadi nama_lengkap agar konsisten --}}
                            <input type="text" name="nama_lengkap" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required minlength="6">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select class="form-select" name="role">
                                <option value="siswa">Siswa</option>
                                <option value="guru">Guru (Butuh Verifikasi Admin)</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100 fw-bold">Daftar Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
        @endguest

        {{-- LOGIKA: AUTH (SUDAH LOGIN) --}}
        @auth
        <div class="col-md-8">
            
            {{-- Form Edit Profil --}}
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-user-edit me-2"></i>Edit Informasi Profil</h5>
                </div>
                <div class="card-body">
                    {{-- PERBAIKAN: Pastikan route ini ada di web.php --}}
                    <form method="POST" action="{{ route('auth.updateprofil') }}">
                        @csrf
                        @method('PUT') {{-- PERBAIKAN PENTING: Menambahkan Method PUT --}}

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small text-uppercase fw-bold">Nama Lengkap</label>
                                {{-- PERBAIKAN: Mengubah Auth::user()->name menjadi Auth::user()->nama_lengkap --}}
                                <input type="text" class="form-control" name="nama_lengkap" value="{{ Auth::user()->nama_lengkap }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small text-uppercase fw-bold">Email</label>
                                <input type="email" class="form-control" name="email" value="{{ Auth::user()->email }}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small text-uppercase fw-bold">Role Sistem</label>
                                <input type="text" class="form-control bg-light" value="{{ ucfirst(Auth::user()->role) }}" readonly>
                            </div>
                            {{-- Opsi ganti password bisa ditambahkan di sini jika perlu --}}
                             <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small text-uppercase fw-bold">Password Baru (Opsional)</label>
                                <input type="password" class="form-control" name="password" placeholder="Isi jika ingin ganti password">
                            </div>
                        </div>
                        <div class="mt-4 d-flex justify-content-end align-items-center gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-1"></i> Update Profil
                        </button>

                        {{-- Tombol Logout --}}
                        <a href="{{ route('auth.logout') }}" 
                        class="btn btn-outline-danger" 
                        onclick="return confirm('Apakah Anda yakin ingin keluar?');">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </a>
                    </div>
                    </form>
                </div>
            </div>

            {{-- Riwayat Skor --}}
            {{-- PERBAIKAN: Menambahkan pengecekan isset untuk menghindari error jika $scores tidak dikirim dari controller --}}
            @if(isset($scores) && $scores->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold text-success"><i class="fas fa-history me-2"></i>Riwayat Skor Kuis</h5>
                        @if(isset($averageScore))
                            <span class="badge bg-primary">Rata-rata: {{ round($averageScore, 1) }}%</span>
                        @endif
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @foreach ($scores as $score)
                                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <div>
                                        <span class="fw-bold text-dark">{{ ucfirst(str_replace('-', ' ', $score->topic)) }}</span>
                                        <br>
                                        <small class="text-muted">{{ $score->created_at->format('d M Y, H:i') }} WIB</small>
                                    </div>
                                    <span class="badge rounded-pill {{ $score->score == 100 ? 'bg-success' : ($score->score >= 70 ? 'bg-warning' : 'bg-danger') }}">
                                        {{ $score->score }} / 100
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @else
                <div class="alert alert-info shadow-sm border-0 d-flex align-items-center">
                    <i class="fas fa-info-circle fa-2x me-3"></i>
                    <div>
                        <strong>Belum ada riwayat kuis.</strong><br>
                        Silakan mulai belajar dan kerjakan kuis untuk melihat progres Anda di sini.
                    </div>
                </div>
            @endif
        </div>

        {{-- Panel Kanan: Welcome --}}
        <div class="col-md-4">
            <div class="card text-center border-0 shadow-sm h-100">
                <div class="card-body py-5">
                    <div class="mb-4">
                        <div class="d-inline-block p-4 rounded-circle bg-primary bg-opacity-10 position-relative">
                            <i class="fas fa-user fa-3x text-primary"></i>
                            <span class="position-absolute top-0 start-100 translate-middle p-2 bg-success border border-light rounded-circle"></span>
                        </div>
                    </div>
                    <h5 class="fw-bold text-muted mb-1">Selamat Datang,</h5>
                    {{-- Pastikan kolom database Anda 'nama_lengkap' --}}
                    <h3 class="text-primary fw-bold mb-3">{{ Auth::user()->nama_lengkap }}!</h3>
                    
                    <div class="mb-4">
                        <span class="badge bg-info text-dark px-3 py-2 rounded-pill">
                            <i class="fas fa-id-badge me-1"></i> Role: {{ ucfirst(Auth::user()->role) }}
                        </span>
                    </div>
                    
                    <p class="text-muted small px-3">
                        Gunakan menu navigasi untuk mengakses materi <strong>Analisis Data</strong> atau kerjakan <strong>Studi Kasus PBL</strong>.
                    </p>
                </div>
            </div>
        </div>
        @endauth

    </div>
</div>

<style>
    /* Tambahan CSS Khusus */
    body {
        background-color: #f4f6f9;
    }
    .form-control:focus, .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
    }
    .card {
        transition: transform 0.2s;
    }
    .card:hover {
        border-color: #e0e0e0;
    }
</style>
@endsection