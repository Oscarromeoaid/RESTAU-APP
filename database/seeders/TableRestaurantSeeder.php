<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TableRestaurant;

class TableRestaurantSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            // Intérieur
            ['numero' => 'T01', 'capacite' => 2,  'zone' => 'interieur', 'statut' => 'libre'],
            ['numero' => 'T02', 'capacite' => 4,  'zone' => 'interieur', 'statut' => 'libre'],
            ['numero' => 'T03', 'capacite' => 4,  'zone' => 'interieur', 'statut' => 'libre'],
            ['numero' => 'T04', 'capacite' => 6,  'zone' => 'interieur', 'statut' => 'libre'],
            ['numero' => 'T05', 'capacite' => 6,  'zone' => 'interieur', 'statut' => 'libre'],
            ['numero' => 'T06', 'capacite' => 8,  'zone' => 'interieur', 'statut' => 'libre'],
            // Terrasse
            ['numero' => 'TR01', 'capacite' => 2, 'zone' => 'terrasse',  'statut' => 'libre'],
            ['numero' => 'TR02', 'capacite' => 4, 'zone' => 'terrasse',  'statut' => 'libre'],
            ['numero' => 'TR03', 'capacite' => 4, 'zone' => 'terrasse',  'statut' => 'libre'],
            // VIP
            ['numero' => 'VIP1', 'capacite' => 8,  'zone' => 'vip',     'statut' => 'libre'],
            ['numero' => 'VIP2', 'capacite' => 10, 'zone' => 'vip',     'statut' => 'libre'],
            // Jardin
            ['numero' => 'J01', 'capacite' => 4,  'zone' => 'jardin',   'statut' => 'libre'],
            ['numero' => 'J02', 'capacite' => 6,  'zone' => 'jardin',   'statut' => 'libre'],
        ];

        foreach ($tables as $table) {
            TableRestaurant::firstOrCreate(['numero' => $table['numero']], $table);
        }
    }
}