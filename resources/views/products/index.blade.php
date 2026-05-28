@extends('layouts.marketplace')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">Catalogue produits</h1>

    <div class="flex gap-8">

        {{-- ═══════════════════════════════════════ --}}
        {{-- FILTRES (colonne gauche) --}}
        {{-- ═══════════════════════════════════════ --}}
        <aside class="hidden md:block w-64 flex-shrink-0">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h2 class="font-bold text-gray-800 mb-4">Filtres</h2>

                <form action="{{ route('products.index') }}" method="GET">

                    {{-- Catégories --}}
                    <div class="mb-6">
                        <p class="text-sm font-medium text-gray-600 mb-2">Catégorie</p>
                        @foreach($categories as $categorie)
                            <label class="flex items-center gap-2 mb-2 cursor-pointer">
                                <input type="radio"
                                       name="categorie"
                                       value="{{ $categorie->slug }}"
                                       {{ request('categorie') == $categorie->slug ? 'checked' : '' }}>
                                <span class="text-gray-700">{{ $categorie->name }}</span>
                            </label>
                        @endforeach
                    </div>

                    {{-- Prix maximum --}}
                    <div class="mb-6">
                        <p class="text-sm font-medium text-gray-600 mb-2">Prix maximum</p>
                        <input type="number"
                               name="prix_max"
                               value="{{ request('prix_max') }}"
                               placeholder="Ex: 50000"
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-orange-400">
                        <p class="text-xs text-gray-400 mt-1">En FCFA</p>
                    </div>

                    <button type="submit"
                            class="w-full bg-orange-500 text-white py-2 rounded-lg hover:bg-orange-600">
                        Appliquer
                    </button>

                    <a href="{{ route('products.index') }}"
                       class="block text-center text-gray-500 text-sm mt-2 hover:text-orange-500">
                        Réinitialiser
                    </a>
                </form>
            </div>
        </aside>

        {{-- ═══════════════════════════════════════ --}}
        {{-- LISTE DES PRODUITS --}}
        {{-- ═══════════════════════════════════════ --}}
        <div class="flex-1">

            {{-- Nombre de résultats --}}
            <p class="text-gray-500 text-sm mb-4">
                {{ $produits->total() }} produit(s) trouvé(s)
            </p>

            @if($produits->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($produits as $produit)
                        <a href="{{ route('products.show', $produit->slug) }}"
                           class="bg-white rounded-xl shadow-sm hover:shadow-md transition overflow-hidden">

                            {{-- Image --}}
                            @if($produit->main_image)
                                <img src="{{ Storage::url($produit->main_image) }}"
                                     alt="{{ $produit->name }}"
                                     class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-4xl">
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
                                <div class="flex items-center justify-between mt-2">
                                    <p class="text-gray-400 text-xs">
                                        📍 {{ $produit->shop->city ?? '' }}
                                    </p>
                                    {{-- Badge stock --}}
                                    @if($produit->isInStock())
                                        <span class="text-xs bg-green-100 text-green-600 px-2 py-1 rounded-full">
                                            En stock
                                        </span>
                                    @else
                                        <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full">
                                            Rupture
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $produits->links() }}
                </div>

            @else
                <div class="text-center py-16 text-gray-400">
                    <div class="text-6xl mb-4">🔍</div>
                    <p class="text-xl">Aucun produit trouvé</p>
                    <a href="{{ route('products.index') }}"
                       class="text-orange-500 hover:underline mt-2 block">
                        Voir tous les produits
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
