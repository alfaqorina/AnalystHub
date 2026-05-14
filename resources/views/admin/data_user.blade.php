@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="container-fluid py-4" style="min-height: 85vh;">

    {{-- HEADER HALAMAN --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 gap-3">
        <div>
            <h1 class="h3 mb-1 text-gray-800 fw-bold">Manajemen Pengguna</h1>
            <p class="text-muted small mb-0">Kelola data admin, guru, dan siswa dalam satu panel.</p>
        </div>
        
        <div class="d-flex flex-wrap gap-2">
            {{-- Tombol Sorting --}}
            <div class="dropdown">
                <button class="btn btn-white btn-sm dropdown-toggle shadow-sm border" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-sort me-1 text-primary"></i> Urutkan: <strong>{{ $sortLabel ?? 'Terbaru' }}</strong>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li><a class="dropdown-item {{ request('sort') == 'latest' ? 'active' : '' }}" href="{{ route('admin.kelola_user', ['sort' => 'latest', 'search' => request('search')]) }}"><i class="fas fa-clock me-2"></i>Terbaru</a></li>
                    <li><a class="dropdown-item {{ request('sort') == 'oldest' ? 'active' : '' }}" href="{{ route('admin.kelola_user', ['sort' => 'oldest', 'search' => request('search')]) }}"><i class="fas fa-history me-2"></i>Terlama</a></li>
                    <div class="dropdown-divider"></div>
                    <li><a class="dropdown-item {{ request('sort') == 'name_asc' ? 'active' : '' }}" href="{{ route('admin.kelola_user', ['sort' => 'name_asc', 'search' => request('search')]) }}"><i class="fas fa-sort-alpha-down me-2"></i>Nama (A-Z)</a></li>
                    <li><a class="dropdown-item {{ request('sort') == 'name_desc' ? 'active' : '' }}" href="{{ route('admin.kelola_user', ['sort' => 'name_desc', 'search' => request('search')]) }}"><i class="fas fa-sort-alpha-down-alt me-2"></i>Nama (Z-A)</a></li>
                </ul>
            </div>

            {{-- Tombol Tambah --}}
            @if(auth()->user()->role === 'admin')
                <a href="{{ url('/admin/register_user') }}" class="btn btn-sm btn-primary shadow-sm px-3">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Pengguna
                </a>
            @endif
        </div>
    </div>

    {{-- ALERT MESSAGES --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-2 fs-5"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- TABEL DATA --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-list me-2"></i>Daftar Pengguna</h6>
            
            {{-- Search Bar --}}
            <form action="{{ route('admin.kelola_user') }}" method="GET" class="d-none d-sm-inline-block form-inline">
                <div class="input-group input-group-sm">
                    <input type="text" name="search" class="form-control bg-light border-0 small" placeholder="Cari nama/email..." value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search fa-sm"></i>
                    </button>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" width="100%" cellspacing="0">
                    <thead class="bg-light text-dark uppercase small fw-bold">
                        <tr>
                            <th class="text-center py-3" width="5%">No</th>
                            <th>Pengguna</th>
                            <th>Role & Kelas</th>
                            <th>Email</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $key => $row)
                            <tr>
                                <td class="text-center text-muted">{{ $users->firstItem() + $key }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm me-3 bg-soft-primary text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:35px; height:35px; background: #eef2ff;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="fw-bold text-dark">{{ $row->nama_lengkap }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge {{ $row->role == 'admin' ? 'bg-danger' : ($row->role == 'guru' ? 'bg-primary' : 'bg-success') }} mb-1">
                                        {{ ucfirst($row->role) }}
                                    </span>
                                    <div class="small text-muted">Kelas: {{ $row->kelas ?? '-' }}</div>
                                </td>
                                <td class="text-muted">{{ $row->email }}</td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm">
                                        <button class="btn btn-white btn-sm border" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editModal"
                                                data-id="{{ $row->id_user }}"
                                                data-name="{{ $row->nama_lengkap }}" 
                                                data-class="{{ $row->kelas }}"
                                                data-email="{{ $row->email }}"
                                                data-role="{{ $row->role }}"
                                                data-url="{{ route('admin.siswa.update', $row->id_user) }}">
                                            <i class="fas fa-edit text-warning"></i>
                                        </button>
                                        <form action="{{ route('admin.siswa.delete', $row->id_user) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-white btn-sm border" onclick="return confirm('Hapus user ini?')">
                                                <i class="fas fa-trash text-danger"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <img src="https://illustrations.popsy.co/gray/box.svg" alt="Empty" style="width: 120px;" class="mb-3">
                                    <p class="text-muted">Data tidak ditemukan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($users->hasPages())
        <div class="card-footer bg-white">
            {{ $users->links() }}
        </div>
        @endif
    </div>
</div>

{{-- MODAL EDIT --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-user-edit me-2"></i>Edit Pengguna</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editForm">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama_lengkap" id="edit_name" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Role</label>
                            <select class="form-select" name="role" id="edit_role">
                                <option value="admin">Admin</option>
                                <option value="guru">Guru</option>
                                <option value="siswa">Siswa</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Kelas</label>
                            <input type="text" class="form-control" name="kelas" id="edit_class">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Email</label>
                        <input type="email" class="form-control" name="email" id="edit_email" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-bold small text-primary">Password Baru (Opsional)</label>
                        <input type="password" class="form-control" name="password" placeholder="Biarkan kosong jika tidak diganti">
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function(){
        const editModal = document.getElementById('editModal');
        if(editModal){
            editModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                // Ambil data
                const url = button.getAttribute('data-url');
                const name = button.getAttribute('data-name');
                const kelas = button.getAttribute('data-class');
                const email = button.getAttribute('data-email');
                const role = button.getAttribute('data-role');

                // Isi form
                document.getElementById('editForm').setAttribute('action', url); 
                document.getElementById('edit_name').value = name;
                document.getElementById('edit_class').value = kelas;
                document.getElementById('edit_email').value = email;
                document.getElementById('edit_role').value = role;
            });
        }
    });
</script>
@endsection