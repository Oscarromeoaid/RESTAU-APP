@extends('layouts.app')
@section('title', 'Commandes Cuisine')
@section('page-title', 'Commandes à Préparer')

@section('content')
<div class="card">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-fire me-2 text-danger"></i>Commandes en cuisine</h6>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>N° Commande</th><th>Plats</th><th>Type</th>
                    <th>Table</th><th>Statut</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($commandes as $commande)
                <tr>
                    <td>
                        <span class="fw-bold text-primary">{{ $commande->numero_commande }}</span>
                        <div class="text-muted small">{{ $commande->heure_commande }}</div>
                    </td>
                    <td>
                        @foreach($commande->details as $detail)
                            <span class="badge bg-light text-dark border me-1">
                                {{ $detail->quantite }}x {{ $detail->plat?->nom }}
                            </span>
                        @endforeach
                    </td>
                    <td><span class="badge bg-secondary">{{ $commande->type_commande }}</span></td>
                    <td>{{ $commande->table?->numero ?? '-' }}</td>
                    <td>
                        <span class="badge" style="background-color:{{ $commande->statut?->couleur }}">
                            {{ $commande->statut?->nom }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('cuisinier.commandes.show', $commande) }}"
                            class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                        {{-- Boutons rapides --}}
                        @if($commande->statut?->nom === 'Confirmée')
                        <form action="{{ route('cuisinier.commandes.updateStatut', $commande) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="statut_id"
                                value="{{ \App\Models\Statut::where('nom','En préparation')->first()?->id }}">
                            <button type="submit" class="btn btn-sm btn-outline-purple"
                                style="border-color:#9C27B0;color:#9C27B0">
                                <i class="bi bi-fire"></i> Préparer
                            </button>
                        </form>
                        @elseif($commande->statut?->nom === 'En préparation')
                        <form action="{{ route('cuisinier.commandes.updateStatut', $commande) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="statut_id"
                                value="{{ \App\Models\Statut::where('nom','Prête')->first()?->id }}">
                            <button type="submit" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-check-circle"></i> Prête
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Aucune commande en cuisine</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $commandes->links() }}</div>
</div>
@endsection