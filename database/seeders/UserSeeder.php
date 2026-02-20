<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['nom' => 'Super',  'prenom' => 'Admin',    'email' => 'admin@restaurant.com',     'telephone' => '01000000', 'role' => 'Admin'],
            ['nom' => 'Jean',   'prenom' => 'Manager',  'email' => 'manager@restaurant.com',   'telephone' => '02000000', 'role' => 'Manager'],
            ['nom' => 'Marie',  'prenom' => 'Serveur',  'email' => 'serveur@restaurant.com',   'telephone' => '03000000', 'role' => 'Serveur'],
            ['nom' => 'Paul',   'prenom' => 'Chef',     'email' => 'cuisinier@restaurant.com', 'telephone' => '04000000', 'role' => 'Cuisinier'],
            ['nom' => 'Marc',   'prenom' => 'Livreur',  'email' => 'livreur@restaurant.com',   'telephone' => '05000000', 'role' => 'Livreur'],
            ['nom' => 'Sophie', 'prenom' => 'Client',   'email' => 'client@restaurant.com',    'telephone' => '06000000', 'role' => 'Client'],
        ];

        foreach ($users as $userData) {
            $role = Role::where('nom', $userData['role'])->first();

            User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'nom'       => $userData['nom'],
                    'prenom'    => $userData['prenom'],
                    'email'     => $userData['email'],
                    'password'  => Hash::make('password'),
                    'telephone' => $userData['telephone'],
                    'roles_id'  => $role->id,
                ]
            );
        }
    }
}