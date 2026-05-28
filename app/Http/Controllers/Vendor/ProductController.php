<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Liste les produits du vendeur
    public function index()
    {
        $boutique = auth()->user()->shop;
        $produits = Product::where('shop_id', $boutique->id)
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('vendor.products.index', compact('produits', 'boutique'));
    }

    // Formulaire d'ajout d'un produit
    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('vendor.products.create', compact('categories'));
    }

    // Sauvegarde un nouveau produit
    public function store(Request $request)
    {
        $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'category_id'      => ['required', 'exists:categories,id'],
            'description'      => ['nullable', 'string'],
            'price'            => ['required', 'numeric', 'min:0'],
            'stock'            => ['required', 'integer', 'min:0'],
            'main_image'       => ['nullable', 'image', 'max:2048'],
            'delivery_type'    => ['required', 'in:delivery,pickup,both'],
            'pickup_city'      => ['required_if:delivery_type,pickup,both'],
            'pickup_quartier'  => ['required_if:delivery_type,pickup,both'],
            'delivery_price'   => ['nullable', 'numeric', 'min:0'],
        ]);

        $boutique = auth()->user()->shop;

        // Sauvegarde l'image si elle existe
        $imagePath = null;
        if ($request->hasFile('main_image')) {
            $imagePath = $request->file('main_image')->store('products', 'public');
        }

        Product::create([
            'shop_id'         => $boutique->id,
            'category_id'     => $request->category_id,
            'name'            => $request->name,
            'slug'            => Str::slug($request->name) . '-' . time(),
            'description'     => $request->description,
            'price'           => $request->price,
            'stock'           => $request->stock,
            'main_image'      => $imagePath,
            'delivery_type'   => $request->delivery_type,
            'pickup_city'     => $request->pickup_city,
            'pickup_quartier' => $request->pickup_quartier,
            'delivery_price'  => $request->delivery_price ?? 0,
            'is_active'       => true,
        ]);

        return redirect()->route('vendor.products.index')
            ->with('success', 'Produit ajouté avec succès !');
    }

    // Formulaire de modification
    public function edit(Product $product)
    {
        // Vérifie que le produit appartient à la boutique du vendeur
        if ($product->shop_id !== auth()->user()->shop->id) {
            abort(403);
        }

        $categories = Category::where('is_active', true)->get();
        return view('vendor.products.edit', compact('product', 'categories'));
    }

    // Sauvegarde les modifications
    public function update(Request $request, Product $product)
    {
        if ($product->shop_id !== auth()->user()->shop->id) {
            abort(403);
        }

        $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'category_id'    => ['required', 'exists:categories,id'],
            'description'    => ['nullable', 'string'],
            'price'          => ['required', 'numeric', 'min:0'],
            'stock'          => ['required', 'integer', 'min:0'],
            'main_image'     => ['nullable', 'image', 'max:2048'],
            'delivery_type'  => ['required', 'in:delivery,pickup,both'],
            'delivery_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        // Met à jour l'image si une nouvelle est uploadée
        if ($request->hasFile('main_image')) {
            // Supprime l'ancienne image
            if ($product->main_image) {
                Storage::disk('public')->delete($product->main_image);
            }
            $product->main_image = $request->file('main_image')
                ->store('products', 'public');
        }

        $product->update([
            'category_id'     => $request->category_id,
            'name'            => $request->name,
            'description'     => $request->description,
            'price'           => $request->price,
            'stock'           => $request->stock,
            'delivery_type'   => $request->delivery_type,
            'pickup_city'     => $request->pickup_city,
            'pickup_quartier' => $request->pickup_quartier,
            'delivery_price'  => $request->delivery_price ?? 0,
        ]);

        return redirect()->route('vendor.products.index')
            ->with('success', 'Produit modifié avec succès !');
    }

    // Supprime un produit
    public function destroy(Product $product)
    {
        if ($product->shop_id !== auth()->user()->shop->id) {
            abort(403);
        }

        // Supprime l'image associée
        if ($product->main_image) {
            Storage::disk('public')->delete($product->main_image);
        }

        $product->delete();

        return redirect()->route('vendor.products.index')
            ->with('success', 'Produit supprimé.');
    }
}
