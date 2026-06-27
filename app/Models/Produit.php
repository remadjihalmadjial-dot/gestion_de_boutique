<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    protected $table = 'produits';

    protected $fillable = [
        'nom',
        'prix',
        'quantite'
    ];

    /**
     * Relation avec les commandes
     * Un produit peut appartenir à plusieurs commandes
     */
  public function commandes()
{
    return $this->belongsToMany(
        Commande::class,
        'commande_produit',
        'produit_id',
        'commande_id'
    )->withPivot('quantite', 'prix')
     ->withTimestamps();
}
}