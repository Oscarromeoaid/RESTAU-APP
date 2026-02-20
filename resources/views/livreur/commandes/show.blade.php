@extends('layouts.app')
@section('title', 'Détail livraison')
@section('page-title', 'Détail Livraison')

@section('content')

<style>
    .card { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); }
    .card-header { border-radius: 14px 14px 0 0 !important; border-bottom: 1px solid #f0f0f0; padding: 18px 24px; }
    .card-header h6 { font-size: 0.9rem; font-weight: 700; color: #1a1a2e; }

    /* Meta */
    .meta-label {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase;
        color: #9ca3af; margin-bottom: 4px;
    }
    .meta-value { font-size: 0.9rem; font-weight: 600; color: #111827; }
    .meta-sub { font-size: 0.82rem; color: #4f46e5; margin-top: 2px; font-weight: 500; }

    /* Adresse box */
    .adresse-box {
        background: #f8f9ff; border: 1px solid #e0e7ff; border-radius: 10px;
        padding: 16px 20px; margin-bottom: 20px;
    }
    .adresse-box .adresse-label {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;
        color: #9ca3af; margin-bottom: 6px;
    }
    .adresse-box .adresse-value { font-size: 1.05rem; font-weight: 700; color: #1e1b4b; }

    /* Notes */
    .notes-box {
        background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px;
        padding: 12px 16px; font-size: 0.85rem; color: #92400e; margin-bottom: 20px;
    }
    .notes-box i { color: #f59e0b; }

    /* Table contenu */
    .table thead th {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;
        color: #9ca3af; border-bottom: 1px solid #f3f4f6; padding: 10px 16px; background: #fafafa;
    }
    .table tbody td {
        padding: 12px 16px; vertical-align: middle; border-bottom: 1px solid #f9fafb;
        font-size: 0.88rem; color: #374151;
    }
    .table tbody tr:last-child td { border-bottom: none; }
    .plat-nom { font-weight: 600; color: #111827; }
    .qty-badge {
        background: #f3f4f6; color: #374151; font-size: 0.78rem;
        font-weight: 700; padding: 3px 10px; border-radius: 6px;
    }

    /* Sidebar */
    .form-label {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase;
        color: #9ca3af; margin-bottom: 6px;
    }
    .form-select {
        border: 1px solid #e5e7eb; border-radius: 8px;
        font-size: 0.88rem; color: #374151; padding: 9px 12px;
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .form-select:focus { border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.12); outline: none; }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none; border-radius: 8px; font-weight: 600;
        font-size: 0.85rem; transition: opacity 0.2s, transform 0.2s;
    }
    .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); background: linear-gradient(135deg, #667eea, #764ba2); }

    .btn-back {
        display: flex; align-items: center; justify-content: center; gap: 6px;
        width: 100%; padding: 9px 16px; border-radius: 8px;
        border: 1px solid #e5e7eb; background: #fff; color: #6b7280;
        font-size: 0.85rem; font-weight: 600; text-decoration: none;
        transition: all 0.15s;
    }
    .btn-back:hover { background: #f8f9ff; border-color: #4f46e5; color: #4f46e5; }
</style>

<div class="row g-4">

    {{-- Détail principal --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-truck me-2 text-primary"></i>{{ $commande->numero_commande }}
                </h6>
                <span class="badge rounded-pill"
                    style="background-color:{{ $commande->statut?->couleur }}; font-size:0.72rem; padding:5px 12px;">
                    {{ $commande->statut?->nom }}
                </span>
            </div>
            <div class="card-body">

                {{-- Meta client & heure --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="meta-label">Client</div>
                        <div class="meta-value">{{ $commande->user?->prenom }} {{ $commande->user?->nom }}</div>
                        <div class="meta-sub"><i class="bi bi-telephone me-1"></i>{{ $commande->user?->telephone ?? '—' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="meta-label">Heure souhaitée</div>
                        <div class="meta-value">
                            <i class="bi bi-clock me-1 text-muted"></i>
                            {{ $commande->heure_livraison_souhaitee ?? 'Non précisée' }}
                        </div>
                    </div>
                </div>

                {{-- Adresse --}}
                <div class="adresse-box">
                    <div class="adresse-label"><i class="bi bi-geo-alt me-1"></i>Adresse de livraison</div>
                    <div class="adresse-value">{{ $commande->adresse_livraison ?? 'Non précisée' }}</div>
                </div>

                {{-- Notes --}}
                @if($commande->notes_speciales)
                <div class="notes-box">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ $commande->notes_speciales }}
                </div>
                @endif

                {{-- Contenu commande --}}
                <div class="meta-label mb-2">Contenu de la commande</div>
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Plat</th>
                            <th>Quantité</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commande->details as $detail)
                        <tr>
                            <td><span class="plat-nom">{{ $detail->plat?->nom }}</span></td>
                            <td><span class="qty-badge">× {{ $detail->quantite }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-arrow-repeat me-2"></i>Mettre à jour</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('livreur.commandes.updateStatut', $commande) }}" method="POST">
                    @csrf @method('PATCH')
                    <label class="form-label">Statut</label>
                    <select name="statut_id" class="form-select mb-3">
                        @foreach(\App\Models\Statut::whereIn('nom', ['En livraison', 'Livrée'])->orderBy('ordre')->get() as $statut)
                            <option value="{{ $statut->id }}"
                                {{ $commande->statut_id == $statut->id ? 'selected' : '' }}>
                                {{ $statut->nom }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-lg me-1"></i> Mettre à jour
                    </button>
                </form>
            </div>
        </div>

        <a href="{{ route('livreur.commandes.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Retour aux livraisons
        </a>
    </div>
</div>

@endsection