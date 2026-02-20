@extends('layouts.app')
@section('title', 'Nouveau plat')
@section('page-title', 'Nouveau Plat')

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
    textarea.form-control { resize: none; }
    .form-control.is-invalid { border-color: #ef4444; }
    .invalid-feedback { font-size: 0.78rem; color: #ef4444; margin-top: 4px; }

    .section-title {
        font-size: 0.78rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;
        color: #9ca3af; margin: 20px 0 12px; padding-bottom: 8px; border-bottom: 1px solid #f3f4f6;
    }

    /* Toggle permanent */
    .toggle-row {
        display: flex; align-items: center; gap: 12px;
        background: #f8f9ff; border: 1px solid #e0e7ff; border-radius: 10px; padding: 12px 16px;
    }
    .form-check-input {
        width: 18px; height: 18px; border-radius: 4px; border: 1.5px solid #c7d2fe;
        cursor: pointer; accent-color: #4f46e5;
    }
    .toggle-label { font-size: 0.88rem; font-weight: 600; color: #374151; cursor: pointer; }
    .toggle-label small { font-weight: 400; color: #9ca3af; font-size: 0.78rem; display: block; margin-top: 2px; }

    /* Jours checkboxes */
    .jours-grid { display: flex; flex-wrap: wrap; gap: 8px; }
    .jour-chip {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 12px; border-radius: 8px; border: 1px solid #e5e7eb;
        background: #fff; font-size: 0.82rem; font-weight: 600; color: #374151;
        cursor: pointer; transition: all 0.15s; user-select: none;
    }
    .jour-chip input[type="checkbox"] { display: none; }
    .jour-chip:has(input:checked) { background: #eef2ff; border-color: #a5b4fc; color: #4f46e5; }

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

<div style="max-width: 720px;">
    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">
                <i class="bi bi-plus-circle me-2 text-primary"></i>Créer un plat
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('manager.plats.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">

                    <div class="section-title col-12 mb-0">Informations générales</div>

                    <div class="col-md-6">
                        <label class="form-label">Nom du plat</label>
                        <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                            value="{{ old('nom') }}" placeholder="Ex : Thiéboudiène" required>
                        @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Prix (FCFA)</label>
                        <input type="number" name="prix" class="form-control @error('prix') is-invalid @enderror"
                            value="{{ old('prix') }}" min="0" placeholder="Ex : 3500" required>
                        @error('prix')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"
                            placeholder="Décrivez ce plat en quelques mots…">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Ingrédients</label>
                        <textarea name="ingredients" class="form-control" rows="2"
                            placeholder="Ex : riz, tomates, poisson, légumes…">{{ old('ingredients') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Catégorie</label>
                        <select name="type_plats_id" class="form-select @error('type_plats_id') is-invalid @enderror" required>
                            <option value="">-- Choisir --</option>
                            @foreach($typePlats as $type)
                                <option value="{{ $type->id }}" {{ old('type_plats_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('type_plats_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="section-title col-12 mb-0">Disponibilité</div>

                    <div class="col-12">
                        <label class="toggle-row" for="est_permanent">
                            <input type="checkbox" name="est_permanent" id="est_permanent" class="form-check-input"
                                value="1" {{ old('est_permanent') ? 'checked' : '' }} onchange="toggleJours(this)">
                            <div>
                                <span class="toggle-label">Plat permanent
                                    <small>Disponible tous les jours sans restriction</small>
                                </span>
                            </div>
                        </label>
                    </div>
                    <div class="col-12" id="jours-section" style="display:none">
                        <label class="form-label">Jours de disponibilité</label>
                        <div class="jours-grid">
                            @foreach($jours as $jour)
                            <label class="jour-chip" for="jour_{{ $jour->id }}">
                                <input type="checkbox" name="jours[]" value="{{ $jour->id }}"
                                    id="jour_{{ $jour->id }}"
                                    {{ in_array($jour->id, old('jours', [])) ? 'checked' : '' }}>
                                {{ $jour->nom }}
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-12 d-flex gap-2 pt-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Créer le plat
                        </button>
                        <a href="{{ route('manager.plats.index') }}" class="btn-cancel">Annuler</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function toggleJours(checkbox) {
    document.getElementById('jours-section').style.display = checkbox.checked ? 'none' : 'block';
}
document.addEventListener('DOMContentLoaded', function() {
    const cb = document.getElementById('est_permanent');
    document.getElementById('jours-section').style.display = cb.checked ? 'none' : 'block';
});
</script>
@endpush