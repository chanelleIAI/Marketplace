<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // Liste tous les produits (catalogue)
    public function index()
    {
        // Récupère les produits avec filtres optionnels
        $query = Product::where('is_active', true)->with(['shop', 'category']);

        // Filtre par catégorie si demandé
        if (request('categorie')) {
            $query->whereHas('category', function ($q) {
                $q->where('slug', request('categorie'));
            });
        }

        // Filtre par recherche si demandé
        if (request('recherche')) {
            $query->where('name', 'like', '%' . request('recherche') . '%');
        }

        // Filtre par prix si demandé
        if (request('prix_max')) {
            $query->where('price', '<=', request('prix_max'));
        }

        // 12 produits par page
        $produits = $query->latest()->paginate(12);

        // Toutes les catégories pour le filtre
        $categories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->get();

        return view('products.index', compact('produits', 'categories'));
    }

    // Affiche le détail d'un produit
    public function show(string $slug)
    {
        // Trouve le produit par son slug ou affiche une erreur 404
        $produit = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with(['shop', 'category', 'reviews.user'])
            ->firstOrFail();

        // Produits similaires (même catégorie)
        $produitsSimilaires = Product::where('category_id', $produit->category_id)
            ->where('id', '!=', $produit->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('products.show', compact('produit', 'produitsSimilaires'));
    }
}
