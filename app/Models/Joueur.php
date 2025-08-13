<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Joueur extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'age',
        'poids',
        'taille',
        'vitesse',
        'image',
        'equipe_id',
    ];

    public function equipe()
    {
        return $this->belongsTo(Equipe::class);
    }

    public function buts()
    {
        return $this->hasMany(But::class);
    }
}
