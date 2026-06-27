@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Modifier Client</h2>

    <form action="{{ route('clients.update',$client->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nom</label>
            <input type="text"
                   name="nom"
                   value="{{ $client->nom }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Prénom</label>
            <input type="text"
                   name="prenom"
                   value="{{ $client->prenom }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Téléphone</label>
            <input type="text"
                   name="telephone"
                   value="{{ $client->telephone }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Adresse</label>
            <input type="text"
                   name="adresse"
                   value="{{ $client->adresse }}"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email"
                   name="email"
                   value="{{ $client->email }}"
                   class="form-control">
        </div>

        <button class="btn btn-primary">
            Modifier
        </button>

    </form>

</div>

@endsection