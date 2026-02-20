<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['nom' => 'Admin',      'description' => 'Administrateur système avec accès total'],
            ['nom' => 'Manager',    'description' => 'Gestionnaire des opérations du restaurant'],
            ['nom' => 'Serveur',    'description' => 'Gestion des commandes en salle'],
            ['nom' => 'Cuisinier', 'description' => 'Préparation des plats en cuisine'],
            ['nom' => 'Livreur',   'description' => 'Livraison des commandes à domicile'],
            ['nom' => 'Client',    'description' => 'Client du restaurant'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['nom' => $role['nom']], $role);
        }
    }
}