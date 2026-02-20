<?php

namespace App\Http\Controllers\Livreur;

use App\Http\Controllers\Controller;
use App\Models\Commande;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'commandes_a_livrer'   => Commande::whereHas('statut', fn($q) => $q->where('nom', 'Prête'))
                                        ->where('type_commande', 'livraison')->count(),
            'commandes_en_cours'   => Commande::whereHas('statut', fn($q) => $q->where('nom', 'En livraison'))->count(),
            'livraisons_du_jour'   => Commande::whereHas('statut', fn($q) => $q->where('nom', 'Livrée'))
                                        ->whereDate('updated_at', today())->count(),
            'dernieres_commandes'  => Commande::with(['statut', 'user'])
                                        ->where('type_commande', 'livraison')
                                        ->whereHas('statut', fn($q) => $q->whereIn('nom', ['Prête', 'En livraison']))
                                        ->latest()->take(5)->get(),
        ];

        return view('livreur.dashboard', compact('stats'));
    }
}