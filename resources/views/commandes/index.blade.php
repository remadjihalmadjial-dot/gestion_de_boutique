@extends('layouts.app')

@section('content')

<div class="card card-custom">
    <div class="card-body">

        <div class="d-flex justify-content-between mb-4">
            <h2>Liste des Commandes</h2>

            <a href="{{ route('commandes.create') }}"
               class="btn btn-success">
                Nouvelle commande
            </a>
        </div>

        <table class="table table-hover">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Produits</th>
                    <th>Montant</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            @foreach($commandes as $commande)

                <tr>

                    <td>{{ $commande->id }}</td>

                    {{-- CLIENT sécurisé --}}
                    <td>{{ $commande->client->nom ?? 'Client supprimé' }}</td>

                    {{-- PRODUITS (pivot correct) --}}
                    <td>
                        @forelse($commande->produits as $produit)
                            <div>
                                {{ $produit->nom }}
                                ({{ $produit->pivot->quantite }} x {{ $produit->pivot->prix }})
                            </div>
                        @empty
                            <span class="text-danger">Aucun produit</span>
                        @endforelse
                    </td>

                    {{-- MONTANT --}}
                    <td>
                        <strong>{{ $commande->montant_total ?? 0 }} FCFA</strong>
                    </td>

                    {{-- ACTIONS --}}
                    <td>

                        <a href="{{ route('commandes.facture',$commande->id) }}"
                           class="btn btn-info btn-sm">
                            Facture
                        </a>

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>
</div>

@endsection