@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            {{-- Tombol Kembali --}}
            <a href="{{ route('profil.index') }}" class="text-decoration-none text-muted mb-3 d-inline-block">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Profil
            </a>

            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h4 class="fw-bold text-primary"><i class="fas fa-user-edit me-2"></i>Edit Profil</h4>
                    <p class="text-muted small">Perbarui informasi akun Anda di sini.</p>
                </div>

                <div class="card-body p-4">
                    
                    {{-- Tampilkan Pesan Error Validasi --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form Update --}}
                    {{-- Pastikan enctype="multipart/form-data" ada agar bisa upload foto --}}
                    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf ('PUT')
                        
                        {{-- Bagian Foto Profil --}}
                        <div class="text-center mb-4">
                            <div class="position-relative d-inline-block">
                                {{-- Preview Foto (Jika ada foto di DB pakai itu, jika tidak pakai default) --}}
                                <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=0D8ABC&color=fff' }}" 
                                     alt="Foto Profil" 
                                     class="rounded-circle shadow-sm object-fit-cover" 
                                     style="width: 120px; height: 120px; border: 4px solid #f8f9fa;"
                                     id="preview-img">
                                
                                {{-- Tombol Upload Overlay --}}
                                <label for="avatar" class="position-absolute bottom-0 end-0 bg-white p-2 rounded-circle shadow border" style="cursor: pointer;">
                                    <i class="fas fa-camera text-primary"></i>
                                    <input type="file" name="avatar" id="avatar" class="d-none" onchange="previewImage(this)">
                                </label>
                            </div>
                            <div class="form-text mt-2">Format: JPG, PNG (Maks. 2MB)</div>
                        </div>

                        <div class="row g-3">
                            {{-- Nama Lengkap --}}
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="{{ old('name', auth()->user()->name) }}" required>
                            </div>

                            {{-- Email --}}
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Alamat Email</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="{{ old('email', auth()->user()->email) }}" required>
                            </div>

                            {{-- Bio / Instansi (Opsional - Pastikan kolom 'bio' atau 'instansi' ada di DB jika mau dipakai) --}}
                            {{-- Jika belum ada kolom ini di DB, Anda bisa menghapus bagian ini atau biarkan textnya 'Sekolah' tapi simpan ke kolom lain --}}
                            <div class="col-12">
                                <label for="bio" class="form-label fw-semibold">Bio / Sekolah / Instansi</label>
                                <textarea class="form-control" id="bio" name="bio" rows="3" 
                                          placeholder="Tuliskan sedikit tentang diri Anda...">{{ old('bio', auth()->user()->bio ?? '') }}</textarea>
                            </div>

                            {{-- Password Baru (Opsional) --}}
                            <div class="col-12 mt-4">
                                <hr class="text-muted">
                                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-lock me-1"></i> Ganti Password (Opsional)</h6>
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold">Password Baru</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengganti">
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                            <a href="{{ route('profil.index') }}" class="btn btn-light me-2">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script Sederhana untuk Preview Gambar sebelum Upload --}}
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('preview-img').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection