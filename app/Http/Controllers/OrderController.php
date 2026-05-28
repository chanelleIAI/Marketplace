<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Address;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Liste les commandes de l'acheteur connecté
    public function index()
    {
        $commandes = Order::where('user_id', auth()->id())
            ->with(['shop', 'items.product'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('commandes'));
    }

    // Affiche le détail d'une commande
    public function show(Order $order)
    {
        // Vérifie que la commande appartient bien à l'utilisateur connecté
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé.');
        }

        $order->load(['items.product', 'shop', 'payment', 'address']);

        return view('orders.show', compact('order'));
    }

    // Crée une commande depuis le panier
    public function store(Request $request)
    {
        $request->validate([
            'fulfillment_type'  => ['required', 'in:delivery,pickup'],
            'payment_method'    => ['required', 'in:mobile_money,cash'],
            'address_id'        => ['required_if:fulfillment_type,delivery'],
            'note'              => ['nullable', 'string', 'max:500'],
        ]);

        $panier = session()->get('panier', []);

        if (empty($panier)) {
            return back()->with('error', 'Votre panier est vide.');
        }

        // Calcule le total
        $total = 0;
        foreach ($panier as $item) {
            $total += $item['prix'] * $item['quantite'];
        }

        // Crée la commande
        $commande = Order::create([
            'user_id'          => auth()->id(),
            'shop_id'          => collect($panier)->first()['shop_id'],
            'reference'        => Order::generateReference(),
            'total_price'      => $total,
            'status'           => 'pending',
            'fulfillment_type' => $request->fulfillment_type,
            'address_id'       => $request->fulfillment_type === 'delivery' ? $request->address_id : null,
            'payment_method'   => $request->payment_method,
            'note'             => $request->note,
        ]);

        // Crée les articles de la commande
        foreach ($panier as $productId => $item) {
            OrderItem::create([
                'order_id'   => $commande->id,
                'product_id' => $productId,
                'quantity'   => $item['quantite'],
                'unit_price' => $item['prix'],
            ]);
        }

        // Vide le panier après commande
        session()->forget('panier');

        return redirect()->route('orders.show', $commande)
            ->with('success', 'Commande passée avec succès ! Référence : ' . $commande->reference);
    }
}
