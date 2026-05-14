<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AnalystHub - Media Pembelajaran PBL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --dark: #0f172a;
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'Outfit', sans-serif; color: var(--dark); overflow-x: hidden; }
        
        .navbar { background: white; padding: 15px 0; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .hero-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
        }
        .btn-primary { 
            background: var(--primary); border: none; padding: 12px 30px; border-radius: 10px; font-weight: 600;
        }
        .feature-card {
            border: none; border-radius: 20px; padding: 30px;
            transition: all 0.3s ease; background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .feature-card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(67, 97, 238, 0.15); }
        .icon-box {
            width: 60px; height: 60px; background: #eef2ff; color: var(--primary);
            display: flex; align-items: center; justify-content: center;
            border-radius: 15px; margin-bottom: 20px; font-size: 1.5rem;
        }

        /* Styling Panduan */
        .nav-pills .nav-link.active { background-color: var(--primary); }
        .nav-pills .nav-link {
            color: var(--dark); font-weight: 600; border-radius: 10px;
            padding: 12px 25px; margin: 0 5px; border: 1px solid #eee;
        }
        .guide-box { background: #f8f9ff; border-radius: 25px; padding: 40px; margin-top: 20px; }
        .step-number {
            width: 35px; height: 35px; background: var(--primary); color: white;
            border-radius: 50%; display: inline-flex; align-items: center;
            justify-content: center; margin-right: 15px; font-weight: bold; flex-shrink: 0;
        }
        .floating { animation: float 3s ease-in-out infinite; }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-800 d-flex align-items-center" href="#">
                <img src="{{ asset('assets/img/logoo.png') }}" width="40" class="me-2" onerror="this.src='https://cdn-icons-png.flaticon.com/512/1995/1995531.png'">
                <span style="font-weight: 800; color: var(--primary);">AnalystHub</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                    <li class="nav-item"><a class="nav-link" href="#panduan">Panduan</a></li>
                </ul>
                <div class="d-flex">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-primary me-2">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">Mulai Belajar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-800 mb-4">Eksplorasi Analisis Data dengan <span class="text-primary">Problem Based Learning</span></h1>
                    <p class="lead text-muted mb-5">Platform edukasi interaktif yang membimbing kamu menyelesaikan masalah nyata melalui sintaks PBL yang terstruktur dan bantuan AI pintar.</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Masuk Sekarang</a>
                        <a href="#fitur" class="btn btn-light btn-lg border">Pelajari Fitur</a>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0 text-center">
                    <img src="{{ asset('assets/img/ilusstrasi.png') }}" alt="Analysis" class="img-fluid floating" style="max-height: 400px;">
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Fitur Unggulan</h2>
                <p class="text-muted">Segala yang kamu butuhkan untuk pengalaman belajar yang luar biasa</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div class="feature-card h-100">
                        <div class="icon-box mx-auto"><i class="fas fa-puzzle-piece"></i></div>
                        <h4>Sintaks PBL</h4>
                        <p class="text-muted">Tahapan belajar yang runtut mulai dari orientasi hingga evaluasi masalah.</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="feature-card h-100">
                        <div class="icon-box mx-auto"><i class="fas fa-robot"></i></div>
                        <h4>AI Assistant</h4>
                        <p class="text-muted">Tanya apapun seputar materi dan dapatkan jawaban instan dari asisten cerdas.</p>
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="feature-card h-100">
                        <div class="icon-box mx-auto"><i class="fas fa-code"></i></div>
                        <h4>Mini Compiler</h4>
                        <p class="text-muted">Uji kode Python kamu langsung di dalam platform tanpa instalasi tambahan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="panduan" class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Panduan Penggunaan</h2>
                <p class="text-muted">Langkah mudah memulai perjalanan belajar di AnalystHub</p>
            </div>

            <ul class="nav nav-pills mb-4 justify-content-center" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pills-siswa-tab" data-bs-toggle="pill" data-bs-target="#pills-siswa" type="button" role="tab">Untuk Siswa</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-guru-tab" data-bs-toggle="pill" data-bs-target="#pills-guru" type="button" role="tab">Untuk Guru (Admin)</button>
                </li>
            </ul>

            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-siswa" role="tabpanel">
                    <div class="guide-box">
                        <div class="row align-items-center">
                            <div class="col-lg-7">
                                <div class="mb-4 d-flex align-items-start">
                                    <div class="step-number">1</div>
                                    <div>
                                        <h5>Daftar & Login</h5>
                                        <p class="text-muted">Buat akun siswa dan masuk untuk mengakses dashboard personal kamu.</p>
                                    </div>
                                </div>
                                <div class="mb-4 d-flex align-items-start">
                                    <div class="step-number">2</div>
                                    <div>
                                        <h5>Gabung Kelompok</h5>
                                        <p class="text-muted">Gunakan menu Kelompok untuk bergabung dengan rekan tim sesuai arahan Guru.</p>
                                    </div>
                                </div>
                                <div class="mb-4 d-flex align-items-start">
                                    <div class="step-number">3</div>
                                    <div>
                                        <h5>Selesaikan Progres PBL</h5>
                                        <p class="text-muted">Ikuti instruksi di setiap tahapan (Orientasi - Evaluasi) dan kumpulkan laporanmu.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 text-center">
                                <img src="{{ asset('assets/img/siswa.png') }}" class="img-fluid" alt="Siswa" style="max-height: 250px;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="pills-guru" role="tabpanel">
                    <div class="guide-box">
                        <div class="row align-items-center">
                            <div class="col-lg-7">
                                <div class="mb-4 d-flex align-items-start">
                                    <div class="step-number">1</div>
                                    <div>
                                        <h5>Kelola Pengguna</h5>
                                        <p class="text-muted">Melalui Dashboard Admin, Guru dapat menambah, mengedit, atau menghapus data siswa.</p>
                                    </div>
                                </div>
                                <div class="mb-4 d-flex align-items-start">
                                    <div class="step-number">2</div>
                                    <div>
                                        <h5>Monitoring Tugas</h5>
                                        <p class="text-muted">Guru dapat memantau progres pengisian PBL dan diskusi yang dilakukan setiap kelompok.</p>
                                    </div>
                                </div>
                                <div class="mb-4 d-flex align-items-start">
                                    <div class="step-number">3</div>
                                    <div>
                                        <h5>Penilaian & Ekspor</h5>
                                        <p class="text-muted">Lihat hasil quiz siswa dan unduh laporan nilai dalam format PDF secara instan.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-5 text-center">
                                <img src="https://illustrations.popsy.co/amber/presentation.svg" class="img-fluid" alt="Guru" style="max-height: 250px;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5 bg-dark text-white text-center">
        <div class="container">
            <p class="mb-2"><strong>AnalystHub</strong> - Media Pembelajaran Problem Based Learning</p>
            <p class="mb-0 opacity-50" style="font-size: 0.9rem;">&copy; 2026 AnalystHub. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>