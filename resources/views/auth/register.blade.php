<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - AnalystHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand:      #4f46e5;
            --brand-dark: #3730a3;
            --ink:        #0f172a;
            --ink-mid:    #475569;
            --ink-soft:   #94a3b8;
            --border:     #e2e8f0;
            --surface:    #f8fafc;
            --card:       #ffffff;
            --radius-lg:  20px;
            --radius-md:  14px;
            --radius-pill:999px;
            --shadow-lg:  0 20px 60px rgba(0,0,0,.18);
            --shadow-brand: 0 8px 32px rgba(79,70,229,.35);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 55%, #4f46e5 100%);
            position: relative; overflow: hidden;
            padding: 1.5rem 0;
        }

        /* ── Background ──────────────────────────────── */
        .bg-dots {
            position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.12) 1px, transparent 1px);
            background-size: 28px 28px; z-index: 0;
        }
        .bg-shape { position: absolute; border-radius: 50%; background: rgba(255,255,255,.06); z-index: 0; }
        .bg-shape-1 { width: 280px; height: 280px; top: -80px;  right: -80px; }
        .bg-shape-2 { width: 150px; height: 150px; bottom: -40px; left: 8%; background: rgba(255,255,255,.04); }
        .bg-shape-3 { width: 70px;  height: 70px;  top: 20%;    left: 5%;  background: rgba(255,255,255,.08); }
        .bg-icon {
            position: absolute; left: -4%; top: 8%;
            font-size: 22rem; color: rgba(255,255,255,.04);
            transform: rotate(15deg); z-index: 0; pointer-events: none;
        }

        /* ── Card ────────────────────────────────────── */
        .register-card {
            position: relative; z-index: 10;
            width: 100%; max-width: 440px;
            background: var(--card);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 2.25rem 2rem;
        }

        /* ── Header ──────────────────────────────────── */
        .card-logo { display: flex; justify-content: center; margin-bottom: 1rem; }
        .card-logo img { max-height: 64px; width: auto; }
        .card-title { font-size: 1.4rem; font-weight: 800; color: var(--ink); letter-spacing: -.5px; text-align: center; margin-bottom: .2rem; }
        .card-sub   { font-size: .81rem; color: var(--ink-soft); text-align: center; margin-bottom: 1.5rem; }

        /* ── Alert ───────────────────────────────────── */
        .alert-err {
            background: #fee2e2; border: 1px solid #fca5a5;
            border-radius: var(--radius-md); padding: .65rem .9rem;
            font-size: .82rem; color: #991b1b; margin-bottom: 1rem;
            display: flex; align-items: center; gap: .5rem;
        }

        /* ── Field ───────────────────────────────────── */
        .field-label {
            display: block; font-size: .7rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: .8px;
            color: var(--ink-soft); margin-bottom: .35rem;
        }
        .input-wrap {
            display: flex; align-items: center;
            border: 1.5px solid var(--border); border-radius: var(--radius-md);
            background: var(--card); overflow: hidden;
            transition: border-color .2s, box-shadow .2s;
        }
        .input-wrap:focus-within {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(79,70,229,.12);
        }
        .input-wrap.is-err { border-color: #ef4444; }
        .input-icon {
            width: 40px; display: flex; align-items: center; justify-content: center;
            color: var(--ink-soft); font-size: .85rem; flex-shrink: 0;
        }
        .input-wrap input,
        .input-wrap select {
            flex: 1; border: none; outline: none;
            padding: .65rem .5rem .65rem 0;
            font-size: .87rem; font-family: 'Poppins', sans-serif;
            color: var(--ink); background: transparent;
        }
        .input-wrap input::placeholder { color: var(--ink-soft); }
        .input-wrap select { cursor: pointer; }
        .input-toggle {
            width: 40px; display: flex; align-items: center; justify-content: center;
            color: var(--ink-soft); cursor: pointer; font-size: .82rem;
            border: none; background: transparent; flex-shrink: 0;
        }
        .input-toggle:hover { color: var(--brand); }

        .field-group { margin-bottom: .875rem; }

        /* ── Divider ─────────────────────────────────── */
        .field-divider {
            display: flex; align-items: center; gap: .75rem;
            margin: .75rem 0;
        }
        .field-divider hr { flex: 1; border-color: var(--border); margin: 0; }
        .field-divider span { font-size: .72rem; color: var(--ink-soft); white-space: nowrap; font-weight: 600; }

        /* ── Grid row ────────────────────────────────── */
        .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }

        /* ── Button ──────────────────────────────────── */
        .btn-submit {
            width: 100%; padding: .8rem;
            background: linear-gradient(135deg, var(--brand-dark), var(--brand));
            color: #fff; border: none; border-radius: var(--radius-pill);
            font-family: 'Poppins', sans-serif; font-weight: 700; font-size: .92rem;
            box-shadow: var(--shadow-brand); cursor: pointer;
            transition: transform .2s, box-shadow .2s; margin-top: .5rem;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(79,70,229,.4); }

        /* ── Footer link ─────────────────────────────── */
        .card-footer-link { text-align: center; font-size: .81rem; color: var(--ink-soft); margin-top: 1.1rem; }
        .card-footer-link a { color: var(--brand); font-weight: 700; text-decoration: none; }
        .card-footer-link a:hover { text-decoration: underline; }

        /* ── Copyright ───────────────────────────────── */
        .copyright {
            position: fixed; bottom: .875rem; left: 50%; transform: translateX(-50%);
            font-size: .72rem; color: rgba(255,255,255,.4); z-index: 5; white-space: nowrap;
        }
    </style>
