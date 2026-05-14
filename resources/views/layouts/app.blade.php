<!DOCTYPE html>
<html lang="id">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AnalystHub')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --light-bg: #f8f9fa;
            /* Slimmer sidebar to reduce visual weight */
            --sidebar-width: 220px;
            
            /* Slightly shorter header for denser layout */
            --header-height: 60px;
        }
        
    /* Base font-size reduced for a more compact UI */
    body { font-family: 'Outfit', sans-serif; background-color: var(--light-bg); overflow-x: hidden; font-size: 14px; }

        /* --- LAYOUT SIDEBAR (PERBAIKAN UTAMA) --- */
        /* Wrapper tetap flex on large screens but mobile-first hides sidebar
           Sidebar becomes off-canvas on small devices and fixed in flow on md+ */
        #wrapper { display: flex; width: 100%; align-items: flex-start; }

        #sidebar-wrapper {
            width: var(--sidebar-width);
            height: 100vh;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            z-index: 1100;
            transition: transform 0.28s ease-in-out;
            overflow-y: auto; /* Scroll internal jika menu sangat panjang */
            padding-bottom: 50px;
            flex-shrink: 0; /* Mencegah sidebar mengecil */

            /* Mobile-first: hide sidebar off-canvas */
            position: fixed;
            top: 0;
            left: 0;
            transform: translateX(-110%);
            box-shadow: 0 10px 30px rgba(2,6,23,0.08);
        }

        #sidebar-wrapper::-webkit-scrollbar { width: 5px; }
        #sidebar-wrapper::-webkit-scrollbar-track { background: transparent; }
        #sidebar-wrapper::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }

        #page-content-wrapper {
            flex-grow: 1; /* Mengisi sisa ruang kosong */
            width: 100%;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            /* On small screens, content should take full width */
            margin-left: 0;
        }

        .sidebar-heading { 
            padding: 1.5rem 1.5rem 0.5rem; 
            font-size: 0.75rem; 
            font-weight: 800; 
            text-transform: uppercase; 
            letter-spacing: 1px;
            color: #94a3b8; 
        }
        
        /* --- SIDEBAR BRAND (LOGO) --- */
        .sidebar-brand {
            height: var(--header-height);
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: #ffffff;
            display: flex;
            align-items: center; 
            padding: 0 1rem; 
            font-size: 1.15rem;
            font-weight: 800;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            
            /* Tetap sticky di dalam sidebar agar tidak ikut scroll menu */
            position: sticky;
            top: 0;
            z-index: 1001; 
        }

        .sidebar-brand img {
            height: 32px;
            width: auto;
            background: white;
            padding: 3px;
            border-radius: 6px;
            margin-right: 10px;
        }

        /* Make images & videos responsive globally */
        img, video { max-width: 100%; height: auto; display: block; }

        /* Forms: inputs full width on small screens */
        input, textarea, select { font-size: 1rem; }

        /* Simple overlay/backdrop when sidebar is open on small screens */
        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 1050;
            opacity: 0;
            transition: opacity 0.2s ease-in-out;
            pointer-events: none;
        }
        .sidebar-backdrop.show { opacity: 1; pointer-events: auto; }

    /* Show sidebar when `.show` is applied (used by JS toggle) */
    #sidebar-wrapper.show { transform: translateX(0); }

        /* Jarak menu list agar tidak tertutup header */
        .list-group-flush { padding-top: 10px; }

        .list-group-item { 
            border: none; 
            padding: 8px 18px; 
            font-weight: 500; 
            color: #64748b; 
            transition: all 0.18s; 
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }
        .list-group-item:hover { 
            background-color: #f1f5f9; 
            color: var(--primary); 
            transform: translateX(5px); 
        }
        .list-group-item.active { 
            background-color: #eef2ff; 
            color: var(--primary); 
            font-weight: 700; 
            border-right: 4px solid var(--primary); 
        }

        /* --- SUBMENU PBL (ANGKA) --- */
        .submenu-item {
            padding-left: 1.2rem !important;
            font-size: 0.88rem;
            background-color: #fcfcfc;
            display: flex;
            align-items: center;
        }

        .step-icon {
            width: 20px;
            height: 20px;
            min-width: 20px;
            background-color: #e2e8f0;
            color: #64748b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: bold;
            margin-right: 10px;
            transition: all 0.22s ease;
        }

        .submenu-item:hover .step-icon,
        .submenu-item.active .step-icon {
            background-color: var(--primary);
            color: white;
            transform: scale(1.1);
        }

        .submenu-item.active {
            background-color: #eef2ff;
            color: var(--primary);
            font-weight: 600;
        }

        .dropdown-arrow {
            margin-left: auto;
            transition: transform 0.3s;
            font-size: 0.8rem;
        }
        /* Rotasi panah saat menu terbuka */
        a[aria-expanded="true"] .dropdown-arrow {
            transform: rotate(180deg);
        }

        .badge-sidebar {
            font-size: 0.65rem;
            padding: 3px 8px;
            margin-left: auto;
            border-radius: 10px;
        }

        /* --- TOP NAVBAR STICKY --- */
        .top-navbar { 
            height: var(--header-height);
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            box-shadow: 0 4px 20px rgba(67, 97, 238, 0.15);
            display: flex;
            align-items: center; 
            padding: 0 30px; 
            position: sticky; 
            top: 0; 
            z-index: 900; 
        }

        /* Center desktop logo inside navbar */
        .navbar-desktop-logo {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            pointer-events: none; /* keep clicks for toggle/profile unless hovered */
            z-index: 920;
        }
        .navbar-desktop-logo a { pointer-events: auto; }

        .top-navbar .nav-link,
        .top-navbar small {
            color: rgba(255, 255, 255, 0.9) !important;
        }
        .top-navbar .fw-bold {
            color: #ffffff !important;
            letter-spacing: 0.5px;
        }
        
        .nav-profile-dropdown .dropdown-menu { border: 1px solid #f1f5f9; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-radius: 12px; margin-top: 15px; }
        .nav-profile-dropdown .dropdown-item { padding: 10px 20px; font-size: 0.9rem; color: #64748b; }
        .nav-profile-dropdown .dropdown-item:hover { background-color: #f8f9fa; color: var(--primary); }
        .nav-profile-dropdown .dropdown-item.text-danger:hover { background-color: #fef2f2; color: #ef4444; }

        #sidebarToggle {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
        }

        /* Sidebar visibility is controlled by adding/removing .show on #sidebar-wrapper via JS */

        /* --- FOOTER REVISI --- */
        /* Mengubah footer jadi putih agar lebih bersih & senada */
        footer { 
            background: #080808ff; 
            border-top: 1px solid #e2e8f0; 
            padding: 20px; 
            margin-top: auto; 
            text-align: center; 
            color: #64748b; /* Abu-abu, bukan putih */
            font-size: 0.9rem; 
        }

        /* Responsive breakpoints (mobile-first) */
        @media (min-width: 576px) {
            body { font-size: 15.5px; }
        }
        @media (min-width: 768px) {
            /* Keep sidebar off-canvas by default even on md+ so hamburger controls visibility.
               Backdrop will be managed by JS via the .show class. */
        }
        @media (min-width: 992px) {
            body { font-size: 16px; }
        }
        @media (min-width: 1200px) {
            body { font-size: 16.5px; }
        }

        /* Tables: allow horizontal scrolling on small devices */
        .table-responsive-custom { overflow-x: auto; -webkit-overflow-scrolling: touch; }

        /* Cards: responsive grid using CSS Grid for auto-fit columns */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 0.8rem;
        }
</style>
</head>
<body>

    <div class="d-flex" id="wrapper">
        
        <div id="sidebar-wrapper">
            <div class="sidebar-brand">
                {{-- Logo diberi background putih sedikit agar kontras --}}
                <img src="{{ asset('assets/img/logoo.png') }}" alt="Logo" loading="lazy" style="height: 35px; width: auto; border-radius: 8px; margin-left: 20px; margin-right: 12px; background: white; padding: 2px;">
                <span>AnalystHub</span>
            </div>
            
            <div class="list-group list-group-flush pb-4 pt-2">
                <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-home me-3"></i> Home
                </a>

                @if(Auth::user()->role === 'admin')
                    <div class="sidebar-heading">Admin Panel</div>
                    <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-tachometer-alt me-3"></i> Dashboard Admin
                    </a>
                    <a href="{{ route('admin.kelola_user') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-users-cog me-3"></i> Kelola User
                    </a>
                @endif

                @if(Auth::user()->role === 'admin' || Auth::user()->role === 'guru')
                    <div class="sidebar-heading">Manajemen Kelas</div>
                    <a href="{{ route('admin.data_siswa') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-user-graduate me-3"></i> Data Siswa
                    </a>
                @endif
                @if(Auth::user()->role === 'guru' || Auth::user()->role === 'siswa')
                <div class="sidebar-heading">Pembelajaran</div>
                <a href="{{ route('pbl.tujuan.index') }}" 
                class="list-group-item list-group-item-action {{ request()->is('pbl/tujuan') ? 'active' : '' }}">
                    <i class="fas fa-bullseye me-3"></i> Tujuan
                </a>

                <a href="{{ route('materi.index') }}" 
                class="list-group-item list-group-item-action">
                    <i class="fas fa-book me-3"></i> Materi
                </a>

                <a href="{{ route('quiz.index') }}"
                class="list-group-item list-group-item-action {{ request()->is('quiz') ? 'active' : '' }}">
                    <i class="fas fa-map-marked-alt me-3"></i> Kuis
                </a>
{{-- ================= PBL (AUTO UNLOCK SYSTEM) ================= --}}
<div class="sidebar-heading">Pembelajaran PBL</div>

@php
    $isPblActive = Request::routeIs('pbl.*'); 
    $user = Auth::user();
    $isAdminOrGuru = in_array($user->role, ['admin', 'guru']);

    // Ambil id_kelompok dari tabel anggota_kelompok, bukan dari kolom users
    $idKelompok = DB::table('anggota_kelompok')
        ->where('id_siswa', $user->id_user)
        ->value('id_kelompok');

    $isUnlocked = function($step) use ($user, $idKelompok, $isAdminOrGuru) {
        if ($isAdminOrGuru) return true;
        if ($step == 1) return true;
        if (!$idKelompok) return false;

        $tahapan = ['orientasi','organisasi','penyelidikan','penyajian','evaluasi'];
        $prevTahap = $tahapan[$step - 2];

        // Kolom yang dicek berbeda per tahapan
        // orientasi → jawaban_1, sisanya → file_url
        $kolom = ($prevTahap === 'orientasi') ? 'jawaban_1' : 'file_url';

        return DB::table('pbl_progress')
            ->where('id_user', $user->id_user)
            ->where('tahapan', $prevTahap)
            ->whereNotNull($kolom)
            ->exists();
    };
    @endphp

<a href="#submenuPbl" 
   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ $isPblActive ? 'active' : '' }}" 
   data-bs-toggle="collapse" 
   aria-expanded="{{ $isPblActive ? 'true' : 'false' }}">
    <span onclick="window.location.href='{{ route('pbl.index') }}'" style="cursor: pointer;">
        <i class="fas fa-puzzle-piece me-3"></i> Sintaks PBL
    </span>
    <i class="fas fa-chevron-down dropdown-arrow"></i>
