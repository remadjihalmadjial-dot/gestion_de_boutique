<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\FactureController;

Route::get('/', function () {
    return view('welcome');
});



Route::resource('clients', ClientController::class);

Route::resource('produits', ProduitController::class);

Route::resource('commandes', CommandeController::class);

Route::resource('factures', FactureController::class);

Route::get('/commandes/{id}/facture', [CommandeController::class, 'facture'])
    ->name('commandes.facture');
