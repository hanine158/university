<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    protected $fillable = ['nom', 'prof_id', 'salle_id'];

    public function prof()
    {
        return $this->belongsTo(Prof::class);
    }

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }
}
