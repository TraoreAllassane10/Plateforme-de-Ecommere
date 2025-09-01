<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/categories", function() {
    return view('pages.admin.categorie.index');
});
Route::get("/categories/create", function() {
    return view('pages.admin.categorie.add');
});

Route::get("/produits", function() {
    return view('pages.admin.produit.index');
});
Route::get("/produits/create", function() {
    return view('pages.admin.produit.add');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
