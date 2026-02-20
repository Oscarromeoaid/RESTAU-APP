<?php

namespace App\Http\Controllers\Admin;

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
        return view('admin.commandes.index', compact('commandes'));
    }

    public function create()
    {
        $plats   = Plat::with('typePlat')->get();
        $tables  = TableRestaurant::where('statut', 'libre')->get();
        $users   = User::with('role')->get();
        $statuts = Statut::orderBy('ordre')->get();
        return view('admin.commandes.create', compact('plats', 'tables', 'users', 'statuts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type_commande' => 'required|in:sur_place,livraison,emporter',
            'users_id'      => 'required|exists:users,id',
            'plats'         => 'required|array|min:1',
            'plats.*.id'    => 'required|exists:plats,id',
            'plats.*.quantite' => 'required|integer|min:1',
        ]);

        $statut = Statut::where('nom', 'En attente')->first();

        $commande = Commande::create([
            'type_commande'           => $request->type_commande,
            'users_id'                => $request->users_id,
            'statut_id'               => $statut->id,
            'tables_id'               => $request->tables_id,
            'adresse_livraison'       => $request->adresse_livraison,
            'notes_speciales'         => $request->notes_speciales,
            'heure_livraison_souhaitee' => $request->heure_livraison_souhaitee,
            'montant'                 => 0,
            'total_final'             => 0,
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

        return redirect()->route('admin.commandes.index')->with('success', 'Commande créée avec succès.');
    }

    public function show(Commande $commande)
    {
        $commande->load(['user', 'statut', 'table', 'details.plat', 'paiement', 'facture']);
        return view('admin.commandes.show', compact('commande'));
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