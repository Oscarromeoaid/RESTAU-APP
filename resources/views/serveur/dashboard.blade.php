@extends('layouts.app')
@section('title', 'Dashboard Serveur')
@section('page-title', 'Dashboard Serveur')

@section('content')

<style>
    /* ── HERO BANNER ── */
    .espace-hero {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        border-radius: 16px;
        padding: 36px 40px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
    }
    .espace-hero::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 220px; height: 220px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }
    .espace-hero::after {
        content: '';
        position: absolute;
        bottom: -40px; right: 80px;
        width: 140px; height: 140px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }
    .hero-greeting {
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: rgba(255,255,255,0.5);
        margin-bottom: 6px;
    }
    .hero-name {
        font-size: 2rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 6px;
    }
    .hero-name span { color: #e2b04a; }
    .hero-sub {
        font-size: 0.85rem;
        color: rgba(255,255,255,0.45);
    }
    .hero-date {
        font-size: 0.8rem;
        color: rgba(255,255,255,0.35);
        margin-top: 4px;
    }

    /* ── STAT CARDS ── */
    .stat-card-new {
        border-radius: 14px;
        padding: 24px;
        color: #fff;
        position: relative;
        overflow: hidden;
        border: none;
        height: 100%;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card-new:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(0,0,0,0.15);
    }
    .stat-card-new::after {
        content: '';
        position: absolute;
        bottom: -20px; right: -20px;
        width: 100px; height: 100px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
    }
    .stat-card-new .stat-icon-wrap {
        width: 46px; height: 46px;
        background: rgba(255,255,255,0.15);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem;
        margin-bottom: 16px;
    }
    .stat-card-new .stat-val {
        font-size: 2.4rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 4px;
    }
    .stat-card-new .stat-lbl {
        font-size: 0.78rem;
        font-weight: 500;
        opacity: 0.8;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .stat-card-new .stat-trend {
        position: absolute;
        top: 20px; right: 20px;
        font-size: 0.72rem;
        background: rgba(255,255,255,0.2);
        padding: 2px 8px;
        border-radius: 20px;
    }
    .bg-grad-1 { background: linear-gradient(135deg, #667eea, #764ba2); }
    .bg-grad-2 { background: linear-gradient(135deg, #f093fb, #f5576c); }
    .bg-grad-3 { background: linear-gradient(135deg, #43e97b, #38f9d7); }
    .bg-grad-4 { background: linear-gradient(135deg, #4facfe, #00f2fe); }

    /* ── CARD ── */
    .card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.06);
    }
    .card-header {
        border-radius: 14px 14px 0 0 !important;
        border-bottom: 1px solid #f0f0f0;
        padding: 18px 24px;
    }
    .card-header h6 {
        font-size: 0.9rem;
        font-weight: 700;
        color: #1a1a2e;
    }

    /* ── TABLE ── */
    .table thead th {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: #9ca3af;
        border-bottom: 1px solid #f3f4f6;
        padding: 12px 20px;
        background: #fafafa;
    }
    .table tbody td {
        padding: 14px 20px;
        vertical-align: middle;
        border-bottom: 1px solid #f9fafb;
        font-size: 0.88rem;
        color: #374151;
    }
    .table tbody tr:last-child td { border-bottom: none; }
    .table tbody tr { transition: background 0.15s; }
    .table tbody tr:hover td { background: #f8f9ff; }

    .cmd-num {
        font-weight: 700;
        color: #4f46e5;
        font-size: 0.9rem;
    }
    .cmd-num::before { content: '#'; opacity: 0.5; font-size: 0.75rem; }

    .badge-type {
        background: #f3f4f6;
        color: #6b7280;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        padding: 4px 10px;
        border-radius: 6px;
    }
    .cmd-total {
        font-weight: 700;
        color: #111827;
        font-size: 0.92rem;
    }
    .cmd-total small {
        font-weight: 400;
        color: #9ca3af;
        font-size: 0.72rem;
        margin-left: 2px;
    }

    /* ── BOUTON ── */
    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.82rem;
        transition: opacity 0.2s, transform 0.2s;
    }
    .btn-primary:hover {
        opacity: 0.9;
        transform: translateY(-1px);
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    /* ── EMPTY STATE ── */
    .empty-state {
        padding: 56px 24px;
        text-align: center;
    }
    .empty-state .empty-icon {
        width: 72px; height: 72px;
        background: #f3f4f6;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem;
        margin: 0 auto 16px;
        color: #d1d5db;
    }
    .empty-state p { color: #6b7280; font-size: 0.9rem; margin-bottom: 0; }
</style>

{{-- ── HERO ── --}}
<div class="espace-hero mb-4">
    <p class="hero-greeting">Espace Serveur</p>
    <h1 class="hero-name">Bonjour, <span>{{ Auth::user()->name }}</span> 👋</h1>
    <p class="hero-sub">Voici un aperçu des commandes et réservations du jour.</p>
    <p class="hero-date"><i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::now()->translatedFormat('l d F Y') }}</p>
</div>

{{-- ── STATS ── --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card-new bg-grad-1">
            <div class="stat-icon-wrap"><i class="bi bi-bag-fill"></i></div>
            <div class="stat-val">{{ $stats['total_commandes'] }}</div>
            <div class="stat-lbl">Commandes du jour</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-new bg-grad-2">
            @if($stats['commandes_en_attente'] > 0)
                <span class="stat-trend">● En attente</span>
            @endif
            <div class="stat-icon-wrap"><i class="bi bi-clock-fill"></i></div>
            <div class="stat-val">{{ $stats['commandes_en_attente'] }}</div>
            <div class="stat-lbl">En attente</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-new bg-grad-3">
            @if($stats['commandes_pretes'] > 0)
                <span class="stat-trend">● Prêtes</span>
            @endif
            <div class="stat-icon-wrap"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-val">{{ $stats['commandes_pretes'] }}</div>
            <div class="stat-lbl">Prêtes à servir</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-new bg-grad-4">
            <div class="stat-icon-wrap"><i class="bi bi-calendar-check-fill"></i></div>
            <div class="stat-val">{{ $stats['total_reservations'] }}</div>
            <div class="stat-lbl">Réservations</div>
        </div>
    </div>
</div>

{{-- ── TABLEAU COMMANDES ── --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-bag me-2 text-primary"></i>Dernières commandes</h6>
        <a href="{{ route('serveur.commandes.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus me-1"></i> Nouvelle commande
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>N° Commande</th>
                    <th>Type</th>
                    <th>Table</th>
                    <th>Total</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stats['dernieres_commandes'] as $commande)
                <tr>
                    <td><span class="cmd-num">{{ $commande->numero_commande }}</span></td>
                    <td><span class="badge-type">{{ $commande->type_commande }}</span></td>
                    <td>
                        @if($commande->table?->numero)
                            <span class="badge bg-light text-dark border">Table {{ $commande->table->numero }}</span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="cmd-total">
                            {{ number_format($commande->total_final, 0, ',', ' ') }}
                            <small>FCFA</small>
                        </span>
                    </td>
                    <td>
                        <span class="badge rounded-pill" style="background-color:{{ $commande->statut?->couleur }}; font-size:0.72rem; padding: 5px 10px;">
                            {{ $commande->statut?->nom }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="bi bi-bag-x"></i></div>
                            <p>Aucune commande pour le moment</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection