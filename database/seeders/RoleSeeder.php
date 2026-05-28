<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // On crée les 3 rôles de base
        // firstOrCreate = crée seulement si n'existe pas déjà
        Role::firstOrCreate(
            ['name' => 'admin'],
            ['label' => 'Administrateur']
        );

        Role::firstOrCreate(
            ['name' => 'vendor'],
            ['label' => 'Vendeur']
        );

        Role::firstOrCreate(
            ['name' => 'buyer'],
            ['label' => 'Acheteur']
        );
    }
}