<?php

namespace App\Http\Controllers\Serveur;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Statut;
use App\Models\Plat;
use App\Models\TableRestaurant;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index()
    {
        $commandes = Commande::with(['user', 'statut', 'table'])->latest()->paginate(10);
        return view('serveur.commandes.index', compact('commandes'));
    }

    public function create()
    {
$plats = Plat::disponibleAujourdhui()->with('typePlat')->get();
        $tables = TableRestaurant::where('statut', 'libre')->get();
        return view('serveur.commandes.create', compact('plats', 'tables'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type_commande'    => 'required|in:sur_place,livraison,emporter',
            'plats'            => 'required|array|min:1',
            'plats.*.id'       => 'required|exists:plats,id',
            'plats.*.quantite' => 'required|integer|min:1',
        ]);

        $statut   = Statut::where('nom', 'En attente')->first();
        $commande = Commande::create([
            'type_commande'   => $request->type_commande,
            'users_id'        => auth()->id(),
            'statut_id'       => $statut->id,
            'tables_id'       => $request->tables_id,
            'adresse_livraison' => $request->adresse_livraison,
            'notes_speciales' => $request->notes_speciales,
            'montant'         => 0,
            'total_final'     => 0,
        ]);

        foreach ($request->plats as $item) {
            $plat = Plat::find($item['id']);
            $commande->details()->create([
                'plats_id'      => $plat->id,
                'quantite'      => $item['quantite'],
                'prix_unitaire' => $plat->prix,
            ]);
        }

        $commande->recalculerTotal();

        return redirect()->route('serveur.commandes.index')->with('success', 'Commande créée.');
    }

    public function show(Commande $commande)
    {
        $commande->load(['user', 'statut', 'table', 'details.plat', 'paiement']);
        return view('serveur.commandes.show', compact('commande'));
    }

    public function updateStatut(Request $request, Commande $commande)
    {
        // Serveur ne peut pas mettre "En préparation"
        $statutInterdit = Statut::where('nom', 'En préparation')->first();
        if ($request->statut_id == $statutInterdit->id) {
            return back()->with('error', 'Action non autorisée.');
        }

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