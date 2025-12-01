<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;

    // Ajoute toutes les colonnes que tu veux remplir via mass assignment
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'filiere'
    ];
}
