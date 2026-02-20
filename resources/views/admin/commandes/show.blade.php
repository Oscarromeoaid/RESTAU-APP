@extends('layouts.app')
@section('title', 'Détail commande')
@section('page-title', 'Détail Commande')

@section('content')

<style>
    .card { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); }
    .card-header { border-radius: 14px 14px 0 0 !important; border-bottom: 1px solid #f0f0f0; padding: 18px 24px; }
    .card-header h6 { font-size: 0.9rem; font-weight: 700; color: #1a1a2e; }

    .meta-label {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase;
        color: #9ca3af; margin-bottom: 4px;
    }
    .meta-value { font-size: 0.9rem; font-weight: 600; color: #111827; }

    .info-box {
        background: #f8f9ff; border: 1px solid #e0e7ff; border-radius: 10px;
        padding: 14px 18px; margin-bottom: 16px;
    }
    .info-box .info-label {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;
        color: #9ca3af; margin-bottom: 4px;
    }
    .info-box .info-value { font-size: 0.95rem; font-weight: 700; color: #1e1b4b; }

    .notes-box {
        background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px;
        padding: 12px 16px; font-size: 0.85rem; color: #92400e; margin-bottom: 20px;
    }
    .notes-box i { color: #f59e0b; }

    .table thead th {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;
        color: #9ca3af; border-bottom: 1px solid #f3f4f6; padding: 10px 16px; background: #fafafa;
    }
    .table tbody td {
        padding: 12px 16px; vertical-align: middle; border-bottom: 1px solid #f9fafb;
        font-size: 0.88rem; color: #374151;
    }
    .table tbody tr:last-child td { border-bottom: none; }
    .table tfoot td { padding: 12px 16px; border-top: 2px solid #f3f4f6; }

    .plat-nom { font-weight: 600; color: #111827; }
    .cmd-total { font-weight: 800; color: #4f46e5; font-size: 1rem; }
    .cmd-total small { font-weight: 500; color: #9ca3af; font-size: 0.72rem; margin-left: 2px; }

    /* Sidebar */
    .form-label {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase;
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

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none; border-radius: 8px; font-weight: 600;
        font-size: 0.85rem; transition: opacity 0.2s, transform 0.2s;
    }
    .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); background: linear-gradient(135deg, #667eea, #764ba2); }

    .btn-success {
        background: linear-gradient(135deg, #10b981, #059669);
        border: none; border-radius: 8px; font-weight: 600; font-size: 0.85rem;
        transition: opacity 0.2s, transform 0.2s;
    }
    .btn-success:hover { opacity: 0.9; transform: translateY(-1px); background: linear-gradient(135deg, #10b981, #059669); }

    .btn-back {
        display: flex; align-items: center; justify-content: center; gap: 6px;
        width: 100%; padding: 9px 16px; border-radius: 8px;
        border: 1px solid #e5e7eb; background: #fff; color: #6b7280;
        font-size: 0.85rem; font-weight: 600; text-decoration: none; transition: all 0.15s;
    }
    .btn-back:hover { background: #f8f9ff; border-color: #4f46e5; color: #4f46e5; }

    .paid-card {
        text-align: center; padding: 28px 16px;
        background: #f0fdf4; border-radius: 10px; border: 1px solid #bbf7d0;
    }
    .paid-card .paid-icon {
        width: 56px; height: 56px; background: #dcfce7; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; color: #16a34a; margin: 0 auto 10px;
    }
    .paid-card .paid-label { font-weight: 700; color: #15803d; font-size: 0.95rem; }
    .paid-card .paid-mode { font-size: 0.78rem; color: #6b7280; margin-top: 4px; }
</style>

<div class="row g-4">

    {{-- Détail principal --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-bag me-2 text-primary"></i>{{ $commande->numero_commande }}
                </h6>
                <span class="badge rounded-pill"
                    style="background-color:{{ $commande->statut?->couleur }}; font-size:0.72rem; padding:5px 12px;">
                    {{ $commande->statut?->nom }}
                </span>
            </div>
            <div class="card-body">

                {{-- Meta --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="meta-label">Client</div>
                        <div class="meta-value">{{ $commande->user?->prenom }} {{ $commande->user?->nom }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="meta-label">Type</div>
                        <div class="meta-value">{{ ucfirst(str_replace('_', ' ', $commande->type_commande)) }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="meta-label">Table</div>
                        <div class="meta-value">{{ $commande->table?->numero ?? '—' }}</div>
                    </div>
                </div>

                {{-- Adresse livraison --}}
                @if($commande->adresse_livraison)
                <div class="info-box">
                    <div class="info-label"><i class="bi bi-geo-alt me-1"></i>Adresse de livraison</div>
                    <div class="info-value">{{ $commande->adresse_livraison }}</div>
                </div>
                @endif

                {{-- Notes --}}
                @if($commande->notes_speciales)
                <div class="notes-box">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ $commande->notes_speciales }}
                </div>
                @endif

                {{-- Tableau plats --}}
                <div class="meta-label mb-2">Plats commandés</div>
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Plat</th>
                            <th>Prix unitaire</th>
                            <th>Qté</th>
                            <th>Sous-total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commande->details as $detail)
                        <tr>
                            <td><span class="plat-nom">{{ $detail->plat?->nom }}</span></td>
                            <td>{{ number_format($detail->prix_unitaire, 0, ',', ' ') }} <small class="text-muted">FCFA</small></td>
                            <td>{{ $detail->quantite }}</td>
                            <td class="fw-bold">{{ number_format($detail->sous_total, 0, ',', ' ') }} <small class="text-muted">FCFA</small></td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end" style="color:#6b7280; font-size:0.78rem; font-weight:700; letter-spacing:1px; text-transform:uppercase;">
                                Total
                            </td>
                            <td>
                                <span class="cmd-total">
                                    {{ number_format($commande->total_final, 0, ',', ' ') }}
                                    <small>FCFA</small>
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                </table>

            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="col-md-4">

        {{-- Changer statut --}}
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-arrow-repeat me-2"></i>Changer le statut</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.commandes.updateStatut', $commande) }}" method="POST">
                    @csrf @method('PATCH')
                    <label class="form-label">Statut</label>
                    <select name="statut_id" class="form-select mb-3">
                        @foreach(\App\Models\Statut::orderBy('ordre')->get() as $statut)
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

        {{-- Encaisser / Payée --}}
        @if(!$commande->paiement)
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-credit-card me-2"></i>Encaisser</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.paiements.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="commandes_id" value="{{ $commande->id }}">
                    <input type="hidden" name="montant" value="{{ $commande->total_final }}">
                    <label class="form-label">Mode de paiement</label>
                    <select name="mode_paiement" class="form-select mb-3" required>
                        <option value="especes">Espèces</option>
                        <option value="carte_bancaire">Carte bancaire</option>
                        <option value="mobile_money">Mobile Money</option>
                        <option value="cheque">Chèque</option>
                        <option value="virement">Virement</option>
                    </select>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-cash me-1"></i>
                        Encaisser {{ number_format($commande->total_final, 0, ',', ' ') }} FCFA
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="card mb-3">
            <div class="card-body">
                <div class="paid-card">
                    <div class="paid-icon"><i class="bi bi-check-lg"></i></div>
                    <div class="paid-label">Commande payée</div>
                    <div class="paid-mode">{{ $commande->paiement->mode_paiement }}</div>
                </div>
            </div>
        </div>
        @endif

        <a href="{{ route('admin.commandes.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Retour aux commandes
        </a>
    </div>
</div>

@endsection