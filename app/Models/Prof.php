<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prof extends Model
{
    protected $fillable = ['nom', 'prenom', 'email', 'telephone', 'specialite'];

    public function cours()
    {
        return $this->hasMany(Cours::class);
    }
}
