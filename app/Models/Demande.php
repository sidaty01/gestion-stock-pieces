<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    protected $fillable = [
        'piece_id', 
        'demandeur_nom', 
        'livreur_nom', 
        'quantite_demandee', 
        'motif_utilisation', 
        'statut', 
        'date_signature_superieur'
    ];

    // Relation pour récupérer les infos de la pièce demandée
    public function piece()
    {
        return $this->belongsTo(Pieces::class, 'piece_id');
    }
}