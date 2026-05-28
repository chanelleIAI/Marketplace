@extends('layouts.marketplace')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">📦 Tous les produits</h1>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr class="text-gray-500 border-b">
                    <th class="text-left px-6 py-3">Produit</th>
                    <th class="text-left px-6 py-3">Boutique</th>
                    <th class="text-left px-6 py-3">Catégorie</th>
                    <th class="text-left px-6 py-3">Prix</th>
                    <th class="text-left px-6 py-3">Stock</th>
                    <th class="text-left px-6 py-3">Statut</th>
                    <th class="text-left px-6 py-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produits as $produit)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($produit->main_image)
                                    <img src="{{ Storage::url($produit->main_image) }}"
                                         class="w-10 h-10 rounded-lg object-cover">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center">
                                        🛍️
                                    </div>
                                @endif
                                <span class="font-medium text-gray-800">
                                    {{ $produit->name }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            {{ $produit->shop->name }}
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            {{ $produit->category->name }}
                        </td>
                        <td class="px-6 py-4 font-medium text-orange-500">
                            {{ number_format($produit->price, 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-6 py-4">
                            <span class="{{ $produit->stock > 0 ? 'text-green-600' : 'text-red-500' }}">
                                {{ $produit->stock }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($produit->is_active)
                                <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">
                                    Visible
                                </span>
                            @else
                                <span class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs">
                                    Masqué
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <form action="{{ route('admin.products.toggleActive', $produit) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="text-xs {{ $produit->is_active ? 'text-red-500' : 'text-green-500' }} hover:underline">
                                    {{ $produit->is_active ? 'Masquer' : 'Afficher' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $produits->links() }}
    </div>
</div>

@endsection
