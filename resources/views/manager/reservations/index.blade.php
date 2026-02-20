@extends('layouts.app')
@section('title', 'Réservations')
@section('page-title', 'Gestion des Réservations')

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

    .res-num { font-weight: 700; color: #4f46e5; font-size: 0.9rem; }
    .res-num::before { content: '#'; opacity: 0.5; font-size: 0.75rem; }

    .client-nom { font-weight: 600; color: #111827; }
    .res-meta { font-size: 0.82rem; color: #6b7280; }
    .badge-type {
        background: #f3f4f6; color: #6b7280; font-size: 0.72rem;
        font-weight: 600; padding: 4px 10px; border-radius: 6px; letter-spacing: 0.5px;
    }

    .statut-en_attente  { background-color: #fef3c7; color: #92400e; }
    .statut-confirmee   { background-color: #d1fae5; color: #065f46; }
    .statut-annulee     { background-color: #fee2e2; color: #991b1b; }
    .statut-terminee    { background-color: #f3f4f6; color: #4b5563; }
    .statut-no_show     { background-color: #1f2937; color: #f9fafb; }

    .statut-select {
        border: 1px solid #e5e7eb; border-radius: 7px;
        font-size: 0.78rem; color: #374151; padding: 5px 8px;
        width: 130px; background: #fff; transition: border-color 0.15s;
    }
    .statut-select:focus { border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.12); outline: none; }

    .btn-check-sm {
        width: 30px; height: 30px; border-radius: 7px; flex-shrink: 0;
        border: 1px solid #c7d2fe; background: #eef2ff; color: #4f46e5;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.85rem; cursor: pointer; transition: all 0.15s;
    }
    .btn-check-sm:hover { background: #4f46e5; color: #fff; border-color: #4f46e5; }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none; border-radius: 8px; font-weight: 600;
        font-size: 0.82rem; transition: opacity 0.2s, transform 0.2s;
    }
    .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); background: linear-gradient(135deg, #667eea, #764ba2); }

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
</style>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0">
            <i class="bi bi-calendar-check me-2 text-primary"></i>Liste des réservations
        </h6>
        <a href="{{ route('admin.reservations.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus me-1"></i> Nouvelle réservation
        </a>
    </div>

    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>N° Réservation</th>
                    <th>Client</th>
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
                @php $statutClass = 'statut-' . $reservation->statut; @endphp
                <tr>
                    <td><span class="res-num">{{ $reservation->numero_reservation }}</span></td>
                    <td><span class="client-nom">{{ $reservation->user?->prenom }} {{ $reservation->user?->nom }}</span></td>
                    <td><span class="res-meta">{{ $reservation->table?->numero ?? '—' }}</span></td>
                    <td>
                        <span class="res-meta">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ \Carbon\Carbon::parse($reservation->date_reservation)->locale('fr')->isoFormat('D MMM YYYY') }}
                        </span>
                    </td>
                    <td>
                        <span class="res-meta">
                            <i class="bi bi-clock me-1"></i>{{ $reservation->heure_debut }} – {{ $reservation->heure_fin }}
                        </span>
                    </td>
                    <td><span class="badge-type">{{ $reservation->nombre_personnes }}p</span></td>
                    <td>
                        <span class="badge rounded-pill {{ $statutClass }}" style="font-size:0.72rem; padding:5px 10px;">
                            {{ ucfirst(str_replace('_', ' ', $reservation->statut)) }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('admin.reservations.updateStatut', $reservation) }}" method="POST"
                            class="d-flex align-items-center gap-2">
                            @csrf @method('PATCH')
                            <select name="statut" class="statut-select">
                                <option value="en_attente" {{ $reservation->statut == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                <option value="confirmee"  {{ $reservation->statut == 'confirmee'  ? 'selected' : '' }}>Confirmée</option>
                                <option value="annulee"   {{ $reservation->statut == 'annulee'    ? 'selected' : '' }}>Annulée</option>
                                <option value="terminee"  {{ $reservation->statut == 'terminee'   ? 'selected' : '' }}>Terminée</option>
                                <option value="no_show"   {{ $reservation->statut == 'no_show'    ? 'selected' : '' }}>No show</option>
                            </select>
                            <button type="submit" class="btn-check-sm">
                                <i class="bi bi-check-lg"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
                            <h6>Aucune réservation pour le moment</h6>
                            <p>Les réservations apparaîtront ici dès qu'elles seront créées.</p>
                            <a href="{{ route('admin.reservations.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus me-1"></i> Nouvelle réservation
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">{{ $reservations->links() }}</div>
</div>

@endsection