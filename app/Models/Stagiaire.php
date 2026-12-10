<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stagiaire extends Model
{
    protected $fillable = ['nom', 'prenom', 'email', 'date_naissance', 'photo'];

    public function inscriptions()
{
    return $this->hasMany(Inscription::class);
}
}
