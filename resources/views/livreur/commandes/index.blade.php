@extends('layouts.app')
@section('title', 'Mes Livraisons')
@section('page-title', 'Mes Livraisons')

@section('content')

<style>
    .card { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); }
    .card-header { border-radius: 14px 14px 0 0 !important; border-bottom: 1px solid #f0f0f0; padding: 18px 24px; }
    .card-header h6 { font-size: 0.9rem; font-weight: 700; color: #1a1a2e; }

    .table thead th {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;
        color: #9ca3af; border-bottom: 1px solid #f3f4f6; padding: 12px 20px; background: #fafafa;
    }
    .table tbody td {
        padding: 14px 20px; vertical-align: middle; border-bottom: 1px solid #f9fafb;
        font-size: 0.88rem; color: #374151;
    }
    .table tbody tr:last-child td { border-bottom: none; }
    .table tbody tr { transition: background 0.15s; }
    .table tbody tr:hover td { background: #f8f9ff; }

    .cmd-num { font-weight: 700; color: #4f46e5; font-size: 0.9rem; }
    .cmd-num::before { content: '#'; opacity: 0.5; font-size: 0.75rem; }

    .client-nom { font-weight: 600; color: #111827; font-size: 0.88rem; }
    .client-tel { font-size: 0.78rem; color: #6b7280; margin-top: 2px; }

    .adresse-txt { font-size: 0.85rem; color: #374151; max-width: 200px; }
    .heure-txt { font-size: 0.82rem; color: #6b7280; }

    /* Boutons action */
    .btn-eye {
        width: 32px; height: 32px; border-radius: 8px;
        border: 1px solid #e5e7eb; background: #fff; color: #6b7280;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.85rem; transition: all 0.15s; text-decoration: none;
    }
    .btn-eye:hover { background: #f3f4ff; border-color: #4f46e5; color: #4f46e5; }

    .btn-action {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 12px; border-radius: 8px; font-size: 0.78rem; font-weight: 600;
        border: none; cursor: pointer; transition: all 0.15s; text-decoration: none;
    }
    .btn-prendre {
        background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;
    }
    .btn-prendre:hover { background: #1d4ed8; color: #fff; border-color: #1d4ed8; }

    .btn-livree {
        background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0;
    }
    .btn-livree:hover { background: #16a34a; color: #fff; border-color: #16a34a; }

    .empty-state { padding: 64px 24px; text-align: center; }
    .empty-state .empty-icon {
        width: 80px; height: 80px; background: #f3f4f6; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; margin: 0 auto 20px; color: #d1d5db;
    }
    .empty-state h6 { font-weight: 700; color: #111827; margin-bottom: 6px; }
    .empty-state p { color: #6b7280; font-size: 0.88rem; }

    .card-footer {
        background: #fafafa !important;
        border-top: 1px solid #f0f0f0;
        border-radius: 0 0 14px 14px !important;
        padding: 12px 20px;
    }
</style>

<div class="card">
    <div class="card-header">
        <h6 class="mb-0">
            <i class="bi bi-truck me-2 text-primary"></i>Liste des livraisons
        </h6>
    </div>

    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>N° Commande</th>
                    <th>Client</th>
                    <th>Adresse</th>
                    <th>Heure souhaitée</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($commandes as $commande)
                <tr>
                    <td><span class="cmd-num">{{ $commande->numero_commande }}</span></td>
                    <td>
                        <div class="client-nom">{{ $commande->user?->prenom }} {{ $commande->user?->nom }}</div>
                        <div class="client-tel"><i class="bi bi-telephone me-1"></i>{{ $commande->user?->telephone ?? '—' }}</div>
                    </td>
                    <td><span class="adresse-txt">{{ $commande->adresse_livraison ?? '—' }}</span></td>
                    <td>
                        <span class="heure-txt">
                            <i class="bi bi-clock me-1"></i>{{ $commande->heure_livraison_souhaitee ?? '—' }}
                        </span>
                    </td>
                    <td>
                        <span class="badge rounded-pill"
                            style="background-color:{{ $commande->statut?->couleur }}; font-size:0.72rem; padding:5px 10px;">
                            {{ $commande->statut?->nom }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('livreur.commandes.show', $commande) }}" class="btn-eye">
                                <i class="bi bi-eye"></i>
                            </a>
                            @if($commande->statut?->nom === 'Prête')
                            <form action="{{ route('livreur.commandes.updateStatut', $commande) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="statut_id"
                                    value="{{ \App\Models\Statut::where('nom','En livraison')->first()?->id }}">
                                <button type="submit" class="btn-action btn-prendre">
                                    <i class="bi bi-truck"></i> Prendre
                                </button>
                            </form>
                            @elseif($commande->statut?->nom === 'En livraison')
                            <form action="{{ route('livreur.commandes.updateStatut', $commande) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="statut_id"
                                    value="{{ \App\Models\Statut::where('nom','Livrée')->first()?->id }}">
                                <button type="submit" class="btn-action btn-livree">
                                    <i class="bi bi-check-circle"></i> Livrée
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-truck"></i></div>
                            <h6>Aucune livraison pour le moment</h6>
                            <p>Les commandes à livrer apparaîtront ici.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $commandes->links() }}
    </div>
</div>

@endsection