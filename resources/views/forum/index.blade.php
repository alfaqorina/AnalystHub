@extends('layouts.app') 

@section('content')

{{-- STYLE TETAP SAMA --}}
<style>
    body { background-color: #f0f2f5; color: #333; }
    .pop-card {
        background: #fff; border: none; border-radius: 15px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden; margin-bottom: 25px;
    }
    .pop-card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    .pop-header {
        background: #fff; padding: 15px 20px; border-bottom: 1px solid #f0f0f0;
        display: flex; align-items: center; justify-content: space-between;
    }
    .avatar-pop {
        width: 45px; height: 45px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-weight: bold; font-size: 1.1rem;
        box-shadow: 0 3px 5px rgba(0,0,0,0.2);
    }
    .badge-role {
        font-size: 0.7rem; padding: 4px 8px; border-radius: 20px;
        text-transform: uppercase; letter-spacing: 0.5px;
    }
    .badge-guru { background: #e7f1ff; color: #0d6efd; border: 1px solid #0d6efd; }
    .badge-siswa { background: #f8f9fa; color: #6c757d; border: 1px solid #6c757d; }
    .pop-body { padding: 20px; }
    .post-title { font-weight: 700; color: #2c3e50; font-size: 1.2rem; }
    .post-content { color: #555; line-height: 1.6; }
    .reply-container { background: #f8f9fa; padding: 15px 20px; border-top: 1px solid #eee; }
    .reply-item {
        background: #fff; border-radius: 10px; padding: 10px 15px; margin-bottom: 10px;
        border-left: 4px solid #ddd; box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .reply-item.guru { border-left-color: #0d6efd; }
    .form-pop {
        border-radius: 10px; border: 1px solid #ddd; background: #f9f9f9; padding: 12px;
    }
    .form-pop:focus { background: #fff; border-color: #4e73df; box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.1); }
</style>

@php
    function getInitials($name) {
        $words = explode(" ", $name);
        $acronym = "";
        foreach ($words as $w) { $acronym .= mb_substr($w, 0, 1); }
        return strtoupper(substr($acronym, 0, 2));
    }
    function getAvatarColor($role) {
        return (strtolower($role) == 'guru' || strtolower($role) == 'admin') ? '#4e73df' : '#1cc88a';
    }
@endphp

<div class="container py-4" style="max-width: 900px;">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark m-0"><i class="fas fa-comments text-primary me-2"></i>Forum Diskusi</h3>
            <p class="text-muted small m-0 ms-1">Ruang kolaborasi interaktif.</p>
        </div>
        
        @auth
            {{-- KUNCI 1: Tombol hanya muncul untuk Guru/Admin --}}
            @if(in_array(Auth::user()->role, ['guru', 'admin']))
                <button class="btn btn-primary rounded-pill shadow-sm px-4 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#createPost">
                    <i class="fas fa-plus-circle me-2"></i>Buat Topik
                </button>
            @endif
        @endauth
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Form Create Post --}}
    @auth
        {{-- KUNCI 2: Form Create hanya dirender untuk Guru/Admin --}}
        @if(in_array(Auth::user()->role, ['guru', 'admin']))
            <div class="collapse mb-4 {{ $errors->any() ? 'show' : '' }}" id="createPost">
                <div class="pop-card p-4 border-top border-4 border-primary">
                    <h5 class="fw-bold mb-3"><i class="fas fa-pen-nib text-primary me-2"></i>Mulai Diskusi Baru</h5>
                    <form action="{{ route('forum.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="fw-bold small text-muted ms-1">Judul Topik</label>
                            <input type="text" class="form-control form-pop fw-bold" name="judul" required placeholder="Contoh: Diskusi Bab 1...">
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small text-muted ms-1">Isi Pesan</label>
                            <textarea class="form-control form-pop" name="isi" rows="3" required placeholder="Jelaskan pertanyaan atau ide Anda..."></textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow">
                                <i class="fas fa-paper-plane me-2"></i>Kirim
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @else
            {{-- Info untuk Siswa --}}
            <div class="alert alert-light border-0 shadow-sm rounded-4 mb-4">
                <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Kamu dapat ikut berdiskusi dengan memberikan tanggapan pada topik yang dibuat oleh Guru di bawah ini.</small>
            </div>
        @endif
    @else
        <div class="alert alert-warning rounded-3 mb-4"><i class="fas fa-lock me-2"></i>Silakan login untuk ikut berdiskusi.</div>
    @endauth

    {{-- List Posts --}}
    @forelse($posts as $post)
        @php 
            $userRole = $post->user->role ?? 'User'; 
            $userName = $post->user->nama_lengkap ?? 'Unknown'; 
            $tglBuat  = \Carbon\Carbon::parse($post->dibuat_pada);
        @endphp
        
        <div class="pop-card">
            <div class="pop-header">
                <div class="d-flex align-items-center">
                    <div class="avatar-pop me-3" style="background-color: {{ getAvatarColor($userRole) }};">
                        {{ getInitials($userName) }}
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h6 class="fw-bold m-0 text-dark">{{ $userName }}</h6>
                            <span class="badge-role {{ (strtolower($userRole) == 'guru' || strtolower($userRole) == 'admin') ? 'badge-guru' : 'badge-siswa' }}">
                                {{ $userRole }}
                            </span>
                        </div>
                        <small class="text-muted"><i class="far fa-clock me-1"></i> {{ $tglBuat->diffForHumans() }}</small>
                    </div>
                </div>

                @auth
                    @if(Auth::id() == $post->dibuat_oleh || in_array(Auth::user()->role, ['guru', 'admin']))
                        <form action="{{ route('forum.destroy', $post->id_forum) }}" method="POST" onsubmit="return confirm('Hapus topik ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-light btn-sm text-danger rounded-circle shadow-sm" style="width:35px; height:35px;">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    @endif
                @endauth
            </div>

            <div class="pop-body">
                <h5 class="post-title mb-2">{{ $post->judul }}</h5>
                <div class="post-content mb-0">
                    {!! nl2br(e($post->isi)) !!}
                </div>
            </div>

            <div class="reply-container">
                @if($post->komentar->count() > 0)
                    <h6 class="small fw-bold text-muted mb-3">
                        <i class="fas fa-reply-all me-1"></i> {{ $post->komentar->count() }} Tanggapan
                    </h6>
                    @foreach($post->komentar as $reply)
                        @php 
                            $repRole = $reply->user->role ?? 'User'; 
                            $repName = $reply->user->nama_lengkap ?? 'Unknown';
                            $repTgl  = \Carbon\Carbon::parse($reply->dibuat_pada);
                        @endphp
                        <div class="reply-item {{ (strtolower($repRole) == 'guru' || strtolower($repRole) == 'admin') ? 'guru' : '' }}">
                            <div class="d-flex justify-content-between mb-1">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-user-circle text-secondary"></i>
                                    <span class="fw-bold small">{{ $repName }}</span>
                                    @if(in_array(strtolower($repRole), ['guru', 'admin']))
                                        <i class="fas fa-check-circle text-primary small" title="Pengajar"></i>
                                    @endif
                                </div>
                                <small class="text-muted" style="font-size: 10px;">{{ $repTgl->diffForHumans() }}</small>
                            </div>
                            <div class="text-secondary small ps-4">
                                {!! nl2br(e($reply->isi)) !!}
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted small fst-italic mb-3">Belum ada tanggapan.</p>
                @endif

                @auth
                    <form action="{{ route('forum.reply', $post->id_forum) }}" method="POST" class="mt-3">
                        @csrf
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3">
                                <i class="fas fa-comment-dots text-muted"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 rounded-end-pill" name="isi" placeholder="Tulis komentar..." required style="background: white;">
                            <button class="btn btn-primary rounded-pill ms-2 px-3 shadow-sm" type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                @endauth
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-4x text-muted mb-3 opacity-50"></i>
            <h5 class="text-muted">Belum ada topik diskusi.</h5>
        </div>
    @endforelse

</div>
@endsection