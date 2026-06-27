<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = [
        'client_id',
        'montant_total'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function produits()
    {
        return $this->belongsToMany(
            Produit::class,
            'commande_produit',
            'commande_id',
            'produit_id'
        )->withPivot('quantite', 'prix')
         ->withTimestamps();
    }
}