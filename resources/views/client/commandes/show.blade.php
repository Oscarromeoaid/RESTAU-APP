@extends('layouts.app')
@section('title', 'Ma commande')
@section('page-title', 'Détail Commande')

@section('content')

<style>
    .card { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); }
    .card-header { border-radius: 14px 14px 0 0 !important; border-bottom: 1px solid #f0f0f0; padding: 18px 24px; }
    .card-header h6 { font-size: 0.9rem; font-weight: 700; color: #1a1a2e; }

    .info-block { margin-bottom: 20px; }
    .info-block .info-label { font-size: 0.72rem; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: #9ca3af; margin-bottom: 4px; }
    .info-block .info-value { font-size: 0.95rem; font-weight: 600; color: #111827; }

    .adresse-box {
        display: flex; align-items: flex-start; gap: 10px;
        background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 14px;
        margin-bottom: 20px;
    }
    .adresse-box i { color: #16a34a; margin-top: 2px; }
    .adresse-box .adresse-label { font-size: 0.72rem; color: #16a34a; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }
    .adresse-box .adresse-val { font-weight: 600; color: #111827; font-size: 0.9rem; }

    .table thead th {
        font-size: 0.72rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;
        color: #9ca3af; border-bottom: 1px solid #f3f4f6; padding: 12px 20px; background: #fafafa;
    }
    .table tbody td { padding: 14px 20px; vertical-align: middle; border-bottom: 1px solid #f9fafb; font-size: 0.88rem; color: #374151; }
    .table tbody tr:last-child td { border-bottom: none; }
    .table tfoot td { padding: 14px 20px; font-weight: 700; border-top: 2px solid #f0f0f0; }

    .total-final { font-size: 1.3rem; font-weight: 800; color: #4f46e5; }

    /* Tracker */
    .tracker { display: flex; flex-direction: column; gap: 0; }
    .tracker-step { display: flex; align-items: flex-start; gap: 14px; position: relative; padding-bottom: 20px; }
    .tracker-step:last-child { padding-bottom: 0; }
    .tracker-step::before {
        content: ''; position: absolute; left: 15px; top: 32px;
        width: 2px; bottom: 0; background: #f0f0f0;
    }
    .tracker-step:last-child::before { display: none; }
    .tracker-dot {
        width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 0.85rem;
        position: relative; z-index: 1;
    }
    .tracker-dot.done { background: linear-gradient(135deg, #43e97b, #38f9d7); color: white; }
    .tracker-dot.active { background: linear-gradient(135deg, #667eea, #764ba2); color: white; box-shadow: 0 0 0 4px rgba(102,126,234,0.15); }
    .tracker-dot.pending { background: #f3f4f6; color: #d1d5db; }
    .tracker-label { padding-top: 5px; }
    .tracker-label .step-name { font-size: 0.88rem; font-weight: 600; color: #111827; }
    .tracker-label .step-name.pending { color: #9ca3af; font-weight: 400; }
    .tracker-label .step-sub { font-size: 0.75rem; color: #9ca3af; }

    .btn-retour {
        display: flex; align-items: center; gap: 8px; justify-content: center;
        padding: 12px; border: 1px solid #e5e7eb; border-radius: 10px;
        color: #6b7280; text-decoration: none; font-size: 0.85rem; font-weight: 600;
        transition: all 0.2s; background: white;
    }
    .btn-retour:hover { border-color: #667eea; color: #667eea; background: #f8f7ff; }
</style>

<div class="row g-4">

    {{-- ── DÉTAILS ── --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-bag me-2 text-primary"></i>
                    <span style="color:#4f46e5">#{{ $commande->numero_commande }}</span>
                </h6>
                <span class="badge rounded-pill" style="background-color:{{ $commande->statut?->couleur }}; font-size:0.75rem; padding:6px 12px;">
                    {{ $commande->statut?->nom }}
                </span>
            </div>
            <div class="card-body p-4">

                {{-- Infos --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="info-block">
                            <div class="info-label">Type</div>
                            <div class="info-value">{{ ucfirst(str_replace('_', ' ', $commande->type_commande)) }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-block">
                            <div class="info-label">Date</div>
                            <div class="info-value">{{ \Carbon\Carbon::parse($commande->date)->locale('fr')->isoFormat('D MMM YYYY') }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-block">
                            <div class="info-label">Heure</div>
                            <div class="info-value">{{ $commande->heure_commande }}</div>
                        </div>
                    </div>
                </div>

                @if($commande->adresse_livraison)
                <div class="adresse-box mb-4">
                    <i class="bi bi-geo-alt-fill"></i>
                    <div>
                        <div class="adresse-label">Adresse de livraison</div>
                        <div class="adresse-val">{{ $commande->adresse_livraison }}</div>
                    </div>
                </div>
                @endif

                {{-- Tableau plats --}}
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
                            <td style="font-weight:600">{{ $detail->plat?->nom }}</td>
                            <td>{{ number_format($detail->prix_unitaire, 0, ',', ' ') }} <small class="text-muted">FCFA</small></td>
                            <td><span style="background:#ede9fe;color:#6d28d9;padding:2px 8px;border-radius:6px;font-weight:700;font-size:0.82rem">{{ $detail->quantite }}x</span></td>
                            <td style="font-weight:700">{{ number_format($detail->sous_total, 0, ',', ' ') }} <small class="text-muted">FCFA</small></td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end" style="color:#6b7280;font-size:0.85rem">Total à payer</td>
                            <td class="total-final">{{ number_format($commande->total_final, 0, ',', ' ') }} <span style="font-size:0.85rem;font-weight:400;color:#9ca3af">FCFA</span></td>
                        </tr>
                    </tfoot>
                </table>

            </div>
        </div>
    </div>

    {{-- ── SUIVI ── --}}
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-geo-alt me-2 text-primary"></i>Suivi de commande</h6>
            </div>
            <div class="card-body p-4">
                @php
                    $etapes = [
                        ['nom' => 'En attente',     'icon' => 'bi-clock'],
                        ['nom' => 'Confirmée',      'icon' => 'bi-check'],
                        ['nom' => 'En préparation', 'icon' => 'bi-fire'],
                        ['nom' => 'Prête',          'icon' => 'bi-bell'],
                        ['nom' => 'Livrée',         'icon' => 'bi-house-check'],
                    ];
                    $statutActuel = $commande->statut?->nom;
                    $indexActuel  = collect($etapes)->search(fn($e) => $e['nom'] === $statutActuel);
                @endphp
                <div class="tracker">
                    @foreach($etapes as $i => $etape)
                        @php
                            $isDone   = $i < $indexActuel;
                            $isActive = $i === $indexActuel;
                            $isPending = $i > $indexActuel;
                        @endphp
                        <div class="tracker-step">
                            <div class="tracker-dot {{ $isDone ? 'done' : ($isActive ? 'active' : 'pending') }}">
                                <i class="bi {{ $isDone ? 'bi-check-lg' : $etape['icon'] }}"></i>
                            </div>
                            <div class="tracker-label">
                                <div class="step-name {{ $isPending ? 'pending' : '' }}">{{ $etape['nom'] }}</div>
                                @if($isActive)
                                    <div class="step-sub">En cours...</div>
                                @elseif($isDone)
                                    <div class="step-sub">Terminé ✓</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <a href="{{ route('client.commandes.index') }}" class="btn-retour">
            <i class="bi bi-arrow-left"></i> Retour à mes commandes
        </a>
    </div>

</div>
@endsection