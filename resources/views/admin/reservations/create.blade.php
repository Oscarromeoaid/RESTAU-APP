@extends('layouts.app')
@section('title', 'Nouvelle réservation')
@section('page-title', 'Nouvelle Réservation')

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

    .section-title {
        font-size: 0.78rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;
        color: #9ca3af; margin: 20px 0 12px; padding-bottom: 8px; border-bottom: 1px solid #f3f4f6;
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
</style>

<div style="max-width: 640px;">
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-calendar-plus me-2 text-primary"></i>Créer une réservation
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.reservations.store') }}" method="POST">
                @csrf
                <div class="row g-3">

                    <div class="section-title col-12 mb-0">Client & table</div>

                    <div class="col-md-6">
                        <label class="form-label">Client</label>
                        <select name="users_id" class="form-select @error('users_id') is-invalid @enderror" required>
                            <option value="">-- Choisir --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->prenom }} {{ $user->nom }}</option>
                            @endforeach
                        </select>
                        @error('users_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Table</label>
                        <select name="tables_id" class="form-select @error('tables_id') is-invalid @enderror" required>
                            <option value="">-- Choisir --</option>
                            @foreach($tables as $table)
                                <option value="{{ $table->id }}">{{ $table->numero }} ({{ $table->capacite }}p — {{ $table->zone }})</option>
                            @endforeach
                        </select>
                        @error('tables_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="section-title col-12 mb-0">Date & horaire</div>

                    <div class="col-md-6">
                        <label class="form-label">Date</label>
                        <input type="date" name="date_reservation"
                            class="form-control @error('date_reservation') is-invalid @enderror"
                            value="{{ old('date_reservation') }}" min="{{ date('Y-m-d') }}" required>
                        @error('date_reservation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nombre de personnes</label>
                        <input type="number" name="nombre_personnes"
                            class="form-control @error('nombre_personnes') is-invalid @enderror"
                            value="{{ old('nombre_personnes') }}" min="1" placeholder="Ex : 4" required>
                        @error('nombre_personnes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Heure début</label>
                        <input type="time" name="heure_debut"
                            class="form-control @error('heure_debut') is-invalid @enderror"
                            value="{{ old('heure_debut') }}" required>
                        @error('heure_debut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Heure fin</label>
                        <input type="time" name="heure_fin"
                            class="form-control @error('heure_fin') is-invalid @enderror"
                            value="{{ old('heure_fin') }}" required>
                        @error('heure_fin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="section-title col-12 mb-0">Contact</div>

                    <div class="col-12">
                        <label class="form-label">Téléphone contact</label>
                        <input type="text" name="telephone_contact"
                            class="form-control @error('telephone_contact') is-invalid @enderror"
                            value="{{ old('telephone_contact') }}" placeholder="+228 XX XX XX XX" required>
                        @error('telephone_contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12 d-flex gap-2 pt-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Créer la réservation
                        </button>
                        <a href="{{ route('admin.reservations.index') }}" class="btn-cancel">Annuler</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection