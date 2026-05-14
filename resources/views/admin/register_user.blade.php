@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru')

@section('content')
<div class="container-fluid py-4">
    
    {{-- Tombol Kembali & Breadcrumb --}}
    <div class="mb-4 d-flex align-items-center">
        <a href="{{ route('admin.kelola_user') }}" class="btn btn-white btn-sm shadow-sm border me-3">
            <i class="fas fa-arrow-left text-primary"></i>
        </a>
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.kelola_user') }}">Manajemen User</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tambah Pengguna</li>
                </ol>
            </nav>
            <h4 class="fw-bold mb-0">Registrasi Akun</h4>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 overflow-hidden">
                {{-- Dekorasi Atas --}}
                <div style="height: 5px; background: linear-gradient(90deg, #4e73df 0%, #224abe 100%);"></div>
                
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="bg-soft-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background-color: #eef2ff;">
                            <i class="fas fa-user-plus fa-lg text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Buat Akun Baru</h5>
                        <p class="text-muted small">Silakan lengkapi formulir di bawah ini untuk mendaftarkan pengguna baru ke sistem.</p>
                    </div>
                    {{-- Alert Validasi Error --}}
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle me-3"></i>
                                <div>
                                    <strong>Pendaftaran Gagal!</strong>
                                    <ul class="mb-0 small">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Opsional: Jika ingin menggunakan SweetAlert untuk error email duplikat saja --}}
                    @error('email')
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Email Sudah Ada',
                            text: '{{ $message }}',
                            confirmButtonColor: '#4e73df'
                        });
                    </script>
                    @enderror
                    <form action="{{ route('admin.store_user') }}" method="POST">
                        @csrf
                        
                        {{-- Nama Lengkap --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-uppercase tracking-wider text-muted">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-id-card text-muted"></i></span>
                                <input type="text" name="nama_lengkap" class="form-control bg-light border-start-0 @error('nama_lengkap') is-invalid @enderror" value="{{ old('nama_lengkap') }}" placeholder="Contoh: Ahmad Subardjo" required>
                            </div>
                            @error('nama_lengkap') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            {{-- Role --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold small text-uppercase tracking-wider text-muted">Role Akses</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-user-shield text-muted"></i></span>
                                    <select name="role" class="form-select bg-light border-start-0 @error('role') is-invalid @enderror" required>
                                        <option value="" selected disabled>Pilih Role</option>
                                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                                        <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                                    </select>
                                </div>
                                @error('role') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            
                            {{-- Kelas --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold small text-uppercase tracking-wider text-muted">Kelas <small class="text-lowercase text-muted">(opsional)</small></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-graduation-cap text-muted"></i></span>
                                    <input type="text" name="kelas" class="form-control bg-light border-start-0" value="{{ old('kelas') }}" placeholder="Contoh: X-RPL 1">
                                </div>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-uppercase tracking-wider text-muted">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control bg-light border-start-0 @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="alamat@email.com" required>
                            </div>
                            @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            {{-- Password --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold small text-uppercase tracking-wider text-muted">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control bg-light border-start-0 @error('password') is-invalid @enderror" placeholder="min 6 karakter" required>
                                </div>
                                @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            
                            {{-- Konfirmasi Password --}}
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold small text-uppercase tracking-wider text-muted">Ulangi Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-check-double text-muted"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control bg-light border-start-0" placeholder="Ketik ulang password" required>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="mt-2 d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('admin.kelola_user') }}" class="btn btn-light px-4 fw-semibold text-muted">Batal</a>
                            <button type="submit" class="btn btn-primary px-5 fw-bold shadow-sm">
                                <i class="fas fa-save me-2"></i>Daftarkan Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <p class="text-center text-muted small mt-4">Pastikan data yang dimasukkan sudah valid sesuai dengan identitas pengguna.</p>
        </div>
    </div>
</div>

<style>
    /* Custom Modern Style */
    .form-control:focus, .form-select:focus {
        background-color: #fff !important;
        border-color: #4e73df;
        box-shadow: none;
    }
    .input-group-text {
        color: #6e707e;
    }
    .bg-soft-primary {
        transition: transform 0.3s ease;
    }
    .card:hover .bg-soft-primary {
        transform: scale(1.1);
    }
</style>
@endsection