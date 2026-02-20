<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Reservation;
use App\Models\Paiement;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_commandes'      => Commande::whereDate('created_at', today())->count(),
            'commandes_en_attente' => Commande::whereHas('statut', fn($q) => $q->where('nom', 'En attente'))->count(),
            'commandes_en_cours'   => Commande::whereHas('statut', fn($q) => $q->whereIn('nom', ['Confirmée', 'En préparation']))->count(),
            'chiffre_affaires'     => Paiement::whereDate('created_at', today())->where('statut_paiement', 'complete')->sum('montant'),
            'total_reservations'   => Reservation::whereDate('date_reservation', today())->count(),
            'dernieres_commandes'  => Commande::with(['user', 'statut'])->latest()->take(5)->get(),
        ];

        return view('manager.dashboard', compact('stats'));
    }
}