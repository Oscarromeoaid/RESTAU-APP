<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
         protected $table = 'facture'; 

    protected $fillable = ['numero_facture', 'date', 'montant', 'commandes_id'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($facture) {
            $facture->numero_facture = 'FAC-' . date('Y') . '-' . strtoupper(uniqid());
            $facture->date = $facture->date ?? now()->toDateString();
        });
    }

    public function commande()
    {
        return $this->belongsTo(Commande::class, 'commandes_id');
    }
}