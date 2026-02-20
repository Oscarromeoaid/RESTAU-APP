@extends('layouts.app')
@section('title', 'Détail commande')
@section('page-title', 'Détail Commande')

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-bag me-2 text-primary"></i>{{ $commande->numero_commande }}</h6>
                <span class="badge" style="background-color:{{ $commande->statut?->couleur }}">
                    {{ $commande->statut?->nom }}
                </span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <small class="text-muted">Client</small>
                        <div class="fw-semibold">{{ $commande->user?->prenom }} {{ $commande->user?->nom }}</div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">Type</small>
                        <div class="fw-semibold">{{ ucfirst(str_replace('_', ' ', $commande->type_commande)) }}</div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">Table</small>
                        <div class="fw-semibold">{{ $commande->table?->numero ?? '-' }}</div>
                    </div>
                </div>
                <table class="table table-sm">
                    <thead>
                        <tr><th>Plat</th><th>Prix unitaire</th><th>Quantité</th><th>Sous-total</th></tr>
                    </thead>
                    <tbody>
                        @foreach($commande->details as $detail)
                        <tr>
                            <td>{{ $detail->plat?->nom }}</td>
                            <td>{{ number_format($detail->prix_unitaire, 0, ',', ' ') }} F</td>
                            <td>{{ $detail->quantite }}</td>
                            <td class="fw-bold">{{ number_format($detail->sous_total, 0, ',', ' ') }} F</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total</td>
                            <td class="fw-bold text-primary">{{ number_format($commande->total_final, 0, ',', ' ') }} F</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-arrow-repeat me-2"></i>Changer le statut</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('manager.commandes.updateStatut', $commande) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="statut_id" class="form-select mb-2">
                        @foreach(\App\Models\Statut::orderBy('ordre')->get() as $statut)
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

        @if(!$commande->paiement)
        <div class="card mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-credit-card me-2"></i>Encaisser</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('manager.paiements.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="commandes_id" value="{{ $commande->id }}">
                    <input type="hidden" name="montant" value="{{ $commande->total_final }}">
                    <select name="mode_paiement" class="form-select mb-2" required>
                        <option value="especes">Espèces</option>
                        <option value="carte_bancaire">Carte bancaire</option>
                        <option value="mobile_money">Mobile Money</option>
                        <option value="cheque">Chèque</option>
                        <option value="virement">Virement</option>
                    </select>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-cash me-1"></i> Encaisser {{ number_format($commande->total_final, 0, ',', ' ') }} F
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="card mb-3">
            <div class="card-body text-center text-success">
                <i class="bi bi-check-circle" style="font-size:2rem"></i>
                <div class="fw-bold mt-2">Payée</div>
                <small class="text-muted">{{ $commande->paiement->mode_paiement }}</small>
            </div>
        </div>
        @endif

        <a href="{{ route('manager.commandes.index') }}" class="btn btn-outline-secondary w-100">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>
@endsection