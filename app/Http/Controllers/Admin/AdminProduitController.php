<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\produit\StoreProductRequest;
use App\Http\Requests\produit\UpdateProductRequest;
use Illuminate\Support\Facades\Storage;

class AdminProduitController extends Controller
{
    public function index(Request $request)
    {
        $categorie = $request->categorie;
        $disponibilite = $request->disponibilite;
       

        if ($categorie != null && $disponibilite != null) {
            $produits = Product::where("category_id", "=", $categorie)
                ->where("disponibilite", "=", $disponibilite)->get();
        }
        elseif ($categorie != null && $disponibilite == null) {
            $produits = Product::where("category_id", "=", $categorie)->get();
        }
        elseif ($disponibilite != null && $categorie == null) {
            $produits = Product::where("disponibilite", "=", $disponibilite)->get();
        }
        else
        {
            $produits = Product::with("category")->orderByDesc("id")->get();
        }

        return view("pages.admin.produit.index", [
            "produits" => $produits,
            "categories" => Category::all(),
        ]);
    }

    public function show(string $product)
    {
        $product = Product::findOrFail($product);

        return view("pages.admin.produit.show", [
            "produit" => $product
        ]);
    }

    public function create()
    {
        return view("pages.admin.produit.create", [
            "categories" => Category::all(),
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $request->validated();

        $path = $request->image->store("produits", "public");

        Product::create([
            "nom" => $request->nom,
            "description" => $request->description,
            "prix" => $request->prix,
            "couleur" => $request->couleur,
            "image" => $path,
            "category_id" => $request->category_id,
        ]);

        return redirect()->route("produits.index")->with("success", "Produit ajouté avec succes");
    }

    public function edit(string $product)
    {
        return view("pages.admin.produit.edit", [
            "produit" => Product::findOrFail($product),
            "categories" => Category::all(),
        ]);
    }

    public function update(UpdateProductRequest $request, string $product)
    {
        $product = Product::findOrFail($product);

        // Gestion d'image
        if ($request->hasFile("image")) {
            // Suppression de l'image existante
            if ($product->image && Storage::exists($product->image)) {
                Storage::delete($product->image);
            }

            //Stockage de la nouvelle image
            $path = $request->image->store("produits", "public");
        } else {
            $path = $product->image;
        }


        $product->update([
            "nom" => $request->nom,
            "description" => $request->description,
            "prix" => $request->prix,
            "couleur" => $request->couleur,
            "image" => $path,
            "category_id" => $request->category_id,
        ]);


        return redirect()->route("produits.index")->with("success", "Produit modifié avec succes");
    }

    public function destroy(string $product)
    {

        Product::findOrFail($product)->delete();

        return redirect()->back()->with("success", "Produit supprimé avec succès");
    }
}
