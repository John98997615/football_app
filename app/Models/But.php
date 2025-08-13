<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class But extends Model
{
    protected $fillable = [
        'joueur_id',
        'equipe_id',
        'match_id',
        'minute',
        'seconde',
    ];

    public function joueur()
    {
        return $this->belongsTo(Joueur::class);
    }

    public function equipe()
    {
        return $this->belongsTo(Equipe::class);
    }

    public function match()
    {
        return $this->belongsTo(Matche::class);
    }
}
