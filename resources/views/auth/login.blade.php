<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | HR Lex</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --cream:       #F6F0D7;
            --sage-light:  #C5D89D;
            --sage:        #9CAB84;
            --sage-dark:   #89986D;
            --sage-darker: #556044;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            background: var(--cream);
        }

        /* ── LEFT PANEL ──────────────────────────── */
        .login-panel-left {
            flex: 1;
            background: var(--sage-dark);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
            position: relative;
            overflow: hidden;
        }

        /* decorative rings */
        .login-panel-left::before {
            content: '';
            position: absolute;
            width: 480px; height: 480px;
            border-radius: 50%;
            border: 60px solid rgba(197,216,157,.12);
            top: -140px; left: -140px;
        }
        .login-panel-left::after {
            content: '';
            position: absolute;
            width: 320px; height: 320px;
            border-radius: 50%;
            border: 40px solid rgba(246,240,215,.08);
            bottom: -100px; right: -80px;
        }

        .brand-area {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .brand-area .brand-icon {
            font-size: 3.5rem;
            line-height: 1;
            margin-bottom: 14px;
        }

        .brand-area .brand-name {
            font-size: 2.4rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: 1px;
            line-height: 1;
        }

        .brand-area .brand-tagline {
            font-size: .75rem;
            color: rgba(255,255,255,.45);
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-top: 8px;
        }

        .brand-area .brand-divider {
            width: 40px; height: 3px;
            background: var(--sage-light);
            border-radius: 2px;
            margin: 20px auto;
        }

        .brand-area .brand-desc {
            font-size: .88rem;
            color: rgba(255,255,255,.55);
            line-height: 1.7;
            max-width: 280px;
        }

        /* ── RIGHT PANEL ─────────────────────────── */
        .login-panel-right {
            width: 480px;
            flex-shrink: 0;
            background: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
        }

        .login-form-wrap { width: 100%; max-width: 360px; }

        .login-form-wrap .form-heading {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2e2e2e;
            margin-bottom: 6px;
        }

        .login-form-wrap .form-subheading {
            font-size: .85rem;
            color: #888;
            margin-bottom: 32px;
        }

        /* Form controls */
        .form-label {
            font-size: .8rem;
            font-weight: 600;
            color: #444;
            margin-bottom: 5px;
        }

        .input-group-text {
            background: #f8f7f2;
            border-color: #ddd8c8;
            color: #888;
        }

        .form-control {
            border-color: #ddd8c8;
            font-size: .88rem;
            padding: 10px 14px;
            border-radius: 0 7px 7px 0;
            color: #2e2e2e;
        }

        .input-group .input-group-text {
            border-radius: 7px 0 0 7px;
        }

        .form-control:focus {
            border-color: var(--sage);
            box-shadow: 0 0 0 .2rem rgba(156,171,132,.2);
        }

        /* Remember me */
        .form-check-input:checked {
            background-color: var(--sage-dark);
            border-color: var(--sage-dark);
        }

        /* Sign in button */
        .btn-login {
            background: var(--sage-dark);
            border-color: var(--sage-dark);
            color: #fff;
            font-weight: 600;
            padding: 11px;
            border-radius: 8px;
            font-size: .92rem;
            letter-spacing: .3px;
            transition: all .2s;
            width: 100%;
        }

        .btn-login:hover {
            background: var(--sage-darker);
            border-color: var(--sage-darker);
            color: #fff;
            box-shadow: 0 4px 14px rgba(137,152,109,.35);
            transform: translateY(-1px);
        }

        /* Footer */
        .login-copyright {
            margin-top: auto;
            padding-top: 30px;
            font-size: .75rem;
            color: #bbb;
            text-align: center;
        }

        /* Alert */
        .alert-danger {
            background: #fff4f4;
            border-color: #f5c6c6;
            color: #c0392b;
            font-size: .83rem;
            border-radius: 7px;
        }

        /* ── RESPONSIVE ───────────────────────────── */
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .login-panel-left { padding: 40px 30px; min-height: 220px; }
            .login-panel-left::before, .login-panel-left::after { display: none; }
            .brand-area .brand-desc { display: none; }
            .login-panel-right { width: 100%; padding: 40px 30px; }
        }
    </style>
</head>
<body>

{{-- ── LEFT PANEL ── --}}
<div class="login-panel-left">
    <div class="brand-area">
        <div class="brand-icon">🌿</div>
        <div class="brand-name">HR Lex</div>
        <div class="brand-tagline">HR Management System</div>
        <div class="brand-divider"></div>
        <p class="brand-desc">
            A comprehensive platform for managing recruitment, onboarding, training, and employee records.
        </p>
    </div>
</div>

{{-- ── RIGHT PANEL ── --}}
<div class="login-panel-right">
    <div class="login-form-wrap">
        <h2 class="form-heading">Welcome back</h2>
        <p class="form-subheading">Sign in to your account to continue.</p>

        @if ($errors->any())
            <div class="alert alert-danger py-2 mb-3">
                <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" value="{{ old('username') }}"
                           class="form-control" placeholder="Enter your username"
                           required autofocus autocomplete="username">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password"
                           class="form-control" placeholder="Enter your password"
                           required autocomplete="current-password">
                </div>
            </div>

            <div class="mb-4 d-flex align-items-center justify-content-between">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label text-muted" for="remember" style="font-size:.83rem;">
                        Remember me
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
            </button>
        </form>

        <p class="login-copyright">&copy; {{ date('Y') }} HR Lex &mdash; All rights reserved</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
