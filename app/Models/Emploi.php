<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emploi extends Model
{
    use HasFactory;

    // Colonnes de la table que l'on peut remplir via create() ou update()
    protected $fillable = [
        'salle_id',
        'matiere',
        'heure_debut',
        'heure_fin',
    ];

    /**
     * Relation : un emploi appartient à une salle
     */
    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }
}
