<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Liste les commandes reçues par la boutique
    public function index()
    {
        $boutique = auth()->user()->shop;

        $commandes = Order::where('shop_id', $boutique->id)
            ->with(['user', 'items.product'])
            ->latest()
            ->paginate(10);

        return view('vendor.orders.index', compact('commandes', 'boutique'));
    }

    // Détail d'une commande reçue
    public function show(Order $order)
    {
        // Vérifie que la commande appartient à la boutique du vendeur
        if ($order->shop_id !== auth()->user()->shop->id) {
            abort(403);
        }

        $order->load(['user', 'items.product', 'payment', 'address']);

        return view('vendor.orders.show', compact('order'));
    }

    // Met à jour le statut d'une commande
    public function updateStatus(Request $request, Order $order)
    {
        if ($order->shop_id !== auth()->user()->shop->id) {
            abort(403);
        }

        $request->validate([
            'status' => ['required', 'in:confirmed,shipped,delivered,picked_up,cancelled'],
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Statut de la commande mis à jour.');
    }
}
