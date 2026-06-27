@extends('layouts.app')

@section('content')

<div class="card card-custom">

    <div class="card-header bg-success text-white">
        Ajouter un produit
    </div>

    <div class="card-body">

        <form action="{{ route('produits.store') }}"
              method="POST">

            @csrf

            <div class="mb-3">
                <label>Nom du produit</label>
                <input type="text"
                       name="nom"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Prix</label>
                <input type="number"
                       step="0.01"
                       name="prix"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Quantité</label>
                <input type="number"
                       name="quantite"
                       class="form-control">
            </div>

            <button class="btn btn-success">
                Enregistrer
            </button>

            <a href="{{ route('produits.index') }}"
               class="btn btn-secondary">
                Retour
            </a>

        </form>

    </div>

</div>

@endsection