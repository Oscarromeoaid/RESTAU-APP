<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte — RestauApp</title>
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
            background: linear-gradient(145deg, #064e3b 0%, #065f46 40%, #059669 75%, #34d399 100%);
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
            font-size: 2.1rem; color: #fff; line-height: 1.25; margin-bottom: 14px;
        }
        .panel-text p { font-size: 0.88rem; color: rgba(255,255,255,0.65); line-height: 1.65; }

        .perks-list { display: flex; flex-direction: column; gap: 10px; position: relative; z-index: 1; }
        .perk {
            display: flex; align-items: flex-start; gap: 12px;
            color: rgba(255,255,255,0.85); font-size: 0.82rem;
        }
        .perk-icon {
            width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0;
            background: rgba(255,255,255,0.15);
            display: flex; align-items: center; justify-content: center; font-size: 0.9rem;
        }
        .perk-text strong { display: block; font-weight: 600; margin-bottom: 1px; }
        .perk-text span { opacity: 0.65; font-size: 0.78rem; }

        /* ─── Panneau droit ─── */
        .panel-right {
            flex: 1; display: flex; align-items: center;
            justify-content: center; padding: 40px 32px;
        }
        .form-box { width: 100%; max-width: 420px; }

        .form-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.8rem; color: #1a1a2e; margin-bottom: 6px;
        }
        .form-subtitle { font-size: 0.85rem; color: #9ca3af; margin-bottom: 28px; }
        .form-subtitle a { color: #059669; font-weight: 600; text-decoration: none; }
        .form-subtitle a:hover { text-decoration: underline; }

        .client-notice {
            background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 9px;
            padding: 11px 14px; font-size: 0.81rem; color: #15803d;
            margin-bottom: 24px; display: flex; align-items: center; gap: 8px;
        }

        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        .form-group { margin-bottom: 16px; }
        label.field-label {
            display: block; font-size: 0.72rem; font-weight: 700;
            letter-spacing: 0.9px; text-transform: uppercase; color: #9ca3af; margin-bottom: 6px;
        }
        .input-wrap { position: relative; }
        .input-wrap .fi {
            position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
            color: #c4c9d4; font-size: 0.88rem; pointer-events: none;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="tel"] {
            width: 100%; border: 1.5px solid #e5e7eb; border-radius: 9px;
            padding: 10px 12px 10px 38px;
            font-size: 0.87rem; font-family: 'DM Sans', sans-serif;
            color: #1f2937; background: #fff; outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        input:focus { border-color: #059669; box-shadow: 0 0 0 3px rgba(5,150,105,0.12); }
        input.is-invalid { border-color: #ef4444; }
        .invalid-msg { font-size: 0.74rem; color: #ef4444; margin-top: 4px; }

        .btn-submit {
            width: 100%; border: none; border-radius: 9px;
            background: linear-gradient(135deg, #059669, #065f46);
            color: #fff; font-family: 'DM Sans', sans-serif;
            font-size: 0.88rem; font-weight: 700; padding: 12px;
            cursor: pointer; letter-spacing: 0.3px; margin-top: 8px;
            transition: opacity 0.2s, transform 0.15s;
        }
        .btn-submit:hover { opacity: 0.91; transform: translateY(-1px); }

        .login-cta {
            text-align: center; font-size: 0.84rem; color: #6b7280; margin-top: 24px;
        }
        .login-cta a { color: #059669; font-weight: 700; text-decoration: none; }
        .login-cta a:hover { text-decoration: underline; }

        @media (max-width: 768px) {
            .panel-left { display: none; }
            .panel-right { padding: 32px 20px; }
            .row-2 { grid-template-columns: 1fr; }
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
        <h2>Rejoignez notre communauté</h2>
        <p>Créez votre compte client et profitez de tous nos services en ligne.</p>
    </div>

    <div class="perks-list">
        <div class="perk">
            <div class="perk-icon"><i class="bi bi-bag-heart"></i></div>
            <div class="perk-text">
                <strong>Commandes en ligne</strong>
                <span>Commandez vos plats favoris facilement</span>
            </div>
        </div>
        <div class="perk">
            <div class="perk-icon"><i class="bi bi-calendar-check"></i></div>
            <div class="perk-text">
                <strong>Réservations</strong>
                <span>Réservez votre table à l'avance</span>
            </div>
        </div>
        <div class="perk">
            <div class="perk-icon"><i class="bi bi-clock-history"></i></div>
            <div class="perk-text">
                <strong>Historique complet</strong>
                <span>Retrouvez toutes vos commandes passées</span>
            </div>
        </div>
    </div>
</div>

<div class="panel-right">
    <div class="form-box">
        <h1 class="form-title">Créer un compte</h1>
        <p class="form-subtitle">Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></p>

        <div class="client-notice">
            <i class="bi bi-info-circle"></i>
            L'inscription est réservée aux clients. Les autres accès sont gérés par l'administration.
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="row-2">
                <div class="form-group">
                    <label class="field-label" for="prenom">Prénom</label>
                    <div class="input-wrap">
                        <i class="bi bi-person fi"></i>
                        <input type="text" id="prenom" name="prenom"
                            value="{{ old('prenom') }}" placeholder="Jean"
                            class="{{ $errors->has('prenom') ? 'is-invalid' : '' }}"
                            autocomplete="given-name" required>
                    </div>
                    @error('prenom')<div class="invalid-msg">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="field-label" for="nom">Nom</label>
                    <div class="input-wrap">
                        <i class="bi bi-person fi"></i>
                        <input type="text" id="nom" name="nom"
                            value="{{ old('nom') }}" placeholder="Dupont"
                            class="{{ $errors->has('nom') ? 'is-invalid' : '' }}"
                            autocomplete="family-name" required>
                    </div>
                    @error('nom')<div class="invalid-msg">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label class="field-label" for="email">Adresse email</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope fi"></i>
                    <input type="email" id="email" name="email"
                        value="{{ old('email') }}" placeholder="vous@exemple.com"
                        class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                        autocomplete="email" required>
                </div>
                @error('email')<div class="invalid-msg">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="field-label" for="telephone">Téléphone</label>
                <div class="input-wrap">
                    <i class="bi bi-telephone fi"></i>
                    <input type="tel" id="telephone" name="telephone"
                        value="{{ old('telephone') }}" placeholder="+228 XX XX XX XX"
                        class="{{ $errors->has('telephone') ? 'is-invalid' : '' }}"
                        autocomplete="tel" required>
                </div>
                @error('telephone')<div class="invalid-msg">{{ $message }}</div>@enderror
            </div>

            <div class="row-2">
                <div class="form-group">
                    <label class="field-label" for="password">Mot de passe</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock fi"></i>
                        <input type="password" id="password" name="password"
                            placeholder="••••••••"
                            class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                            autocomplete="new-password" required>
                    </div>
                    @error('password')<div class="invalid-msg">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="field-label" for="password_confirmation">Confirmer</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock-fill fi"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="••••••••"
                            autocomplete="new-password" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="bi bi-person-plus" style="margin-right:6px"></i>Créer mon compte
            </button>
        </form>

        <div class="login-cta">
            Déjà client ? <a href="{{ route('login') }}">Se connecter</a>
        </div>
    </div>
</div>

</body>
</html>