<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'Électronique',
                'description' => 'Téléphones, ordinateurs, accessoires',
                'enfants'     => ['Téléphones', 'Ordinateurs', 'Accessoires'],
            ],
            [
                'name'        => 'Vêtements',
                'description' => 'Mode homme, femme et enfant',
                'enfants'     => ['Homme', 'Femme', 'Enfant'],
            ],
            [
                'name'        => 'Maison',
                'description' => 'Meubles, décoration, électroménager',
                'enfants'     => ['Meubles', 'Électroménager', 'Décoration'],
            ],
            [
                'name'        => 'Alimentation',
                'description' => 'Produits alimentaires locaux',
                'enfants'     => ['Épices', 'Céréales', 'Boissons'],
            ],
            [
                'name'        => 'Sport',
                'description' => 'Équipements et vêtements de sport',
                'enfants'     => ['Football', 'Fitness', 'Natation'],
            ],
        ];

        foreach ($categories as $data) {
            // Créer la catégorie mère
            $parent = Category::firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'name'        => $data['name'],
                    'description' => $data['description'],
                    'is_active'   => true,
                ]
            );

            // Créer les sous-catégories
            foreach ($data['enfants'] as $enfant) {
                Category::firstOrCreate(
                    ['slug' => Str::slug($enfant . '-' . $data['name'])],
                    [
                        'name'      => $enfant,
                        'parent_id' => $parent->id,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}