</a>

<div class="collapse {{ $isPblActive ? 'show' : '' }}" id="submenuPbl">
    
    {{-- Tahap 1 --}}
    <a href="{{ route('pbl.orientasi') }}" class="list-group-item list-group-item-action submenu-item {{ Request::routeIs('pbl.orientasi') ? 'active' : '' }}">
        <span class="step-icon">1</span> Orientasi Masalah
    </a>

    {{-- Tahap 2 --}}
    @if($isUnlocked(2))
        <a href="{{ route('pbl.organisasi') }}" class="list-group-item list-group-item-action submenu-item {{ Request::routeIs('pbl.organisasi') ? 'active' : '' }}">
            <span class="step-icon">2</span> Organisasi Belajar
        </a>
    @else
        <div class="list-group-item list-group-item-action submenu-item text-muted" style="opacity: 0.5; cursor: not-allowed;">
            <span class="step-icon"><i class="fas fa-lock" style="font-size: 0.6rem;"></i></span> <small>Organisasi Belajar</small>
        </div>
    @endif

    {{-- Tahap 3 --}}
    @if($isUnlocked(3))
        <a href="{{ route('pbl.penyelidikan') }}" class="list-group-item list-group-item-action submenu-item {{ Request::routeIs('pbl.penyelidikan') ? 'active' : '' }}">
            <span class="step-icon">3</span> Penyelidikan
        </a>
    @else
        <div class="list-group-item list-group-item-action submenu-item text-muted" style="opacity: 0.5; cursor: not-allowed;">
            <span class="step-icon"><i class="fas fa-lock" style="font-size: 0.6rem;"></i></span> <small>Penyelidikan</small>
        </div>
    @endif

    {{-- Tahap 4 --}}
    @if($isUnlocked(4))
        <a href="{{ route('pbl.penyajian') }}" class="list-group-item list-group-item-action submenu-item {{ Request::routeIs('pbl.penyajian') ? 'active' : '' }}">
            <span class="step-icon">4</span> Menyajikan Karya
        </a>
    @else
        <div class="list-group-item list-group-item-action submenu-item text-muted" style="opacity: 0.5; cursor: not-allowed;">
            <span class="step-icon"><i class="fas fa-lock" style="font-size: 0.6rem;"></i></span> <small>Menyajikan Karya</small>
        </div>
    @endif

    {{-- Tahap 5 --}}
    @if($isUnlocked(5))
        <a href="{{ route('pbl.evaluasi') }}" class="list-group-item list-group-item-action submenu-item {{ Request::routeIs('pbl.evaluasi') ? 'active' : '' }}">
            <span class="step-icon">5</span> Evaluasi & Refleksi
        </a>
    @else
        <div class="list-group-item list-group-item-action submenu-item text-muted" style="opacity: 0.5; cursor: not-allowed;">
            <span class="step-icon"><i class="fas fa-lock" style="font-size: 0.6rem;"></i></span> <small>Evaluasi & Refleksi</small>
        </div>
    @endif

