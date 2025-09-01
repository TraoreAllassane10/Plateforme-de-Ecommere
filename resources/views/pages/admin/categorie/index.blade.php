@extends('layouts.app')

@section('content')
    {{-- Entête de la page --}}
    <div class="flex justify-between place-items-center mb-6">
        <h1 class="text-2xl font-bold">Gestion des Categories</h1>
    </div>

    <div class="bg-green-500 text-center px-20 py-2 rounded mb-4">
        <span class="text-white">Produit ajouté avec succes</span>
    </div>

    <div class="flex flex-col gap-6">
        <div class="bg-white rounded-lg p-6 shadow-lg">
            <h2 class="text-lg font-semibold mb-4">Ajouter une catégorie</h2>

            <form action="">
                @csrf

                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Nom de la Catégorie</label>
                    <input type="text" name="nom"
                        class="block w-full border border-gray-300 rounded px-4 py-2 text-gray-700 focus:shadow-outline focus:outline-none">
                    <p class="mt-2 text-red-500">Entrer le nom de la Catégorie</p>
                </div>

                <div class="mt-8 text-right">
                    <button
                        class="block w-full bg-indigo-500 text-white px-4 py-2 rounded font-bold hover:bg-indigo-700 transition ">
                        Creer
                    </button>
                </div>
            </form>
        </div>

        {{-- Table d'affichage --}}
        <div class="owerflow-x-auto rounded-lg bg-white p-2 shadow-lg">
            <table class="min-w-full bg-white">
                <thead>
                    <tr>
                        <th
                            class="border-b-2 border-gray-300 bg-gray-100 px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 tracking-wider">
                            ID</th>
                        <th
                            class="border-b-2 border-gray-300 bg-gray-100 px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 tracking-wider">
                            Nom de la Catégorie</th>

                        <th
                            class="border-b-2 border-gray-300 bg-gray-100 px-6 py-3 text-left text-xs font-semibold uppercase text-gray-600 tracking-wider">
                            Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4">1</td>
                        <td class="border-b border-gray-200 text-sm text-gray-600 px-6 py-4">Ordinateur</td>
                        <td>

                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
