<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jour extends Model
{
    public $timestamps = false;
    protected $fillable = ['nom', 'ordre'];

    public function plats()
    {
        return $this->belongsToMany(Plat::class, 'disponible', 'jours_id', 'plats_id');
    }
}