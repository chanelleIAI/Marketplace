<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    // Liste tous les produits
    public function index()
    {
        $produits = Product::with(['shop', 'category'])
            ->latest()
            ->paginate(20);

        return view('admin.products.index', compact('produits'));
    }

    // Active ou masque un produit
    public function toggleActive(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);

        $message = $product->is_active ? 'Produit visible.' : 'Produit masqué.';

        return back()->with('success', $message);
    }
}
