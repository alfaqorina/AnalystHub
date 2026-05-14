@extends('layouts.app')
@section('title', 'Materi Pembelajaran')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-book me-2"></i>Materi Pembelajaran</h2>
        @if(auth()->user()->role == 'guru')
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i>Tambah Materi
        </button>
        @endif
    </div>

    {{-- Alert Sukses --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        @forelse($materials as $m)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <span class="badge bg-info mb-2">{{ $m->topic }}</span>
                    <h5 class="card-title fw-bold">{{ $m->title }}</h5>
                    <p class="text-muted small">{{ Str::limit($m->description, 80) }}</p>
                    
                    @if($m->type == 'file')
                        <a href="{{ asset('storage/' . $m->content_path) }}" target="_blank" class="btn btn-outline-primary w-100 btn-sm">
                            <i class="fas fa-file-pdf me-2"></i>Buka PDF
                        </a>
                    @else
                        <a href="{{ $m->content_path }}" target="_blank" class="btn btn-outline-success w-100 btn-sm">
                            <i class="fas fa-link me-2"></i>Buka Link
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted">Belum ada materi.</div>
        @endforelse
    </div>

    {{-- Modal Tambah (Hanya untuk Guru) --}}
    @if(auth()->user()->role == 'guru')
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('materi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Materi Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3"><label>Judul</label><input type="text" name="title" class="form-control" required></div>
                        <div class="mb-3"><label>Deskripsi</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                        <div class="mb-3"><label>Topik</label><input type="text" name="topic" class="form-control" required></div>
                        <div class="mb-3">
                            <label>Tipe</label>
                            <select name="type" class="form-select" id="typeSelect">
                                <option value="file">File PDF</option>
                                <option value="link">Link URL</option>
                            </select>
                        </div>
                        <div class="mb-3" id="fileInput">
                            <label>Upload PDF</label><input type="file" name="file_pdf" class="form-control">
                        </div>
                        <div class="mb-3 d-none" id="linkInput">
                            <label>Link URL</label><input type="url" name="link_url" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('typeSelect').addEventListener('change', function() {
            if(this.value === 'file') {
                document.getElementById('fileInput').classList.remove('d-none');
                document.getElementById('linkInput').classList.add('d-none');
            } else {
                document.getElementById('fileInput').classList.add('d-none');
                document.getElementById('linkInput').classList.remove('d-none');
            }
        });
    </script>
    @endif
</div>
@endsection