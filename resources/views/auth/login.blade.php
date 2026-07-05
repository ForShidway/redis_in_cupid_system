<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Cupid System</title>
    <meta name="description" content="Login ke Cupid Relationship Analytics System">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #e84393; --secondary: #6c3aff; }
        body {
            font-family: 'Inter', sans-serif;
            background: #0f0f1a;
            color: #e8e8f0;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(232,67,147,0.12) 0%, transparent 70%);
            top: -200px; left: -200px;
            border-radius: 50%;
            animation: pulse 6s ease-in-out infinite;
        }
        body::after {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(108,58,255,0.12) 0%, transparent 70%);
            bottom: -200px; right: -200px;
            border-radius: 50%;
            animation: pulse 6s ease-in-out infinite reverse;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.15); }
        }
        .login-card {
            background: #1a1a2e;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 10;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
        }
        .login-logo { text-align: center; margin-bottom: 1.5rem; }
        .login-logo .heart { font-size: 3rem; display: block; margin-bottom: 0.5rem; }
        .login-logo h2 {
            font-size: 1.5rem; font-weight: 700;
            background: linear-gradient(135deg, #e84393, #6c3aff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
        }
        .login-logo p { color: #8888aa; font-size: 0.85rem; margin: 0.25rem 0 0; }
        .form-control {
            background: #1e1e35;
            border: 1px solid rgba(255,255,255,0.1);
            color: #e8e8f0;
            border-radius: 10px;
            padding: 0.65rem 1rem;
        }
        .form-control:focus {
            background: #1e1e35;
            border-color: var(--primary);
            color: #e8e8f0;
            box-shadow: 0 0 0 3px rgba(232,67,147,0.15);
        }
        .form-control::placeholder { color: #8888aa; }
        .form-label { color: #8888aa; font-size: 0.82rem; font-weight: 500; }
        .btn-login {
            background: linear-gradient(135deg, #e84393, #c1206f);
            color: #fff; border: none;
            border-radius: 10px;
            padding: 0.7rem;
            font-weight: 600;
            font-size: 0.95rem;
            width: 100%;
            transition: opacity 0.2s, transform 0.15s;
        }
        .btn-login:hover { opacity: 0.88; transform: translateY(-1px); color: #fff; }
        .alert-err {
            background: rgba(255,68,102,0.12);
            border: 1px solid rgba(255,68,102,0.3);
            color: #ff9aaa;
            border-radius: 10px;
            font-size: 0.85rem;
        }
        .input-icon { position: relative; }
        .input-icon i {
            position: absolute;
            left: 0.85rem; top: 50%;
            transform: translateY(-50%);
            color: #8888aa; font-size: 0.9rem;
            pointer-events: none;
        }
        .input-icon .form-control { padding-left: 2.25rem; }
        .divider { text-align: center; color: #8888aa; font-size: 0.75rem; margin: 1rem 0; }
        .info-box {
            background: rgba(108,58,255,0.1);
            border: 1px solid rgba(108,58,255,0.25);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.8rem;
            color: #b8a4ff;
        }
        .form-check-input:checked { background-color: var(--primary); border-color: var(--primary); }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-logo">
        <span class="heart">💘</span>
        <h2>Cupid System</h2>
        <p>Relationship Analytics & Prediction</p>
    </div>

    @if(session('status'))
        <div class="alert alert-dark-success mb-3" style="background:rgba(0,212,170,0.12);border:1px solid rgba(0,212,170,0.3);color:#6efcda;border-radius:10px;font-size:0.85rem;padding:0.65rem 1rem;">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-err mb-3 p-3">
            <i class="bi bi-exclamation-circle me-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-icon">
                <i class="bi bi-envelope"></i>
                <input id="email" type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', 'admin@cupid.com') }}"
                       placeholder="admin@cupid.com" required autofocus>
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-icon">
                <i class="bi bi-lock"></i>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="••••••••" required>
            </div>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label class="form-check-label" for="remember" style="color:#8888aa;font-size:0.82rem;">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn-login">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
        </button>
    </form>

    <div class="divider mt-3">Informasi Sistem</div>
    <div class="info-box">
        <i class="bi bi-info-circle me-1"></i>
        Versi 1.0 — Direct MySQL (Tanpa Redis). Dataset: 100.000 pasangan CUPID.
    </div>
</div>
</body>
</html>
