<?php

namespace App\Http\Controllers\Livreur;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Statut;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index()
    {
        // Livreur voit uniquement les commandes de type livraison
        $commandes = Commande::with(['statut', 'user'])
            ->where('type_commande', 'livraison')
            ->whereHas('statut', fn($q) => $q->whereIn('nom', ['Prête', 'En livraison', 'Livrée']))
            ->latest()->paginate(10);

        return view('livreur.commandes.index', compact('commandes'));
    }

    public function show(Commande $commande)
    {
        $commande->load(['statut', 'user', 'details.plat']);
        return view('livreur.commandes.show', compact('commande'));
    }

    public function updateStatut(Request $request, Commande $commande)
    {
        // Livreur peut uniquement : Prête → En livraison → Livrée
        $statutsAutorises = Statut::whereIn('nom', ['En livraison', 'Livrée'])->pluck('id')->toArray();

        if (!in_array($request->statut_id, $statutsAutorises)) {
            return back()->with('error', 'Action non autorisée.');
        }

        $commande->update(['statut_id' => $request->statut_id]);
        return back()->with('success', 'Statut mis à jour.');
    }
}