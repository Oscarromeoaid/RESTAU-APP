<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jour;

class JourSeeder extends Seeder
{
    public function run(): void
    {
        $jours = [
            ['nom' => 'Lundi',    'ordre' => 1],
            ['nom' => 'Mardi',    'ordre' => 2],
            ['nom' => 'Mercredi', 'ordre' => 3],
            ['nom' => 'Jeudi',    'ordre' => 4],
            ['nom' => 'Vendredi', 'ordre' => 5],
            ['nom' => 'Samedi',   'ordre' => 6],
            ['nom' => 'Dimanche', 'ordre' => 7],
        ];

        foreach ($jours as $jour) {
            Jour::firstOrCreate(['nom' => $jour['nom']], $jour);
        }
    }
}