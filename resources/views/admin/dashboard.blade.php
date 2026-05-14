@extends('layouts.app') {{-- Sesuaikan dengan nama layout utama Anda --}}

@section('title', 'Dashboard Admin')

@section('content')

{{-- STYLE KHUSUS DASHBOARD --}}
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    /* Pastikan font dimuat, jika layout utama belum memuatnya */
    .dashboard-container h1, .dashboard-container h2, .dashboard-container h6, .dashboard-container span {
        font-family: 'Poppins', sans-serif !important;
    }

    /* Kartu Statistik */
    .stat-card {
        border: none;
        border-radius: 15px;
        transition: transform 0.3s;
        overflow: hidden;
    }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.8;
    }

    /* Tabel */
    .table-custom th {
        background-color: #f8f9fa;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    .avatar-circle {
        width: 40px; height: 40px;
        background-color: #e9ecef;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: bold; color: #495057;
    }
    
    .card-hover:hover {
        background-color: #f8f9fa;
        cursor: pointer;
        transition: 0.2s;
    }
</style>

<div class="container my-5 dashboard-container">
    
    {{-- HEADER DASHBOARD --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">
                <i class="fas fa-tachometer-alt text-primary me-2"></i>Dashboard Admin
            </h2>
            <p class="text-muted">
                Selamat datang, <strong>{{ auth()->user()->nama_lengkap }}</strong>! Berikut ringkasan sistem.
            </p>
        </div>
        <div class="text-end">
            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                <i class="far fa-calendar-alt me-1"></i> {{ now()->format('d F Y') }}
            </span>
        </div>
    </div>

    {{-- KARTU STATISTIK --}}
    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100 bg-primary text-white">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase small fw-bold mb-1">Total Pengguna</h6>
                        <h2 class="fw-bold mb-0">{{ $totalUsers }}</h2>
                    </div>
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100 bg-success text-white">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase small fw-bold mb-1">Total Guru</h6>
                        <h2 class="fw-bold mb-0">{{ $totalGuru }}</h2>
                    </div>
                    <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100 bg-info text-white">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase small fw-bold mb-1">Total Siswa</h6>
                        <h2 class="fw-bold mb-0">{{ $totalSiswa }}</h2>
                    </div>
                    <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100 bg-warning text-dark">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-dark-50 text-uppercase small fw-bold mb-1">Kuis & Evaluasi</h6>
                        <h2 class="fw-bold mb-0">{{ $totalKuis }}</h2>
                    </div>
                    <div class="stat-icon text-dark"><i class="fas fa-file-alt"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        
        {{-- TABEL PENDAFTAR TERBARU --}}
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-user-clock me-2 text-primary"></i>Pendaftar Terbaru</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Nama Lengkap</th>
                                <th>Role</th>
                                <th>Email</th>
                                <th>Tanggal Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestUsers as $u)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3">
                                            {{ strtoupper(substr($u->nama_lengkap, 0, 1)) }}
                                        </div>
                                        <span class="fw-bold">{{ $u->nama_lengkap }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($u->role == 'admin')
                                        <span class="badge bg-danger rounded-pill">Admin</span>
                                    @elseif($u->role == 'guru')
                                        <span class="badge bg-success rounded-pill">Guru</span>
                                    @else
                                        <span class="badge bg-info rounded-pill">Siswa</span>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $u->email }}</td>
                                <td class="text-muted small">
                                    {{ \Carbon\Carbon::parse($u->dibuat_pada)->format('d M Y') }}
                                </td>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">Belum ada data user.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white text-center py-3 border-top-0">
                    <a href="{{ route('admin.kelola_user') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">Lihat Semua User</a>
                </div>
            </div>
        </div>

        {{-- SIDEBAR AKSI CEPAT --}}
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-rocket me-2 text-primary"></i>Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        {{-- Ganti href dengan route() Laravel --}}
                        <a href="{{ route('quiz.index') }}" class="btn btn-outline-primary text-start p-3 shadow-sm card-hover">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded p-2 me-3"><i class="fas fa-plus"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-0">Buat Kuis Baru</h6>
                                    <small class="text-muted">Tambah soal evaluasi</small>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('forum.index') }}" class="btn btn-outline-info text-start p-3 shadow-sm card-hover">
                            <div class="d-flex align-items-center">
                                <div class="bg-info text-white rounded p-2 me-3"><i class="fas fa-comments"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">Pantau Forum</h6>
                                    <small class="text-muted">Cek diskusi siswa</small>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('admin.kelola_user') }}" class="btn btn-outline-success text-start p-3 shadow-sm card-hover">
                            <div class="d-flex align-items-center">
                                <div class="bg-success text-white rounded p-2 me-3"><i class="fas fa-user-plus"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">Kelola User</h6>
                                    <small class="text-muted">Edit atau hapus user</small>
                                </div>
                            </div>
                        </a>
                        
                        <a href="{{ route('pbl.index') }}" class="btn btn-outline-warning text-start p-3 shadow-sm card-hover">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning text-white rounded p-2 me-3"><i class="fas fa-project-diagram"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">Lihat Progress PBL</h6>
                                    <small class="text-muted">Cek sintaks PBL</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection