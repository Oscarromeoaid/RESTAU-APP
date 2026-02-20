<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\TableRestaurant;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('table')
            ->where('users_id', auth()->id())
            ->latest()->paginate(10);

        return view('client.reservations.index', compact('reservations'));
    }

    public function create()
    {
        $tables = TableRestaurant::where('statut', 'libre')->get();
        return view('client.reservations.create', compact('tables'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tables_id'         => 'required|exists:tables_restaurant,id',
            'date_reservation'  => 'required|date|after_or_equal:today',
            'heure_debut'       => 'required',
            'heure_fin'         => 'required|after:heure_debut',
            'nombre_personnes'  => 'required|integer|min:1',
            'telephone_contact' => 'required',
        ]);

        Reservation::create([
            'users_id'          => auth()->id(),
            'tables_id'         => $request->tables_id,
            'date_reservation'  => $request->date_reservation,
            'heure_debut'       => $request->heure_debut,
            'heure_fin'         => $request->heure_fin,
            'nombre_personnes'  => $request->nombre_personnes,
            'telephone_contact' => $request->telephone_contact,
            'statut'            => 'en_attente',
        ]);

        return redirect()->route('client.reservations.index')->with('success', 'Réservation effectuée avec succès !');
    }

    public function show(Reservation $reservation)
    {
        abort_if($reservation->users_id !== auth()->id(), 403);
        $reservation->load('table');
        return view('client.reservations.show', compact('reservation'));
    }

    public function destroy(Reservation $reservation)
    {
        abort_if($reservation->users_id !== auth()->id(), 403);
        $reservation->update(['statut' => 'annulee']);
        return back()->with('success', 'Réservation annulée.');
    }
}