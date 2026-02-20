<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = [
        'numero_commande', 'date', 'heure_commande', 'type_commande',
        'montant', 'total_final', 'adresse_livraison', 'notes_speciales',
        'heure_livraison_souhaitee', 'users_id', 'statut_id', 'tables_id'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($commande) {
            $commande->numero_commande = 'CMD-' . strtoupper(uniqid());
            $commande->date = $commande->date ?? now()->toDateString();
            $commande->heure_commande = $commande->heure_commande ?? now()->toTimeString();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function statut()
    {
        return $this->belongsTo(Statut::class, 'statut_id');
    }

    public function table()
    {
        return $this->belongsTo(TableRestaurant::class, 'tables_id');
    }

    public function details()
    {
        return $this->hasMany(Detail::class, 'commandes_id');
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class, 'commandes_id');
    }

    public function facture()
    {
        return $this->hasOne(Facture::class, 'commandes_id');
    }

    // Recalcule et sauvegarde le total
    public function recalculerTotal(): void
    {
        $this->update([
            'montant'     => $this->details->sum(fn($d) => $d->quantite * $d->prix_unitaire),
            'total_final' => $this->details->sum(fn($d) => $d->quantite * $d->prix_unitaire),
        ]);
    }
}