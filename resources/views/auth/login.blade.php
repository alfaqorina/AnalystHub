<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AnalystHub</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 55%, #4f46e5 100%);
            position: relative;
            overflow: hidden;
        }

        /* ── Background dekorasi ─────────────────────── */
        .bg-dots {
            position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.12) 1px, transparent 1px);
            background-size: 28px 28px;
            z-index: 0;
        }
        .bg-shape {
            position: absolute; border-radius: 50%;
            background: rgba(255,255,255,.06); z-index: 0;
        }
        .bg-shape-1 { width: 380px; height: 380px; top: -120px; left: -120px; }
        .bg-shape-2 { width: 200px; height: 200px; bottom: -60px; right: 10%; background: rgba(255,255,255,.04); }
        .bg-shape-3 { width: 80px;  height: 80px;  top: 30%;     right: 5%;  background: rgba(255,255,255,.08); }
        .bg-icon {
            position: absolute; right: -4%; bottom: -8%;
            font-size: 22rem; color: rgba(255,255,255,.04);
            transform: rotate(-15deg); z-index: 0; pointer-events: none;
        }

        /* ── Card ────────────────────────────────────── */
        .login-card {
            position: relative; z-index: 10;
            width: 100%; max-width: 420px;
            background: var(--card);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            padding: 2.5rem 2.25rem;
        }

        /* ── Header ──────────────────────────────────── */
        .card-logo { display: flex; justify-content: center; margin-bottom: 1.25rem; }
        .card-logo img { max-height: 72px; width: auto; }

        .card-title { font-size: 1.5rem; font-weight: 800; color: var(--ink); letter-spacing: -.5px; text-align: center; margin-bottom: .25rem; }
        .card-sub   { font-size: .83rem; color: var(--ink-soft); text-align: center; margin-bottom: 1.75rem; }

        /* ── Alert ───────────────────────────────────── */
        .alert-err {
            background: #fee2e2; border: 1px solid #fca5a5;
            border-radius: var(--radius-md); padding: .7rem 1rem;
            font-size: .83rem; color: #991b1b; margin-bottom: 1.25rem;
            display: flex; align-items: center; gap: .5rem;
        }
        .alert-ok {
            background: #d1fae5; border: 1px solid #6ee7b7;
            border-radius: var(--radius-md); padding: .7rem 1rem;
            font-size: .83rem; color: #065f46; margin-bottom: 1.25rem;
            display: flex; align-items: center; gap: .5rem;
        }

        /* ── Form ────────────────────────────────────── */
        .field-label {
            display: block; font-size: .72rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: .8px;
            color: var(--ink-soft); margin-bottom: .4rem;
        }
        .input-wrap {
            display: flex; align-items: center;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-md);
            background: var(--card); overflow: hidden;
            transition: border-color .2s, box-shadow .2s;
        }
        .input-wrap:focus-within {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(79,70,229,.12);
        }
        .input-wrap.is-err { border-color: #ef4444; }
        .input-icon {
            width: 44px; display: flex; align-items: center; justify-content: center;
            color: var(--ink-soft); font-size: .9rem; flex-shrink: 0;
        }
        .input-wrap input {
            flex: 1; border: none; outline: none; padding: .75rem .5rem .75rem 0;
            font-size: .9rem; font-family: 'Poppins', sans-serif;
            color: var(--ink); background: transparent;
        }
        .input-wrap input::placeholder { color: var(--ink-soft); }
        .input-toggle {
            width: 44px; display: flex; align-items: center; justify-content: center;
            color: var(--ink-soft); cursor: pointer; font-size: .85rem;
            border: none; background: transparent; flex-shrink: 0;
        }
        .input-toggle:hover { color: var(--brand); }

        .field-group { margin-bottom: 1.1rem; }

        /* ── Button ──────────────────────────────────── */
        .btn-submit {
            width: 100%; padding: .85rem;
            background: linear-gradient(135deg, var(--brand-dark), var(--brand));
            color: #fff; border: none; border-radius: var(--radius-pill);
            font-family: 'Poppins', sans-serif; font-weight: 700; font-size: .95rem;
            box-shadow: var(--shadow-brand); cursor: pointer;
            transition: transform .2s, box-shadow .2s; margin-top: .75rem;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(79,70,229,.4); }

        /* ── Footer link ─────────────────────────────── */
        .card-footer-link { text-align: center; font-size: .82rem; color: var(--ink-soft); margin-top: 1.25rem; }
        .card-footer-link a { color: var(--brand); font-weight: 700; text-decoration: none; }
        .card-footer-link a:hover { text-decoration: underline; }

        /* ── Copyright ───────────────────────────────── */
        .copyright {
            position: fixed; bottom: 1rem; left: 50%; transform: translateX(-50%);
            font-size: .72rem; color: rgba(255,255,255,.45); z-index: 5; white-space: nowrap;
        }
    </style>
</head>
<body>

    <div class="bg-dots"></div>
    <div class="bg-shape bg-shape-1"></div>
    <div class="bg-shape bg-shape-2"></div>
    <div class="bg-shape bg-shape-3"></div>
    <i class="fas fa-fingerprint bg-icon"></i>

    <div class="login-card">

        <div class="card-logo">
            <img src="{{ asset('assets/img/logo.png') }}" alt="AnalystHub Logo">
        </div>
        <div class="card-title">Selamat Datang</div>
        <div class="card-sub">Masuk ke AnalystHub System</div>

        @if($errors->any())
        <div class="alert-err">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        @if(session('status'))
        <div class="alert-ok">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('status') }}</span>
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="field-group">
                <label class="field-label">Email</label>
                <div class="input-wrap {{ $errors->has('email') ? 'is-err' : '' }}">
                    <div class="input-icon"><i class="fas fa-envelope"></i></div>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="nama@email.com" required autofocus>
                </div>
            </div>

            <div class="field-group">
                <label class="field-label">Password</label>
                <div class="input-wrap {{ $errors->has('password') ? 'is-err' : '' }}">
                    <div class="input-icon"><i class="fas fa-lock"></i></div>
                    <input type="password" name="password" id="password"
                           placeholder="Minimal 6 karakter" required>
                    <button type="button" class="input-toggle" id="togglePassword">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Masuk <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </form>

        <div class="card-footer-link">
            Belum punya akun? Hubungi admin.</a>
        </div>
    </div>

    <div class="copyright">&copy; {{ date('Y') }} AnalystHub System</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password       = document.querySelector('#password');
        const eyeIcon        = document.querySelector('#eyeIcon');

        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>