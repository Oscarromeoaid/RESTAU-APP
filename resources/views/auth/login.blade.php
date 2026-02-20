<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — RestauApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&family=DM+Serif+Display&display=swap');

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh; display: flex;
            background: #f8f9ff;
        }

        /* ─── Panneau gauche ─── */
        .panel-left {
            width: 440px; flex-shrink: 0;
            background: linear-gradient(145deg, #1e1b4b 0%, #312e81 45%, #4f46e5 80%, #667eea 100%);
            display: flex; flex-direction: column; justify-content: space-between;
            padding: 48px 44px; position: relative; overflow: hidden;
        }
        .panel-left::before {
            content: ''; position: absolute;
            width: 380px; height: 380px; border-radius: 50%;
            background: rgba(255,255,255,0.05); top: -120px; right: -80px;
        }
        .panel-left::after {
            content: ''; position: absolute;
            width: 260px; height: 260px; border-radius: 50%;
            background: rgba(255,255,255,0.04); bottom: -60px; left: -50px;
        }

        .brand { display: flex; align-items: center; gap: 12px; position: relative; z-index: 1; }
        .brand-icon {
            width: 42px; height: 42px; border-radius: 11px;
            background: rgba(255,255,255,0.15);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; color: #fff;
        }
        .brand-name { font-family: 'DM Serif Display', serif; font-size: 1.35rem; color: #fff; }

        .panel-text { position: relative; z-index: 1; }
        .panel-text h2 {
            font-family: 'DM Serif Display', serif;
            font-size: 2.2rem; color: #fff; line-height: 1.25; margin-bottom: 14px;
        }
        .panel-text p { font-size: 0.88rem; color: rgba(255,255,255,0.6); line-height: 1.65; }

        .roles-list { display: flex; flex-direction: column; gap: 8px; position: relative; z-index: 1; }
        .role-pill {
            display: flex; align-items: center; gap: 10px;
            background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);
            border-radius: 9px; padding: 9px 14px;
            color: rgba(255,255,255,0.8); font-size: 0.8rem; font-weight: 500;
        }
        .role-pill i { opacity: 0.65; }

        /* ─── Panneau droit ─── */
        .panel-right {
            flex: 1; display: flex; align-items: center;
            justify-content: center; padding: 48px 32px;
        }
        .form-box { width: 100%; max-width: 400px; }

        .form-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.85rem; color: #1a1a2e; margin-bottom: 6px;
        }
        .form-subtitle { font-size: 0.85rem; color: #9ca3af; margin-bottom: 32px; }
        .form-subtitle a { color: #4f46e5; font-weight: 600; text-decoration: none; }
        .form-subtitle a:hover { text-decoration: underline; }

        .alert-status {
            background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 9px;
            padding: 11px 14px; font-size: 0.82rem; color: #15803d;
            margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
        }

        .form-group { margin-bottom: 18px; }
        label.field-label {
            display: block; font-size: 0.72rem; font-weight: 700;
            letter-spacing: 0.9px; text-transform: uppercase; color: #9ca3af; margin-bottom: 7px;
        }
        .input-wrap { position: relative; }
        .input-wrap .fi {
            position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
            color: #c4c9d4; font-size: 0.9rem; pointer-events: none;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%; border: 1.5px solid #e5e7eb; border-radius: 9px;
            padding: 10px 12px 10px 38px;
            font-size: 0.88rem; font-family: 'DM Sans', sans-serif;
            color: #1f2937; background: #fff; outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        input:focus { border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.12); }
        input.is-invalid { border-color: #ef4444; }
        .invalid-msg { font-size: 0.74rem; color: #ef4444; margin-top: 5px; }

        .form-extras {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;
        }
        .remember { display: flex; align-items: center; gap: 7px; font-size: 0.82rem; color: #6b7280; cursor: pointer; }
        .remember input { width: 15px; height: 15px; accent-color: #4f46e5; cursor: pointer; }
        .forgot { font-size: 0.82rem; color: #4f46e5; font-weight: 600; text-decoration: none; }
        .forgot:hover { text-decoration: underline; }

        .btn-submit {
            width: 100%; border: none; border-radius: 9px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff; font-family: 'DM Sans', sans-serif;
            font-size: 0.88rem; font-weight: 700; padding: 12px;
            cursor: pointer; letter-spacing: 0.3px;
            transition: opacity 0.2s, transform 0.15s;
        }
        .btn-submit:hover { opacity: 0.91; transform: translateY(-1px); }

        .register-cta {
            text-align: center; font-size: 0.84rem; color: #6b7280; margin-top: 28px;
        }
        .register-cta a { color: #4f46e5; font-weight: 700; text-decoration: none; }
        .register-cta a:hover { text-decoration: underline; }

        @media (max-width: 768px) {
            .panel-left { display: none; }
            .panel-right { padding: 32px 20px; }
        }
    </style>
</head>
<body>

<div class="panel-left">
    <div class="brand">
        <div class="brand-icon"><i class="bi bi-shop"></i></div>
        <span class="brand-name">RestauApp</span>
    </div>
    <div class="panel-text">
        <h2>Bienvenue dans votre espace</h2>
        <p>Connectez-vous pour accéder à votre tableau de bord et gérer vos activités en temps réel.</p>
    </div>
    <div class="roles-list">
        <div class="role-pill"><i class="bi bi-shield-check"></i> Admin &amp; Manager</div>
        <div class="role-pill"><i class="bi bi-person-badge"></i> Serveur &amp; Cuisinier</div>
        <div class="role-pill"><i class="bi bi-truck"></i> Livreur</div>
        <div class="role-pill"><i class="bi bi-person-heart"></i> Client</div>
    </div>
</div>

<div class="panel-right">
    <div class="form-box">
        <h1 class="form-title">Connexion</h1>
        <p class="form-subtitle">Nouveau client ? <a href="{{ route('register') }}">Créer un compte</a></p>

        @if (session('status'))
            <div class="alert-status"><i class="bi bi-check-circle"></i> {{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label class="field-label" for="email">Adresse email</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope fi"></i>
                    <input type="email" id="email" name="email"
                        value="{{ old('email') }}" placeholder="vous@exemple.com"
                        class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                        autocomplete="email" autofocus required>
                </div>
                @error('email')<div class="invalid-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="field-label" for="password">Mot de passe</label>
                <div class="input-wrap">
                    <i class="bi bi-lock fi"></i>
                    <input type="password" id="password" name="password"
                        placeholder="••••••••"
                        class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                        autocomplete="current-password" required>
                </div>
                @error('password')<div class="invalid-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-extras">
                <label class="remember">
                    <input type="checkbox" name="remember"> Se souvenir de moi
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot">Mot de passe oublié ?</a>
                @endif
            </div>

            <button type="submit" class="btn-submit">
                <i class="bi bi-box-arrow-in-right" style="margin-right:6px"></i>Se connecter
            </button>
        </form>

        <div class="register-cta">
            Pas encore client ? <a href="{{ route('register') }}">Créer votre compte gratuitement</a>
        </div>
    </div>
</div>

</body>
</html>