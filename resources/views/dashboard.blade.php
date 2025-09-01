@extends('layouts.app')

@section('content')
    <h1 class="text-3xl text-black font-bold ">Dashboard</h1>

    <div class="grid grid-cols-3 gap-3 mt-4">
        <div class="flex flex-col bg-white p-6 shadow rounded gap-4">
            <div class="flex justify-between">
                <span class="text-indigo-500  font-medium text-xl">Nombre de produits</span>
                <span>Icone</span>
            </div>
            <span class="text-center text-gray-500 text-xl">123</span>
        </div>

        <div class="flex flex-col bg-white p-6 shadow rounded gap-4">
            <div class="flex justify-between">
                <span class="text-indigo-500  font-medium text-xl">Nombre de produits</span>
                <span>Icone</span>
            </div>
            <span class="text-center text-gray-500 text-xl">123</span>
        </div>

        <div class="flex flex-col bg-white p-6 shadow rounded gap-4">
            <div class="flex justify-between">
                <span class="text-indigo-500  font-medium text-xl">Nombre de produits</span>
                <span>Icone</span>
            </div>
            <span class="text-center text-gray-500 text-xl">123</span>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-3 my-10">
        <div class="bg-white col-span-2">
            Graphique
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-red-500">Produit indisponible</h2>
            {{-- <table class="table-auto">
                <thead>
                    <tr class="w-full">
                        <th>Images</th>
                        <th>Produits</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr class="w-full">
                        <td>Image</td>
                        <td>MacBook 2017</td>
                        <td>
                            <button class="bg-green-500 text-white p-1 rounded">Activer</button>
                        </td>
                    </tr>
                </tbody>
            </table> --}}

            <div class="overflow-x-auto rounded-box border border-base-content/5 bg-base-100">
                <table class="table">
                    <!-- head -->
                    <thead>
                        <tr>

                            <th>Name</th>
                            <th>Job</th>
                            <th>Favorite Color</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- row 1 -->
                        <tr>

                            <td>Cy Ganderton</td>
                            <td>Quality Control Specialist</td>
                            <td>Blue</td>
                        </tr>
                        <!-- row 2 -->
                        <tr>

                            <td>Hart Hagerty</td>
                            <td>Desktop Support Technician</td>
                            <td>Purple</td>
                        </tr>
                        <!-- row 3 -->
                        <tr>

                            <td>Brice Swyre</td>
                            <td>Tax Accountant</td>
                            <td>Red</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
