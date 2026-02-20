<?php

namespace App\Http\Controllers\Admin;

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
        return view('admin.reservations.index', compact('reservations'));
    }

    public function create()
    {
        $tables = TableRestaurant::where('statut', 'libre')->get();
        $users  = User::all();
        return view('admin.reservations.create', compact('tables', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'users_id'          => 'required|exists:users,id',
            'tables_id'         => 'required|exists:tables_restaurant,id',
            'date_reservation'  => 'required|date|after_or_equal:today',
            'heure_debut'       => 'required',
            'heure_fin'         => 'required|after:heure_debut',
            'nombre_personnes'  => 'required|integer|min:1',
            'telephone_contact' => 'required',
        ]);

        Reservation::create($request->all() + ['statut' => 'en_attente']);

        return redirect()->route('admin.reservations.index')->with('success', 'Réservation créée.');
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