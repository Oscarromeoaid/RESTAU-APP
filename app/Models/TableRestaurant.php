<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TableRestaurant extends Model
{
    protected $table = 'tables_restaurant';
    protected $fillable = ['numero', 'capacite', 'zone', 'statut'];

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'tables_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'tables_id');
    }

    public function isLibre(): bool
    {
        return $this->statut === 'libre';
    }
}