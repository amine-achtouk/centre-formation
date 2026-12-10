<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    protected $fillable = [ 'stagiaire_id', 'filiere_id','date_inscription', 'annee_scolaire', 'statut'];

    public function stagiaire()
{
        return $this->belongsTo(Stagiaire::class);
}

    public function filiere()
{
        return $this->belongsTo(Filiere::class);
}
}
