@extends('layouts.app')

@section('content')

<div class="card card-custom">
    <div class="card-body">

        <div class="d-flex justify-content-between mb-4">

            <h2 class="page-title">
                📦 Gestion des Produits
            </h2>

            <a href="{{ route('produits.create') }}"
               class="btn btn-success">
                Ajouter un produit
            </a>

        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-hover">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            @foreach($produits as $produit)

                <tr>

                    <td>{{ $produit->id }}</td>
                    <td>{{ $produit->nom }}</td>
                    <td>{{ $produit->prix }} FCFA</td>
                    <td>{{ $produit->quantite }}</td>

                    <td>

                        <a href="{{ route('produits.edit',$produit->id) }}"
                           class="btn btn-warning">
                            Modifier
                        </a>

                        <form action="{{ route('produits.destroy',$produit->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger">
                                Supprimer
                            </button>

                        </form>

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>
</div>

@endsection