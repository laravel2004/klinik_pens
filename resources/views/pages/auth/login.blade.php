<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klinik Pens Eksmed - Login</title>

    <link rel="stylesheet" href="{{ asset('assets/compiled/css/app.css') }}">
    <style>
        :root{
            --primary:#0ea5a4;
            --primary-dark:#0b7f7e;
            --accent:#2563eb;
            --bg-soft:#f0f9ff;
            --text:#0f172a;
            --muted:#64748b;
            --danger-bg:#fef2f2;
            --danger-text:#991b1b;
            --warn-bg:#fffbeb;
            --warn-text:#92400e;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
            color: var(--text);
            background: linear-gradient(180deg, #f8fafc 0%, #eef7ff 100%);
            min-height: 100vh;
        }

        .auth-wrap {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr;
        }

        @media (min-width: 1024px) {
            .auth-wrap { grid-template-columns: 1.1fr 1fr; }
        }

        .auth-left {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 20px;
        }

        .panel {
            width: 100%;
            max-width: 460px;
            background: #fff;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
            padding: 28px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
        }

        .brand-badge {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 24px rgba(37, 99, 235, .25);
        }

        .brand h1 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.2;
        }

        .brand p {
            margin: 4px 0 0;
            font-size: 13px;
            color: var(--muted);
        }

        .title {
            margin: 16px 0 6px;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -.01em;
        }

        .subtitle {
            margin: 0 0 20px;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .alert {
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 14px;
            font-size: 14px;
        }

        .alert-danger { background: var(--danger-bg); color: var(--danger-text); }
        .alert-warn { background: var(--warn-bg); color: var(--warn-text); }

        .form-group { margin-bottom: 14px; }

        .label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .input-wrap {
            position: relative;
        }

        .input {
            width: 100%;
            height: 46px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            padding: 0 14px;
            font-size: 14px;
            color: #0f172a;
            background: #fff;
            outline: none;
            transition: .2s ease;
        }

        .input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .15);
        }

        .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 6px 0 18px;
            font-size: 13px;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #475569;
        }

        .remember input {
            width: 16px;
            height: 16px;
        }

        .link {
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
        }

        .link:hover { text-decoration: underline; }

        .btn {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .01em;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            box-shadow: 0 10px 20px rgba(37, 99, 235, .25);
            transition: transform .15s ease, opacity .2s ease;
        }

        .btn:hover { opacity: .95; transform: translateY(-1px); }

        .footer-note {
            margin-top: 16px;
            text-align: center;
            font-size: 13px;
            color: var(--muted);
        }

        .copyright {
            margin-top: 18px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
        }

        .auth-right {
            display: none;
            background: radial-gradient(circle at 20% 20%, #22d3ee 0%, #0ea5a4 40%, #2563eb 100%);
            color: #fff;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }

        .auth-right::before {
            content: "";
            position: absolute;
            width: 380px;
            height: 380px;
            border-radius: 999px;
            background: rgba(255,255,255,.12);
            top: -120px;
            right: -80px;
        }

        .auth-right::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 999px;
            background: rgba(255,255,255,.08);
            bottom: -100px;
            left: -80px;
        }

        @media (min-width: 1024px) {
            .auth-right {
                display: flex;
                align-items: center;
                justify-content: center;
            }
        }

        .right-content {
            position: relative;
            z-index: 2;
            max-width: 520px;
        }

        .right-title {
            font-size: 34px;
            line-height: 1.2;
            margin: 0 0 12px;
            font-weight: 800;
        }

        .right-subtitle {
            margin: 0 0 26px;
            font-size: 16px;
            line-height: 1.7;
            opacity: .95;
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0,1fr));
            gap: 12px;
        }

        .feature {
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 14px;
            padding: 12px;
            backdrop-filter: blur(2px);
        }

        .feature strong {
            display: block;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .feature span {
            font-size: 13px;
            opacity: .95;
        }
    </style>
</head>
<body>
<div class="auth-wrap">
    <section class="auth-left">
        <div class="panel">
            <div class="brand">
                <div class="brand-badge">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M13 11V5a1 1 0 1 0-2 0v6H5a1 1 0 1 0 0 2h6v6a1 1 0 1 0 2 0v-6h6a1 1 0 1 0 0-2h-6z" fill="#fff"/>
                    </svg>
                </div>
                <div>
                    <h1>Klinik Pens Eksmed</h1>
                    <p>Sistem Pelayanan Kesehatan</p>
                </div>
            </div>

            <h2 class="title">Selamat Datang</h2>
            <p class="subtitle">Silakan masuk menggunakan akun staf untuk mengelola data pasien, jadwal, dan layanan klinik.</p>

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-warn">
                    <ul style="margin:0; padding-left: 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf

                <div class="form-group">
                    <label class="label" for="email">Email</label>
                    <div class="input-wrap">
                        <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@klinik.com" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label class="label" for="password">Password</label>
                    <div class="input-wrap">
                        <input class="input" id="password" name="password" type="password" placeholder="Masukkan password" required>
                    </div>
                </div>

                <div class="row">
                    <label class="remember">
                        <input type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>
                    <a href="#" class="link">Lupa password?</a>
                </div>

                <button class="btn" type="submit">Masuk ke Dashboard</button>
            </form>

            <p class="footer-note">Belum punya akun? <a href="#" class="link">Hubungi admin</a></p>
            <p class="copyright">&copy; {{ date('Y') }} Klinik Pens Eksmed</p>
        </div>
    </section>

    <aside class="auth-right">
        <div class="right-content">
            <h3 class="right-title">Layanan Kesehatan Modern & Terpercaya</h3>
            <p class="right-subtitle">Klinik Pens Eksmed berkomitmen menghadirkan pelayanan terbaik dengan proses yang cepat, akurat, dan berorientasi pada kenyamanan pasien.</p>

            <div class="feature-grid">
                <div class="feature">
                    <strong>Konsultasi Dokter</strong>
                    <span>Penjadwalan rapi dan respons cepat.</span>
                </div>
                <div class="feature">
                    <strong>Layanan Laboratorium</strong>
                    <span>Hasil pemeriksaan tepat dan aman.</span>
                </div>
                <div class="feature">
                    <strong>Data Pasien Terpusat</strong>
                    <span>Akses riwayat lebih mudah.</span>
                </div>
                <div class="feature">
                    <strong>Pelayanan Ramah</strong>
                    <span>Fokus pada kepuasan dan empati.</span>
                </div>
            </div>
        </div>
    </aside>
</div>
</body>
</html>
