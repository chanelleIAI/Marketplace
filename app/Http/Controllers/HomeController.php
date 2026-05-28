<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Shop;

class HomeController extends Controller
{
    public function index()
    {
        // Récupère les 8 derniers produits actifs pour la page d'accueil
        $produitsRecents = Product::where('is_active', true)
            ->latest()        // du plus récent au plus ancien
            ->take(8)         // seulement 8 produits
            ->get();

        // Récupère toutes les catégories mères (sans parent)
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->get();

        // Récupère les 4 boutiques actives
        $boutiques = Shop::where('is_active', true)
            ->latest()
            ->take(4)
            ->get();

        // Envoie ces données à la vue home
        return view('home', compact('produitsRecents', 'categories', 'boutiques'));
    }
}
