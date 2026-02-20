<?php

namespace App\Http\Controllers\Admin;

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
        $stats = [
            'total_jour'    => Paiement::whereDate('created_at', today())->where('statut_paiement', 'complete')->sum('montant'),
            'par_mode'      => Paiement::where('statut_paiement', 'complete')->groupBy('mode_paiement')->selectRaw('mode_paiement, sum(montant) as total')->get(),
        ];
        return view('admin.paiements.index', compact('paiements', 'stats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'commandes_id'  => 'required|exists:commandes,id',
            'montant'       => 'required|numeric|min:0',
            'mode_paiement' => 'required|in:especes,carte_bancaire,mobile_money,cheque,virement',
        ]);

        $paiement = Paiement::create([
            'commandes_id'   => $request->commandes_id,
            'montant'        => $request->montant,
            'mode_paiement'  => $request->mode_paiement,
            'statut_paiement'=> 'complete',
        ]);

        // Générer la facture automatiquement
        $commande = Commande::find($request->commandes_id);
        Facture::create([
            'commandes_id' => $commande->id,
            'montant'      => $commande->total_final,
        ]);

        return back()->with('success', 'Paiement enregistré et facture générée.');
    }

    public function rembourser(Paiement $paiement)
    {
        $paiement->update(['statut_paiement' => 'rembourse']);
        return back()->with('success', 'Paiement remboursé.');
    }
}