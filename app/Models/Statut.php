<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statut extends Model
{
     protected $table = 'statut'; 
    public $timestamps = false;
    protected $fillable = ['nom', 'description', 'couleur', 'ordre'];

    public function commandes()
    {
        return $this->hasMany(Commande::class, 'statut_id');
    }
}