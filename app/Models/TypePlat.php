<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypePlat extends Model
{
    protected $table = 'type_plats';
    protected $fillable = ['nom', 'description', 'ordre_affichage'];

    public function plats()
    {
        return $this->hasMany(Plat::class, 'type_plats_id');
    }
}