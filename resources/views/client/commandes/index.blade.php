@extends('layouts.app')
@section('title', 'Mes Commandes')
@section('page-title', 'Mes Commandes')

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

    .badge-type {
        background: #f3f4f6; color: #6b7280; font-size: 0.72rem;
        font-weight: 600; padding: 4px 10px; border-radius: 6px; letter-spacing: 0.5px;
    }
    .cmd-total { font-weight: 700; color: #111827; }
    .cmd-total small { font-weight: 400; color: #9ca3af; font-size: 0.72rem; margin-left: 2px; }

    .cmd-date { font-size: 0.82rem; color: #6b7280; }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none; border-radius: 8px; font-weight: 600;
        font-size: 0.82rem; transition: opacity 0.2s, transform 0.2s;
    }
    .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); background: linear-gradient(135deg, #667eea, #764ba2); }

    .btn-eye {
        width: 32px; height: 32px; border-radius: 8px;
        border: 1px solid #e5e7eb; background: #fff; color: #6b7280;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.85rem; transition: all 0.15s; text-decoration: none;
    }
    .btn-eye:hover { background: #f3f4ff; border-color: #4f46e5; color: #4f46e5; }

    .empty-state { padding: 64px 24px; text-align: center; }
    .empty-state .empty-icon {
        width: 80px; height: 80px; background: #f3f4f6; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; margin: 0 auto 20px; color: #d1d5db;
    }
    .empty-state h6 { font-weight: 700; color: #111827; margin-bottom: 6px; }
    .empty-state p { color: #6b7280; font-size: 0.88rem; margin-bottom: 20px; }

    .card-footer {
        background: #fafafa !important;
        border-top: 1px solid #f0f0f0;
        border-radius: 0 0 14px 14px !important;
        padding: 12px 20px;
    }
</style>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">
            <i class="bi bi-bag me-2 text-primary"></i>Mes commandes
        </h6>
        <a href="{{ route('client.commandes.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus me-1"></i> Nouvelle commande
        </a>
    </div>

    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>N° Commande</th>
                    <th>Type</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($commandes as $commande)
                <tr>
                    <td><span class="cmd-num">{{ $commande->numero_commande }}</span></td>
                    <td><span class="badge-type">{{ $commande->type_commande }}</span></td>
                    <td>
                        <span class="cmd-total">
                            {{ number_format($commande->total_final, 0, ',', ' ') }}
                            <small>FCFA</small>
                        </span>
                    </td>
                    <td>
                        <span class="cmd-date">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ \Carbon\Carbon::parse($commande->created_at)->locale('fr')->isoFormat('D MMM YYYY') }}
                        </span>
                    </td>
                    <td>
                        <span class="badge rounded-pill" style="background-color:{{ $commande->statut?->couleur }}; font-size:0.72rem; padding:5px 10px;">
                            {{ $commande->statut?->nom }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('client.commandes.show', $commande) }}" class="btn-eye">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-bag-x"></i></div>
                            <h6>Aucune commande pour le moment</h6>
                            <p>Passez votre première commande et elle apparaîtra ici.</p>
                            <a href="{{ route('client.commandes.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus me-1"></i> Commander maintenant
                            </a>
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