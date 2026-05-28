<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Marketplace Cameroun' }}</title>

    {{-- Tailwind CSS via CDN pour l'instant --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Alpine.js pour les interactions simples --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    {{-- ═══════════════════════════════════════ --}}
    {{-- BARRE DE NAVIGATION --}}
    {{-- ═══════════════════════════════════════ --}}
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="text-2xl font-bold text-orange-500">
                🛍️ MarketCM
            </a>

            {{-- Barre de recherche --}}
            <form action="{{ route('products.index') }}" method="GET" class="hidden md:flex flex-1 mx-8">
                <input
                    type="text"
                    name="recherche"
                    placeholder="Rechercher un produit..."
                    value="{{ request('recherche') }}"
                    class="w-full border border-gray-300 rounded-l-lg px-4 py-2 focus:outline-none focus:border-orange-400"
                >
                <button type="submit" class="bg-orange-500 text-white px-4 py-2 rounded-r-lg hover:bg-orange-600">
                    🔍
                </button>
            </form>

            {{-- Menu droite --}}
            <div class="flex items-center gap-4">

                {{-- Panier (seulement si connecté) --}}
                @auth
                    <a href="{{ route('cart.index') }}" class="relative text-gray-600 hover:text-orange-500">
                        🛒
                        @if(session('panier') && count(session('panier')) > 0)
                            <span class="absolute -top-2 -right-2 bg-orange-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                {{ count(session('panier')) }}
                            </span>
                        @endif
                    </a>
                @endauth

                {{-- Menu utilisateur --}}
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center gap-2 text-gray-700 hover:text-orange-500">
                            {{-- Photo de profil --}}
                            @if(auth()->user()->avatar)
                                <img src="{{ Storage::url(auth()->user()->avatar) }}"
                                     class="w-8 h-8 rounded-full object-cover">
                            @else
                                <div class="w-8 h-8 rounded-full bg-orange-500 flex items-center justify-center text-white text-sm">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                            @endif
                            <span class="hidden md:block">{{ auth()->user()->name }}</span>
                            ▾
                        </button>

                        {{-- Dropdown menu --}}
                        <div x-show="open"
                             @click.away="open = false"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border z-50">

                            <a href="{{ route('dashboard') }}"
                               class="block px-4 py-2 text-gray-700 hover:bg-orange-50">
                                🛒 Mes achats
                            </a>

                            @if(auth()->user()->isVendor())
                                <a href="{{ route('vendor.dashboard') }}"
                                   class="block px-4 py-2 text-gray-700 hover:bg-orange-50">
                                    🏪 Ma boutique
                                </a>
                            @else
                                <a href="{{ route('vendor.request.create') }}"
                                   class="block px-4 py-2 text-gray-700 hover:bg-orange-50">
                                    💼 Devenir vendeur
                                </a>
                            @endif

                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                   class="block px-4 py-2 text-gray-700 hover:bg-orange-50">
                                    ⚙️ Administration
                                </a>
                            @endif

                            <hr class="my-1">

                            <a href="{{ route('profile.edit') }}"
                               class="block px-4 py-2 text-gray-700 hover:bg-orange-50">
                                👤 Mon profil
                            </a>

                            {{-- Déconnexion --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full text-left px-4 py-2 text-red-500 hover:bg-red-50">
                                    🚪 Déconnexion
                                </button>
                            </form>
                        </div>
                    </div>

                @else
                    {{-- Non connecté --}}
                    <a href="{{ route('login') }}"
                       class="text-gray-600 hover:text-orange-500">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}"
                       class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600">
                        S'inscrire
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- ═══════════════════════════════════════ --}}
    {{-- MESSAGES FLASH --}}
    {{-- ═══════════════════════════════════════ --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto mt-4 px-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto mt-4 px-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                 {{ session('error') }}
            </div>
        </div>
    @endif

    @if(session('info'))
        <div class="max-w-7xl mx-auto mt-4 px-4">
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded">
                 {{ session('info') }}
            </div>
        </div>
    @endif

    {{-- ═══════════════════════════════════════ --}}
    {{-- CONTENU PRINCIPAL --}}
    {{-- Chaque vue va s'insérer ici --}}
    {{-- ═══════════════════════════════════════ --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- ═══════════════════════════════════════ --}}
    {{-- FOOTER --}}
    {{-- ═══════════════════════════════════════ --}}
    <footer class="bg-white border-t mt-12 py-8">
        <div class="max-w-7xl mx-auto px-4 text-center text-gray-500 text-sm">
            <p> MarketCM — La marketplace du Cameroun</p>
            <p class="mt-1">© {{ date('Y') }} Tous droits réservés</p>
        </div>
    </footer>

</body>
</html>
