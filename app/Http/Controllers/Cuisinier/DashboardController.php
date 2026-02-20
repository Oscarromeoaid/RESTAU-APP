<?php

namespace App\Http\Controllers\Cuisinier;

use App\Http\Controllers\Controller;
use App\Models\Commande;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'commandes_confirmees'    => Commande::whereHas('statut', fn($q) => $q->where('nom', 'Confirmée'))->count(),
            'commandes_en_preparation'=> Commande::whereHas('statut', fn($q) => $q->where('nom', 'En préparation'))->count(),
            'commandes_pretes'        => Commande::whereHas('statut', fn($q) => $q->where('nom', 'Prête'))->count(),
            'dernieres_commandes'     => Commande::with(['statut', 'details.plat'])
                                            ->whereHas('statut', fn($q) => $q->whereIn('nom', ['Confirmée', 'En préparation']))
                                            ->latest()->take(5)->get(),
        ];

        return view('cuisinier.dashboard', compact('stats'));
    }
}