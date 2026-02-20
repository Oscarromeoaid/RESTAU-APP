<?php

namespace App\Http\Controllers\Serveur;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['user', 'table'])->latest()->paginate(10);
        return view('serveur.reservations.index', compact('reservations'));
    }

    public function updateStatut(Request $request, Reservation $reservation)
    {
        $request->validate(['statut' => 'required|in:en_attente,confirmee,annulee,terminee,no_show']);
        $reservation->update(['statut' => $request->statut]);
        return back()->with('success', 'Statut mis à jour.');
    }
}