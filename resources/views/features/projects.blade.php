@extends('layouts.app')
@section('title', 'Proyek Siswa')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between mb-4">
        <h2><i class="fas fa-laptop-code me-2"></i>Project Data</h2>
        @if(auth()->user()->role == 'guru')
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProjectModal">
            <i class="fas fa-plus"></i> Project Baru
        </button>
        @endif
    </div>

    <div class="row">
        @forelse($projects as $p)
        <div class="col-md-4 mb-4">
            <div class="card border-top border-4 border-{{ $p->color }} shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <span class="badge bg-{{ $p->color }}">{{ $p->level }}</span>
                    </div>
                    <h5 class="mt-2 fw-bold">{{ $p->title }}</h5>
                    <p class="text-muted small">{{ Str::limit($p->description, 100) }}</p>
                    
                    {{-- Tools Icons --}}
                    <div class="mb-3">
                        @foreach(explode(',', $p->tools) as $tool)
                            @if(trim($tool) != '')
                            <span class="badge bg-light text-dark border me-1">{{ $tool }}</span>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="card-footer bg-white">
                    @if($p->dataset_link)
                        <a href="{{ $p->dataset_link }}" class="btn btn-sm btn-outline-dark w-100 mb-1"><i class="fas fa-database"></i> Dataset</a>
                    @endif
                    @if($p->colab_link)
                        <a href="{{ $p->colab_link }}" class="btn btn-sm btn-warning w-100" target="_blank"><i class="fab fa-google"></i> Google Colab</a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">Belum ada project tersedia.</div>
        @endforelse
    </div>

    {{-- Modal Add Project --}}
    <div class="modal fade" id="addProjectModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('projects.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header"><h5 class="modal-title">Tambah Project</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Judul</label><input type="text" name="title" class="form-control" required></div>
                            <div class="col-md-6 mb-3">
                                <label>Level</label>
                                <select name="level" class="form-select">
                                    <option>Pemula</option><option>Menengah</option><option>Mahir</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3"><label>Deskripsi</label><textarea name="description" class="form-control" rows="2" required></textarea></div>
                            <div class="col-md-6 mb-3"><label>Link Dataset</label><input type="text" name="dataset_link" class="form-control"></div>
                            <div class="col-md-6 mb-3"><label>Link Colab</label><input type="text" name="colab_link" class="form-control"></div>
                            
                            <div class="col-12 mb-3">
                                <label>Tools:</label><br>
                                <input type="checkbox" name="tools[]" value="Python"> Python
                                <input type="checkbox" name="tools[]" value="Pandas" class="ms-2"> Pandas
                                <input type="checkbox" name="tools[]" value="Matplotlib" class="ms-2"> Matplotlib
                            </div>
                            <input type="hidden" name="color" value="primary">
                        </div>
                    </div>
                    <div class="modal-footer"><button type=\"submit\" class=\"btn btn-primary\">Simpan</button></div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection