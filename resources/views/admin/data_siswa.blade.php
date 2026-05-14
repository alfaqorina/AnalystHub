@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')

{{-- 1. STYLE KHUSUS (CSS) --}}
<style>
    body { background-color: #f8f9fc; }
    .table-container {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        border: none;
        padding: 1rem;
    }
    .table thead th {
        background-color: #f8f9fc;
        border: none;
        color: #4e73df;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        padding: 1.25rem 1rem;
    }
    .table tbody tr:hover { background-color: #fcfdfe; }
    .avatar-circle-sm {
        width: 40px; height: 40px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.9rem; font-weight: bold; color: white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .badge-class {
        background-color: #e3f2fd;
        color: #0d47a1;
        padding: 5px 12px;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
    }
    .btn-circle-action {
        width: 35px; height: 35px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        transition: all 0.2s; border: none;
    }
    .btn-circle-action:hover { transform: scale(1.1); }
</style>

{{-- 2. PHP HELPER --}}
@php
    if (!function_exists('getInitials')) {
        function getInitials($name) {
            $words = explode(" ", $name);
            $acronym = "";
            foreach ($words as $w) { $acronym .= mb_substr($w, 0, 1); }
            return strtoupper(substr($acronym, 0, 2));
        }
    }
    if (!function_exists('getAvatarColor')) {
        function getAvatarColor($index) {
            $colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#6610f2', '#fd7e14'];
            return $colors[$index % count($colors)];
        }
    }
@endphp

<div class="container-fluid py-4">
    {{-- HEADER --}}
    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between mb-5">
        <div>
            <h1 class="h3 fw-bold text-gray-800 mb-1">Data Siswa</h1>
            <p class="text-muted small mb-0">Kelola database siswa secara efisien.</p>
        </div>
        <div class="d-flex gap-2 mt-3 mt-sm-0">
            @if(auth()->user()->role === 'admin')
                <a href="{{ url('/admin/register_user') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                    <i class="fas fa-plus me-2"></i> Tambah
                </a>
            @endif
        </div>
    </div>

    {{-- TABLE --}}
    <div class="table-container shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">Siswa</th>
                        <th>Email</th>
                        <th>Kelas</th>
                        @if(auth()->user()->role === 'admin')
                            <th class="text-center pe-4">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $index => $row)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle-sm me-3" style="background-color: {{ getAvatarColor($index) }};">
                                        {{ getInitials($row->nama_lengkap ?? $row->name) }}
                                    </div>
                                    <div class="fw-bold text-dark">{{ $row->nama_lengkap ?? $row->name }}</div>
                                </div>
                            </td>
                            <td class="text-muted small">{{ $row->email }}</td>
                            <td><span class="badge-class">{{ $row->kelas ?? 'Tanpa Kelas' }}</span></td>
                            
                            @if(auth()->user()->role === 'admin')
                                <td class="text-center pe-4">
                                    <div class="d-flex justify-content-center gap-2">
                                        {{-- Tombol Edit --}}
                                        <button class="btn btn-light btn-circle-action text-warning shadow-sm" 
                                                data-bs-toggle="modal" data-bs-target="#editModal"
                                                data-url="{{ route('admin.siswa.update', $row->id_user) }}"
                                                data-name="{{ $row->nama_lengkap }}"
                                                data-class="{{ $row->kelas }}"
                                                data-email="{{ $row->email }}">
                                            <i class="fas fa-pen"></i>
                                        </button>

                                        {{-- Tombol Hapus (Panggil Fungsi JS Langsung) --}}
                                        <form action="{{ route('admin.siswa.delete', $row->id_user) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-light btn-circle-action text-danger shadow-sm" 
                                                    onclick="confirmDelete(this)" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-5 text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL EDIT --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title fw-bold">Edit Siswa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">NAMA LENGKAP</label>
                        <input type="text" class="form-control rounded-3" name="nama_lengkap" id="edit_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">KELAS</label>
                        <input type="text" class="form-control rounded-3" name="kelas" id="edit_class" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">EMAIL</label>
                        <input type="email" class="form-control rounded-3" name="email" id="edit_email" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // 1. Fungsi Konfirmasi Hapus (Vanilla JS - Lebih Stabil)
    function confirmDelete(button) {
        const form = button.closest('form');
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Siswa yang sudah aktif belajar tidak dapat dihapus untuk menjaga integritas data.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }

    // 2. Logic Modal Edit
    const editModal = document.getElementById('editModal');
    if(editModal) {
        editModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('editForm').action = button.getAttribute('data-url');
            document.getElementById('edit_name').value = button.getAttribute('data-name');
            document.getElementById('edit_class').value = button.getAttribute('data-class');
            document.getElementById('edit_email').value = button.getAttribute('data-email');
        });
    }

    // 3. Tampilkan Alert Sukses/Gagal dari Controller
    @if(session('success'))
        Swal.fire({ icon: 'success', title: 'Berhasil', text: "{{ session('success') }}", timer: 2500, showConfirmButton: false });
    @endif

    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Gagal', text: "{{ session('error') }}", confirmButtonColor: '#4e73df' });
    @endif
</script>
@endsection

@endsection