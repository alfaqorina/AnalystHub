@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
<div class="container-fluid p-4">
    
    {{-- Header Section --}}
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark"><i class="fas fa-envelope-open-text text-primary me-2"></i>Hubungi Kami</h2>
        <p class="lead text-muted">Punya pertanyaan seputar materi atau kendala teknis? Kirim pesan kepada kami.</p>
    </div>

    <div class="row justify-content-center">
        
        {{-- KOLOM KIRI: INFO KONTAK --}}
        <div class="col-md-5 mb-4">
            <div class="card h-100 shadow-sm border-0 bg-primary text-white hover-scale">
                <div class="card-body p-4">
                    <h4 class="mb-4 fw-bold"><i class="fas fa-info-circle"></i> Informasi Kontak</h4>
                    
                    <div class="mb-4">
                        <h6 class="fw-bold text-white-50 small text-uppercase">Alamat Sekolah</h6>
                        <p class="mb-0">SMKN 1 Sarirejo<br>
                        Dampit, Gempoltukmloko, Kec. Sarirejo,<br>
                        Kabupaten Lamongan, Jawa Timur 62285</p>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-white-50 small text-uppercase">Email</h6>
                        <p class="mb-0">
                            <i class="fas fa-envelope me-2"></i> esemkasar@yahoo.co.id<br>
                            <i class="fas fa-envelope me-2"></i> admin@analysthub.id
                        </p>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-white-50 small text-uppercase">Telepon</h6>
                        <p class="mb-0"><i class="fas fa-phone me-2"></i> (0296) 123456</p>
                    </div>

                    <div class="mt-5 pt-3 border-top border-white-50">
                        <small><i class="far fa-clock me-1"></i> Jam Operasional Admin:<br>Senin - Jumat, 07.00 - 15.00 WIB</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: FORMULIR --}}
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="mb-4 fw-bold text-dark">Kirim Pesan</h4>
                    
                    {{-- Alert Sukses (Flash Message) --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Form Start --}}
                    <form method="POST" action="{{ route('kontak.store') }}">
                        @csrf {{-- Token Keamanan Wajib Laravel --}}

                        {{-- Nama --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" 
                                       class="form-control border-start-0 ps-0 @error('name') is-invalid @enderror" 
                                       name="name" 
                                       value="{{ Auth::check() ? Auth::user()->name : old('name') }}" 
                                       required 
                                       placeholder="Nama Anda">
                            </div>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-at text-muted"></i></span>
                                <input type="email" 
                                       class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" 
                                       name="email" 
                                       value="{{ Auth::check() ? Auth::user()->email : old('email') }}" 
                                       required 
                                       placeholder="email@contoh.com">
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- Pesan --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Pesan / Pertanyaan</label>
                            <textarea class="form-control @error('message') is-invalid @enderror" 
                                      name="message" 
                                      rows="5" 
                                      required 
                                      placeholder="Tuliskan kendala atau pertanyaan Anda di sini...">{{ old('message') }}</textarea>
                            @error('message')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- Tombol Submit --}}
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg hover-lift">
                                <i class="fas fa-paper-plane me-2"></i> Kirim Pesan
                            </button>
                        </div>
                    </form>
                    {{-- Form End --}}

                </div>
            </div>
        </div>

    </div>
</div>

{{-- Custom CSS untuk halaman ini --}}
<style>
    .hover-lift {
        transition: transform 0.2s;
    }
    .hover-lift:hover {
        transform: translateY(-3px);
    }
    .input-group-text {
        background-color: #fff;
    }
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: none;
    }
    /* Agar ikon di input group terlihat menyatu */
    .form-control:focus + .input-group-text, 
    .form-control:focus ~ .input-group-text {
        border-color: #0d6efd; 
    }
</style>
@endsection