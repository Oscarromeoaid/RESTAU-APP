<?php

namespace App\Http\Controllers\Client;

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
        $commandes = Commande::with('statut')
            ->where('users_id', auth()->id())
            ->latest()->paginate(10);

        return view('client.commandes.index', compact('commandes'));
    }

    public function create()
    {
        $plats  = Plat::disponibleAujourdhui()->with('typePlat')->get();
        $tables = TableRestaurant::where('statut', 'libre')->get();
        return view('client.commandes.create', compact('plats', 'tables'));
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
            'type_commande'    => $request->type_commande,
            'users_id'         => auth()->id(),
            'statut_id'        => $statut->id,
            'tables_id'        => $request->tables_id,
            'adresse_livraison'=> $request->adresse_livraison,
            'notes_speciales'  => $request->notes_speciales,
            'montant'          => 0,
            'total_final'      => 0,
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

        return redirect()->route('client.commandes.index')->with('success', 'Commande passée avec succès !');
    }

    public function show(Commande $commande)
    {
        // Client ne peut voir que ses propres commandes
        abort_if($commande->users_id !== auth()->id(), 403);
        $commande->load(['statut', 'details.plat']);
        return view('client.commandes.show', compact('commande'));
    }
}