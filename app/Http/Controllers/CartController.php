<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Affiche le panier
    public function index()
    {
        // Le panier est stocké dans la session
        // Session = données temporaires côté serveur
        $panier = session()->get('panier', []);

        $total = 0;
        foreach ($panier as $item) {
            $total += $item['prix'] * $item['quantite'];
        }

        return view('cart.index', compact('panier', 'total'));
    }

    // Ajoute un produit au panier
    public function add(Request $request, Product $product)
    {
        // Vérifie que le produit est en stock
        if (!$product->isInStock()) {
            return back()->with('error', 'Ce produit est en rupture de stock.');
        }

        // Récupère le panier actuel ou un tableau vide
        $panier = session()->get('panier', []);

        // Si le produit est déjà dans le panier, augmente la quantité
        if (isset($panier[$product->id])) {
            $panier[$product->id]['quantite']++;
        } else {
            // Sinon ajoute le produit au panier
            $panier[$product->id] = [
                'nom'       => $product->name,
                'prix'      => $product->price,
                'quantite'  => 1,
                'image'     => $product->main_image,
                'shop_id'   => $product->shop_id,
            ];
        }

        // Sauvegarde le panier en session
        session()->put('panier', $panier);

        return back()->with('success', 'Produit ajouté au panier !');
    }

    // Retire un produit du panier
    public function remove(Product $product)
    {
        $panier = session()->get('panier', []);

        // Supprime le produit du tableau
        unset($panier[$product->id]);

        // Met à jour la session
        session()->put('panier', $panier);

        return back()->with('success', 'Produit retiré du panier.');
    }
}
