<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plat;
use App\Models\TypePlat;
use App\Models\Jour;

class PlatSeeder extends Seeder
{
    public function run(): void
    {
        $entree      = TypePlat::where('nom', 'Entrée')->first();
        $principal   = TypePlat::where('nom', 'Plat Principal')->first();
        $dessert     = TypePlat::where('nom', 'Dessert')->first();
        $boisson     = TypePlat::where('nom', 'Boisson')->first();
        $menu        = TypePlat::where('nom', 'Menu')->first();
        $specialite  = TypePlat::where('nom', 'Spécialité')->first();

        $lundi    = Jour::where('nom', 'Lundi')->first();
        $mardi    = Jour::where('nom', 'Mardi')->first();
        $mercredi = Jour::where('nom', 'Mercredi')->first();
        $jeudi    = Jour::where('nom', 'Jeudi')->first();
        $vendredi = Jour::where('nom', 'Vendredi')->first();
        $samedi   = Jour::where('nom', 'Samedi')->first();
        $dimanche = Jour::where('nom', 'Dimanche')->first();

        $plats = [
            // ===== ENTRÉES =====
            [
                'nom'           => 'Salade César',
                'description'   => 'Salade romaine, parmesan, croûtons et sauce césar maison',
                'ingredients'   => 'Laitue romaine, parmesan, croûtons, sauce césar, anchois',
                'prix'          => 2500,
                'est_permanent' => true,
                'type_plats_id' => $entree->id,
                'jours'         => [],
            ],
            [
                'nom'           => 'Soupe de légumes',
                'description'   => 'Soupe maison aux légumes de saison',
                'ingredients'   => 'Carottes, pommes de terre, poireaux, céleri, bouillon',
                'prix'          => 2000,
                'est_permanent' => false,
                'type_plats_id' => $entree->id,
                'jours'         => [$lundi->id, $mercredi->id, $vendredi->id],
            ],
            [
                'nom'           => 'Nem au poulet',
                'description'   => 'Rouleaux de printemps frits garnis de poulet et légumes',
                'ingredients'   => 'Poulet, vermicelles, carottes, champignons, feuilles de riz',
                'prix'          => 3000,
                'est_permanent' => true,
                'type_plats_id' => $entree->id,
                'jours'         => [],
            ],
            [
                'nom'           => 'Carpaccio de boeuf',
                'description'   => 'Fines tranches de boeuf marinées à l\'huile d\'olive et citron',
                'ingredients'   => 'Boeuf, huile d\'olive, citron, parmesan, roquette, câpres',
                'prix'          => 4500,
                'est_permanent' => false,
                'type_plats_id' => $entree->id,
                'jours'         => [$vendredi->id, $samedi->id, $dimanche->id],
            ],

            // ===== PLATS PRINCIPAUX =====
            [
                'nom'           => 'Poulet rôti aux herbes',
                'description'   => 'Poulet entier rôti avec herbes aromatiques et pommes de terre',
                'ingredients'   => 'Poulet, romarin, thym, ail, pommes de terre, huile d\'olive',
                'prix'          => 7500,
                'est_permanent' => true,
                'type_plats_id' => $principal->id,
                'jours'         => [],
            ],
            [
                'nom'           => 'Steak grillé frites',
                'description'   => 'Steak de boeuf grillé servi avec frites maison',
                'ingredients'   => 'Boeuf, pommes de terre, huile, sel, poivre, beurre',
                'prix'          => 9000,
                'est_permanent' => true,
                'type_plats_id' => $principal->id,
                'jours'         => [],
            ],
            [
                'nom'           => 'Poisson braisé',
                'description'   => 'Poisson frais braisé avec épices africaines et légumes',
                'ingredients'   => 'Poisson, oignons, tomates, piment, épices, citron',
                'prix'          => 8000,
                'est_permanent' => false,
                'type_plats_id' => $principal->id,
                'jours'         => [$mardi->id, $jeudi->id, $vendredi->id],
            ],
            [
                'nom'           => 'Riz au poulet sauce arachide',
                'description'   => 'Riz parfumé servi avec poulet en sauce arachide',
                'ingredients'   => 'Riz, poulet, pâte d\'arachide, tomates, oignons, épices',
                'prix'          => 6500,
                'est_permanent' => true,
                'type_plats_id' => $principal->id,
                'jours'         => [],
            ],
            [
                'nom'           => 'Pâtes carbonara',
                'description'   => 'Pâtes crémeuses à la pancetta et parmesan',
                'ingredients'   => 'Spaghetti, pancetta, oeufs, parmesan, poivre noir',
                'prix'          => 6000,
                'est_permanent' => false,
                'type_plats_id' => $principal->id,
                'jours'         => [$lundi->id, $mercredi->id, $samedi->id],
            ],
            [
                'nom'           => 'Thiéboudienne',
                'description'   => 'Plat national sénégalais, riz au poisson et légumes',
                'ingredients'   => 'Riz, poisson, tomates, oignons, légumes variés, épices',
                'prix'          => 5500,
                'est_permanent' => false,
                'type_plats_id' => $principal->id,
                'jours'         => [$lundi->id, $jeudi->id, $dimanche->id],
            ],

            // ===== DESSERTS =====
            [
                'nom'           => 'Fondant au chocolat',
                'description'   => 'Gâteau moelleux au chocolat avec cœur coulant',
                'ingredients'   => 'Chocolat noir, beurre, farine, oeufs, sucre, vanille',
                'prix'          => 3500,
                'est_permanent' => true,
                'type_plats_id' => $dessert->id,
                'jours'         => [],
            ],
            [
                'nom'           => 'Crème brûlée',
                'description'   => 'Crème à la vanille avec caramel croustillant',
                'ingredients'   => 'Crème, oeufs, sucre, vanille',
                'prix'          => 3000,
                'est_permanent' => true,
                'type_plats_id' => $dessert->id,
                'jours'         => [],
            ],
            [
                'nom'           => 'Salade de fruits frais',
                'description'   => 'Mélange de fruits tropicaux de saison',
                'ingredients'   => 'Mangue, ananas, papaye, banane, citron, menthe',
                'prix'          => 2500,
                'est_permanent' => true,
                'type_plats_id' => $dessert->id,
                'jours'         => [],
            ],
            [
                'nom'           => 'Tiramisu',
                'description'   => 'Dessert italien au café et mascarpone',
                'ingredients'   => 'Mascarpone, café, boudoirs, oeufs, sucre, cacao',
                'prix'          => 3500,
                'est_permanent' => false,
                'type_plats_id' => $dessert->id,
                'jours'         => [$vendredi->id, $samedi->id, $dimanche->id],
            ],

            // ===== BOISSONS =====
            [
                'nom'           => 'Jus de bissap',
                'description'   => 'Jus d\'hibiscus frais sucré naturellement',
                'ingredients'   => 'Fleurs d\'hibiscus, sucre, eau, menthe',
                'prix'          => 1000,
                'est_permanent' => true,
                'type_plats_id' => $boisson->id,
                'jours'         => [],
            ],
            [
                'nom'           => 'Jus de gingembre',
                'description'   => 'Jus de gingembre frais légèrement épicé',
                'ingredients'   => 'Gingembre, citron, sucre, eau',
                'prix'          => 1000,
                'est_permanent' => true,
                'type_plats_id' => $boisson->id,
                'jours'         => [],
            ],
            [
                'nom'           => 'Eau minérale',
                'description'   => 'Eau minérale fraîche 50cl',
                'ingredients'   => 'Eau minérale',
                'prix'          => 500,
                'est_permanent' => true,
                'type_plats_id' => $boisson->id,
                'jours'         => [],
            ],
            [
                'nom'           => 'Café espresso',
                'description'   => 'Café espresso serré maison',
                'ingredients'   => 'Café arabica',
                'prix'          => 800,
                'est_permanent' => true,
                'type_plats_id' => $boisson->id,
                'jours'         => [],
            ],
            [
                'nom'           => 'Smoothie mangue',
                'description'   => 'Smoothie onctueux à la mangue fraîche',
                'ingredients'   => 'Mangue, lait, sucre, glace pilée',
                'prix'          => 1500,
                'est_permanent' => true,
                'type_plats_id' => $boisson->id,
                'jours'         => [],
            ],

            // ===== MENUS =====
            [
                'nom'           => 'Menu du Midi',
                'description'   => 'Entrée + Plat + Boisson du jour',
                'ingredients'   => 'Selon disponibilité du jour',
                'prix'          => 8000,
                'est_permanent' => false,
                'type_plats_id' => $menu->id,
                'jours'         => [$lundi->id, $mardi->id, $mercredi->id, $jeudi->id, $vendredi->id],
            ],
            [
                'nom'           => 'Menu Week-end',
                'description'   => 'Entrée + Plat + Dessert + Boisson',
                'ingredients'   => 'Selon disponibilité du jour',
                'prix'          => 12000,
                'est_permanent' => false,
                'type_plats_id' => $menu->id,
                'jours'         => [$samedi->id, $dimanche->id],
            ],

            // ===== SPÉCIALITÉS =====
            [
                'nom'           => 'Mafé de boeuf',
                'description'   => 'Spécialité ouest-africaine, boeuf en sauce d\'arachide',
                'ingredients'   => 'Boeuf, pâte d\'arachide, tomates, oignons, épices, légumes',
                'prix'          => 7000,
                'est_permanent' => false,
                'type_plats_id' => $specialite->id,
                'jours'         => [$mercredi->id, $samedi->id, $dimanche->id],
            ],
            [
                'nom'           => 'Yassa poulet',
                'description'   => 'Poulet mariné aux oignons et citron, spécialité sénégalaise',
                'ingredients'   => 'Poulet, oignons, citron, moutarde, piment, riz',
                'prix'          => 7500,
                'est_permanent' => false,
                'type_plats_id' => $specialite->id,
                'jours'         => [$mardi->id, $jeudi->id, $dimanche->id],
            ],
            [
                'nom'           => 'Grillades mixtes',
                'description'   => 'Assortiment de viandes grillées avec accompagnements',
                'ingredients'   => 'Boeuf, poulet, agneau, épices, légumes grillés',
                'prix'          => 15000,
                'est_permanent' => false,
                'type_plats_id' => $specialite->id,
                'jours'         => [$vendredi->id, $samedi->id, $dimanche->id],
            ],
        ];

        foreach ($plats as $platData) {
            $jours = $platData['jours'];
            unset($platData['jours']);

            $plat = Plat::firstOrCreate(
                ['nom' => $platData['nom']],
                $platData
            );

            if (!$plat->est_permanent && !empty($jours)) {
                $plat->jours()->sync($jours);
            }
        }
    }
}