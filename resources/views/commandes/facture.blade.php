<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Facture</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #333;
        }

        .header{
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1{
            margin: 0;
            font-size: 28px;
            letter-spacing: 2px;
        }

        .sub{
            font-size: 14px;
            color: #777;
        }

        .info-box{
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #f9f9f9;
        }

        .info-box div{
            width: 48%;
        }

        .label{
            font-weight: bold;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th{
            background: #28a745;
            color: white;
            padding: 12px;
            text-align: center;
        }

        table td{
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        .total{
            margin-top: 20px;
            text-align: right;
            font-size: 20px;
            font-weight: bold;
        }

        .footer{
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #888;
        }
    </style>

</head>
<body>

<div class="header">
    <h1>FACTURE</h1>
    <div class="sub">Boutique Ali</div>
</div>

<!-- INFO CLIENT + COMMANDE -->
<div class="info-box">

    <div>
        <p><span class="label">Client :</span> {{ $commande->client->nom ?? '' }}</p>
        <p><span class="label">Téléphone :</span> {{ $commande->client->telephone ?? 'N/A' }}</p>
        <p><span class="label">Email :</span> {{ $commande->client->email ?? 'N/A' }}</p>
        <p><span class="label">Adresse :</span> {{ $commande->client->adresse ?? 'N/A' }}</p>
    </div>

    <div>
        <p><span class="label">Commande N° :</span> #{{ $commande->id }}</p>
        <p><span class="label">Date :</span> {{ $commande->created_at->format('d/m/Y H:i') }}</p>
    </div>

</div>

<!-- TABLE PRODUITS -->
<table>
    <thead>
        <tr>
            <th>Produit</th>
            <th>Prix Unitaire</th>
            <th>Quantité</th>
            <th>Total</th>
        </tr>
    </thead>

    <tbody>
        @foreach($commande->produits as $produit)
        <tr>
            <td>{{ $produit->nom }}</td>
            <td>{{ number_format($produit->pivot->prix, 0, ',', ' ') }} FCFA</td>
            <td>{{ $produit->pivot->quantite }}</td>
            <td>
                {{ number_format($produit->pivot->prix * $produit->pivot->quantite, 0, ',', ' ') }} FCFA
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- TOTAL -->
<div class="total">
    TOTAL : {{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA
</div>



    <!-- Signature -->
    <div style="text-align: center; width: 45%;">
        <p><strong>Signature du responsable</strong></p>
        <br><br><br>
        <div style="border-top: 1px solid #000; width: 200px; margin: auto;"></div>
    </div>
    <!-- FOOTER -->
<div class="footer">
    Merci pour votre confiance - Boutique Ali
</div>
<div style="margin-top: 60px; display: flex; justify-content: space-between;">


</div>
</body>
</html>