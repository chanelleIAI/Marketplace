@extends('layouts.marketplace')

@section('content')

<div class="max-w-3xl mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">Ajouter un produit</h1>

    <form action="{{ route('vendor.products.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-xl shadow-sm p-6 space-y-6">
        @csrf

        {{-- Nom --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Nom du produit *
            </label>
            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-orange-400 @error('name') border-red-400 @enderror">
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Catégorie --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Catégorie *
            </label>
            <select name="category_id"
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-orange-400">
                <option value="">-- Choisir une catégorie --</option>
                @foreach($categories as $categorie)
                    <option value="{{ $categorie->id }}"
                            {{ old('category_id') == $categorie->id ? 'selected' : '' }}>
                        {{ $categorie->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Description --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Description
            </label>
            <textarea name="description"
                      rows="4"
                      class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-orange-400">{{ old('description') }}</textarea>
        </div>

        {{-- Prix et Stock --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Prix (FCFA) *
                </label>
                <input type="number"
                       name="price"
                       value="{{ old('price') }}"
                       min="0"
                       class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-orange-400">
                @error('price')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Stock disponible *
                </label>
                <input type="number"
                       name="stock"
                       value="{{ old('stock', 1) }}"
                       min="0"
                       class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-orange-400">
            </div>
        </div>

        {{-- Image principale --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Image du produit
            </label>
            <input type="file"
                   name="main_image"
                   accept="image/*"
                   class="w-full border rounded-lg px-4 py-2 focus:outline-none">
            <p class="text-xs text-gray-400 mt-1">Maximum 2MB</p>
        </div>

        {{-- Mode de remise --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Mode de remise *
            </label>
            <div class="space-y-2" x-data="{ mode: '{{ old('delivery_type', 'both') }}' }">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="delivery_type" value="delivery"
                           x-model="mode"
                           {{ old('delivery_type') == 'delivery' ? 'checked' : '' }}>
                    <span>🚚 Livraison uniquement</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="delivery_type" value="pickup"
                           x-model="mode"
                           {{ old('delivery_type') == 'pickup' ? 'checked' : '' }}>
                    <span>🤝 Remise en main propre uniquement</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="delivery_type" value="both"
                           x-model="mode"
                           {{ old('delivery_type', 'both') == 'both' ? 'checked' : '' }}>
                    <span>🚚🤝 Les deux au choix de l'acheteur</span>
                </label>

                {{-- Champs livraison --}}
                <div x-show="mode === 'delivery' || mode === 'both'" class="pl-6 mt-2">
                    <label class="block text-sm text-gray-600 mb-1">
                        Frais de livraison (FCFA)
                    </label>
                    <input type="number" name="delivery_price"
                           value="{{ old('delivery_price', 0) }}"
                           min="0"
                           class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-orange-400">
                </div>

                {{-- Champs main propre --}}
                <div x-show="mode === 'pickup' || mode === 'both'" class="pl-6 mt-2 grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Ville</label>
                        <input type="text" name="pickup_city"
                               value="{{ old('pickup_city') }}"
                               class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-orange-400">
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Quartier</label>
                        <input type="text" name="pickup_quartier"
                               value="{{ old('pickup_quartier') }}"
                               class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-orange-400">
                    </div>
                </div>
            </div>
        </div>

        {{-- Boutons --}}
        <div class="flex gap-4 pt-4">
            <button type="submit"
                    class="bg-orange-500 text-white px-8 py-3 rounded-lg hover:bg-orange-600 font-medium">
                Publier le produit
            </button>
            <a href="{{ route('vendor.products.index') }}"
               class="bg-gray-100 text-gray-600 px-8 py-3 rounded-lg hover:bg-gray-200">
                Annuler
            </a>
        </div>
    </form>
</div>

@endsection
