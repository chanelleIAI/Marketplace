@extends('layouts.marketplace')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- En-tête --}}
    <div class="flex items-center gap-4 mb-8">
        @if(auth()->user()->avatar)
            <img src="{{ Storage::url(auth()->user()->avatar) }}"
                 class="w-16 h-16 rounded-full object-cover border-4 border-orange-200">
        @else
            <div class="w-16 h-16 rounded-full bg-orange-500 flex items-center justify-center text-white text-2xl font-bold">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
        @endif

        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Bonjour, {{ auth()->user()->name }} 👋
            </h1>
            <p class="text-gray-500">
                {{ auth()->user()->city ?? '' }}
                {{ auth()->user()->quartier ?? '' }}
            </p>
        </div>
    </div>

    {{-- Cartes rapides --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        {{-- Mes commandes --}}
        <a href="{{ route('orders.index') }}"
           class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border-l-4 border-orange-500">
            <div class="text-3xl mb-2">📦</div>
            <p class="font-bold text-gray-800">Mes commandes</p>
            <p class="text-gray-500 text-sm">Suivre mes achats</p>
        </a>

        {{-- Panier --}}
        <a href="{{ route('cart.index') }}"
           class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border-l-4 border-blue-500">
            <div class="text-3xl mb-2">🛒</div>
            <p class="font-bold text-gray-800">Mon panier</p>
            <p class="text-gray-500 text-sm">
                {{ session('panier') ? count(session('panier')) : 0 }} article(s)
            </p>
        </a>

        {{-- Devenir vendeur ou Ma boutique --}}
        @if(auth()->user()->isVendor())
            <a href="{{ route('vendor.dashboard') }}"
               class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border-l-4 border-green-500">
                <div class="text-3xl mb-2">🏪</div>
                <p class="font-bold text-gray-800">Ma boutique</p>
                <p class="text-gray-500 text-sm">Gérer mes produits</p>
            </a>
        @else
            <a href="{{ route('vendor.request.create') }}"
               class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border-l-4 border-purple-500">
                <div class="text-3xl mb-2">💼</div>
                <p class="font-bold text-gray-800">Devenir vendeur</p>
                <p class="text-gray-500 text-sm">Vendre sur MarketCM</p>
            </a>
        @endif
    </div>

    {{-- Lien vers le catalogue --}}
    <div class="bg-orange-50 rounded-xl p-6 text-center">
        <p class="text-gray-600 mb-3">Découvrez nos derniers produits</p>
        <a href="{{ route('products.index') }}"
           class="bg-orange-500 text-white px-6 py-2 rounded-full hover:bg-orange-600">
            Voir le catalogue
        </a>
    </div>

</div>

@endsection
