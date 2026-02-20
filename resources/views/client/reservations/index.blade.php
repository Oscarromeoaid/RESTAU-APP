@extends('layouts.app')
@section('title', 'Mes Réservations')
@section('page-title', 'Mes Réservations')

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

    .resa-num { font-weight: 700; color: #4f46e5; font-size: 0.9rem; }
    .resa-num::before { content: '#'; opacity: 0.5; font-size: 0.75rem; }

    .table-badge {
        background: #f3f4f6; color: #374151; font-size: 0.78rem;
        font-weight: 600; padding: 4px 10px; border-radius: 6px;
    }
    .horaire { font-size: 0.82rem; color: #6b7280; }
    .horaire i { color: #4f46e5; }

    .pers-badge {
        display: inline-flex; align-items: center; gap: 4px;
        background: #ede9fe; color: #6d28d9; font-size: 0.78rem;
        font-weight: 700; padding: 4px 10px; border-radius: 6px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2); border: none;
        border-radius: 8px; font-weight: 600; font-size: 0.82rem;
        transition: opacity 0.2s, transform 0.2s;
    }
    .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); background: linear-gradient(135deg, #667eea, #764ba2); }

    .btn-annuler {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 5px 12px; border-radius: 8px; font-size: 0.78rem; font-weight: 600;
        border: 1px solid #fecaca; color: #ef4444; background: white;
        text-decoration: none; transition: all 0.2s; cursor: pointer;
    }
    .btn-annuler:hover { background: #fef2f2; border-color: #ef4444; color: #dc2626; }

    .empty-state { padding: 64px 24px; text-align: center; }
    .empty-state .empty-icon {
        width: 80px; height: 80px; background: #f3f4f6; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; margin: 0 auto 20px; color: #d1d5db;
    }
    .empty-state h6 { font-weight: 700; color: #111827; margin-bottom: 6px; }
    .empty-state p { color: #6b7280; font-size: 0.88rem; margin-bottom: 20px; }

    .card-footer {
        background: #fafafa !important; border-top: 1px solid #f0f0f0;
        border-radius: 0 0 14px 14px !important; padding: 12px 20px;
    }

    @php
        $statusStyles = [
            'en_attente' => ['bg' => '#fef3c7', 'color' => '#92400e'],
            'confirmee'  => ['bg' => '#dcfce7', 'color' => '#166534'],
            'annulee'    => ['bg' => '#fee2e2', 'color' => '#991b1b'],
            'terminee'   => ['bg' => '#f3f4f6', 'color' => '#374151'],
            'no_show'    => ['bg' => '#1f2937', 'color' => '#f9fafb'],
        ];
    @endphp
</style>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">
            <i class="bi bi-calendar-check me-2 text-primary"></i>Mes réservations
        </h6>
        <a href="{{ route('client.reservations.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus me-1"></i> Nouvelle réservation
        </a>
    </div>

    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>N° Réservation</th>
                    <th>Table</th>
                    <th>Date</th>
                    <th>Horaire</th>
                    <th>Personnes</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $reservation)
                @php $style = $statusStyles[$reservation->statut] ?? ['bg'=>'#f3f4f6','color'=>'#374151']; @endphp
                <tr>
                    <td><span class="resa-num">{{ $reservation->numero_reservation }}</span></td>
                    <td>
                        <span class="table-badge">
                            Table {{ $reservation->table?->numero }}
                            @if($reservation->table?->zone)
                                · {{ $reservation->table->zone }}
                            @endif
                        </span>
                    </td>
                    <td>
                        <span style="font-weight:600">
                            {{ \Carbon\Carbon::parse($reservation->date_reservation)->locale('fr')->isoFormat('D MMM YYYY') }}
                        </span>
                    </td>
                    <td>
                        <span class="horaire">
                            <i class="bi bi-clock me-1"></i>
                            {{ $reservation->heure_debut }} – {{ $reservation->heure_fin }}
                        </span>
                    </td>
                    <td>
                        <span class="pers-badge">
                            <i class="bi bi-people"></i> {{ $reservation->nombre_personnes }}
                        </span>
                    </td>
                    <td>
                        <span class="badge rounded-pill" style="background-color:{{ $style['bg'] }};color:{{ $style['color'] }};font-size:0.72rem;padding:5px 10px;">
                            {{ ucfirst(str_replace('_', ' ', $reservation->statut)) }}
                        </span>
                    </td>
                    <td>
                        @if($reservation->statut === 'en_attente')
                        <form action="{{ route('client.reservations.destroy', $reservation) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Annuler cette réservation ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-annuler">
                                <i class="bi bi-x-circle"></i> Annuler
                            </button>
                        </form>
                        @else
                            <span style="color:#d1d5db;font-size:0.8rem">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
                            <h6>Aucune réservation</h6>
                            <p>Réservez votre table en quelques clics.</p>
                            <a href="{{ route('client.reservations.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus me-1"></i> Réserver une table
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $reservations->links() }}
    </div>
</div>

@endsection