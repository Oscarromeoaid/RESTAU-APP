<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\TableRestaurant;
use App\Models\User;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['user', 'table'])->latest()->paginate(10);
        return view('manager.reservations.index', compact('reservations'));
    }

    public function updateStatut(Request $request, Reservation $reservation)
    {
        $request->validate(['statut' => 'required|in:en_attente,confirmee,annulee,terminee,no_show']);
        $reservation->update(['statut' => $request->statut]);
        return back()->with('success', 'Statut de réservation mis à jour.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->update(['statut' => 'annulee']);
        return back()->with('success', 'Réservation annulée.');
    }
}