<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Facture;

class FactureController extends Controller
{
    public function index()
    {
        $factures = Facture::all();

        return view(
            'factures.index',
            compact('factures')
        );
    }

    public function store(Commande $commande)
    {
        Facture::create([
            'numero_facture' =>
            'FAC'.time(),

            'commande_id' =>
            $commande->id,

            'date_facture' =>
            now(),

            'montant_total' =>
            $commande->montant_total
        ]);

        return back()
            ->with('success',
            'Facture générée');
    }

    public function show(Facture $facture)
    {
        $facture->load(
            'commande.client',
            'commande.produits'
        );

        return view(
            'factures.show',
            compact('facture')
        );
    }
}