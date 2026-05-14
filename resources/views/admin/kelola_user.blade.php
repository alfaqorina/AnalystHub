@extends('layouts.app') {{-- Pastikan ini sesuai nama layout utama Anda --}}

@section('title', 'Kelola User')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    /* Memastikan font dimuat */
    .user-management-page, .user-management-page h1, .user-management-page h2, .user-management-page input, .user-management-page table {
        font-family: 'Poppins', sans-serif !important;
    }
    
    /* Table Styling */
    .table-card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .table th {
        background-color: #f8f9fa;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        color: #6c757d;
        border-bottom: 2px solid #e9ecef;
    }
    .avatar-initial {
        width: 40px; height: 40px;
        background-color: #e7f1ff;
        color: #0d6efd;
        font-weight: bold;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
    }
    .badge-role { font-weight: 500; padding: 6px 12px; border-radius: 20px; }
</style>

<div class="container my-5 user-management-page">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1"><i class="fas fa-users-cog text-primary me-2"></i>Kelola User</h2>
            <p class="text-muted">Atur role pengguna atau hapus akun yang tidak valid.</p>
        </div>
    </div>

    {{-- ALERT MESSAGES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card table-card">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Daftar Pengguna ({{ $users->count() }})</h5>
            
            <form method="GET" action="{{ route('admin.kelola_user') }}" class="d-flex" style="max-width: 300px;">
                <input class="form-control me-2 rounded-pill" type="search" name="search" placeholder="Cari nama / email..." value="{{ request('search') }}">
                <button class="btn btn-outline-primary rounded-pill" type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">User</th>
                        <th>Role</th>
                        <th>Tanggal Daftar</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar-initial me-3">
                                    {{ strtoupper(substr($u->nama_lengkap, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $u->nama_lengkap }}</div>
                                    <div class="small text-muted">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>
                        
                        <td>
                            @php
                                $badgeColor = 'secondary';
                                if ($u->role == 'admin') $badgeColor = 'danger';
                                elseif ($u->role == 'guru') $badgeColor = 'success';
                                elseif ($u->role == 'siswa') $badgeColor = 'info';
                            @endphp
                            <span class="badge bg-{{ $badgeColor }} badge-role text-white text-uppercase" style="font-size: 0.75rem;">
                                {{ $u->role }}
                            </span>
                        </td>

                        <td class="text-muted">
                            <i class="far fa-calendar-alt me-1"></i>
                            {{ \Carbon\Carbon::parse($u->dibuat_pada)->format('d M Y') }}
                        </td>

                        <td class="text-end pe-4">
                            {{-- Tombol Edit Role --}}
                            <button class="btn btn-sm btn-outline-primary me-1 btn-edit-role" 
                                data-bs-toggle="modal" 
                                data-bs-target="#modalEditRole"
                                data-id="{{ $u->id }}"
                                data-nama="{{ $u->nama_lengkap }}"
                                data-role="{{ $u->role }}"
                                data-url="{{ route('admin.users.update_role', $u->id) }}">
                                <i class="fas fa-edit"></i> Edit
                            </button>

                            {{-- Tombol Hapus --}}
                            @if($u->id != auth()->id())
                                <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus user {{ $u->nama_lengkap }}? Data tidak bisa dikembalikan.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-sm btn-light text-muted" disabled><i class="fas fa-trash-alt"></i></button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="fas fa-user-slash fa-3x mb-3"></i>
                            <p>Tidak ada user ditemukan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL EDIT ROLE --}}
<div class="modal fade" id="modalEditRole" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-user-tag me-2"></i>Ubah Role User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            {{-- Form Action akan diisi oleh Javascript --}}
            <form id="formUpdateRole" method="POST" action="">
                @csrf
                @method('PUT')
                
                <div class="modal-body p-4">
                    <div class="mb-3 text-center">
                        <p class="text-muted mb-1">Mengubah role untuk:</p>
                        <h4 class="fw-bold text-dark" id="editUserName">Nama User</h4>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Role Baru</label>
                        <select class="form-select form-select-lg" name="role" id="editUserRole" required>
                            <option value="siswa">Siswa</option>
                            <option value="guru">Guru</option>
                            <option value="admin">Admin</option>
                        </select>
                        <div class="form-text mt-2">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Admin:</strong> Akses penuh. 
                            <strong>Guru:</strong> Buat materi & kuis. 
                            <strong>Siswa:</strong> Hanya akses materi.
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT KHUSUS --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalEdit = document.getElementById('modalEditRole');
        var form = document.getElementById('formUpdateRole');
        
        modalEdit.addEventListener('show.bs.modal', function (event) {
            // Tombol yang memicu modal
            var button = event.relatedTarget;
            
            // Ambil data dari atribut data-*
            var nama = button.getAttribute('data-nama');
            var role = button.getAttribute('data-role');
            var url  = button.getAttribute('data-url'); // URL Route Laravel
            
            // Isi form dalam modal
            document.getElementById('editUserName').textContent = nama;
            document.getElementById('editUserRole').value = role;
            
            // Update Action URL pada Form
            form.setAttribute('action', url);
        });
    });
</script>

@endsection