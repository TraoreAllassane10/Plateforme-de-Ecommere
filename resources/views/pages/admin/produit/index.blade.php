@extends('layouts.app')

@section('content')
    {{-- Entête de la page --}}
    <div class="flex justify-between place-items-center mb-6">
        <h1 class="text-2xl font-bold">Gestion des produits</h1>

        @if (session('success'))
            <div class="bg-green-500 px-20 py-2 rounded">
                <span class="text-white">{{ session('success') }}</span>
            </div>
        @endif

        <a href="{{ route('produits.create') }}" class="btn-primary">Ajouter un produit</a>
    </div>

    {{-- Filtres --}}
    <form action="">
        <div class="flex gap-8 mb-6 bg-white p-2 justify-center items-center rounded-lg shadow-lg">
            <div class="flex place-items-center gap-4">
                <label for="" class="text-gray-600 font-semibold">Catégories</label>
                <select name="categorie" id="" class="border-gray-300 rounded-lg">
                    <option value="" class="border-gray-100 bg-gray-100">Choisir une categorie</option>
                   @foreach ($categories as $categorie)
                     <option value="{{$categorie->id}}" class="border-gray-100 bg-gray-100">{{$categorie->nom}}</option>
                   @endforeach
                </select>
            </div>

            <div class="flex place-items-center gap-4">
                <label for="" class="text-gray-600 font-semibold">Disponibilité</label>
                <select name="disponibilite" id="" class="border-gray-300 rounded-lg">
                    <option value="" class="border-gray-100 bg-gray-100">Choisir une disponibilité</option>
                    <option value="1" class="border-gray-100 bg-gray-100">Disponible</option>
                    <option value="0" class="border-gray-100 bg-gray-100">Indisponible</option>
                </select>
            </div>

            <button type="submit"
                class="bg-indigo-500 text-white px-3 py-1 rounded hover:bg-indigo-700 transition">Filter</button>
        </div>
    </form>



    {{-- Table d'affichage --}}
    <div class="owerflow-x-auto rounded-lg bg-white p-2 shadow-lg">
        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th
                        class="border-b-2 border-gray-300 bg-gray-100 px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 tracking-wider">
                        Image</th>
                    <th
                        class="border-b-2 border-gray-300 bg-gray-100 px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 tracking-wider">
                        Produit</th>
                    <th
                        class="border-b-2 border-gray-300 bg-gray-100 px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 tracking-wider">
                        Prix</th>
                    <th
                        class="border-b-2 border-gray-300 bg-gray-100 px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 tracking-wider">
                        Couleur</th>
                    <th
                        class="border-b-2 border-gray-300 bg-gray-100 px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 tracking-wider">
                        Disponibilité</th>
                    <th
                        class="border-b-2 border-gray-300 bg-gray-100 px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 tracking-wider">
                        Categorie</th>
                    <th
                        class="border-b-2 border-gray-300 bg-gray-100 px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 tracking-wider">
                        Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($produits as $produit)
                    <tr>
                        <td class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4">
                            <img src="{{ asset("/storage/$produit->image") }}" alt="{{ $produit->nom }}"
                                class="w-20 h-20 rounded-full">
                        </td>
                        <td class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4">{{ $produit->nom }}</td>
                        <td class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4">
                            {{ number_format($produit->prix) }}
                        <td
                            class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4"class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4">
                            {{ $produit->couleur }}</td>
                        <td class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4">
                            <span
                                class="{{ $produit->disponibilite ? 'bg-green-500' : 'bg-red-500' }} px-1 py-1 text-white rounded">{{ $produit->disponibilite ? 'Disponible' : 'Indisponible' }}</span>
                        </td>
                        <td class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4">{{ $produit->category->nom }}
                        </td>
                        <td class="border-b border-gray-200 px-6 py-4 flex gap-2">
                            <a href="{{ route('produits.show', $produit->id) }}"
                                class="bg-yellow-400 text-white p-1 rounded hover:bg-yellow-600 transition">Voir</a>
                            <a href="{{ route('produits.edit', $produit->id) }}"
                                class="bg-blue-400 text-white p-1 rounded hover:bg-blue-600 transition">Modifier</a>

                            <form action="{{ route('produits.destroy', $produit->id) }}" method="POST">
                                @csrf
                                @method('delete')

                                <button type="submit"
                                    class="bg-red-400 text-white p-1 rounded hover:bg-red-600 transition">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
