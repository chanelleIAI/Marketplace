<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Shop;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Récupère les boutiques et catégories
        $shopJean  = Shop::where('name', 'Boutique Jean')->first();
        $shopMarie = Shop::where('name', 'Mode Marie')->first();
        $shopPaul  = Shop::where('name', 'Électro Paul')->first();

        $catTelephones    = Category::where('name', 'Téléphones')->first();
        $catAccessoires   = Category::where('name', 'Accessoires')->first();
        $catFemme         = Category::where('name', 'Femme')->first();
        $catHomme         = Category::where('name', 'Homme')->first();
        $catElectro       = Category::where('name', 'Électroménager')->first();

        $produits = [
            // Boutique Jean — Téléphones
            [
                'shop_id'          => $shopJean->id,
                'category_id'      => $catTelephones->id,
                'name'             => 'Samsung Galaxy A54',
                'price'            => 180000,
                'stock'            => 10,
                'delivery_type'    => 'both',
                'pickup_city'      => 'Yaoundé',
                'pickup_quartier'  => 'Melen',
                'delivery_price'   => 2000,
                'description'      => 'Smartphone Samsung Galaxy A54 neuf sous emballage',
            ],
            [
                'shop_id'          => $shopJean->id,
                'category_id'      => $catTelephones->id,
                'name'             => 'iPhone 13',
                'price'            => 450000,
                'stock'            => 5,
                'delivery_type'    => 'both',
                'pickup_city'      => 'Yaoundé',
                'pickup_quartier'  => 'Melen',
                'delivery_price'   => 2000,
                'description'      => 'iPhone 13 128Go, état neuf',
            ],
            [
                'shop_id'          => $shopJean->id,
                'category_id'      => $catAccessoires->id,
                'name'             => 'Écouteurs Bluetooth',
                'price'            => 15000,
                'stock'            => 30,
                'delivery_type'    => 'both',
                'pickup_city'      => 'Yaoundé',
                'pickup_quartier'  => 'Melen',
                'delivery_price'   => 1000,
                'description'      => 'Écouteurs sans fil avec boîtier de charge',
            ],
            [
                'shop_id'          => $shopJean->id,
                'category_id'      => $catAccessoires->id,
                'name'             => 'Chargeur rapide USB-C',
                'price'            => 8000,
                'stock'            => 50,
                'delivery_type'    => 'delivery',
                'pickup_city'      => null,
                'pickup_quartier'  => null,
                'delivery_price'   => 1000,
                'description'      => 'Chargeur rapide 65W compatible tous téléphones',
            ],
            // Boutique Marie — Mode
            [
                'shop_id'          => $shopMarie->id,
                'category_id'      => $catFemme->id,
                'name'             => 'Robe Pagne Wax',
                'price'            => 25000,
                'stock'            => 15,
                'delivery_type'    => 'both',
                'pickup_city'      => 'Douala',
                'pickup_quartier'  => 'Akwa',
                'delivery_price'   => 3000,
                'description'      => 'Belle robe en pagne wax 100% coton',
            ],
            [
                'shop_id'          => $shopMarie->id,
                'category_id'      => $catFemme->id,
                'name'             => 'Sac à main cuir',
                'price'            => 35000,
                'stock'            => 8,
                'delivery_type'    => 'both',
                'pickup_city'      => 'Douala',
                'pickup_quartier'  => 'Akwa',
                'delivery_price'   => 3000,
                'description'      => 'Sac à main en cuir véritable, plusieurs coloris',
            ],
            [
                'shop_id'          => $shopMarie->id,
                'category_id'      => $catHomme->id,
                'name'             => 'Chemise Ankara Homme',
                'price'            => 18000,
                'stock'            => 20,
                'delivery_type'    => 'pickup',
                'pickup_city'      => 'Douala',
                'pickup_quartier'  => 'Akwa',
                'delivery_price'   => 0,
                'description'      => 'Chemise en tissu Ankara, tailles S à XXL disponibles',
            ],
            // Boutique Paul — Électroménager
            [
                'shop_id'          => $shopPaul->id,
                'category_id'      => $catElectro->id,
                'name'             => 'Fer à repasser Philips',
                'price'            => 22000,
                'stock'            => 12,
                'delivery_type'    => 'both',
                'pickup_city'      => 'Bafoussam',
                'pickup_quartier'  => 'Centre',
                'delivery_price'   => 4000,
                'description'      => 'Fer à repasser vapeur 2400W',
            ],
            [
                'shop_id'          => $shopPaul->id,
                'category_id'      => $catElectro->id,
                'name'             => 'Ventilateur de table',
                'price'            => 12000,
                'stock'            => 25,
                'delivery_type'    => 'both',
                'pickup_city'      => 'Bafoussam',
                'pickup_quartier'  => 'Centre',
                'delivery_price'   => 3000,
                'description'      => 'Ventilateur 3 vitesses silencieux',
            ],
            [
                'shop_id'          => $shopPaul->id,
                'category_id'      => $catElectro->id,
                'name'             => 'Mixeur électrique',
                'price'            => 28000,
                'stock'            => 7,
                'delivery_type'    => 'pickup',
                'pickup_city'      => 'Bafoussam',
                'pickup_quartier'  => 'Centre',
                'delivery_price'   => 0,
                'description'      => 'Mixeur 600W avec 3 vitesses et fonction pulse',
            ],
        ];

        foreach ($produits as $data) {
            Product::firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                array_merge($data, ['is_active' => true])
            );
        }
    }
}