@extends('layouts.marketplace')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold text-gray-800 mb-8">⚙️ Tableau de bord Admin</h1>

    {{-- Statistiques --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-6 mb-8">
        <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-orange-500">
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total_utilisateurs'] }}</p>
            <p class="text-gray-500 text-sm mt-1">Utilisateurs</p>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-green-500">
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total_vendeurs'] }}</p>
            <p class="text-gray-500 text-sm mt-1">Vendeurs</p>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-blue-500">
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total_produits'] }}</p>
            <p class="text-gray-500 text-sm mt-1">Produits</p>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-purple-500">
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total_commandes'] }}</p>
            <p class="text-gray-500 text-sm mt-1">Commandes</p>
        </div>
        <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-red-500">
            <p class="text-3xl font-bold text-gray-800">{{ $stats['demandes_pending'] }}</p>
            <p class="text-gray-500 text-sm mt-1">Demandes en attente</p>
        </div>
    </div>

    {{-- Demandes vendeur en attente --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-gray-800">
                Demandes vendeur en attente
                @if($stats['demandes_pending'] > 0)
                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full ml-2">
                        {{ $stats['demandes_pending'] }}
                    </span>
                @endif
            </h2>
            <a href="{{ route('admin.vendor_requests.index') }}"
               class="text-orange-500 text-sm hover:underline">
                Voir toutes →
            </a>
        </div>

        @if($demandesRecentes->count() > 0)
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-gray-400 border-b">
                        <th class="text-left py-2">Utilisateur</th>
                        <th class="text-left py-2">Boutique souhaitée</th>
                        <th class="text-left py-2">Ville</th>
                        <th class="text-left py-2">Date</th>
                        <th class="text-left py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($demandesRecentes as $demande)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3">{{ $demande->user->name }}</td>
                            <td class="py-3">{{ $demande->shop_name }}</td>
                            <td class="py-3">{{ $demande->city }}</td>
                            <td class="py-3 text-gray-400">
                                {{ $demande->created_at->diffForHumans() }}
                            </td>
                            <td class="py-3">
                                <a href="{{ route('admin.vendor_requests.show', $demande) }}"
                                   class="text-orange-500 hover:underline text-xs">
                                    Examiner →
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-400 text-center py-8">
                Aucune demande en attente 🎉
            </p>
        @endif
    </div>

    {{-- Navigation admin --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
        <a href="{{ route('admin.vendor_requests.index') }}"
           class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md text-center">
            <div class="text-2xl mb-2">📋</div>
            <p class="font-medium text-gray-700">Demandes vendeur</p>
        </a>
        <a href="{{ route('admin.users.index') }}"
           class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md text-center">
            <div class="text-2xl mb-2">👥</div>
            <p class="font-medium text-gray-700">Utilisateurs</p>
        </a>
        <a href="{{ route('admin.products.index') }}"
           class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md text-center">
            <div class="text-2xl mb-2">📦</div>
            <p class="font-medium text-gray-700">Produits</p>
        </a>
        <a href="{{ route('products.index') }}"
           class="bg-white rounded-xl p-4 shadow-sm hover:shadow-md text-center">
            <div class="text-2xl mb-2">🛍️</div>
            <p class="font-medium text-gray-700">Voir la marketplace</p>
        </a>
    </div>
</div>

@endsection
