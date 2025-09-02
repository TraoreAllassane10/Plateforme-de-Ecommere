@extends('layouts.app')

@section('content')
    {{-- Entête de la page --}}
    <div class="flex justify-between place-items-center mb-6">
        <h1 class="text-2xl font-bold">Gestion des produits</h1>

        <a href="/produits" class="bg-red-500 text-white p-2 rounded hover:bg-red-700 transition">Annuler</a>
    </div>

    <div class="w-full">
        <div class="bg-white rounded-lg p-6 shadow-lg">
            <h2 class="text-lg font-semibold mb-4">Ajouter un produit</h2>

            <form action="{{ route('produits.store') }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Nom du produit</label>
                    <input type="text" name="nom"
                        class="block w-full border border-gray-300 rounded px-4 py-2 text-gray-700 focus:shadow-outline focus:outline-none">
                    @error('nom')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Prix du produit</label>
                    <input type="number" name="prix"
                        class="block w-full border border-gray-300 rounded px-4 py-2 text-gray-700 focus:shadow-outline focus:outline-none">
                    @error('prix')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Couleur du produit</label>
                    <input type="text" name="couleur"
                        class="block w-full border border-gray-300 rounded px-4 py-2 text-gray-700 focus:shadow-outline focus:outline-none">
                    @error('couleur')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Categorie du produit</label>
                    <select name="category_id"
                        class="block w-full border border-gray-300 rounded px-4 py-2 text-gray-700 focus:shadow-outline focus:outline-none">
                        <option value="">Selectionner une catégorie</option>
                        @foreach ($categories as $categorie)
                            <option value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                        @endforeach
                    </select>
                    @error('couleur')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Image du produit</label>
                    <input type="file" name="image"
                        class="block w-full border border-gray-300 rounded px-4 py-2 text-gray-700 focus:shadow-outline focus:outline-none">
                    @error('image')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                
                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Description du produit</label>
                    <textarea name="description" id="" class="block w-full border border-gray-300 rounded px-4 py-2 text-gray-700 focus:shadow-outline focus:outline-none">

                    </textarea>
                    @error('description')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-8 text-right">
                    <button type="submit"
                        class="block w-full bg-indigo-500 text-white px-4 py-2 rounded font-bold hover:bg-indigo-700 transition ">
                        Creer
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
