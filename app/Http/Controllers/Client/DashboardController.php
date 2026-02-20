<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $stats = [
            'mes_commandes'          => Commande::where('users_id', $user->id)->count(),
            'commandes_en_cours'     => Commande::where('users_id', $user->id)
                                            ->whereHas('statut', fn($q) => $q->whereNotIn('nom', ['Livrée', 'Annulée']))->count(),
            'mes_reservations'       => Reservation::where('users_id', $user->id)->count(),
            'dernieres_commandes'    => Commande::with('statut')->where('users_id', $user->id)->latest()->take(5)->get(),
        ];

        return view('client.dashboard', compact('stats'));
    }
}