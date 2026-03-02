<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pieces extends Model
{
    protected $fillable = [
        'nom', 'code_interne', 'categorie', 'type', 'marque', 
    'prix', 'fournisseur', 'quantite_stock', 'seuil_minimum', 
    'statut', 'date_ajout', 'description_technique', 'photo', // <--- Vérifie bien celui-là
    'numero_serie_fabricant', 'magasin', 'allee', 'etagere', 'niveau'
    ];
}