<?php

namespace App\Http\Controllers\Serveur;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_commandes'      => Commande::whereDate('created_at', today())->count(),
            'commandes_en_attente' => Commande::whereHas('statut', fn($q) => $q->where('nom', 'En attente'))->count(),
            'commandes_pretes'     => Commande::whereHas('statut', fn($q) => $q->where('nom', 'Prête'))->count(),
            'total_reservations'   => Reservation::whereDate('date_reservation', today())->count(),
            'dernieres_commandes'  => Commande::with(['user', 'statut'])->latest()->take(5)->get(),
        ];

        return view('serveur.dashboard', compact('stats'));
    }
}