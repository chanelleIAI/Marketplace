@extends('layouts.marketplace')

@section('content')

    {{-- ═══════════════════════════════════════ --}}
    {{-- BANNIÈRE HERO --}}
    {{-- ═══════════════════════════════════════ --}}
    <section class="bg-gradient-to-r from-orange-500 to-orange-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl font-bold mb-4">
                Bienvenue sur MarketCM 🛍️
            </h1>
            <p class="text-xl mb-8 opacity-90">
                La marketplace du Cameroun — Achetez et vendez en toute confiance
            </p>

            {{-- Barre de recherche hero --}}
            <form action="{{ route('products.index') }}" method="GET"
                  class="max-w-2xl mx-auto flex">
                <input
                    type="text"
                    name="recherche"
                    placeholder="Que recherchez-vous ?"
                    class="flex-1 px-6 py-3 rounded-l-full text-gray-800 text-lg focus:outline-none"
                >
                <button type="submit"
                        class="bg-white text-orange-500 font-bold px-8 py-3 rounded-r-full hover:bg-gray-100">
                    Rechercher
                </button>
            </form>
        </div>
    </section>

    {{-- ═══════════════════════════════════════ --}}
    {{-- CATÉGORIES --}}
    {{-- ═══════════════════════════════════════ --}}
    <section class="max-w-7xl mx-auto px-4 py-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            Parcourir par catégorie
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            @foreach($categories as $categorie)
                <a href="{{ route('products.index', ['categorie' => $categorie->slug]) }}"
                   class="bg-white rounded-xl p-4 text-center shadow-sm hover:shadow-md hover:border-orange-300 border border-transparent transition">
                    <div class="text-3xl mb-2">🏷️</div>
                    <p class="font-medium text-gray-700">{{ $categorie->name }}</p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ═══════════════════════════════════════ --}}
    {{-- PRODUITS RÉCENTS --}}
    {{-- ═══════════════════════════════════════ --}}
    <section class="max-w-7xl mx-auto px-4 pb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800">
                Produits récents
            </h2>
            <a href="{{ route('products.index') }}"
               class="text-orange-500 hover:underline">
                Voir tout →
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($produitsRecents as $produit)
                <a href="{{ route('products.show', $produit->slug) }}"
                   class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden">

                    {{-- Image du produit --}}
                    @if($produit->main_image)
                        <img src="{{ Storage::url($produit->main_image) }}"
                             alt="{{ $produit->name }}"
                             class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-4xl">
                            🛍️
                        </div>
                    @endif

                    <div class="p-4">
                        <p class="font-medium text-gray-800 truncate">
                            {{ $produit->name }}
                        </p>
                        <p class="text-orange-500 font-bold mt-1">
                            {{ number_format($produit->price, 0, ',', ' ') }} FCFA
                        </p>
                        <p class="text-gray-400 text-sm mt-1">
                            📍 {{ $produit->shop->city ?? '' }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ═══════════════════════════════════════ --}}
    {{-- BANNIÈRE VENDEUR --}}
    {{-- ═══════════════════════════════════════ --}}
    @guest
        <section class="bg-orange-50 border-t border-orange-100 py-12">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h2 class="text-2xl font-bold text-gray-800 mb-3">
                    Vous avez quelque chose à vendre ?
                </h2>
                <p class="text-gray-600 mb-6">
                    Rejoignez des milliers de vendeurs sur MarketCM
                </p>
                <a href="{{ route('register') }}"
                   class="bg-orange-500 text-white px-8 py-3 rounded-full font-bold hover:bg-orange-600">
                    Commencer à vendre
                </a>
            </div>
        </section>
    @endguest

@endsection
