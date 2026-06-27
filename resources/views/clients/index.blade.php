@extends('layouts.app')

@section('content')

<div class="card card-custom">

    <div class="card-body">

        <div class="d-flex justify-content-between mb-4">

            <h2 class="page-title">
                <i class="fas fa-users"></i>
                Gestion des Clients
            </h2>

            <a href="{{ route('clients.create') }}"
            class="btn btn-success btn-action">

                <i class="fas fa-plus"></i>
                Nouveau Client

            </a>

        </div>

        <table class="table table-hover">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Téléphone</th>
                    <th>Adresse</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            @foreach($clients as $client)

                <tr>

                    <td>{{ $client->id }}</td>
                    <td>{{ $client->nom }}</td>
                    <td>{{ $client->prenom }}</td>
                    <td>{{ $client->telephone }}</td>
                    <td>{{ $client->adresse }}</td>

                    <td>

                        <a href="{{ route('clients.edit',$client->id) }}"
                        class="btn btn-warning btn-sm">

                            Modifier

                        </a>

                        <form action="{{ route('clients.destroy',$client->id) }}"
                        method="POST"
                        class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">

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