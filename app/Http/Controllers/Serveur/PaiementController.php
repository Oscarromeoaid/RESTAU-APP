<?php

namespace App\Http\Controllers\Serveur;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use App\Models\Commande;
use App\Models\Facture;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index()
    {
        $paiements = Paiement::with('commande')->latest()->paginate(10);
        return view('serveur.paiements.index', compact('paiements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'commandes_id'  => 'required|exists:commandes,id',
            'montant'       => 'required|numeric|min:0',
            'mode_paiement' => 'required|in:especes,carte_bancaire,mobile_money,cheque,virement',
        ]);

        Paiement::create([
            'commandes_id'    => $request->commandes_id,
            'montant'         => $request->montant,
            'mode_paiement'   => $request->mode_paiement,
            'statut_paiement' => 'complete',
        ]);

        $commande = Commande::find($request->commandes_id);
        Facture::create([
            'commandes_id' => $commande->id,
            'montant'      => $commande->total_final,
        ]);

        return back()->with('success', 'Paiement enregistré.');
    }
}