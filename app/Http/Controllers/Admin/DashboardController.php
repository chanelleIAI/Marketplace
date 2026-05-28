<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shop;
use App\Models\VendorRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_utilisateurs' => User::count(),
            'total_vendeurs'     => Shop::count(),
            'total_produits'     => Product::count(),
            'total_commandes'    => Order::count(),
            'demandes_pending'   => VendorRequest::where('status', 'pending')->count(),
        ];

        // Dernières demandes vendeur en attente
        $demandesRecentes = VendorRequest::where('status', 'pending')
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'demandesRecentes'));
    }
}
