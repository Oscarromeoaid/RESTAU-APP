<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'numero_reservation', 'users_id', 'tables_id',
        'date_reservation', 'heure_debut', 'heure_fin',
        'nombre_personnes', 'statut', 'telephone_contact'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($reservation) {
            $reservation->numero_reservation = 'RES-' . strtoupper(uniqid());
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function table()
    {
        return $this->belongsTo(TableRestaurant::class, 'tables_id');
    }
}