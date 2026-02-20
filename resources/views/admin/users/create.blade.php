@extends('layouts.app')
@section('title', 'Créer un utilisateur')
@section('page-title', 'Nouvel Utilisateur')

@section('content')

<style>
    .card { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); }
    .card-header { border-radius: 14px 14px 0 0 !important; border-bottom: 1px solid #f0f0f0; padding: 18px 24px; }
    .card-header h6 { font-size: 0.9rem; font-weight: 700; color: #1a1a2e; }

    .form-label {
        font-size: 0.78rem; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase;
        color: #9ca3af; margin-bottom: 6px;
    }
    .form-control, .form-select {
        border: 1px solid #e5e7eb; border-radius: 8px;
        font-size: 0.88rem; color: #374151; padding: 9px 12px;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.12); outline: none;
    }
    .form-control.is-invalid { border-color: #ef4444; }
    .invalid-feedback { font-size: 0.78rem; color: #ef4444; margin-top: 4px; }

    .form-hint {
        font-size: 0.75rem; color: #9ca3af; margin-top: 4px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none; border-radius: 8px; font-weight: 600;
        font-size: 0.85rem; padding: 10px 24px; transition: opacity 0.2s, transform 0.2s;
    }
    .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); background: linear-gradient(135deg, #667eea, #764ba2); }

    .btn-cancel {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 10px 20px; border-radius: 8px;
        border: 1px solid #e5e7eb; background: #fff; color: #6b7280;
        font-size: 0.85rem; font-weight: 600; text-decoration: none; transition: all 0.15s;
    }
    .btn-cancel:hover { background: #f8f9ff; border-color: #4f46e5; color: #4f46e5; }

    .section-title {
        font-size: 0.78rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;
        color: #9ca3af; margin: 24px 0 12px; padding-bottom: 8px; border-bottom: 1px solid #f3f4f6;
    }
</style>

<div style="max-width: 640px;">
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-person-plus me-2 text-primary"></i>Créer un utilisateur
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="row g-3">

                    <div class="section-title col-12 mb-0">Informations personnelles</div>

                    <div class="col-md-6">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom"
                            class="form-control @error('nom') is-invalid @enderror"
                            value="{{ old('nom') }}" placeholder="Ex : Dupont" required>
                        @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom"
                            class="form-control @error('prenom') is-invalid @enderror"
                            value="{{ old('prenom') }}" placeholder="Ex : Jean" required>
                        @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" placeholder="jean@exemple.com" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Téléphone</label>
                        <input type="text" name="telephone"
                            class="form-control @error('telephone') is-invalid @enderror"
                            value="{{ old('telephone') }}" placeholder="+228 XX XX XX XX" required>
                        @error('telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="section-title col-12 mb-0">Accès & sécurité</div>

                    <div class="col-md-6">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password"
                            class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Rôle</label>
                        <select name="roles_id" class="form-select @error('roles_id') is-invalid @enderror" required>
                            <option value="">-- Choisir un rôle --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ old('roles_id') == $role->id ? 'selected' : '' }}>
                                    {{ $role->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('roles_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12 d-flex gap-2 pt-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Créer l'utilisateur
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn-cancel">Annuler</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection