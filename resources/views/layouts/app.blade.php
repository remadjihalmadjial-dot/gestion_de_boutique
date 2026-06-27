<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Commerciale</title>
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow">

    <div class="container">

        <a class="navbar-brand fw-bold" href="/">
            <i class="fas fa-store"></i>
            Boutique Ali
        </a>

        <div>

            <a href="{{ route('clients.index') }}"
            class="btn btn-light me-2">
                Clients
            </a>

            <a href="{{ route('produits.index') }}"
            class="btn btn-light me-2">
                Produits
            </a>

            <a href="{{ route('commandes.index') }}"
            class="btn btn-light">
                Commandes
            </a>

        </div>

    </div>

</nav>

<div class="container py-4">

    @yield('content')

</div>

</body>
</html>