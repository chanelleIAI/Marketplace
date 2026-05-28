@extends('layouts.marketplace')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- En-tête --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                🏪 {{ $boutique->name }}
            </h1>
            <p class="text-gray-500">
                📍 {{ $boutique->city }}, {{ $boutique->quartier }}
            </p>
        </div>
        <a href="{{ route('vendor.products.create') }}"
           class="bg-orange-500 text-white px-6 py-2 rounded-lg hover:bg-orange-600">
            + Ajouter un produit
        </a>
    </div>

    {{-- Statistiques --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-orange-500">
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total_produits'] }}</p>
            <p class="text-gray-500 text-sm mt-1">Total produits</p>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-green-500">
            <p class="text-3xl font-bold text-gray-800">{{ $stats['produits_actifs'] }}</p>
            <p class="text-gray-500 text-sm mt-1">Produits actifs</p>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-blue-500">
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total_commandes'] }}</p>
            <p class="text-gray-500 text-sm mt-1">Total commandes</p>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-purple-500">
            <p class="text-3xl font-bold text-gray-800">
                {{ $stats['commandes_recentes']->where('status', 'pending')->count() }}
            </p>
            <p class="text-gray-500 text-sm mt-1">En attente</p>
        </div>
    </div>

    {{-- Dernières commandes --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-gray-800">Dernières commandes</h2>
            <a href="{{ route('vendor.orders.index') }}"
               class="text-orange-500 text-sm hover:underline">
                Voir toutes →
            </a>
        </div>

        @if($stats['commandes_recentes']->count() > 0)
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-gray-400 border-b">
                        <th class="text-left py-2">Référence</th>
                        <th class="text-left py-2">Client</th>
                        <th class="text-left py-2">Montant</th>
                        <th class="text-left py-2">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stats['commandes_recentes'] as $commande)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3">
                                <a href="{{ route('vendor.orders.show', $commande) }}"
                                   class="text-orange-500 hover:underline">
                                    {{ $commande->reference }}
                                </a>
                            </td>
                            <td class="py-3">{{ $commande->user->name }}</td>
                            <td class="py-3 font-medium">
                                {{ number_format($commande->total_price, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="py-3">
                                @php
                                    $couleurs = [
                                        'pending'   => 'bg-yellow-100 text-yellow-600',
                                        'confirmed' => 'bg-blue-100 text-blue-600',
                                        'shipped'   => 'bg-purple-100 text-purple-600',
                                        'delivered' => 'bg-green-100 text-green-600',
                                        'picked_up' => 'bg-green-100 text-green-600',
                                        'cancelled' => 'bg-red-100 text-red-600',
                                    ];
                                    $labels = [
                                        'pending'   => 'En attente',
                                        'confirmed' => 'Confirmée',
                                        'shipped'   => 'Expédiée',
                                        'delivered' => 'Livrée',
                                        'picked_up' => 'Récupérée',
                                        'cancelled' => 'Annulée',
                                    ];
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs {{ $couleurs[$commande->status] }}">
                                    {{ $labels[$commande->status] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-400 text-center py-8">Aucune commande pour l'instant</p>
        @endif
    </div>
</div>

@endsection
