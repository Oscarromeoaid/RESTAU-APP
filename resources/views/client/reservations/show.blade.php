@extends('layouts.app')
@section('title', 'Ma réservation')
@section('page-title', 'Détail Réservation')

@section('content')

<style>
    .card { border: none; border-radius: 14px; box-shadow: 0 2px 16px rgba(0,0,0,0.06); }
    .card-header { border-radius: 14px 14px 0 0 !important; border-bottom: 1px solid #f0f0f0; padding: 18px 24px; }
    .card-header h6 { font-size: 0.9rem; font-weight: 700; color: #1a1a2e; }
    .card-footer { background: #fafafa !important; border-top: 1px solid #f0f0f0; border-radius: 0 0 14px 14px !important; padding: 16px 24px; }

    .info-label { font-size: 0.72rem; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; color: #9ca3af; margin-bottom: 4px; }
    .info-value { font-size: 0.95rem; font-weight: 600; color: #111827; }
    .info-sub { font-size: 0.78rem; color: #6b7280; margin-top: 2px; }

    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

    .highlight-box {
        background: linear-gradient(135deg, rgba(102,126,234,0.06), rgba(118,75,162,0.06));
        border: 1px solid rgba(102,126,234,0.15); border-radius: 10px; padding: 16px 20px;
    }
    .highlight-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; }
    .highlight-item { text-align: center; flex: 1; }
    .highlight-item .h-label { font-size: 0.72rem; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px; }
    .highlight-item .h-value { font-size: 1.1rem; font-weight: 800; color: #4f46e5; }
    .highlight-sep { width: 1px; background: rgba(102,126,234,0.2); align-self: stretch; min-height: 40px; }

    .btn-annuler {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 9px 16px; border-radius: 8px; font-size: 0.82rem; font-weight: 600;
        border: 1px solid #fecaca; color: #ef4444; background: white;
        cursor: pointer; transition: all 0.2s;
    }
    .btn-annuler:hover { background: #fef2f2; border-color: #ef4444; }

    .btn-retour {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 9px 16px; border-radius: 8px; font-size: 0.82rem; font-weight: 600;
        border: 1px solid #e5e7eb; color: #6b7280; background: white;
        text-decoration: none; transition: all 0.2s;
    }
    .btn-retour:hover { border-color: #667eea; color: #667eea; background: #f8f7ff; }
</style>

@php
    $statusStyles = [
        'en_attente' => ['bg' => '#fef3c7', 'color' => '#92400e'],
        'confirmee'  => ['bg' => '#dcfce7', 'color' => '#166534'],
        'annulee'    => ['bg' => '#fee2e2', 'color' => '#991b1b'],
        'terminee'   => ['bg' => '#f3f4f6', 'color' => '#374151'],
        'no_show'    => ['bg' => '#1f2937', 'color' => '#f9fafb'],
    ];
    $style = $statusStyles[$reservation->statut] ?? ['bg' => '#f3f4f6', 'color' => '#374151'];
@endphp

<div style="max-width: 620px;">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">
                <i class="bi bi-calendar-check me-2 text-primary"></i>
                <span style="color:#4f46e5">#{{ $reservation->numero_reservation }}</span>
            </h6>
            <span class="badge rounded-pill" style="background-color:{{ $style['bg'] }};color:{{ $style['color'] }};font-size:0.75rem;padding:6px 12px;">
                {{ ucfirst(str_replace('_', ' ', $reservation->statut)) }}
            </span>
        </div>

        <div class="card-body p-4">

            {{-- Résumé visuel --}}
            <div class="highlight-box mb-4">
                <div class="highlight-row">
                    <div class="highlight-item">
                        <div class="h-label">Table</div>
                        <div class="h-value">{{ $reservation->table?->numero }}</div>
                    </div>
                    <div class="highlight-sep"></div>
                    <div class="highlight-item">
                        <div class="h-label">Personnes</div>
                        <div class="h-value">{{ $reservation->nombre_personnes }}</div>
                    </div>
                    <div class="highlight-sep"></div>
                    <div class="highlight-item">
                        <div class="h-label">Horaire</div>
                        <div class="h-value" style="font-size:0.9rem">{{ $reservation->heure_debut }} – {{ $reservation->heure_fin }}</div>
                    </div>
                </div>
            </div>

            {{-- Détails --}}
            <div class="info-grid">
                <div>
                    <div class="info-label">Date</div>
                    <div class="info-value">
                        {{ \Carbon\Carbon::parse($reservation->date_reservation)->locale('fr')->isoFormat('D MMM YYYY') }}
                    </div>
                </div>
                <div>
                    <div class="info-label">Zone</div>
                    <div class="info-value">{{ ucfirst($reservation->table?->zone) }}</div>
                    <div class="info-sub">Capacité max : {{ $reservation->table?->capacite }} pers.</div>
                </div>
                <div>
                    <div class="info-label">Heure début</div>
                    <div class="info-value">{{ $reservation->heure_debut }}</div>
                </div>
                <div>
                    <div class="info-label">Heure fin</div>
                    <div class="info-value">{{ $reservation->heure_fin }}</div>
                </div>
                <div style="grid-column: 1 / -1">
                    <div class="info-label">Téléphone contact</div>
                    <div class="info-value">
                        <i class="bi bi-telephone me-1" style="color:#667eea"></i>
                        {{ $reservation->telephone_contact }}
                    </div>
                </div>
            </div>

        </div>

        <div class="card-footer d-flex gap-3">
            @if($reservation->statut === 'en_attente')
            <form action="{{ route('client.reservations.destroy', $reservation) }}" method="POST"
                onsubmit="return confirm('Annuler cette réservation ?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn-annuler">
                    <i class="bi bi-x-circle"></i> Annuler la réservation
                </button>
            </form>
            @endif
            <a href="{{ route('client.reservations.index') }}" class="btn-retour">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>
    </div>
</div>

@endsection