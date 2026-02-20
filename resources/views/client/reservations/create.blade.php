@extends('layouts.app')
@section('title', 'Nouvelle réservation')
@section('page-title', 'Réserver une Table')

@section('content')

<style>
    .card { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); }
    .card-header { border-radius: 14px 14px 0 0 !important; border-bottom: 1px solid #f0f0f0; padding: 18px 24px; }
    .card-header h6 { font-size: 0.9rem; font-weight: 700; color: #1a1a2e; }
    .card-footer { background: #fafafa !important; border-top: 1px solid #f0f0f0; border-radius: 0 0 14px 14px !important; padding: 16px 24px; }

    .form-label { font-size: 0.82rem; font-weight: 600; color: #374151; margin-bottom: 6px; }
    .form-control, .form-select {
        border-radius: 8px; border: 1px solid #e5e7eb; font-size: 0.88rem;
        padding: 10px 14px; transition: border-color 0.2s, box-shadow 0.2s; color: #111827;
    }
    .form-control:focus, .form-select:focus {
        border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.12); outline: none;
    }
    .form-control.is-invalid, .form-select.is-invalid { border-color: #ef4444; }
    .invalid-feedback { font-size: 0.78rem; color: #ef4444; margin-top: 4px; }

    .field-group { background: #fafafa; border: 1px solid #f0f0f0; border-radius: 10px; padding: 16px; }
    .field-group-title {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 1.5px;
        text-transform: uppercase; color: #9ca3af; margin-bottom: 14px;
        display: flex; align-items: center; gap: 8px;
    }
    .field-group-title i { color: #667eea; }

    .btn-submit {
        background: linear-gradient(135deg, #667eea, #764ba2); border: none;
        border-radius: 8px; color: white; font-weight: 600; font-size: 0.88rem;
        padding: 11px 24px; transition: opacity 0.2s, transform 0.2s;
    }
    .btn-submit:hover { opacity: 0.9; transform: translateY(-1px); color: white; }

    .btn-cancel {
        border: 1px solid #e5e7eb; border-radius: 8px; color: #6b7280;
        font-weight: 600; font-size: 0.88rem; padding: 11px 20px;
        background: white; text-decoration: none; transition: all 0.2s;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-cancel:hover { border-color: #d1d5db; background: #f9fafb; color: #374151; }
</style>

<div style="max-width: 620px;">
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-calendar-plus me-2 text-primary"></i>Nouvelle réservation
            </h6>
        </div>
        <div class="card-body p-4">
            <form id="resa-form" action="{{ route('client.reservations.store') }}" method="POST">
                @csrf
                <div class="d-flex flex-column gap-4">

                    <div class="field-group">
                        <div class="field-group-title"><i class="bi bi-grid"></i> Choix de la table</div>
                        <label class="form-label">Table souhaitée</label>
                        <select name="tables_id" class="form-select @error('tables_id') is-invalid @enderror" required>
                            <option value="">-- Sélectionner une table --</option>
                            @foreach($tables as $table)
                                <option value="{{ $table->id }}" {{ old('tables_id') == $table->id ? 'selected' : '' }}>
                                    Table {{ $table->numero }} — {{ ucfirst($table->zone) }} ({{ $table->capacite }} pers. max)
                                </option>
                            @endforeach
                        </select>
                        @error('tables_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="field-group">
                        <div class="field-group-title"><i class="bi bi-calendar3"></i> Date & Participants</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Date de réservation</label>
                                <input type="date" name="date_reservation"
                                    class="form-control @error('date_reservation') is-invalid @enderror"
                                    value="{{ old('date_reservation') }}" min="{{ date('Y-m-d') }}" required>
                                @error('date_reservation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nombre de personnes</label>
                                <input type="number" name="nombre_personnes"
                                    class="form-control @error('nombre_personnes') is-invalid @enderror"
                                    value="{{ old('nombre_personnes') }}" min="1" placeholder="Ex: 4" required>
                                @error('nombre_personnes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="field-group">
                        <div class="field-group-title"><i class="bi bi-clock"></i> Horaires</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Heure de début</label>
                                <input type="time" name="heure_debut"
                                    class="form-control @error('heure_debut') is-invalid @enderror"
                                    value="{{ old('heure_debut') }}" required>
                                @error('heure_debut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Heure de fin</label>
                                <input type="time" name="heure_fin"
                                    class="form-control @error('heure_fin') is-invalid @enderror"
                                    value="{{ old('heure_fin') }}" required>
                                @error('heure_fin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="field-group">
                        <div class="field-group-title"><i class="bi bi-telephone"></i> Contact</div>
                        <label class="form-label">Téléphone de contact</label>
                        <input type="text" name="telephone_contact"
                            class="form-control @error('telephone_contact') is-invalid @enderror"
                            value="{{ old('telephone_contact', auth()->user()->telephone) }}"
                            placeholder="Ex: +228 90 00 00 00" required>
                        @error('telephone_contact')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                </div>
            </form>
        </div>
        <div class="card-footer d-flex gap-3 align-items-center">
            <button type="submit" form="resa-form" class="btn-submit">
                <i class="bi bi-check-circle me-2"></i> Confirmer la réservation
            </button>
            <a href="{{ route('client.reservations.index') }}" class="btn-cancel">
                <i class="bi bi-x"></i> Annuler
            </a>
        </div>
    </div>
</div>

@endsection