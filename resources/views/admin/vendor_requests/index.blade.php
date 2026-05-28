@extends('layouts.marketplace')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">📋 Demandes vendeur</h1>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr class="text-gray-500 border-b">
                    <th class="text-left px-6 py-3">Utilisateur</th>
                    <th class="text-left px-6 py-3">Boutique</th>
                    <th class="text-left px-6 py-3">Ville</th>
                    <th class="text-left px-6 py-3">Statut</th>
                    <th class="text-left px-6 py-3">Date</th>
                    <th class="text-left px-6 py-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($demandes as $demande)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $demande->user->name }}</td>
                        <td class="px-6 py-4">{{ $demande->shop_name }}</td>
                        <td class="px-6 py-4">{{ $demande->city }}</td>
                        <td class="px-6 py-4">
                            @php
                                $couleurs = [
                                    'pending'  => 'bg-yellow-100 text-yellow-600',
                                    'approved' => 'bg-green-100 text-green-600',
                                    'rejected' => 'bg-red-100 text-red-600',
                                ];
                                $labels = [
                                    'pending'  => 'En attente',
                                    'approved' => 'Approuvée',
                                    'rejected' => 'Rejetée',
                                ];
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs {{ $couleurs[$demande->status] }}">
                                {{ $labels[$demande->status] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-400">
                            {{ $demande->created_at->diffForHumans() }}
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.vendor_requests.show', $demande) }}"
                               class="text-orange-500 hover:underline text-xs">
                                Examiner →
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $demandes->links() }}
    </div>
</div>

@endsection
