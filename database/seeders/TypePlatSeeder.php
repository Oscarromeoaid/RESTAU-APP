<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TypePlat;

class TypePlatSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['nom' => 'Entrée',         'description' => 'Plats servis en début de repas',   'ordre_affichage' => 1],
            ['nom' => 'Plat Principal', 'description' => 'Plats principaux du restaurant',   'ordre_affichage' => 2],
            ['nom' => 'Dessert',        'description' => 'Douceurs et desserts maison',       'ordre_affichage' => 3],
            ['nom' => 'Boisson',        'description' => 'Boissons chaudes, froides, etc.',  'ordre_affichage' => 4],
            ['nom' => 'Menu',           'description' => 'Menus complets à prix fixe',       'ordre_affichage' => 5],
            ['nom' => 'Spécialité',     'description' => 'Spécialités de la maison',         'ordre_affichage' => 6],
        ];

        foreach ($types as $type) {
            TypePlat::firstOrCreate(['nom' => $type['nom']], $type);
        }
    }
}