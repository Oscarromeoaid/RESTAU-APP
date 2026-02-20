@extends('layouts.app')
@section('title', 'Paiements')
@section('page-title', 'Gestion des Paiements')

@section('content')

<style>
    .card { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); }
    .card-header { border-radius: 14px 14px 0 0 !important; border-bottom: 1px solid #f0f0f0; padding: 18px 24px; }
    .card-header h6 { font-size: 0.9rem; font-weight: 700; color: #1a1a2e; }

    /* Stat cards */
    .stat-card {
        border: none; border-radius: 14px; padding: 20px 24px; color: #fff;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .stat-card .stat-label { font-size: 0.75rem; font-weight: 600; opacity: 0.85; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 6px; }
    .stat-card .stat-value { font-size: 1.6rem; font-weight: 800; letter-spacing: -0.5px; }
    .stat-card .stat-value small { font-size: 0.8rem; font-weight: 500; opacity: 0.75; margin-left: 4px; }
    .stat-card .stat-icon { font-size: 2.2rem; opacity: 0.3; }

    .stat-card-neutral {
        background: #fff; border-radius: 14px; padding: 20px 24px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.06);
    }
    .stat-card-neutral .stat-label { font-size: 0.72rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: #9ca3af; margin-bottom: 6px; }
    .stat-card-neutral .stat-value { font-size: 1.4rem; font-weight: 800; color: #111827; }
    .stat-card-neutral .stat-value small { font-size: 0.75rem; font-weight: 400; color: #9ca3af; margin-left: 3px; }
    .stat-card-neutral .stat-icon { font-size: 1.6rem; color: #e0e7ff; }

    /* Table */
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

    .tx-num { font-weight: 700; color: #4f46e5; font-size: 0.9rem; }
    .tx-num::before { content: '#'; opacity: 0.5; font-size: 0.75rem; }

    .cmd-ref { font-size: 0.82rem; font-weight: 600; color: #6b7280; }

    .tx-total { font-weight: 700; color: #111827; }
    .tx-total small { font-weight: 400; color: #9ca3af; font-size: 0.72rem; margin-left: 2px; }

    .badge-mode {
        background: #eff6ff; color: #1d4ed8; font-size: 0.72rem;
        font-weight: 600; padding: 4px 10px; border-radius: 6px; letter-spacing: 0.5px;
    }

    .statut-complete   { background-color: #d1fae5; color: #065f46; }
    .statut-en_attente { background-color: #fef3c7; color: #92400e; }
    .statut-echoue     { background-color: #fee2e2; color: #991b1b; }
    .statut-rembourse  { background-color: #f3f4f6; color: #4b5563; }

    .tx-date { font-size: 0.82rem; color: #6b7280; }

    .btn-remb {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 12px; border-radius: 8px; font-size: 0.78rem; font-weight: 600;
        background: #fffbeb; color: #d97706; border: 1px solid #fde68a;
        cursor: pointer; transition: all 0.15s;
    }
    .btn-remb:hover { background: #f59e0b; color: #fff; border-color: #f59e0b; }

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

{{-- Stat cards --}}
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-label">CA du jour</div>
                    <div class="stat-value">
                        {{ number_format($stats['total_jour'], 0, ',', ' ') }}
                        <small>FCFA</small>
                    </div>
                </div>
                <i class="bi bi-cash-stack stat-icon"></i>
            </div>
        </div>
    </div>
    @foreach($stats['par_mode'] as $mode)
    <div class="col-md-4">
        <div class="stat-card-neutral d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-label">{{ ucfirst(str_replace('_', ' ', $mode->mode_paiement)) }}</div>
                <div class="stat-value">
                    {{ number_format($mode->total, 0, ',', ' ') }}
                    <small>FCFA</small>
                </div>
            </div>
            <i class="bi bi-credit-card stat-icon"></i>
        </div>
    </div>
    @endforeach
</div>

{{-- Table paiements --}}
<div class="card">
    <div class="card-header">
        <h6 class="mb-0">
            <i class="bi bi-credit-card me-2 text-primary"></i>Historique des paiements
        </h6>
    </div>

    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>N° Transaction</th>
                    <th>Commande</th>
                    <th>Montant</th>
                    <th>Mode</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($paiements as $paiement)
                @php $statutClass = 'statut-' . $paiement->statut_paiement; @endphp
                <tr>
                    <td><span class="tx-num">{{ $paiement->numero_transaction }}</span></td>
                    <td><span class="cmd-ref">{{ $paiement->commande?->numero_commande ?? '—' }}</span></td>
                    <td>
                        <span class="tx-total">
                            {{ number_format($paiement->montant, 0, ',', ' ') }}
                            <small>FCFA</small>
                        </span>
                    </td>
                    <td>
                        <span class="badge-mode">{{ ucfirst(str_replace('_', ' ', $paiement->mode_paiement)) }}</span>
                    </td>
                    <td>
                        <span class="badge rounded-pill {{ $statutClass }}" style="font-size:0.72rem; padding:5px 10px;">
                            {{ ucfirst(str_replace('_', ' ', $paiement->statut_paiement)) }}
                        </span>
                    </td>
                    <td>
                        <span class="tx-date">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ \Carbon\Carbon::parse($paiement->date_paiement)->locale('fr')->isoFormat('D MMM YYYY, HH:mm') }}
                        </span>
                    </td>
                    <td>
                        @if($paiement->statut_paiement === 'complete')
                        <form action="{{ route('admin.paiements.rembourser', $paiement) }}" method="POST"
                            onsubmit="return confirm('Rembourser ce paiement ?')">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn-remb">
                                <i class="bi bi-arrow-counterclockwise"></i> Rembourser
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-receipt"></i></div>
                            <h6>Aucun paiement pour le moment</h6>
                            <p>Les paiements enregistrés apparaîtront ici.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $paiements->links() }}
    </div>
</div>

@endsection