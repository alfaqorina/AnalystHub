@extends('layouts.app')
@section('title', 'Kelompok Siswa')

@section('content')
<div class="container py-4">
    <h2><i class="fas fa-users me-2"></i>Daftar Kelompok</h2>
    
    <div class="card mt-4">
        <div class="card-header bg-white d-flex justify-content-between">
            <h5 class="mb-0">Kelompok Terbentuk</h5>
            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createGroupModal">Buat Kelompok</button>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Nama Kelompok</th>
                        <th>Data Collector</th>
                        <th>Data Cleaner</th>
                        <th>Data Analyst</th>
                        <th>Visualizer</th>
                        <th>Reporter</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($groups as $g)
                    <tr>
                        <td>{{ $g->name }}</td>
                        {{-- Kita ambil nama user berdasarkan relasi yg dibuat di Model --}}
                        {{-- Jika error, pastikan di Model Group ada fungsi pm(), collector() dll --}}
                        <td>{{ $g->pm_id ?? '-' }}</td> 
                        <td>{{ $g->collector_id ?? '-' }}</td>
                        <td>{{ $g->analyst_id ?? '-' }}</td>
                        <td>{{ $g->visualizer_id ?? '-' }}</td>
                        <td><span class="badge bg-success">{{ $g->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">Belum ada kelompok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Create Group --}}
    <div class="modal fade" id="createGroupModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('groups.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header"><h5 class="modal-title">Bentuk Kelompok</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Kelompok</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="alert alert-info small">
                            Pilih anggota dari daftar siswa (User ID). Nanti bisa diperbaiki tampilannya agar muncul Nama.
                        </div>
                        {{-- Dropdown Anggota --}}
                        @foreach(['collector_id'=>'Data Collector', 'cleaner_id'=>'Data Cleaner', 'analyst_id'=>'Data Analyst', 'visualizer_id'=>'Visualizer'] as $field => $label)
                        <div class="mb-2">
                            <label>{{ $label }}</label>
                            <select name="{{ $field }}" class="form-select">
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($students as $s)
                                    <option value="{{ $s->id }}">{{ $s->nama_lengkap }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endforeach
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection