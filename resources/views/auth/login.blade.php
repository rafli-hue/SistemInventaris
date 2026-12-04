<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — InvenPro</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            min-height: 100vh;
            background-color: #EEF1FA;
            background-image:
                radial-gradient(circle at 15% 20%, rgba(72, 68, 235, 0.20) 0%, transparent 42%),
                radial-gradient(circle at 85% 80%, rgba(92, 89, 242, 0.22) 0%, transparent 45%),
                radial-gradient(circle at 80% 15%, rgba(14, 165, 233, 0.14) 0%, transparent 35%),
                radial-gradient(#CBD5E1 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 100% 100%, 26px 26px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow-x: hidden;
        }

        /* Dekorasi lingkaran halus serasi dengan warna Dashboard */
        .bg-ring {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }
        .bg-ring-1 {
            width: 380px;
            height: 380px;
            top: -120px;
            left: -100px;
            border: 42px solid rgba(72, 68, 235, 0.07);
        }
        .bg-ring-2 {
            width: 440px;
            height: 440px;
            bottom: -160px;
            right: -120px;
            border: 50px solid rgba(92, 89, 242, 0.08);
        }

        .login-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
            position: relative;
            z-index: 1;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            border-radius: 1.75rem;
            width: 100%;
            max-width: 430px;
            padding: 2.75rem 2.5rem;
            box-shadow: 0 24px 55px rgba(72, 68, 235, 0.12), 0 4px 14px rgba(15, 23, 42, 0.04);
        }

        .brand-badge {
            width: 58px;
            height: 58px;
            border-radius: 1.2rem;
            background: linear-gradient(135deg, #4844EB 0%, #6360FF 100%);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.65rem;
            box-shadow: 0 10px 24px rgba(72, 68, 235, 0.28);
            margin-bottom: 1.25rem;
        }

        .input-group-modern {
            position: relative;
        }
        .input-group-modern .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
            font-size: 1.05rem;
            pointer-events: none;
        }
        .input-group-modern .form-control {
            padding: 0.78rem 1rem 0.78rem 2.75rem;
            border: 1.5px solid #E2E8F0;
            border-radius: 0.85rem;
            background-color: #F8FAFC;
            font-size: 0.93rem;
            color: #0F172A;
            transition: all 0.2s ease;
        }
        .input-group-modern .form-control:focus {
            background-color: #FFFFFF;
            border-color: #4844EB;
            box-shadow: 0 0 0 4px rgba(72, 68, 235, 0.12);
        }
        .toggle-password {
            position: absolute;
            right: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94A3B8;
            padding: 0.25rem;
            cursor: pointer;
        }
        .toggle-password:hover {
            color: #4844EB;
        }

        .btn-primary-inven {
            background: linear-gradient(135deg, #4844EB 0%, #5C59F2 100%);
            border: none;
            color: #FFFFFF;
            border-radius: 0.85rem;
            padding: 0.85rem 1.25rem;
            font-weight: 600;
            font-size: 0.95rem;
            box-shadow: 0 10px 22px rgba(72, 68, 235, 0.25);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-primary-inven:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 26px rgba(72, 68, 235, 0.32);
            color: #FFFFFF;
        }

        .footer-copy {
            text-align: center;
            padding: 1.25rem;
            color: #64748B;
            font-size: 0.8rem;
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body>
    <div class="bg-ring bg-ring-1"></div>
    <div class="bg-ring bg-ring-2"></div>

    <main class="login-wrapper">
        <div class="login-card">
            <div class="text-center mb-4">
                <div class="brand-badge">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <h3 class="fw-bold text-dark mb-1">Masuk ke InvenPro</h3>
                <p class="text-muted small mb-0">Sistem Manajemen Inventaris &amp; Aset</p>
            </div>

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small text-dark mb-1">Alamat Email</label>
                    <div class="input-group-modern">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" id="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="admin@inventaris.test" required autofocus>
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold small text-dark mb-1">Password</label>
                    <div class="input-group-modern">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" id="password" name="password"
                               class="form-control pe-5 @error('password') is-invalid @enderror"
                               placeholder="Masukkan password" required>
                        <button type="button" class="toggle-password" onclick="togglePass()" title="Lihat password">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary-inven w-100">
                    Masuk ke Dashboard <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </form>
        </div>
    </main>

    <footer class="footer-copy">
        &copy; {{ date('Y') }} <strong>InvenPro</strong> — Aplikasi Manajemen Aset Laravel
    </footer>

    <script>
        function togglePass() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>