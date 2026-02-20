<?php

namespace App\Http\Controllers\Cuisinier;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Statut;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index()
    {
        // Cuisinier voit uniquement Confirmée et En préparation
        $commandes = Commande::with(['statut', 'details.plat'])
            ->whereHas('statut', fn($q) => $q->whereIn('nom', ['Confirmée', 'En préparation', 'Prête']))
            ->latest()->paginate(10);

        return view('cuisinier.commandes.index', compact('commandes'));
    }

    public function show(Commande $commande)
    {
        $commande->load(['statut', 'details.plat', 'table']);
        return view('cuisinier.commandes.show', compact('commande'));
    }

    public function updateStatut(Request $request, Commande $commande)
    {
        // Cuisinier peut uniquement : Confirmée → En préparation → Prête
        $statutsAutorises = Statut::whereIn('nom', ['En préparation', 'Prête'])->pluck('id')->toArray();

        if (!in_array($request->statut_id, $statutsAutorises)) {
            return back()->with('error', 'Action non autorisée.');
        }

        $commande->update(['statut_id' => $request->statut_id]);
        return back()->with('success', 'Statut mis à jour.');
    }
}