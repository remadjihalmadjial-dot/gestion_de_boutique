@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-success text-white">
        Nouvelle Commande
    </div>

    <div class="card-body">

        <form action="{{ route('commandes.store') }}" method="POST">
            @csrf

            <label>Client</label>
            <select name="client_id" class="form-control">
                @foreach($clients as $client)
                    <option value="{{ $client->id }}">
                        {{ $client->nom }}
                    </option>
                @endforeach
            </select>

            <hr>

            <h4>Produits</h4>

            @foreach($produits as $produit)
                <div class="border p-2 mb-2">

                    <strong>{{ $produit->nom }}</strong>
                    - {{ $produit->prix }} FCFA

                    <br><br>

                    <input type="number"
                           name="produits[{{ $produit->id }}][quantite]"
                           min="0"
                           class="form-control"
                           placeholder="Quantité">

                </div>
            @endforeach

            <br>

            <button class="btn btn-success">
                Valider commande
            </button>

        </form>

    </div>

</div>

@endsection