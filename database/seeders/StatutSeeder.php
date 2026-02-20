<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Statut;

class StatutSeeder extends Seeder
{
    public function run(): void
    {
        $statuts = [
            ['nom' => 'En attente',      'description' => 'Commande reçue, en attente de confirmation', 'couleur' => '#FFA500', 'ordre' => 1],
            ['nom' => 'Confirmée',       'description' => 'Commande confirmée, envoyée en cuisine',     'couleur' => '#2196F3', 'ordre' => 2],
            ['nom' => 'En préparation',  'description' => 'Commande en cours de préparation',           'couleur' => '#9C27B0', 'ordre' => 3],
            ['nom' => 'Prête',           'description' => 'Commande prête à être servie/livrée',        'couleur' => '#4CAF50', 'ordre' => 4],
            ['nom' => 'En livraison',    'description' => 'Commande en cours de livraison',             'couleur' => '#00BCD4', 'ordre' => 5],
            ['nom' => 'Livrée',          'description' => 'Commande livrée avec succès',                'couleur' => '#8BC34A', 'ordre' => 6],
            ['nom' => 'Annulée',         'description' => 'Commande annulée',                           'couleur' => '#F44336', 'ordre' => 7],
        ];

        foreach ($statuts as $statut) {
            Statut::firstOrCreate(['nom' => $statut['nom']], $statut);
        }
    }
}