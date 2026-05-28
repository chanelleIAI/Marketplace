@extends('layouts.marketplace')

@section('content')

<div class="max-w-2xl mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold text-gray-800 mb-2">
        💼 Devenir vendeur
    </h1>
    <p class="text-gray-500 mb-6">
        Remplissez ce formulaire pour créer votre boutique sur MarketCM.
        Un administrateur examinera votre demande sous 24h.
    </p>

    {{-- Demande déjà en attente --}}
    @if(isset($demandeExistante) && $demandeExistante)
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
            <p class="text-yellow-700 font-medium">
                ⏳ Vous avez déjà une demande en attente.
            </p>
            <p class="text-yellow-600 text-sm mt-1">
                Envoyée le {{ $demandeExistante->created_at->format('d/m/Y') }}.
                L'administrateur va l'examiner bientôt.
            </p>
        </div>
    @else
        <form action="{{ route('vendor.request.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="bg-white rounded-xl shadow-sm p-6 space-y-6">
            @csrf

            {{-- Nom de la boutique --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nom de votre boutique *
                </label>
                <input type="text"
                       name="shop_name"
                       value="{{ old('shop_name') }}"
                       placeholder="Ex: Boutique Chanel Mode"
                       class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-orange-400 @error('shop_name') border-red-400 @enderror">
                @error('shop_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Ville et Quartier --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Ville *
                    </label>
                    <input type="text"
                           name="city"
                           value="{{ old('city') }}"
                           placeholder="Ex: Yaoundé"
                           class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-orange-400">
                    @error('city')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Quartier *
                    </label>
                    <input type="text"
                           name="quartier"
                           value="{{ old('quartier') }}"
                           placeholder="Ex: Bastos"
                           class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-orange-400">
                    @error('quartier')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- CNI Recto --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Photo CNI Recto *
                </label>
                <input type="file"
                       name="cni_recto"
                       accept="image/*"
                       class="w-full border rounded-lg px-4 py-2 focus:outline-none">
                <p class="text-xs text-gray-400 mt-1">
                    Photo claire du recto de votre CNI — Maximum 2MB
                </p>
                @error('cni_recto')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- CNI Verso --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Photo CNI Verso *
                </label>
                <input type="file"
                       name="cni_verso"
                       accept="image/*"
                       class="w-full border rounded-lg px-4 py-2 focus:outline-none">
                <p class="text-xs text-gray-400 mt-1">
                    Photo claire du verso de votre CNI — Maximum 2MB
                </p>
                @error('cni_verso')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Note informative --}}
            <div class="bg-blue-50 rounded-lg p-4 text-sm text-blue-700">
                ℹ️ Vos photos de CNI sont stockées de façon sécurisée et
                ne sont accessibles que par l'administrateur de la plateforme.
            </div>

            {{-- Boutons --}}
            <div class="flex gap-4 pt-2">
                <button type="submit"
                        class="bg-orange-500 text-white px-8 py-3 rounded-lg hover:bg-orange-600 font-medium">
                    Envoyer ma demande
                </button>
                <a href="{{ route('dashboard') }}"
                   class="bg-gray-100 text-gray-600 px-8 py-3 rounded-lg hover:bg-gray-200">
                    Annuler
                </a>
            </div>
        </form>
    @endif
</div>

@endsection
