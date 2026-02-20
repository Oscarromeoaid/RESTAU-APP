<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detail extends Model
{
    protected $fillable = ['quantite', 'prix_unitaire', 'plats_id', 'commandes_id'];

    public function plat()
    {
        return $this->belongsTo(Plat::class, 'plats_id');
    }

    public function commande()
    {
        return $this->belongsTo(Commande::class, 'commandes_id');
    }

    public function getSousTotalAttribute(): float
    {
        return $this->quantite * $this->prix_unitaire;
    }
}