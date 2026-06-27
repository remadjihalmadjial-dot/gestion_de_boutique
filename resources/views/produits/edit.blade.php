@extends('layouts.app')

@section('content')

<div class="card card-custom">

    <div class="card-header bg-warning">
        Modifier un produit
    </div>

    <div class="card-body">

        <form action="{{ route('produits.update',$produit->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nom du produit</label>

                <input type="text"
                       name="nom"
                       class="form-control"
                       value="{{ $produit->nom }}">
            </div>

            <div class="mb-3">
                <label>Prix</label>

                <input type="number"
                       step="0.01"
                       name="prix"
                       class="form-control"
                       value="{{ $produit->prix }}">
            </div>

            <div class="mb-3">
                <label>Quantité</label>

                <input type="number"
                       name="quantite"
                       class="form-control"
                       value="{{ $produit->quantite }}">
            </div>

            <button class="btn btn-warning">
                Mettre à jour
            </button>

            <a href="{{ route('produits.index') }}"
               class="btn btn-secondary">
                Retour
            </a>

        </form>

    </div>

</div>

@endsection