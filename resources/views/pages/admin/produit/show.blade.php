@extends('layouts.app')

@section('content')
    {{-- Entête de la page --}}
    <div class="flex justify-between place-items-center mb-6">
        <h1 class="text-2xl font-bold">Gestion des produits</h1>

        <a href="/produits" class="bg-red-500 text-white p-2 rounded hover:bg-red-700 transition">Annuler</a>
    </div>

    <div class="w-full">
        <div class="bg-white rounded-lg p-6 shadow-lg">
            <h2 class="text-lg font-semibold mb-4">Détail d'un produit</h2>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-5xl font-bold">{{ $produit->nom }}</p>
                    <p class="text-indigo-500 text-2xl font-medium ">{{ number_format($produit->prix) }} F CFA</p>
                    <hr class="w-full my-3 border-gray-200">
                    <p class="text-gray-500 mb-3">{{ $produit->description }}</p>

                    <div class="space-y-4">
                        <div>
                            <p class="text-xl font-medium mb-2">Couleur</p>
                            <span class="p-1 border border-gray-100 rounded">{{ $produit->couleur }}</span>
                        </div>

                        <div>
                            <p class="text-xl font-medium mb-2">Disponibilité</p>
                            <p>
                                <span
                                    class="{{ $produit->disponibilite == 1 ? 'bg-green-500' : 'bg-green-500' }} text-white p-2 rounded">{{ $produit->disponibilite == 1 ? 'Disponible' : 'Indisponible' }}</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div>
                    <img src="{{ asset("/storage/$produit->image") }}" alt="{{ $produit->nom }}"
                        class=" h-[600px] object-cover">
                </div>
            </div>

        </div>
    </div>
@endsection
