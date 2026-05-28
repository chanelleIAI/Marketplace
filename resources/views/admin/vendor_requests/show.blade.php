@extends('layouts.marketplace')

@section('content')

<div class="max-w-3xl mx-auto px-4 py-8">

    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.vendor_requests.index') }}"
           class="text-gray-400 hover:text-orange-500">
            ← Retour
        </a>
        <h1 class="text-2xl font-bold text-gray-800">
            Demande de {{ $vendorRequest->user->name }}
        </h1>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 space-y-6">

        {{-- Infos utilisateur --}}
        <div>
            <h2 class="font-bold text-gray-700 mb-3">👤 Informations utilisateur</h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-400">Nom</p>
                    <p class="font-medium">{{ $vendorRequest->user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Email</p>
                    <p class="font-medium">{{ $vendorRequest->user->email }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Téléphone</p>
                    <p class="font-medium">{{ $vendorRequest->user->phone ?? 'Non renseigné' }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Inscrit le</p>
                    <p class="font-medium">{{ $vendorRequest->user->created_at->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>

        <hr>

        {{-- Infos boutique --}}
        <div>
            <h2 class="font-bold text-gray-700 mb-3">🏪 Boutique souhaitée</h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-400">Nom de la boutique</p>
                    <p class="font-medium">{{ $vendorRequest->shop_name }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Ville</p>
                    <p class="font-medium">{{ $vendorRequest->city }}</p>
                </div>
                <div>
                    <p class="text-gray-400">Quartier</p>
                    <p class="font-medium">{{ $vendorRequest->quartier }}</p>
                </div>
            </div>
        </div>

        <hr>

        {{-- Photos CNI --}}
        <div>
            <h2 class="font-bold text-gray-700 mb-3">🪪 Pièce d'identité (CNI)</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-400 mb-2">Recto</p>
                    <a href="{{ Storage::disk('private')->url($vendorRequest->cni_recto) }}"
                       target="_blank"
                       class="block bg-gray-100 rounded-lg p-4 text-center hover:bg-gray-200">
                        🪪 Voir CNI recto
                    </a>
                </div>
                <div>
                    <p class="text-sm text-gray-400 mb-2">Verso</p>
                    <a href="{{ Storage::disk('private')->url($vendorRequest->cni_verso) }}"
                       target="_blank"
                       class="block bg-gray-100 rounded-lg p-4 text-center hover:bg-gray-200">
                        🪪 Voir CNI verso
                    </a>
                </div>
            </div>
        </div>

        <hr>

        {{-- Actions --}}
        @if($vendorRequest->isPending())
            <div>
                <h2 class="font-bold text-gray-700 mb-3">⚙️ Décision</h2>

                <div class="flex gap-4">
                    {{-- Approuver --}}
                    <form action="{{ route('admin.vendor_requests.approve', $vendorRequest) }}"
                          method="POST"
                          onsubmit="return confirm('Approuver cette demande ?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600">
                            ✅ Approuver
                        </button>
                    </form>

                    {{-- Rejeter --}}
                    <div x-data="{ open: false }">
                        <button @click="open = !open"
                                class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600">
                            ❌ Rejeter
                        </button>

                        <div x-show="open" class="mt-4">
                            <form action="{{ route('admin.vendor_requests.reject', $vendorRequest) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')
                                <textarea name="admin_note"
                                          placeholder="Motif du rejet (obligatoire)..."
                                          rows="3"
                                          required
                                          class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:border-red-400 mb-2"></textarea>
                                <button type="submit"
                                        class="bg-red-500 text-white px-6 py-2 rounded-lg hover:bg-red-600">
                                    Confirmer le rejet
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-gray-50 rounded-lg p-4 text-sm">
                <p class="text-gray-500">
                    Demande traitée le
                    {{ $vendorRequest->reviewed_at?->format('d/m/Y à H:i') }}
                    @if($vendorRequest->reviewedBy)
                        par {{ $vendorRequest->reviewedBy->name }}
                    @endif
                </p>
                @if($vendorRequest->admin_note)
                    <p class="text-red-500 mt-2">
                        Motif : {{ $vendorRequest->admin_note }}
                    </p>
                @endif
            </div>
        @endif
    </div>
</div>

@endsection