</head>
<body>

    <div class="bg-dots"></div>
    <div class="bg-shape bg-shape-1"></div>
    <div class="bg-shape bg-shape-2"></div>
    <div class="bg-shape bg-shape-3"></div>
    <i class="fas fa-user-plus bg-icon"></i>

    <div class="register-card">

        <div class="card-logo">
            <img src="{{ asset('assets/img/logo.png') }}" alt="AnalystHub Logo">
        </div>
        <div class="card-title">Buat Akun</div>
        <div class="card-sub">Bergabung dengan AnalystHub</div>

        @if($errors->any())
        <div class="alert-err">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Nama Lengkap --}}
            <div class="field-group">
                <label class="field-label">Nama Lengkap</label>
                <div class="input-wrap {{ $errors->has('nama_lengkap') ? 'is-err' : '' }}">
                    <div class="input-icon"><i class="fas fa-user"></i></div>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                           placeholder="Nama lengkap kamu" required>
                </div>
            </div>

            {{-- Email --}}
            <div class="field-group">
                <label class="field-label">Email</label>
                <div class="input-wrap {{ $errors->has('email') ? 'is-err' : '' }}">
                    <div class="input-icon"><i class="fas fa-envelope"></i></div>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="nama@email.com" required>
                </div>
            </div>

            {{-- Password --}}
            <div class="field-group">
                <label class="field-label">Password</label>
                <div class="input-wrap {{ $errors->has('password') ? 'is-err' : '' }}">
                    <div class="input-icon"><i class="fas fa-lock"></i></div>
                    <input type="password" name="password" id="password"
                           placeholder="Min. 6 karakter" minlength="6" required>
                    <button type="button" class="input-toggle" id="togglePassword">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            {{-- Role & Kelas --}}
            <div class="field-row">
                <div class="field-group" style="margin-bottom:0;">
                    <label class="field-label">Role</label>
                    <div class="input-wrap {{ $errors->has('role') ? 'is-err' : '' }}">
                        <div class="input-icon"><i class="fas fa-id-badge"></i></div>
                        <select name="role" id="role" required>
                            <option value="siswa" {{ old('role','siswa') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                            <option value="guru"  {{ old('role') == 'guru'  ? 'selected' : '' }}>Guru</option>
                        </select>
                    </div>
                </div>
                <div class="field-group" id="classContainer" style="margin-bottom:0;">
                    <label class="field-label">Kelas</label>
                    <div class="input-wrap {{ $errors->has('class') ? 'is-err' : '' }}">
                        <div class="input-icon"><i class="fas fa-graduation-cap"></i></div>
                        <input type="text" name="class" id="class" value="{{ old('class') }}"
                               placeholder="Cth: X TKJ">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Daftar <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </form>

        <div class="card-footer-link">
            Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </div>
    </div>

    <div class="copyright">&copy; {{ date('Y') }} AnalystHub System</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password
        const togglePassword = document.querySelector('#togglePassword');
        const password       = document.querySelector('#password');
        const eyeIcon        = document.querySelector('#eyeIcon');
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });

        // Toggle kelas field
        const roleSelect      = document.getElementById('role');
        const classContainer  = document.getElementById('classContainer');
        const classInput      = document.getElementById('class');

        function toggleClassField() {
            if (roleSelect.value === 'guru') {
                classContainer.style.display = 'none';
                classInput.removeAttribute('required');
            } else {
                classContainer.style.display = 'block';
                classInput.setAttribute('required', 'required');
            }
        }
        roleSelect.addEventListener('change', toggleClassField);
        document.addEventListener('DOMContentLoaded', toggleClassField);
    </script>
</body>
</html>