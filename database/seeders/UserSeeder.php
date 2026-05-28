<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Shop;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Récupère les rôles créés par RoleSeeder
        $roleAdmin  = Role::where('name', 'admin')->first();
        $roleVendor = Role::where('name', 'vendor')->first();
        $roleBuyer  = Role::where('name', 'buyer')->first();

        // ═══════════════════════════════
        // 1. Créer l'administrateur
        // ═══════════════════════════════
        $admin = User::firstOrCreate(
            ['email' => 'admin@marketplace.cm'],
            [
                'name'      => 'Administrateur',
                'password'  => Hash::make('password'),
                'phone'     => '677000000',
                'city'      => 'Yaoundé',
                'quartier'  => 'Bastos',
                'is_active' => true,
            ]
        );
        // On attache le rôle admin
        $admin->roles()->syncWithoutDetaching([$roleAdmin->id]);

        // ═══════════════════════════════
        // 2. Créer 3 vendeurs
        // ═══════════════════════════════
        $vendeurs = [
            [
                'user' => [
                    'name'      => 'Jean Dupont',
                    'email'     => 'jean@marketplace.cm',
                    'password'  => Hash::make('password'),
                    'phone'     => '677111111',
                    'city'      => 'Yaoundé',
                    'quartier'  => 'Melen',
                    'is_active' => true,
                ],
                'shop' => [
                    'name'        => 'Boutique Jean',
                    'description' => 'Vente de téléphones et accessoires',
                    'city'        => 'Yaoundé',
                    'quartier'    => 'Melen',
                    'phone'       => '677111111',
                    'is_active'   => true,
                ]
            ],
            [
                'user' => [
                    'name'      => 'Marie Ekotto',
                    'email'     => 'marie@marketplace.cm',
                    'password'  => Hash::make('password'),
                    'phone'     => '699222222',
                    'city'      => 'Douala',
                    'quartier'  => 'Akwa',
                    'is_active' => true,
                ],
                'shop' => [
                    'name'        => 'Mode Marie',
                    'description' => 'Vêtements et accessoires de mode',
                    'city'        => 'Douala',
                    'quartier'    => 'Akwa',
                    'phone'       => '699222222',
                    'is_active'   => true,
                ]
            ],
            [
                'user' => [
                    'name'      => 'Paul Biya Jr',
                    'email'     => 'paul@marketplace.cm',
                    'password'  => Hash::make('password'),
                    'phone'     => '655333333',
                    'city'      => 'Bafoussam',
                    'quartier'  => 'Centre',
                    'is_active' => true,
                ],
                'shop' => [
                    'name'        => 'Électro Paul',
                    'description' => 'Électronique et électroménager',
                    'city'        => 'Bafoussam',
                    'quartier'    => 'Centre',
                    'phone'       => '655333333',
                    'is_active'   => true,
                ]
            ],
        ];

        foreach ($vendeurs as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['user']['email']],
                $data['user']
            );

            // Rôles : vendeur ET acheteur en même temps
            $user->roles()->syncWithoutDetaching([
                $roleVendor->id,
                $roleBuyer->id,
            ]);

            // Créer la boutique du vendeur
            if (!$user->shop) {
                $user->shop()->create($data['shop']);
            }
        }

        // ═══════════════════════════════
        // 3. Créer 5 acheteurs
        // ═══════════════════════════════
        $acheteurs = [
            ['name' => 'Alice Manga',   'email' => 'alice@marketplace.cm',   'phone' => '677444444', 'city' => 'Yaoundé',    'quartier' => 'Nlongkak'],
            ['name' => 'Bob Ngono',     'email' => 'bob@marketplace.cm',     'phone' => '699555555', 'city' => 'Douala',     'quartier' => 'Bonaberi'],
            ['name' => 'Claire Ateba',  'email' => 'claire@marketplace.cm',  'phone' => '655666666', 'city' => 'Yaoundé',    'quartier' => 'Mvog-Ada'],
            ['name' => 'David Essomba', 'email' => 'david@marketplace.cm',   'phone' => '677777777', 'city' => 'Bafoussam',  'quartier' => 'Tamdja'],
            ['name' => 'Eva Tchoupo',   'email' => 'eva@marketplace.cm',     'phone' => '699888888', 'city' => 'Douala',     'quartier' => 'Deido'],
        ];

        foreach ($acheteurs as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'      => $data['name'],
                    'password'  => Hash::make('password'),
                    'phone'     => $data['phone'],
                    'city'      => $data['city'],
                    'quartier'  => $data['quartier'],
                    'is_active' => true,
                ]
            );

            // Rôle acheteur uniquement
            $user->roles()->syncWithoutDetaching([$roleBuyer->id]);
        }
    }
}