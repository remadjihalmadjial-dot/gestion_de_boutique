<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Client;
use App\Models\Produit;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class CommandeController extends Controller
{
    // LISTE
    public function index()
    {
        $commandes = Commande::with(['client', 'produits'])->get();
        return view('commandes.index', compact('commandes'));
    }

    // FORM CREATE
    public function create()
    {
        $clients = Client::all();
        $produits = Produit::all();

        return view('commandes.create', compact('clients', 'produits'));
    }

    // STORE (CORRIGÉ)
    public function store(Request $request)
    {
        $commande = Commande::create([
            'client_id' => $request->client_id,
            'montant_total' => 0
        ]);

        $total = 0;

        foreach ($request->produits as $produitId => $data) {

            // ❌ on supprime selected (cause du bug)
            if (!isset($data['quantite']) || $data['quantite'] <= 0) {
                continue;
            }

            $produit = Produit::find($produitId);

            if (!$produit) continue;

            $commande->produits()->attach($produitId, [
                'quantite' => $data['quantite'],
                'prix' => $produit->prix
            ]);

            $total += $produit->prix * $data['quantite'];
        }

        $commande->update([
            'montant_total' => $total
        ]);

        return redirect()->route('commandes.index')
            ->with('success', 'Commande créée avec succès');
    }

    // EDIT
    public function edit(Commande $commande)
    {
        $clients = Client::all();
        $produits = Produit::all();

        $commande->load('produits');

        return view('commandes.edit', compact('commande', 'clients', 'produits'));
    }

    // UPDATE (CORRIGÉ)
    public function update(Request $request, Commande $commande)
    {
        $commande->produits()->detach();

        $total = 0;

        foreach ($request->produits as $produitId => $data) {

            if (!isset($data['quantite']) || $data['quantite'] <= 0) {
                continue;
            }

            $produit = Produit::find($produitId);

            if (!$produit) continue;

            $commande->produits()->attach($produitId, [
                'quantite' => $data['quantite'],
                'prix' => $produit->prix
            ]);

            $total += $produit->prix * $data['quantite'];
        }

        $commande->update([
            'client_id' => $request->client_id,
            'montant_total' => $total
        ]);

        return redirect()->route('commandes.index')
            ->with('success', 'Commande modifiée avec succès');
    }

    // DELETE
    public function destroy(Commande $commande)
    {
        $commande->produits()->detach();
        $commande->delete();

        return redirect()->route('commandes.index')
            ->with('success', 'Commande supprimée avec succès');
    }

    // FACTURE PDF
    public function facture($id)
    {
        $commande = Commande::with(['client', 'produits'])->findOrFail($id);

        $pdf = Pdf::loadView('commandes.facture', compact('commande'));

        return $pdf->download('facture_'.$commande->id.'.pdf');
    }
}