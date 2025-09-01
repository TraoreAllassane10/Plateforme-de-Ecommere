@extends('layouts.app')

@section('content')
    {{-- Entête de la page --}}
    <div class="flex justify-between place-items-center mb-6">
        <h1 class="text-2xl font-bold">Gestion des produits</h1>

        <div class="bg-green-500 px-20 py-2 rounded">
            <span class="text-white">Produit ajouté avec succes</span>
        </div>

        <a href="/produits/create" class="btn-primary">Ajouter un produit</a>
    </div>

    {{-- Filtres --}}
    <div class="flex gap-8 mb-6 bg-white p-2 justify-center items-center rounded-lg shadow-lg">

        <div class="flex place-items-center gap-4">
            <label for="" class="text-gray-600 font-semibold">Catégories</label>
            <select name="" id="" class="border-gray-300 rounded-lg">
                <option value="" class="border-gray-100 bg-gray-100">Choisir une categorie</option>
                <option value="" class="border-gray-100 bg-gray-100">Ordinateur</option>
                <option value="" class="border-gray-100 bg-gray-100">Chargeur</option>
            </select>
        </div>

        <div class="flex place-items-center gap-4">
            <label for="" class="text-gray-600 font-semibold">Disponibilité</label>
            <select name="" id="" class="border-gray-300 rounded-lg">
                <option value="" class="border-gray-100 bg-gray-100">Choisir une disponibilité</option>
                <option value="" class="border-gray-100 bg-gray-100">Disponible</option>
                <option value="" class="border-gray-100 bg-gray-100">Indisponible</option>
            </select>
        </div>

    </div>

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
                <tr>
                    <td class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4">mac.jpg</td>
                    <td class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4">MacBook 2017</td>
                    <td class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4">600 000</td>
                    <td
                        class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4"class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4">
                        Noir</td>
                    <td class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4">Disponible</td>
                    <td class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4">Ordinateur</td>
                    <td>

                    </td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
