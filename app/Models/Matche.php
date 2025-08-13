<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matche extends Model
{
    protected $fillable = [
        'equipe1_id',
        'equipe2_id',
        'date',
        'heure',
        'stade',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function equipe1()
    {
        return $this->belongsTo(Equipe::class, 'equipe1_id');
    }

    public function equipe2()
    {
        return $this->belongsTo(Equipe::class, 'equipe2_id');
    }
}
