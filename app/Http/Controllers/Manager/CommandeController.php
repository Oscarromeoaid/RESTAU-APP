<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Statut;
use App\Models\Plat;
use App\Models\TableRestaurant;
use App\Models\User;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::with(['user', 'statut', 'table'])->latest()->paginate(10);
        return view('manager.commandes.index', compact('commandes'));
    }

    public function show(Commande $commande)
    {
        $commande->load(['user', 'statut', 'table', 'details.plat', 'paiement', 'facture']);
        return view('manager.commandes.show', compact('commande'));
    }

    public function updateStatut(Request $request, Commande $commande)
    {
        $request->validate(['statut_id' => 'required|exists:statut,id']);
        $commande->update(['statut_id' => $request->statut_id]);
        return back()->with('success', 'Statut mis à jour.');
    }

    public function destroy(Commande $commande)
    {
        $statut = Statut::where('nom', 'Annulée')->first();
        $commande->update(['statut_id' => $statut->id]);
        return back()->with('success', 'Commande annulée.');
    }
}