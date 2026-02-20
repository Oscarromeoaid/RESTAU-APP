@extends('layouts.app')
@section('title', 'Détail commande')
@section('page-title', 'Détail Commande')

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-bag me-2 text-primary"></i>{{ $commande->numero_commande }}
                </h6>
                <span class="badge" style="background-color:{{ $commande->statut?->couleur }}">
                    {{ $commande->statut?->nom }}
                </span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <small class="text-muted">Type</small>
                        <div class="fw-semibold">{{ ucfirst(str_replace('_',' ',$commande->type_commande)) }}</div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">Table</small>
                        <div class="fw-semibold">{{ $commande->table?->numero ?? '-' }}</div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">Heure commande</small>
                        <div class="fw-semibold">{{ $commande->heure_commande }}</div>
                    </div>
                </div>

                @if($commande->notes_speciales)
                <div class="alert alert-warning py-2">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ $commande->notes_speciales }}
                </div>
                @endif

                <h6 class="fw-bold mt-3">Plats à préparer</h6>
                @foreach($commande->details as $detail)
                <div class="d-flex align-items-center gap-3 p-3 border rounded mb-2">
                    <div style="width:40px;height:40px;background:#f0f0f0;border-radius:8px;display:flex;align-items:center;justify-content:center">
                        <i class="bi bi-egg-fried text-muted"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold">{{ $detail->plat?->nom }}</div>
                        @if($detail->plat?->ingredients)
                            <small class="text-muted">{{ $detail->plat->ingredients }}</small>
                        @endif
                    </div>
                    <div class="badge bg-primary fs-6">x{{ $detail->quantite }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-arrow-repeat me-2"></i>Mettre à jour</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('cuisinier.commandes.updateStatut', $commande) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="statut_id" class="form-select mb-2">
                        @foreach(\App\Models\Statut::whereIn('nom',['En préparation','Prête'])->orderBy('ordre')->get() as $statut)
                            <option value="{{ $statut->id }}"
                                {{ $commande->statut_id == $statut->id ? 'selected' : '' }}>
                                {{ $statut->nom }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check me-1"></i> Mettre à jour
                    </button>
                </form>
            </div>
        </div>

        <a href="{{ route('cuisinier.commandes.index') }}" class="btn btn-outline-secondary w-100">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>
@endsection