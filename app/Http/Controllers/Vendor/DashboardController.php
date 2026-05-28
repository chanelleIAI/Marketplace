<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        // Récupère la boutique du vendeur connecté
        $boutique = auth()->user()->shop;

        // Statistiques de la boutique
        $stats = [
            'total_produits'   => Product::where('shop_id', $boutique->id)->count(),
            'produits_actifs'  => Product::where('shop_id', $boutique->id)->where('is_active', true)->count(),
            'total_commandes'  => Order::where('shop_id', $boutique->id)->count(),
            'commandes_recentes' => Order::where('shop_id', $boutique->id)
                ->latest()
                ->take(5)
                ->get(),
        ];

        return view('vendor.dashboard', compact('boutique', 'stats'));
    }
}
