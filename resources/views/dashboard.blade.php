@extends('layouts.app')

@section('content')
    <h1 class="text-3xl text-black font-bold ">Dashboard</h1>

    <div class="grid grid-cols-3 gap-3 mt-4">
        <div class="flex flex-col bg-white p-6 shadow rounded gap-4">
            <div class="flex justify-between">
                <span class="text-indigo-500  font-medium text-xl">Nombre de produits</span>
                <span>Icone</span>
            </div>
            <span class=" text-gray-500 text-xl">123</span>
        </div>

        <div class="flex flex-col bg-white p-6 shadow rounded gap-4">
            <div class="flex justify-between">
                <span class="text-indigo-500  font-medium text-xl">Nombre de produits</span>
                <span>Icone</span>
            </div>
            <span class="text-gray-500 text-xl">123</span>
        </div>

        <div class="flex flex-col bg-white p-6 shadow rounded gap-4">
            <div class="flex justify-between">
                <span class="text-indigo-500 font-medium text-xl">Nombre de produits</span>
                <span>Icone</span>
            </div>
            <span class=" text-gray-500 text-xl">123</span>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-3 my-10">
        <div class="bg-white col-span-2">
            Graphique
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-red-500">Produit indisponible</h2>
          
        </div>
    </div>
@endsection
