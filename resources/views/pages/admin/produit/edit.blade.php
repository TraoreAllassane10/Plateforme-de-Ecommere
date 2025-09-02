@extends('layouts.app')

@section('content')
    {{-- Entête de la page --}}
    <div class="flex justify-between place-items-center mb-6">
        <h1 class="text-2xl font-bold">Gestion des produits</h1>

        <a href="/produits" class="bg-red-500 text-white p-2 rounded hover:bg-red-700 transition">Annuler</a>
    </div>

    <div class="w-full">
        <div class="bg-white rounded-lg p-6 shadow-lg">
            <h2 class="text-lg font-semibold mb-4">Modification d'un produit</h2>

            <form action="{{ route('produits.update', $produit) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method("PUT")

                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Nom du produit</label>
                    <input type="text" name="nom" value="{{old("nom", $produit->nom)}}"
                        class="block w-full border border-gray-300 rounded px-4 py-2 text-gray-700 focus:shadow-outline focus:outline-none">
                    @error('nom')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Prix du produit</label>
                    <input type="number" name="prix" value="{{old("prix", $produit->prix)}}"
                        class="block w-full border border-gray-300 rounded px-4 py-2 text-gray-700 focus:shadow-outline focus:outline-none">
                    @error('prix')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Couleur du produit</label>
                    <input type="text" name="couleur" value="{{old("couleur", $produit->couleur)}}"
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
                            <option @if ($produit) @selected($produit->category->id == $categorie->id) @endif value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                        @endforeach
                    </select>
                    @error('couleur')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <div class="flex gap-4 place-items-center">
                        <label class="mb-2 block text-sm font-bold text-gray-700">Image du produit</label>
                        <img src="{{asset("/storage/$produit->image")}}" alt="{{$produit->nom}}" class="w-10 h-10 rounded-full">
                    </div>

                    <input type="file" name="image" 
                        class="block w-full border border-gray-300 rounded px-4 py-2 text-gray-700 focus:shadow-outline focus:outline-none">
                    @error('image')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                
                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-gray-700">Description du produit</label>
                    <textarea name="description" id="" class="block w-full border border-gray-300 rounded px-4 py-2 text-gray-700 focus:shadow-outline focus:outline-none">
                        {{$produit->description}}
                    </textarea>
                    @error('description')
                        <p class="mt-2 text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-8 text-right">
                    <button type="submit"
                        class="block w-full bg-indigo-500 text-white px-4 py-2 rounded font-bold hover:bg-indigo-700 transition ">
                        Modifier
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
