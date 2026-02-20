<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plat extends Model
{
    protected $fillable = [
        'nom', 'description', 'ingredients',
        'prix', 'image', 'est_permanent', 'type_plats_id'
    ];

    protected $casts = ['est_permanent' => 'boolean'];

    public function typePlat()
    {
        return $this->belongsTo(TypePlat::class, 'type_plats_id');
    }

    public function jours()
    {
        return $this->belongsToMany(Jour::class, 'disponible', 'plats_id', 'jours_id');
    }

    public function details()
    {
        return $this->hasMany(Detail::class, 'plats_id');
    }

    // Scope : plats disponibles aujourd'hui
    public function scopeDisponibleAujourdhui($query)
    {
        $jourActuel = ucfirst(now()->locale('fr')->dayName);

        return $query->where('est_permanent', true)
            ->orWhereHas('jours', fn($q) => $q->where('nom', $jourActuel));
    }
}