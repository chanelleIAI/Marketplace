<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // L'ordre est important !
        // Les rôles d'abord, ensuite les utilisateurs qui ont besoin des rôles
        $this->call([
            RoleSeeder::class,      // 1. Les rôles
            UserSeeder::class,      // 2. Les utilisateurs + boutiques
            CategorySeeder::class,  // 3. Les catégories
            ProductSeeder::class,   // 4. Les produits
        ]);
    }
}