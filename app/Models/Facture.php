<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $fillable = [
        'numero_facture',
        'commande_id',
        'date_facture',
        'montant_total'
    ];

    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }
}