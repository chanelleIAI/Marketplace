@extends('layouts.marketplace')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- Fil d'Ariane --}}
    <p class="text-sm text-gray-400 mb-6">
        <a href="{{ route('home') }}" class="hover:text-orange-500">Accueil</a>
        →
        <a href="{{ route('products.index') }}" class="hover:text-orange-500">Catalogue</a>
        →
        {{ $produit->name }}
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

        {{-- Image du produit --}}
        <div>
            @if($produit->main_image)
                <img src="{{ Storage::url($produit->main_image) }}"
                     alt="{{ $produit->name }}"
                     class="w-full rounded-xl shadow-md object-cover max-h-96">
            @else
                <div class="w-full h-96 bg-gray-100 rounded-xl flex items-center justify-center text-6xl">
                    🛍️
                </div>
            @endif
        </div>

        {{-- Infos produit --}}
        <div>
            <p class="text-gray-400 text-sm mb-1">{{ $produit->category->name }}</p>
            <h1 class="text-3xl font-bold text-gray-800 mb-3">{{ $produit->name }}</h1>

            <p class="text-3xl font-bold text-orange-500 mb-4">
                {{ number_format($produit->price, 0, ',', ' ') }} FCFA
            </p>

            {{-- Vendeur --}}
            <div class="bg-gray-50 rounded-xl p-4 mb-4">
                <p class="text-sm text-gray-500">Vendu par</p>
                <p class="font-bold text-gray-800">🏪 {{ $produit->shop->name }}</p>
                <p class="text-sm text-gray-500">
                    📍 {{ $produit->shop->city }}, {{ $produit->shop->quartier }}
                </p>
            </div>

            {{-- Mode de remise --}}
            <div class="mb-4">
                <p class="text-sm font-medium text-gray-600 mb-2">Mode de remise :</p>
                @if($produit->hasDelivery())
                    <span class="inline-block bg-blue-100 text-blue-600 text-sm px-3 py-1 rounded-full mr-2">
                        🚚 Livraison — {{ number_format($produit->delivery_price, 0, ',', ' ') }} FCFA
                    </span>
                @endif
                @if($produit->hasPickup())
                    <span class="inline-block bg-green-100 text-green-600 text-sm px-3 py-1 rounded-full">
                        🤝 Main propre — {{ $produit->pickup_city }}, {{ $produit->pickup_quartier }}
                    </span>
                @endif
            </div>

            {{-- Stock --}}
            <p class="text-sm mb-6">
                @if($produit->isInStock())
                    <span class="text-green-600">✅ En stock ({{ $produit->stock }} disponibles)</span>
                @else
                    <span class="text-red-500">❌ Rupture de stock</span>
                @endif
            </p>

            {{-- Bouton ajouter au panier --}}
            @auth
                @if($produit->isInStock())
                    <form action="{{ route('cart.add', $produit) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full bg-orange-500 text-white py-3 rounded-xl font-bold text-lg hover:bg-orange-600">
                            🛒 Ajouter au panier
                        </button>
                    </form>
                @else
                    <button disabled
                            class="w-full bg-gray-300 text-gray-500 py-3 rounded-xl font-bold text-lg cursor-not-allowed">
                        Produit indisponible
                    </button>
                @endif
            @else
                <a href="{{ route('login') }}"
                   class="block w-full text-center bg-orange-500 text-white py-3 rounded-xl font-bold text-lg hover:bg-orange-600">
                    Connectez-vous pour acheter
                </a>
            @endauth

            {{-- Description --}}
            @if($produit->description)
                <div class="mt-6 border-t pt-6">
                    <h2 class="font-bold text-gray-800 mb-2">Description</h2>
                    <p class="text-gray-600 leading-relaxed">{{ $produit->description }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Avis clients --}}
    @if($produit->reviews->count() > 0)
        <div class="mt-12">
            <h2 class="text-xl font-bold text-gray-800 mb-6">
                Avis clients ({{ $produit->reviews->count() }})
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($produit->reviews as $avis)
                    <div class="bg-white rounded-xl p-4 shadow-sm">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-8 h-8 rounded-full bg-orange-500 flex items-center justify-center text-white text-sm font-bold">
                                {{ substr($avis->user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $avis->user->name }}</p>
                                <p class="text-yellow-400 text-sm">
                                    {{ str_repeat('⭐', $avis->rating) }}
                                </p>
                            </div>
                        </div>
                        @if($avis->comment)
                            <p class="text-gray-600 text-sm">{{ $avis->comment }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Produits similaires --}}
    @if($produitsSimilaires->count() > 0)
        <div class="mt-12">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Produits similaires</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($produitsSimilaires as $similaire)
                    <a href="{{ route('products.show', $similaire->slug) }}"
                       class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden">
                        @if($similaire->main_image)
                            <img src="{{ Storage::url($similaire->main_image) }}"
                                 class="w-full h-36 object-cover">
                        @else
                            <div class="w-full h-36 bg-gray-100 flex items-center justify-center text-3xl">
                                🛍️
                            </div>
                        @endif
                        <div class="p-3">
                            <p class="font-medium text-gray-800 truncate text-sm">{{ $similaire->name }}</p>
                            <p class="text-orange-500 font-bold text-sm">
                                {{ number_format($similaire->price, 0, ',', ' ') }} FCFA
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

</div>

@endsection
