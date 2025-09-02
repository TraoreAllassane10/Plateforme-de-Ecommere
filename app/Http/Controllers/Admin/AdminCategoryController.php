<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Categorie\StoreCategoryRequest;
use App\Http\Requests\Categorie\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    public function index()
    {
        return view("pages.admin.categorie.index", [
            "categories" => Category::orderByDesc("id")->get()
        ]);
    }

    public function show(Category $category)
    {
        return view("pages.admin.categorie.show", [
            "category"=> $category
        ]);
    }

    public function create()
    {
         return view("pages.admin.categorie.create");
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return redirect()->back()->with("success","Catégorie ajoutée avec succes");
    }

    public function edit(Category $category)
    {
       return view("pages.admin.categorie.edit", [
        "categorie" => $category
       ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()->route("categories.index")->with("success","Catégorie modifiée avec succes");
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->back()->with("success", "Categorie supprimée avec succès");
    }
}