</div>
{{-- ================= END PBL ================= --}}
                <div class="sidebar-heading">Komunikasi</div>
                <a href="{{ route('forum.index') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-comments me-3"></i> Forum Diskusi
                </a>
            @endif

                <div class="sidebar-heading">Lab & AI Tools</div>
                <a href="{{ route('chat') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-robot me-3"></i> AI Assistant
                    <span class="badge bg-primary badge-sidebar">NEW</span>
                </a>
                
                <a href="{{ route('compiler') }}" class="list-group-item list-group-item-action">
                    <i class="fab fa-python me-3"></i> Mini Compiler
                    <span class="badge bg-warning text-dark badge-sidebar">BETA</span>
                </a>

                <div class="mt-3 border-top pt-2">
                    <a href="{{ route('logout') }}" class="list-group-item list-group-item-action text-danger" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-3"></i> Logout
                    </a>
                </div>

            </div>
        </div>

        <div id="page-content-wrapper">
        <nav class="navbar navbar-expand-lg top-navbar">
            <div class="container-fluid d-flex align-items-center justify-content-start">
                <button class="btn me-2" id="sidebarToggle" aria-label="Toggle sidebar" 
                    style="color: white; padding: 6px 10px; line-height:1;">
                    <i class="fas fa-bars" style="font-size: 1.1rem; display:block;"></i>
                </button>

                <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none" style="color: white;">
                    <img src="{{ asset('assets/img/logoo.png') }}" alt="AnalystHub" 
                        style="height:34px; width:auto; background:white; padding:2px; border-radius:6px; margin-right:8px;">
                    <span class="fw-bold d-none d-lg-inline" style="font-size:1rem;">AnalystHub</span>
                </a>

                <div class="ms-auto d-flex align-items-center nav-profile-dropdown">
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center text-decoration-none" 
                        href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="me-3 text-end d-none d-md-block text-white">
                                <small class="d-block" style="font-size: 0.7rem; opacity: 0.7;">Login sebagai</small>
                                <div class="d-flex align-items-center justify-content-end">
                                    <span class="fw-bold" style="font-size: 0.9rem;">
                                        {{ Auth::user()->nama_lengkap ?? Auth::user()->name }}
                                    </span>
                                    @if(Auth::user()->role == 'admin')
                                        <span class="badge bg-danger ms-2 rounded-1" style="font-size: 0.65rem;">ADMIN</span>
                                    @elseif(Auth::user()->role == 'guru')
                                        <span class="badge bg-info text-dark ms-2 rounded-1" style="font-size: 0.65rem;">GURU</span>
                                    @else
                                        <span class="badge bg-success ms-2 rounded-1" style="font-size: 0.65rem;">SISWA</span>
                                    @endif
                                </div>
                            </div>
                            <img src="{{ asset('assets/img/avatar.jpg') }}" class="rounded-circle shadow-sm" 
                                width="40" height="40" alt="User" 
                                style="border: 2px solid rgba(255,255,255,0.8);">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                            <li>
                                <a class="dropdown-item" href="{{ route('profil') }}">
                                    <i class="fas fa-user me-2 text-primary"></i> Profil Pengguna
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('panduan.index') }}">
                                    <i class="fas fa-book me-2 text-success"></i> Panduan Penggunaan
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="#" 
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </nav>

        {{-- Form logout (taruh di luar navbar, sebelum </body>) --}}
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>

            <div class="container-fluid px-4 py-4">
                @yield('content')
            </div>

            <footer>
                <div class="container">
                    <div class="row align-items-center">
                        <p>&copy; 2026 AnalystHub - Website Edukasi Interaktif .</p>
                        <p>Semua hak dilindungi.</p>
                    </div>
                </div>
            </footer>

        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar-wrapper');
            const sidebarToggle = document.getElementById('sidebarToggle');

            let backdrop = document.getElementById('sidebar-backdrop');
            if (!backdrop) {
                backdrop = document.createElement('div');
                backdrop.id = 'sidebar-backdrop';
                backdrop.className = 'sidebar-backdrop';
                document.body.appendChild(backdrop);
            }

            function showSidebar() {
                if (sidebar) sidebar.classList.add('show');
                backdrop.classList.add('show');
                document.body.classList.add('sb-sidenav-toggled');
                // move focus into the sidebar for keyboard users
                const firstLink = sidebar ? sidebar.querySelector('a, button, [tabindex]') : null;
                if (firstLink) firstLink.focus();
            }

            function hideSidebar() {
                if (sidebar) sidebar.classList.remove('show');
                backdrop.classList.remove('show');
                document.body.classList.remove('sb-sidenav-toggled');
                // return focus to the toggle button
                if (sidebarToggle) sidebarToggle.focus();
            }

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function(e){
                    e.preventDefault();
                    if (sidebar && sidebar.classList.contains('show')) hideSidebar(); else showSidebar();
                });
            }

            // backdrop click closes sidebar
            backdrop.addEventListener('click', function(){ hideSidebar(); });

            // allow Escape key to close the sidebar for keyboard users
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' || e.key === 'Esc') {
                    if (sidebar && sidebar.classList.contains('show')) {
                        hideSidebar();
                    }
                }
            });

            // Close on resize if needed to avoid visual glitches
            window.addEventListener('resize', function(){
                // if viewport changed and sidebar should be reset, hide it
                if (sidebar && window.innerWidth >= 1400 && sidebar.classList.contains('show')) {
                    // keep behaviour consistent: user must toggle to open on very large screens
                    hideSidebar();
                }
            });
        });
    </script>

    @yield('scripts')
</body>
</html>