@extends('layouts.marketplace')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold text-gray-800 mb-6">👥 Utilisateurs</h1>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr class="text-gray-500 border-b">
                    <th class="text-left px-6 py-3">Utilisateur</th>
                    <th class="text-left px-6 py-3">Email</th>
                    <th class="text-left px-6 py-3">Rôles</th>
                    <th class="text-left px-6 py-3">Ville</th>
                    <th class="text-left px-6 py-3">Statut</th>
                    <th class="text-left px-6 py-3">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($utilisateurs as $utilisateur)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($utilisateur->avatar)
                                    <img src="{{ Storage::url($utilisateur->avatar) }}"
                                         class="w-8 h-8 rounded-full object-cover">
                                @else
                                    <div class="w-8 h-8 rounded-full bg-orange-500 flex items-center justify-center text-white text-xs font-bold">
                                        {{ substr($utilisateur->name, 0, 1) }}
                                    </div>
                                @endif
                                <span class="font-medium text-gray-800">
                                    {{ $utilisateur->name }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            {{ $utilisateur->email }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-1 flex-wrap">
                                @foreach($utilisateur->roles as $role)
                                    @php
                                        $couleurs = [
                                            'admin'  => 'bg-red-100 text-red-600',
                                            'vendor' => 'bg-blue-100 text-blue-600',
                                            'buyer'  => 'bg-green-100 text-green-600',
                                        ];
                                    @endphp
                                    <span class="px-2 py-1 rounded-full text-xs {{ $couleurs[$role->name] ?? '' }}">
                                        {{ $role->label }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            {{ $utilisateur->city ?? '—' }}
                        </td>
                        <td class="px-6 py-4">
                            @if($utilisateur->is_active)
                                <span class="bg-green-100 text-green-600 px-2 py-1 rounded-full text-xs">
                                    Actif
                                </span>
                            @else
                                <span class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs">
                                    Suspendu
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if(!$utilisateur->isAdmin())
                                <form action="{{ route('admin.users.toggleActive', $utilisateur) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="text-xs {{ $utilisateur->is_active ? 'text-red-500' : 'text-green-500' }} hover:underline">
                                        {{ $utilisateur->is_active ? 'Suspendre' : 'Activer' }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $utilisateurs->links() }}
    </div>
</div>

@endsection
