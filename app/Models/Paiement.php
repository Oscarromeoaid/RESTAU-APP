<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $fillable = [
        'numero_transaction', 'commandes_id', 'montant',
        'mode_paiement', 'reference_paiement', 'statut_paiement',
        'date_paiement', 'informations_supplementaires'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($paiement) {
            $paiement->numero_transaction = 'TRX-' . strtoupper(uniqid());
            $paiement->date_paiement = $paiement->date_paiement ?? now();
        });
    }

    public function commande()
    {
        return $this->belongsTo(Commande::class, 'commandes_id');
    }
}