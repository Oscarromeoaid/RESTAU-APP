@extends('layouts.app')
@section('title', 'Modifier table')
@section('page-title', 'Modifier Table')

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

    .btn-save {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        border: none; border-radius: 8px; font-weight: 600; color: #fff;
        font-size: 0.85rem; padding: 10px 24px; transition: opacity 0.2s, transform 0.2s;
    }
    .btn-save:hover { opacity: 0.9; transform: translateY(-1px); color: #fff; }

    .btn-cancel {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 10px 20px; border-radius: 8px;
        border: 1px solid #e5e7eb; background: #fff; color: #6b7280;
        font-size: 0.85rem; font-weight: 600; text-decoration: none; transition: all 0.15s;
    }
    .btn-cancel:hover { background: #f8f9ff; border-color: #4f46e5; color: #4f46e5; }
</style>

<div style="max-width: 560px;">
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-pencil me-2" style="color:#f59e0b"></i>Modifier table {{ $table->numero }}
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.tables.update', $table) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Numéro</label>
                        <input type="text" name="numero"
                            class="form-control @error('numero') is-invalid @enderror"
                            value="{{ old('numero', $table->numero) }}" required>
                        @error('numero')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Capacité</label>
                        <input type="number" name="capacite"
                            class="form-control @error('capacite') is-invalid @enderror"
                            value="{{ old('capacite', $table->capacite) }}" min="1" required>
                        @error('capacite')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Zone</label>
                        <select name="zone" class="form-select" required>
                            <option value="interieur" {{ old('zone', $table->zone) == 'interieur' ? 'selected' : '' }}>Intérieur</option>
                            <option value="terrasse"  {{ old('zone', $table->zone) == 'terrasse'  ? 'selected' : '' }}>Terrasse</option>
                            <option value="vip"       {{ old('zone', $table->zone) == 'vip'       ? 'selected' : '' }}>VIP</option>
                            <option value="jardin"    {{ old('zone', $table->zone) == 'jardin'    ? 'selected' : '' }}>Jardin</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-select" required>
                            <option value="libre"        {{ old('statut', $table->statut) == 'libre'        ? 'selected' : '' }}>Libre</option>
                            <option value="occupee"      {{ old('statut', $table->statut) == 'occupee'      ? 'selected' : '' }}>Occupée</option>
                            <option value="reservee"     {{ old('statut', $table->statut) == 'reservee'     ? 'selected' : '' }}>Réservée</option>
                            <option value="hors_service" {{ old('statut', $table->statut) == 'hors_service' ? 'selected' : '' }}>Hors service</option>
                        </select>
                    </div>
                    <div class="col-12 d-flex gap-2 pt-2">
                        <button type="submit" class="btn-save">
                            <i class="bi bi-check-lg me-1"></i> Enregistrer les modifications
                        </button>
                        <a href="{{ route('manager.tables.index') }}" class="btn-cancel">Annuler</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection